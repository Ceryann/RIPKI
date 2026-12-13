<?php

namespace Tests\Feature;

use App\Models\JobPost;
use App\Models\JobReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TrustAndSafetyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function seeker(): User
    {
        return User::factory()->create(['role' => 'seeker']);
    }

    private function employer(): User
    {
        return User::factory()->create(['role' => 'employer']);
    }

    private function makeJob(?User $employer = null, string $title = 'Judul Unik Lowongan'): JobPost
    {
        $employer ??= $this->employer();

        return JobPost::create([
            'user_id' => $employer->id,
            'title' => $title,
            'company' => $employer->name,
            'category' => 'profesional tech',
            'location' => 'Surabaya',
            'salary' => 'Negosiasi',
        ]);
    }

    public function test_only_admin_can_open_admin_panel(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->actingAs($this->seeker())->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($this->employer())->get(route('admin.jobs.index'))->assertForbidden();
        $this->actingAs($this->seeker())
            ->post(route('admin.jobs.hide', $this->makeJob()), ['reason' => 'x'])
            ->assertForbidden();
    }

    public function test_admin_pages_render(): void
    {
        $admin = $this->admin();
        $job = $this->makeJob();
        JobReport::create([
            'job_post_id' => $job->id,
            'user_id' => $this->seeker()->id,
            'reason' => 'penipuan',
            'status' => JobReport::STATUS_NEW,
        ]);

        foreach (['admin.dashboard', 'admin.jobs.index', 'admin.users.index', 'admin.companies.index', 'admin.reports.index'] as $name) {
            $this->actingAs($admin)->get(route($name))->assertOk();
        }
    }

    public function test_admin_logs_in_to_admin_dashboard_and_is_kept_out_of_job_board(): void
    {
        $admin = $this->admin();

        $this->post(route('login.attempt'), ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin)->get(route('loker'))->assertRedirect(route('admin.dashboard'));
    }

    public function test_hidden_job_disappears_for_seekers_and_returns_when_unhidden(): void
    {
        $admin = $this->admin();
        $seeker = $this->seeker();
        $job = $this->makeJob();

        $this->actingAs($seeker)->get(route('loker'))->assertSee('Judul Unik Lowongan');

        $this->actingAs($admin)
            ->post(route('admin.jobs.hide', $job), ['reason' => 'Dugaan penipuan'])
            ->assertRedirect();
        $this->assertTrue($job->fresh()->isHidden());

        $this->actingAs($seeker)->get(route('loker'))->assertDontSee('Judul Unik Lowongan');
        $this->actingAs($seeker)->get(route('loker.show', $job))->assertNotFound();
        $this->actingAs($seeker)->post(route('loker.apply', $job), [])->assertNotFound();
        $this->actingAs($seeker)->get(route('loker.report.create', $job))->assertNotFound();

        $this->actingAs($admin)->post(route('admin.jobs.unhide', $job))->assertRedirect();
        $this->actingAs($seeker)->get(route('loker.show', $job))->assertOk();
    }

    public function test_hiding_requires_a_reason(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.jobs.hide', $this->makeJob()), ['reason' => ''])
            ->assertSessionHasErrors('reason');
    }

    public function test_seeker_can_report_a_job_only_once(): void
    {
        $seeker = $this->seeker();
        $job = $this->makeJob();

        $this->actingAs($seeker)
            ->post(route('loker.report.store', $job), ['reason' => 'penipuan'])
            ->assertRedirect(route('loker.report.create', $job))
            ->assertSessionHas('report_success');

        $this->actingAs($seeker)
            ->post(route('loker.report.store', $job), ['reason' => 'palsu'])
            ->assertSessionHasErrors('reason');

        $this->assertSame(1, JobReport::count());
    }

    public function test_report_with_other_reason_requires_detail(): void
    {
        $this->actingAs($this->seeker())
            ->post(route('loker.report.store', $this->makeJob()), ['reason' => 'lainnya'])
            ->assertSessionHasErrors('detail');
    }

    public function test_admin_acting_on_report_hides_job_and_closes_all_its_reports(): void
    {
        $admin = $this->admin();
        $job = $this->makeJob();
        $first = JobReport::create(['job_post_id' => $job->id, 'user_id' => $this->seeker()->id, 'reason' => 'penipuan']);
        $second = JobReport::create(['job_post_id' => $job->id, 'user_id' => $this->seeker()->id, 'reason' => 'palsu']);

        $this->actingAs($admin)
            ->post(route('admin.reports.act', $first), ['admin_note' => 'Terbukti meminta biaya.'])
            ->assertRedirect();

        $this->assertTrue($job->fresh()->isHidden());
        $this->assertSame(JobReport::STATUS_ACTED, $first->fresh()->status);
        $this->assertSame(JobReport::STATUS_ACTED, $second->fresh()->status);
        $this->assertSame($admin->id, $first->fresh()->handled_by);
    }

    public function test_admin_dismissing_report_keeps_job_visible(): void
    {
        $job = $this->makeJob();
        $report = JobReport::create(['job_post_id' => $job->id, 'user_id' => $this->seeker()->id, 'reason' => 'palsu']);

        $this->actingAs($this->admin())->post(route('admin.reports.dismiss', $report))->assertRedirect();

        $this->assertFalse($job->fresh()->isHidden());
        $this->assertSame(JobReport::STATUS_DISMISSED, $report->fresh()->status);
    }

    public function test_company_verification_can_be_granted_and_revoked_for_employers_only(): void
    {
        $admin = $this->admin();
        $employer = $this->employer();

        $this->actingAs($admin)->post(route('admin.companies.verify', $employer))->assertRedirect();
        $this->assertTrue($employer->fresh()->hasVerifiedCompany());

        $this->actingAs($admin)->delete(route('admin.companies.revoke', $employer))->assertRedirect();
        $this->assertFalse($employer->fresh()->hasVerifiedCompany());

        $this->actingAs($admin)->post(route('admin.companies.verify', $this->seeker()))->assertNotFound();
    }

    public function test_verified_badge_component_renders_only_for_verified_company(): void
    {
        $employer = $this->employer();

        $this->assertStringNotContainsString('Terverifikasi', (string) $this->blade('<x-verified-badge :user="$user" />', ['user' => $employer]));

        $employer->forceFill(['company_verified_at' => now()])->save();

        $this->assertStringContainsString('Terverifikasi', (string) $this->blade('<x-verified-badge :user="$user" />', ['user' => $employer]));
    }

    public function test_disabled_account_cannot_log_in(): void
    {
        $user = User::factory()->create(['role' => 'seeker', 'disabled_at' => now()]);

        $this->post(route('login.attempt'), ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_account_disabled_mid_session_is_logged_out_on_next_request(): void
    {
        $user = User::factory()->create(['role' => 'seeker', 'disabled_at' => now()]);

        $this->actingAs($user)
            ->get(route('employee.dashboard'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_admin_disabling_employer_hides_jobs_and_enabling_restores_them(): void
    {
        $admin = $this->admin();
        $employer = $this->employer();
        $job = $this->makeJob($employer);
        $alreadyHidden = $this->makeJob($employer, 'Sudah disembunyikan');
        $alreadyHidden->forceFill(['hidden_at' => now(), 'hidden_reason' => 'Alasan lain'])->save();

        $this->actingAs($admin)->post(route('admin.users.disable', $employer))->assertRedirect();

        $this->assertTrue($employer->fresh()->isDisabled());
        $this->assertTrue($job->fresh()->isHidden());

        $this->actingAs($admin)->post(route('admin.users.enable', $employer))->assertRedirect();

        $this->assertFalse($employer->fresh()->isDisabled());
        $this->assertFalse($job->fresh()->isHidden());
        $this->assertTrue($alreadyHidden->fresh()->isHidden(), 'Lowongan yang disembunyikan karena alasan lain tidak ikut dipulihkan.');
    }

    public function test_admin_cannot_disable_admin_accounts(): void
    {
        $admin = $this->admin();
        $otherAdmin = $this->admin();

        $this->actingAs($admin)->post(route('admin.users.disable', $admin))->assertSessionHasErrors('user');
        $this->actingAs($admin)->post(route('admin.users.disable', $otherAdmin))->assertSessionHasErrors('user');

        $this->assertFalse($otherAdmin->fresh()->isDisabled());
    }

    public function test_successful_login_is_recorded_and_listed_on_security_page(): void
    {
        $user = $this->seeker();

        $this->post(route('login.attempt'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('employee.dashboard'));

        $this->assertDatabaseHas('login_activities', ['user_id' => $user->id, 'method' => 'sandi']);

        $this->actingAs($user)
            ->get(route('security.activity'))
            ->assertOk()
            ->assertSee('Email & kata sandi');
    }

    public function test_failed_login_is_not_recorded(): void
    {
        $user = $this->seeker();

        $this->post(route('login.attempt'), ['email' => $user->email, 'password' => 'salah-sekali']);

        $this->assertDatabaseCount('login_activities', 0);
    }

    public function test_logging_out_other_devices_requires_password_and_keeps_current_session(): void
    {
        config(['session.driver' => 'database']);
        $user = $this->seeker();

        foreach (['perangkat-lain-1', 'perangkat-lain-2'] as $id) {
            DB::table('sessions')->insert([
                'id' => $id,
                'user_id' => $user->id,
                'ip_address' => '10.0.0.1',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0) Chrome/120.0 Safari/537.36',
                'payload' => '',
                'last_activity' => now()->timestamp,
            ]);
        }

        $this->actingAs($user)
            ->post(route('security.logout-others'), ['current_password' => 'salah'])
            ->assertSessionHasErrorsIn('logoutOthers', 'current_password');
        $this->assertSame(2, DB::table('sessions')->whereIn('id', ['perangkat-lain-1', 'perangkat-lain-2'])->count());

        $this->actingAs($user)
            ->post(route('security.logout-others'), ['current_password' => 'password'])
            ->assertSessionHas('status');
        $this->assertSame(0, DB::table('sessions')->whereIn('id', ['perangkat-lain-1', 'perangkat-lain-2'])->count());
    }

    public function test_single_session_can_be_revoked_by_reference_but_not_for_another_user(): void
    {
        config(['session.driver' => 'database']);
        $user = $this->seeker();
        $stranger = $this->seeker();

        foreach ([['sesi-saya', $user], ['sesi-orang-lain', $stranger]] as [$id, $owner]) {
            DB::table('sessions')->insert([
                'id' => $id, 'user_id' => $owner->id, 'ip_address' => '10.0.0.2',
                'user_agent' => 'Mozilla/5.0 (iPhone) Safari/604.1', 'payload' => '', 'last_activity' => now()->timestamp,
            ]);
        }

        $this->actingAs($user)
            ->delete(route('security.sessions.revoke', hash('sha256', 'sesi-orang-lain')))
            ->assertSessionHasErrors('sessions');
        $this->assertDatabaseHas('sessions', ['id' => 'sesi-orang-lain']);

        $this->actingAs($user)
            ->delete(route('security.sessions.revoke', hash('sha256', 'sesi-saya')))
            ->assertSessionHas('status');
        $this->assertDatabaseMissing('sessions', ['id' => 'sesi-saya']);
    }

    public function test_admin_create_command_makes_admin_account_and_rejects_weak_password(): void
    {
        $this->artisan('admin:create', ['email' => 'Boss@Example.test'])
            ->expectsQuestion('Kata sandi admin (minimal 12 karakter)', 'pendek')
            ->assertFailed();

        $this->artisan('admin:create', ['email' => 'Boss@Example.test'])
            ->expectsQuestion('Kata sandi admin (minimal 12 karakter)', 'KataSandiKuat-2026')
            ->assertSuccessful();

        $this->assertDatabaseHas('users', ['email' => 'boss@example.test', 'role' => 'admin']);
    }
}
