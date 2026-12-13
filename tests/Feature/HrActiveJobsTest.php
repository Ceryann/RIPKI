<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\JobPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HrActiveJobsTest extends TestCase
{
    use RefreshDatabase;

    private function makeJob(User $employer, string $title = 'Backend Engineer'): JobPost
    {
        return JobPost::create([
            'user_id' => $employer->id,
            'title' => $title,
            'company' => $employer->name,
            'category' => 'profesional tech',
            'location' => 'Jakarta Selatan, DKI Jakarta',
            'salary' => 'Rp 10 - 15 Juta',
            'badge' => 'Profesional',
            'job_type' => 'Full-Time',
        ]);
    }

    public function test_new_hr_account_has_no_static_dummy_jobs(): void
    {
        $newEmployer = User::factory()->create(['role' => 'employer', 'name' => 'PT Baru Mulai']);

        $this->actingAs($newEmployer)
            ->get(route('hr.dashboard'))
            ->assertOk()
            ->assertSee('Belum ada lowongan aktif')
            ->assertDontSee('Fullstack Web Developer')
            ->assertDontSee('Management Trainee (MT) Business')
            ->assertDontSee('UI/UX Product Designer');

        $this->actingAs($newEmployer)
            ->get(route('hr.lowongan'))
            ->assertOk()
            ->assertSee('Belum ada lowongan aktif')
            ->assertDontSee('Fullstack Web Developer')
            ->assertDontSee('Management Trainee (MT) Business')
            ->assertDontSee('UI/UX Product Designer');
    }

    public function test_hr_sees_only_own_jobs_and_real_applicant_counts(): void
    {
        $employerA = User::factory()->create(['role' => 'employer', 'name' => 'PT Sukses Selalu']);
        $employerB = User::factory()->create(['role' => 'employer', 'name' => 'PT Lainnya']);
        $seeker = User::factory()->create(['role' => 'seeker']);

        $ownJob = $this->makeJob($employerA, 'Backend Laravel Developer');
        $otherJob = $this->makeJob($employerB, 'Posisi Perusahaan Lain');

        Application::create([
            'job_post_id' => $ownJob->id,
            'user_id' => $seeker->id,
            'name' => $seeker->name,
            'email' => $seeker->email,
            'phone' => '081200000001',
            'cv_path' => 'cvs/test.pdf',
            'status' => 'baru',
        ]);

        $this->actingAs($employerA)
            ->get(route('hr.dashboard'))
            ->assertOk()
            ->assertSee('Backend Laravel Developer')
            ->assertSee('1 Pelamar')
            ->assertDontSee($otherJob->title);

        $this->actingAs($employerA)
            ->get(route('hr.lowongan'))
            ->assertOk()
            ->assertSee('Backend Laravel Developer')
            ->assertSee('1 Pelamar')
            ->assertDontSee($otherJob->title);
    }

    public function test_hr_can_update_and_delete_own_job_but_not_others(): void
    {
        $owner = User::factory()->create(['role' => 'employer']);
        $stranger = User::factory()->create(['role' => 'employer']);
        $job = $this->makeJob($owner, 'DevOps Engineer');

        $this->actingAs($stranger)
            ->patch(route('hr.lowongan.update', $job), [
                'title' => 'Dibajak',
                'location' => 'Bandung',
                'salary' => 'Rp 1 Juta',
                'badge' => 'Prioritas',
            ])
            ->assertForbidden();

        $this->actingAs($stranger)
            ->delete(route('hr.lowongan.destroy', $job))
            ->assertForbidden();

        $this->actingAs($owner)
            ->patch(route('hr.lowongan.update', $job), [
                'title' => 'Senior DevOps Engineer',
                'location' => 'Bandung, Jawa Barat',
                'salary' => 'Rp 15 - 20 Juta',
                'badge' => 'Prioritas',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('job_posts', [
            'id' => $job->id,
            'title' => 'Senior DevOps Engineer',
            'location' => 'Bandung, Jawa Barat',
            'salary' => 'Rp 15 - 20 Juta',
            'badge' => 'Prioritas',
        ]);

        $this->actingAs($owner)
            ->delete(route('hr.lowongan.destroy', $job))
            ->assertRedirect();

        $this->assertDatabaseMissing('job_posts', ['id' => $job->id]);
    }
}
