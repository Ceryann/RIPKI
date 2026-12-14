<?php

namespace Tests\Feature;

use App\Models\JobPost;
use App\Models\JobReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Storage;
use Laravel\Socialite\Facades\Socialite;
use Mockery;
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

    public function test_admin_logs_in_to_admin_dashboard_and_can_review_cross_portal_pages(): void
    {
        $admin = $this->admin();
        $seeker = $this->seeker();
        $employer = $this->employer();
        $job = $this->makeJob($employer, 'Backend Reviewer Job');

        $this->post(route('login.attempt'), ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin)
            ->get(route('loker'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('loker.show', $job))
            ->assertOk();

        foreach ([
            'employee.dashboard',
            'employee.profile.show',
            'employee.cv.builder',
            'hr.dashboard',
            'hr.pasang',
            'hr.pelamar',
            'hr.lamaran.index',
            'member.index',
        ] as $routeName) {
            $this->actingAs($admin)->get(route($routeName))->assertOk();
        }

        $this->actingAs($seeker)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($seeker)->get(route('hr.dashboard'))->assertForbidden();
        $this->actingAs($seeker)->get(route('hr.pasang'))->assertForbidden();

        $this->actingAs($employer)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($employer)->get(route('employee.dashboard'))->assertForbidden();
        $this->actingAs($employer)->get(route('employee.cv.builder'))->assertForbidden();
        $this->actingAs($employer)->get(route('loker'))->assertRedirect(route('hr.dashboard'));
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

        $this->actingAs($admin)->delete(route('admin.companies.revoke', $employer), ['reason' => 'Dokumen perlu pembaruan'])->assertRedirect();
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

        $this->actingAs($admin)->post(route('admin.users.disable', $employer), ['reason' => 'Pelanggaran kebijakan'])->assertRedirect();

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

    public function test_auto_hidden_job_appears_in_hidden_filter_and_returns_when_admin_dismisses_report(): void
    {
        $admin = $this->admin();
        $job = $this->makeJob(title: 'Lowongan Terlapor Banyak');
        $reports = collect(range(1, 3))->map(fn () => JobReport::create([
            'job_post_id' => $job->id,
            'user_id' => $this->seeker()->id,
            'reason' => 'pungutan',
            'status' => JobReport::STATUS_NEW,
        ]));

        $this->assertTrue($job->fresh()->isHidden());

        $this->actingAs($admin)
            ->get(route('admin.jobs.index', ['hidden' => '1']))
            ->assertOk()
            ->assertSee('Lowongan Terlapor Banyak');

        $dismissed = $reports->first();
        $this->actingAs($admin)
            ->post(route('admin.reports.dismiss', $dismissed), ['admin_note' => 'Laporan tidak terbukti.'])
            ->assertRedirect();

        $dismissed->refresh();
        $this->assertSame(JobReport::STATUS_DISMISSED, $dismissed->status);
        $this->assertNotNull($dismissed->dismissed_at);
        $this->assertFalse($job->fresh()->isHidden());

        $this->actingAs($this->seeker())
            ->get(route('loker.show', $job))
            ->assertOk();
    }

    public function test_auto_hidden_job_returns_when_admin_unhides_it(): void
    {
        $admin = $this->admin();
        $job = $this->makeJob(title: 'Lowongan Auto Hide');

        foreach (range(1, 3) as $index) {
            JobReport::create([
                'job_post_id' => $job->id,
                'user_id' => $this->seeker()->id,
                'reason' => 'penipuan',
                'status' => JobReport::STATUS_NEW,
            ]);
        }

        $this->assertTrue($job->fresh()->isHidden());

        $this->actingAs($admin)
            ->post(route('admin.jobs.unhide', $job))
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertFalse($job->fresh()->isHidden());
        $this->assertSame(0, $job->openReports()->count());
        $this->assertSame(
            3,
            $job->reports()
                ->where('status', JobReport::STATUS_DISMISSED)
                ->where('handled_by', $admin->id)
                ->whereNotNull('dismissed_at')
                ->whereNotNull('handled_at')
                ->count(),
        );

        $this->actingAs($this->seeker())
            ->get(route('loker.show', $job))
            ->assertOk();
    }

    public function test_admin_cannot_unhide_job_belonging_to_disabled_employer(): void
    {
        $admin = $this->admin();
        $employer = $this->employer();
        $job = $this->makeJob($employer);

        $this->actingAs($admin)
            ->post(route('admin.users.disable', $employer), ['reason' => 'Akun ditangguhkan sementara'])
            ->assertRedirect();

        $this->assertTrue($job->fresh()->isHidden());

        $this->actingAs($admin)
            ->post(route('admin.jobs.unhide', $job))
            ->assertSessionHasErrors('job');

        $this->assertTrue($job->fresh()->isHidden());
    }

    public function test_admin_cannot_login_or_link_account_via_google_oauth(): void
    {
        $admin = $this->admin();
        $this->fakeGoogleOAuthUser('google-admin-123', $admin->name, $admin->email);

        $this->get(route('google.callback'))
            ->assertRedirect(route('login', ['role' => 'seeker']))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertNull($admin->fresh()->google_id);
    }

    public function test_non_admin_with_two_factor_requires_challenge_on_google_oauth(): void
    {
        $seeker = User::factory()->create([
            'role' => 'seeker',
            'two_factor_secret' => 'JBSWY3DPEHPK3PXP',
            'two_factor_confirmed_at' => now(),
        ]);

        $this->fakeGoogleOAuthUser('google-seeker-456', $seeker->name, $seeker->email);

        $this->get(route('google.callback'))
            ->assertRedirect(route('two-factor.challenge'));

        $this->assertGuest();
    }

    /**
     * Siapkan mock balasan Google OAuth untuk pengujian callback.
     */
    private function fakeGoogleOAuthUser(string $id, string $name, string $email): void
    {
        $googleUser = new class($id, $name, $email)
        {
            /** @var array<string, bool> */
            public array $user = ['email_verified' => true];

            public function __construct(
                private readonly string $id,
                private readonly string $name,
                private readonly string $email,
            ) {}

            public function getId(): string
            {
                return $this->id;
            }

            public function getName(): string
            {
                return $this->name;
            }

            public function getEmail(): string
            {
                return $this->email;
            }
        };

        $provider = Mockery::mock();
        $provider->shouldReceive('user')->once()->andReturn($googleUser);

        if (is_subclass_of(Socialite::class, Facade::class)) {
            Socialite::shouldReceive('driver')->with('google')->once()->andReturn($provider);

            return;
        }

        Mockery::mock('alias:'.Socialite::class)
            ->shouldReceive('driver')
            ->with('google')
            ->once()
            ->andReturn($provider);
    }

    public function test_admin_login_on_employer_tab_shows_admin_specific_error(): void
    {
        $admin = $this->admin();

        $response = $this->post(route('login.attempt'), [
            'email' => $admin->email,
            'password' => 'password',
            'role' => 'employer',
        ]);

        $response->assertSessionHasErrors('role');
        $message = (string) session('errors')->first('role');
        $this->assertStringContainsString('Admin', $message);
        $this->assertStringNotContainsString('terdaftar sebagai Pencari Kerja', $message);
        $this->assertGuest();
    }

    public function test_user_registration_works_while_role_is_not_mass_assignable(): void
    {
        $massAssigned = new User([
            'name' => 'Percobaan Mass Assignment',
            'email' => 'mass@example.test',
            'password' => 'PasswordKuat123!',
            'role' => 'admin',
        ]);
        $this->assertNull($massAssigned->role);

        $this->post(route('register'), [
            'name' => 'Pelamar Baru',
            'email' => 'pelamar.baru@example.test',
            'password' => 'PasswordKuat123!',
            'role' => 'seeker',
            'privacy_consent' => '1',
        ])->assertRedirect(route('employee.dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'pelamar.baru@example.test',
            'role' => 'seeker',
        ]);

        $this->post(route('logout'));

        $this->post(route('register'), [
            'name' => 'PT Rekrutmen Baru',
            'email' => 'hr.baru@example.test',
            'password' => 'PasswordKuat123!',
            'role' => 'employer',
            'privacy_consent' => '1',
        ])->assertRedirect(route('hr.dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'hr.baru@example.test',
            'role' => 'employer',
        ]);
    }

    public function test_admin_navigation_and_dashboard_cards_link_to_admin_routes(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.users.index', ['role' => 'seeker']), false)
            ->assertSee(route('admin.companies.index', ['filter' => 'verified']), false)
            ->assertSee(route('admin.jobs.index', ['hidden' => '1']), false)
            ->assertSee(route('admin.reports.index'), false)
            ->assertSee(route('two-factor.show'), false)
            ->assertSee(route('loker'), false)
            ->assertSee(route('employee.dashboard'), false)
            ->assertSee(route('hr.dashboard'), false);

        $this->actingAs($admin)
            ->get(route('security.activity'))
            ->assertOk()
            ->assertDontSee('Mode Tinjauan Admin')
            ->assertSee(route('admin.dashboard'), false)
            ->assertSee(route('loker'), false)
            ->assertSee(route('employee.dashboard'), false)
            ->assertSee(route('hr.dashboard'), false);

        $this->actingAs($admin)
            ->get(route('two-factor.show'))
            ->assertOk()
            ->assertSee(route('admin.dashboard'), false)
            ->assertDontSee(route('employee.cv.builder'), false)
            ->assertDontSee(route('member.index'), false);
    }

    public function test_admin_verified_hrd_badge_and_filter_appear_for_seekers_and_hrd(): void
    {
        $admin = $this->admin();
        $verifiedHr = $this->employer(['name' => 'PT Terpercaya Nusantara']);
        $unverifiedHr = $this->employer(['name' => 'PT Belum Verifikasi']);
        $seeker = $this->seeker();

        $verifiedJob = $this->makeJob($verifiedHr, 'Senior Backend Engineer');
        $unverifiedJob = $this->makeJob($unverifiedHr, 'Staff Administrasi');

        // Sebelum diverifikasi admin, HR belum punya lencana dan filter verified=1 kosong
        $this->actingAs($verifiedHr)
            ->get(route('hr.dashboard'))
            ->assertOk()
            ->assertDontSee('ripki-verified-icon');

        $this->actingAs($seeker)
            ->get(route('loker', ['verified' => 1]))
            ->assertOk()
            ->assertViewHas('jobs', fn ($jobs) => $jobs->isEmpty());

        // Admin memverifikasi HRD
        $this->actingAs($admin)
            ->post(route('admin.companies.verify', $verifiedHr), ['note' => 'Domain resmi valid'])
            ->assertRedirect();

        // HRD melihat ikon centang terverifikasi di sebelah nama perusahaan pada dashboard HR
        $this->actingAs($verifiedHr->fresh())
            ->get(route('hr.dashboard'))
            ->assertOk()
            ->assertSee('ripki-verified-icon--hero');

        // Pencari kerja melihat ikon centang terverifikasi di bursa lowongan, detail, dan filter verified=1
        $this->actingAs($seeker)
            ->get(route('loker', ['verified' => 1]))
            ->assertOk()
            ->assertViewHas('jobs', fn ($jobs) => $jobs->pluck('id')->all() === [$verifiedJob->id])
            ->assertSee('aria-label="Perusahaan Terverifikasi"', false);

        $this->actingAs($seeker)
            ->get(route('loker.show', $verifiedJob))
            ->assertOk()
            ->assertSee('class="ripki-verified-icon ripki-verified-icon--hero"', false);

        $this->actingAs($seeker)
            ->get(route('loker.show', $unverifiedJob))
            ->assertOk()
            ->assertDontSee('class="ripki-verified-icon ripki-verified-icon--hero"', false);

        // Admin mencabut verifikasi -> ikon centang hilang di detail lowongan
        $this->actingAs($admin)
            ->delete(route('admin.companies.revoke', $verifiedHr), ['reason' => 'Perlu verifikasi ulang'])
            ->assertRedirect();

        $this->actingAs($seeker)
            ->get(route('loker.show', $verifiedJob))
            ->assertOk()
            ->assertDontSee('class="ripki-verified-icon ripki-verified-icon--hero"', false);
    }

    public function test_hrd_can_submit_verification_request_and_admin_can_review_reject_or_approve(): void
    {
        Storage::fake(User::VERIFICATION_DISK);

        $admin = $this->admin();
        $hr = $this->employer(['name' => 'PT Maju Bersama']);

        $doc = UploadedFile::fake()->create('nib-perusahaan.pdf', 120, 'application/pdf');

        // HRD mengajukan verifikasi perusahaan
        $this->actingAs($hr)
            ->post(route('hr.verification.submit'), [
                'company_website' => 'https://majubersama.co.id',
                'company_phone' => '021-5559988',
                'company_legal_number' => 'NIB-9988776655',
                'company_verification_submitted_note' => 'Email resmi HRD sesuai domain',
                'company_verification_document' => $doc,
            ])
            ->assertRedirect(route('hr.dashboard'))
            ->assertSessionHas('status');

        $hr->refresh();
        $this->assertTrue($hr->hasPendingCompanyVerification());
        $this->assertSame('https://majubersama.co.id', $hr->company_website);
        $this->assertNotNull($hr->company_verification_document_path);
        Storage::disk(User::VERIFICATION_DISK)->assertExists($hr->company_verification_document_path);

        // Admin melihat pengajuan di filter pending dan bisa mengakses dokumen pendukung
        $this->actingAs($admin)
            ->get(route('admin.companies.index', ['filter' => 'pending']))
            ->assertOk()
            ->assertSee($hr->name)
            ->assertSee('https://majubersama.co.id')
            ->assertSee('NIB-9988776655');

        $this->actingAs($admin)
            ->get(route('admin.companies.document', $hr))
            ->assertOk();

        // Admin menolak dengan alasan -> status menjadi rejected & tampil di dashboard HR
        $this->actingAs($admin)
            ->post(route('admin.companies.reject', $hr), ['reason' => 'Dokumen NIB buram, mohon unggah ulang'])
            ->assertRedirect();

        $hr->refresh();
        $this->assertTrue($hr->hasRejectedCompanyVerification());
        $this->assertSame('Dokumen NIB buram, mohon unggah ulang', $hr->company_verification_note);

        $this->actingAs($hr)
            ->get(route('hr.dashboard'))
            ->assertOk()
            ->assertSee('Dokumen NIB buram, mohon unggah ulang');

        // Admin menyetujui -> status approved dan hasVerifiedCompany() = true
        $this->actingAs($admin)
            ->post(route('admin.companies.verify', $hr), ['note' => 'Terverifikasi'])
            ->assertRedirect();

        $hr->refresh();
        $this->assertTrue($hr->hasVerifiedCompany());
        $this->assertSame('approved', $hr->company_verification_status);
    }
}
