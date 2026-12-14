<?php

namespace Tests\Feature;

use App\Models\AdminAuditLog;
use App\Models\JobPost;
use App\Models\JobReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuditLogTest extends TestCase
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

    private function makeJob(?User $employer = null, string $title = 'Software Engineer Audit'): JobPost
    {
        $employer ??= $this->employer();

        return JobPost::create([
            'user_id' => $employer->id,
            'title' => $title,
            'company' => $employer->name,
            'category' => 'profesional tech',
            'location' => 'Jakarta',
            'salary' => 'Rp 12.000.000',
        ]);
    }

    public function test_only_admin_can_access_audit_log_page(): void
    {
        $this->get(route('admin.audit-logs.index'))->assertRedirect(route('login'));
        $this->actingAs($this->seeker())->get(route('admin.audit-logs.index'))->assertForbidden();
        $this->actingAs($this->employer())->get(route('admin.audit-logs.index'))->assertForbidden();
        $this->actingAs($this->admin())->get(route('admin.audit-logs.index'))->assertOk();
    }

    public function test_company_verify_and_revoke_are_logged_and_revoke_requires_reason(): void
    {
        $admin = $this->admin();
        $employer = $this->employer();

        $this->actingAs($admin)
            ->post(route('admin.companies.verify', $employer), ['note' => 'Domain resmi terkonfirmasi'])
            ->assertRedirect();

        $employer->refresh();
        $this->assertNotNull($employer->company_verified_at);
        $this->assertSame($admin->id, $employer->company_verified_by);
        $this->assertSame('Domain resmi terkonfirmasi', $employer->company_verification_note);

        $this->assertDatabaseHas('admin_audit_logs', [
            'admin_id' => $admin->id,
            'action' => 'company.verified',
            'target_type' => 'User',
            'target_id' => $employer->id,
            'reason' => 'Domain resmi terkonfirmasi',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.companies.revoke', $employer), ['reason' => ''])
            ->assertSessionHasErrors('reason');
        $this->assertTrue($employer->fresh()->hasVerifiedCompany());

        $this->actingAs($admin)
            ->delete(route('admin.companies.revoke', $employer), ['reason' => 'Laporan penyalahgunaan nama'])
            ->assertRedirect();

        $employer->refresh();
        $this->assertNull($employer->company_verified_at);
        $this->assertNull($employer->company_verified_by);
        $this->assertSame('Laporan penyalahgunaan nama', $employer->company_verification_note);

        $this->assertDatabaseHas('admin_audit_logs', [
            'admin_id' => $admin->id,
            'action' => 'company.revoked',
            'target_type' => 'User',
            'target_id' => $employer->id,
            'reason' => 'Laporan penyalahgunaan nama',
        ]);
    }

    public function test_user_disable_and_enable_are_logged_and_status_filter_works(): void
    {
        $admin = $this->admin();
        $activeUser = User::factory()->create(['role' => 'seeker', 'name' => 'Akun Aktif Terdaftar']);
        $targetUser = User::factory()->create(['role' => 'seeker', 'name' => 'Akun Kena Suspend']);

        $this->actingAs($admin)
            ->post(route('admin.users.disable', $targetUser), ['reason' => ''])
            ->assertSessionHasErrors('reason');
        $this->assertFalse($targetUser->fresh()->isDisabled());

        $this->actingAs($admin)
            ->post(route('admin.users.disable', $targetUser), ['reason' => 'Spam lamaran massal'])
            ->assertRedirect();

        $targetUser->refresh();
        $this->assertTrue($targetUser->isDisabled());
        $this->assertSame('Spam lamaran massal', $targetUser->disabled_reason);

        $this->assertDatabaseHas('admin_audit_logs', [
            'admin_id' => $admin->id,
            'action' => 'user.disabled',
            'target_type' => 'User',
            'target_id' => $targetUser->id,
            'reason' => 'Spam lamaran massal',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['status' => 'nonaktif']))
            ->assertOk()
            ->assertSee('Akun Kena Suspend')
            ->assertDontSee('Akun Aktif Terdaftar');

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['status' => 'aktif']))
            ->assertOk()
            ->assertSee('Akun Aktif Terdaftar')
            ->assertDontSee('Akun Kena Suspend');

        $this->actingAs($admin)
            ->post(route('admin.users.enable', $targetUser), ['reason' => 'Banding disetujui'])
            ->assertRedirect();

        $targetUser->refresh();
        $this->assertFalse($targetUser->isDisabled());
        $this->assertNull($targetUser->disabled_reason);

        $this->assertDatabaseHas('admin_audit_logs', [
            'admin_id' => $admin->id,
            'action' => 'user.enabled',
            'target_type' => 'User',
            'target_id' => $targetUser->id,
            'reason' => 'Banding disetujui',
        ]);
    }

    public function test_job_hide_unhide_and_destroy_are_logged_and_destroy_requires_reason(): void
    {
        $admin = $this->admin();
        $employer = $this->employer();
        $job = $this->makeJob($employer, 'Lowongan Uji Moderasi');

        $this->actingAs($admin)
            ->post(route('admin.jobs.hide', $job), ['reason' => 'Informasi gaji tidak sesuai'])
            ->assertRedirect();

        $this->assertDatabaseHas('admin_audit_logs', [
            'admin_id' => $admin->id,
            'action' => 'job.hidden',
            'target_type' => 'JobPost',
            'target_id' => $job->id,
            'reason' => 'Informasi gaji tidak sesuai',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.jobs.unhide', $job))
            ->assertRedirect();

        $this->assertDatabaseHas('admin_audit_logs', [
            'admin_id' => $admin->id,
            'action' => 'job.unhidden',
            'target_type' => 'JobPost',
            'target_id' => $job->id,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.jobs.destroy', $job), ['reason' => ''])
            ->assertSessionHasErrors('reason');
        $this->assertDatabaseHas('job_posts', ['id' => $job->id]);

        $jobId = $job->id;
        $this->actingAs($admin)
            ->delete(route('admin.jobs.destroy', $job), ['reason' => 'Lowongan fiktif terkonfirmasi'])
            ->assertRedirect();

        $this->assertDatabaseMissing('job_posts', ['id' => $jobId]);

        $deleteLog = AdminAuditLog::query()
            ->where('action', 'job.deleted')
            ->where('target_id', $jobId)
            ->first();

        $this->assertNotNull($deleteLog);
        $this->assertSame($admin->id, $deleteLog->admin_id);
        $this->assertSame('JobPost', $deleteLog->target_type);
        $this->assertSame('Lowongan fiktif terkonfirmasi', $deleteLog->reason);
        $this->assertSame([
            'title' => 'Lowongan Uji Moderasi',
            'company' => $employer->name,
            'user_id' => $employer->id,
        ], $deleteLog->metadata);
    }

    public function test_report_act_and_dismiss_are_logged_with_metadata(): void
    {
        $admin = $this->admin();
        $jobForAct = $this->makeJob(title: 'Lowongan Ditindak');
        $reportAct = JobReport::create([
            'job_post_id' => $jobForAct->id,
            'user_id' => $this->seeker()->id,
            'reason' => 'penipuan',
            'status' => JobReport::STATUS_NEW,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.reports.act', $reportAct), ['admin_note' => 'Terbukti pungutan liar'])
            ->assertRedirect();

        $actLog = AdminAuditLog::query()
            ->where('action', 'report.acted')
            ->where('target_id', $reportAct->id)
            ->first();

        $this->assertNotNull($actLog);
        $this->assertSame($admin->id, $actLog->admin_id);
        $this->assertSame('JobReport', $actLog->target_type);
        $this->assertSame('Terbukti pungutan liar', $actLog->reason);
        $this->assertSame($jobForAct->id, $actLog->metadata['job_post_id'] ?? null);

        $jobForDismiss = $this->makeJob(title: 'Lowongan Ditolak Laporannya');
        $reportDismiss = JobReport::create([
            'job_post_id' => $jobForDismiss->id,
            'user_id' => $this->seeker()->id,
            'reason' => 'palsu',
            'status' => JobReport::STATUS_NEW,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.reports.dismiss', $reportDismiss), ['admin_note' => 'Perusahaan terkonfirmasi asli'])
            ->assertRedirect();

        $dismissLog = AdminAuditLog::query()
            ->where('action', 'report.dismissed')
            ->where('target_id', $reportDismiss->id)
            ->first();

        $this->assertNotNull($dismissLog);
        $this->assertSame($admin->id, $dismissLog->admin_id);
        $this->assertSame('JobReport', $dismissLog->target_type);
        $this->assertSame('Perusahaan terkonfirmasi asli', $dismissLog->reason);
        $this->assertSame($jobForDismiss->id, $dismissLog->metadata['job_post_id'] ?? null);
    }

    public function test_audit_log_page_supports_action_filter_and_search(): void
    {
        $admin = $this->admin();
        $employer = $this->employer();
        $job = $this->makeJob($employer, 'Lowongan Filter Audit');

        $this->actingAs($admin)->post(route('admin.jobs.hide', $job), ['reason' => 'Alasan unik XYZ-789']);
        $this->actingAs($admin)->post(route('admin.companies.verify', $employer), ['note' => 'Catatan verifikasi ABC']);

        $this->actingAs($admin)
            ->get(route('admin.audit-logs.index', ['action' => 'job.hidden']))
            ->assertOk()
            ->assertSee('Alasan unik XYZ-789')
            ->assertDontSee('Catatan verifikasi ABC');

        $this->actingAs($admin)
            ->get(route('admin.audit-logs.index', ['q' => 'XYZ-789']))
            ->assertOk()
            ->assertSee('Alasan unik XYZ-789')
            ->assertDontSee('Catatan verifikasi ABC');
    }
}
