<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\JobPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EmployeeFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_employee_dashboard(): void
    {
        $this->get(route('employee.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_seeker_and_employee_login_redirects_to_employee_dashboard(): void
    {
        $seeker = User::factory()->create([
            'role' => 'seeker',
            'password' => Hash::make('password123'),
        ]);

        $this->post(route('login.attempt'), [
            'email' => $seeker->email,
            'password' => 'password123',
            'role' => 'seeker',
        ])->assertRedirect(route('employee.dashboard'));

        $this->assertAuthenticatedAs($seeker);
        $this->post(route('logout'));

        $employee = User::factory()->create([
            'role' => 'employee',
            'password' => Hash::make('password123'),
        ]);

        $this->post(route('login.attempt'), [
            'email' => $employee->email,
            'password' => 'password123',
            'role' => 'seeker',
        ])->assertRedirect(route('employee.dashboard'));

        $this->assertAuthenticatedAs($employee);
    }

    public function test_register_as_seeker_redirects_to_employee_dashboard(): void
    {
        $this->post(route('register'), [
            'name' => 'Pelamar Baru',
            'email' => 'pelamar@example.com',
            'password' => 'rahasia123',
            'role' => 'seeker',
        ])->assertRedirect(route('employee.dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'pelamar@example.com',
            'role' => 'seeker',
        ]);
    }

    public function test_employer_cannot_login_through_seeker_tab_and_cannot_access_employee_dashboard(): void
    {
        $employer = User::factory()->create([
            'role' => 'employer',
            'password' => Hash::make('password123'),
        ]);

        $this->post(route('login.attempt'), [
            'email' => $employer->email,
            'password' => 'password123',
            'role' => 'seeker',
        ])->assertSessionHasErrors('role');

        $this->assertGuest();

        $this->actingAs($employer)
            ->get(route('employee.dashboard'))
            ->assertForbidden();
    }

    public function test_authenticated_employee_visiting_login_is_redirected_to_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'seeker']);

        $this->actingAs($user)
            ->get(route('login'))
            ->assertRedirect(route('employee.dashboard'));
    }

    public function test_employee_dashboard_displays_profile_and_application_history(): void
    {
        $employer = User::factory()->create(['role' => 'employer']);
        $employee = User::factory()->create([
            'name' => 'Siti Aminah',
            'role' => 'seeker',
        ]);

        $jobPost = JobPost::create([
            'user_id' => $employer->id,
            'title' => 'Backend Laravel Developer',
            'company' => 'PT Teknologi Nusantara',
            'category' => 'tech',
            'location' => 'Jakarta',
            'salary' => 'Rp 12.000.000',
        ]);

        Application::create([
            'job_post_id' => $jobPost->id,
            'user_id' => $employee->id,
            'name' => $employee->name,
            'email' => $employee->email,
            'phone' => '081234567890',
            'cv_path' => 'cvs/sample.pdf',
            'status' => 'diproses',
        ]);

        $this->actingAs($employee)
            ->get(route('employee.dashboard'))
            ->assertOk()
            ->assertSee('Siti Aminah')
            ->assertSee('Backend Laravel Developer')
            ->assertSee('PT Teknologi Nusantara')
            ->assertSee('diproses');
    }

    public function test_employee_can_update_name_and_password(): void
    {
        $employee = User::factory()->create([
            'name' => 'Nama Lama',
            'role' => 'seeker',
            'password' => Hash::make('oldpassword'),
        ]);

        $this->actingAs($employee)
            ->patch(route('employee.profile.update'), [
                'name' => 'Nama Baru Pelamar',
            ])
            ->assertSessionHas('profile_status');

        $this->assertSame('Nama Baru Pelamar', $employee->fresh()->name);

        $this->actingAs($employee)
            ->patch(route('employee.password.update'), [
                'current_password' => 'wrongpassword',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertSessionHasErrors('current_password');

        $this->actingAs($employee)
            ->patch(route('employee.password.update'), [
                'current_password' => 'oldpassword',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertSessionHas('password_status');

        $this->assertTrue(Hash::check('newpassword123', $employee->fresh()->password));
    }

    public function test_employee_can_apply_to_job_from_loker_and_prevents_duplicates(): void
    {
        Storage::fake('public');

        $employer = User::factory()->create(['role' => 'employer']);
        $employee = User::factory()->create(['role' => 'seeker']);

        $jobPost = JobPost::create([
            'user_id' => $employer->id,
            'title' => 'UI/UX Designer',
            'company' => 'PT Kreatif Digital',
            'category' => 'tech',
            'location' => 'Bandung',
            'salary' => 'Rp 9.000.000',
        ]);

        $cvFile = UploadedFile::fake()->create('cv-pelamar.pdf', 250, 'application/pdf');

        $this->actingAs($employee)
            ->post(route('loker.apply', $jobPost), [
                'name' => $employee->name,
                'email' => $employee->email,
                'phone' => '081298765432',
                'cv' => $cvFile,
            ])
            ->assertRedirect(route('loker'))
            ->assertSessionHas('apply_success');

        $application = Application::first();
        $this->assertNotNull($application);
        $this->assertSame($jobPost->id, $application->job_post_id);
        $this->assertSame($employee->id, $application->user_id);
        $this->assertSame('081298765432', $application->phone);
        $this->assertSame('baru', $application->status);
        Storage::disk('public')->assertExists($application->cv_path);

        // Duplicate application check
        $this->actingAs($employee)
            ->post(route('loker.apply', $jobPost), [
                'name' => $employee->name,
                'email' => $employee->email,
                'phone' => '081298765432',
                'cv' => UploadedFile::fake()->create('cv-2.pdf', 200, 'application/pdf'),
            ])
            ->assertSessionHas('apply_error');

        $this->assertDatabaseCount('applications', 1);

        // Owner can download CV, another employee gets 403
        $this->actingAs($employee)
            ->get(route('employee.applications.cv', $application))
            ->assertOk();

        $otherEmployee = User::factory()->create(['role' => 'employee']);
        $this->actingAs($otherEmployee)
            ->get(route('employee.applications.cv', $application))
            ->assertForbidden();
    }
}
