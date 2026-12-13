<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\CvProfile;
use App\Models\JobPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PrivacyAndHardeningTest extends TestCase
{
    use RefreshDatabase;

    private function makeJobPost(?User $employer = null): JobPost
    {
        $employer ??= User::factory()->create(['role' => 'employer']);

        return JobPost::create([
            'user_id' => $employer->id,
            'title' => 'Backend Developer',
            'company' => 'PT Contoh Karya',
            'category' => 'tech',
            'location' => 'Jakarta',
            'salary' => 'Rp 10.000.000',
        ]);
    }

    private function makeApplication(User $user, JobPost $jobPost, string $path = 'cvs/contoh.pdf'): Application
    {
        Storage::disk('local')->put($path, '%PDF-1.4 contoh');

        return Application::create([
            'job_post_id' => $jobPost->id,
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => '081200000000',
            'cv_path' => $path,
            'status' => 'baru',
        ]);
    }

    public function test_privacy_policy_is_public_and_shows_retention_period(): void
    {
        config(['privacy.retention_months' => 18]);

        $this->get(route('privacy'))
            ->assertOk()
            ->assertSee('Kebijakan Privasi')
            ->assertSee('18 bulan');
    }

    public function test_apply_requires_consent_and_records_when_it_was_given(): void
    {
        Storage::fake('local');

        $seeker = User::factory()->create(['role' => 'seeker']);
        $jobPost = $this->makeJobPost();

        $payload = fn (array $extra = []) => $extra + [
            'name' => $seeker->name,
            'email' => $seeker->email,
            'phone' => '081233334444',
            'cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
        ];

        $this->actingAs($seeker)
            ->post(route('loker.apply', $jobPost), $payload())
            ->assertSessionHasErrors('consent');

        $this->assertDatabaseCount('applications', 0);

        $this->actingAs($seeker)
            ->post(route('loker.apply', $jobPost), $payload(['consent' => '1']))
            ->assertSessionHas('apply_success');

        $application = Application::firstOrFail();
        $this->assertNotNull($application->consented_at);
    }

    public function test_seeker_can_delete_account_and_all_personal_data(): void
    {
        Storage::fake('local');

        $seeker = User::factory()->create([
            'role' => 'seeker',
            'password' => 'password123',
            'remember_token' => 'token-ingat-saya',
        ]);
        $jobPost = $this->makeJobPost();
        $application = $this->makeApplication($seeker, $jobPost);
        CvProfile::create(['user_id' => $seeker->id, 'data' => ['name' => $seeker->name]]);

        $this->actingAs($seeker)
            ->delete(route('employee.account.destroy'), ['current_password' => 'password123'])
            ->assertRedirect(route('home'));

        // User tidak boleh hidup kembali walau punya remember token (logout dilakukan sebelum hapus).
        $this->assertDatabaseMissing('users', ['id' => $seeker->id]);
        $this->assertDatabaseMissing('applications', ['id' => $application->id]);
        $this->assertDatabaseMissing('cv_profiles', ['user_id' => $seeker->id]);
        Storage::disk('local')->assertMissing('cvs/contoh.pdf');
        $this->assertGuest();
    }

    public function test_delete_account_with_wrong_password_changes_nothing(): void
    {
        Storage::fake('local');

        $seeker = User::factory()->create(['role' => 'seeker', 'password' => 'password123']);
        $application = $this->makeApplication($seeker, $this->makeJobPost());

        $this->actingAs($seeker)
            ->delete(route('employee.account.destroy'), ['current_password' => 'salah-total'])
            ->assertSessionHasErrors('current_password', null, 'deleteAccount');

        $this->assertDatabaseHas('users', ['id' => $seeker->id]);
        $this->assertDatabaseHas('applications', ['id' => $application->id]);
        Storage::disk('local')->assertExists('cvs/contoh.pdf');
    }

    public function test_delete_account_is_only_for_seeker_role(): void
    {
        $employer = User::factory()->create(['role' => 'employer', 'password' => 'password123']);

        $this->actingAs($employer)
            ->delete(route('employee.account.destroy'), ['current_password' => 'password123'])
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $employer->id]);
    }

    public function test_deleting_an_application_removes_its_cv_file(): void
    {
        Storage::fake('local');

        $seeker = User::factory()->create(['role' => 'seeker']);
        $application = $this->makeApplication($seeker, $this->makeJobPost());

        $application->delete();

        Storage::disk('local')->assertMissing('cvs/contoh.pdf');
    }

    public function test_deleting_a_job_post_removes_cv_files_of_its_applications(): void
    {
        Storage::fake('local');

        $seeker = User::factory()->create(['role' => 'seeker']);
        $jobPost = $this->makeJobPost();
        $this->makeApplication($seeker, $jobPost);

        $jobPost->delete();

        Storage::disk('local')->assertMissing('cvs/contoh.pdf');
        $this->assertDatabaseCount('applications', 0);
    }

    public function test_purge_command_deletes_only_applications_past_retention(): void
    {
        Storage::fake('local');

        $jobPost = $this->makeJobPost();
        $oldSeeker = User::factory()->create(['role' => 'seeker']);
        $newSeeker = User::factory()->create(['role' => 'seeker']);

        $old = $this->makeApplication($oldSeeker, $jobPost, 'cvs/lama.pdf');
        $old->forceFill(['created_at' => now()->subMonths(30)])->save();
        $recent = $this->makeApplication($newSeeker, $jobPost, 'cvs/baru.pdf');

        $this->artisan('applications:purge', ['--months' => 24, '--dry-run' => true])->assertSuccessful();
        $this->assertDatabaseHas('applications', ['id' => $old->id]);

        $this->artisan('applications:purge', ['--months' => 24])->assertSuccessful();

        $this->assertDatabaseMissing('applications', ['id' => $old->id]);
        Storage::disk('local')->assertMissing('cvs/lama.pdf');
        $this->assertDatabaseHas('applications', ['id' => $recent->id]);
        Storage::disk('local')->assertExists('cvs/baru.pdf');
    }

    public function test_responses_carry_security_headers(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeaderMissing('Strict-Transport-Security');
    }

    public function test_hsts_is_sent_only_over_https(): void
    {
        $this->get('https://localhost/')
            ->assertOk()
            ->assertHeader('Strict-Transport-Security', 'max-age=31536000');
    }

    public function test_register_rejects_short_password(): void
    {
        $this->post(route('register'), [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'password' => 'pendek',
            'role' => 'seeker',
            'privacy_consent' => '1',
        ])->assertSessionHasErrors('password');

        $this->assertDatabaseMissing('users', ['email' => 'budi@example.com']);
    }

    public function test_register_requires_privacy_consent(): void
    {
        $this->post(route('register'), [
            'name' => 'Siti',
            'email' => 'siti@example.com',
            'password' => 'rahasia123',
            'role' => 'seeker',
        ])->assertSessionHasErrors([
            'privacy_consent' => 'Anda harus menyetujui Kebijakan Privasi untuk mendaftar.',
        ]);

        $this->assertDatabaseMissing('users', ['email' => 'siti@example.com']);

        $this->post(route('register'), [
            'name' => 'Siti',
            'email' => 'siti@example.com',
            'password' => 'rahasia123',
            'role' => 'seeker',
            'privacy_consent' => '1',
        ])->assertRedirect(route('employee.dashboard'));

        $this->assertDatabaseHas('users', ['email' => 'siti@example.com']);
    }

    public function test_about_page_links_to_privacy_policy(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee(route('privacy'), false)
            ->assertSee('Kebijakan Privasi');
    }
}
