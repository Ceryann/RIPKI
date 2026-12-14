<?php

namespace Tests\Feature;

use App\Models\AdminAuditLog;
use App\Models\Application;
use App\Models\JobPost;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdminAcdTest extends TestCase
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

    private function seeker(array $attributes = []): User
    {
        return User::factory()->create(array_merge(['role' => 'seeker'], $attributes));
    }

    private function employer(array $attributes = []): User
    {
        return User::factory()->create(array_merge(['role' => 'employer'], $attributes));
    }

    public function test_only_admin_can_access_acd_routes(): void
    {
        $admin = $this->admin();
        $seeker = $this->seeker();
        $employer = $this->employer();
        $payment = Payment::create([
            'user_id' => $seeker->id,
            'order_id' => 'MBR-AUTH-TEST-001',
            'amount' => 5000,
            'status' => Payment::PENDING,
            'expires_at' => now()->addHour(),
        ]);

        $acdGetRoutes = ['admin.payments.index', 'admin.payments.export', 'admin.memberships.index'];

        foreach ($acdGetRoutes as $routeName) {
            $this->get(route($routeName))->assertRedirect(route('login'));
        }

        foreach ($acdGetRoutes as $routeName) {
            $this->actingAs($seeker)->get(route($routeName))->assertForbidden();
            $this->actingAs($employer)->get(route($routeName))->assertForbidden();
            $this->actingAs($admin)->get(route($routeName))->assertOk();
        }

        $this->actingAs($seeker)->post(route('admin.payments.sync', $payment))->assertForbidden();
        $this->actingAs($employer)->post(route('admin.memberships.grant', $seeker), ['reason' => 'x'])->assertForbidden();
        $this->actingAs($employer)->delete(route('admin.memberships.revoke', $seeker), ['reason' => 'x'])->assertForbidden();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Bagian ACD')
            ->assertSee(route('admin.payments.index', ['status' => Payment::PAID]), false)
            ->assertSee(route('admin.payments.index', ['status' => Payment::PENDING]), false)
            ->assertSee(route('admin.memberships.index', ['membership' => 'member']), false);
    }

    public function test_admin_can_filter_payments_and_export_sanitized_csv(): void
    {
        $this->travelTo(Carbon::create(2026, 12, 14, 10, 0, 0));

        $admin = $this->admin();
        $formulaUser = $this->seeker(['name' => '=CMD|\' /C calc\'!A0', 'email' => 'formula@example.test']);
        $vaUser = $this->seeker(['name' => 'Budi Santoso', 'email' => 'budi@example.test']);

        $paidQris = Payment::create([
            'user_id' => $formulaUser->id,
            'order_id' => 'MBR-QRIS-PAID-001',
            'amount' => 5000,
            'method' => 'qris',
            'status' => Payment::PAID,
            'paid_at' => now(),
            'expires_at' => now()->addHour(),
        ]);

        $pendingVa = Payment::create([
            'user_id' => $vaUser->id,
            'order_id' => 'MBR-VA-PENDING-002',
            'amount' => 5000,
            'method' => 'bank_transfer',
            'status' => Payment::PENDING,
            'expires_at' => now()->addHour(),
        ]);

        $oldExpired = Payment::create([
            'user_id' => $vaUser->id,
            'order_id' => 'MBR-OLD-EXP-003',
            'amount' => 5000,
            'method' => 'gopay',
            'status' => Payment::EXPIRED,
            'expires_at' => now()->subDays(10),
        ]);
        $oldExpired->forceFill(['created_at' => now()->subDays(10)])->save();

        $this->actingAs($admin)
            ->get(route('admin.payments.index', ['status' => Payment::PAID]))
            ->assertOk()
            ->assertSee($paidQris->order_id)
            ->assertDontSee($pendingVa->order_id);

        $this->actingAs($admin)
            ->get(route('admin.payments.index', ['method' => 'va']))
            ->assertOk()
            ->assertSee($pendingVa->order_id)
            ->assertDontSee($paidQris->order_id);

        $this->actingAs($admin)
            ->get(route('admin.payments.index', ['from' => '2026-12-13', 'to' => '2026-12-15', 'q' => 'formula']))
            ->assertOk()
            ->assertSee($paidQris->order_id)
            ->assertDontSee($oldExpired->order_id);

        $csvResponse = $this->actingAs($admin)
            ->get(route('admin.payments.export', ['status' => Payment::PAID]));

        $csvResponse->assertOk();
        $this->assertStringContainsString(
            'laporan-transaksi-acd-2026-12-14.csv',
            (string) $csvResponse->headers->get('content-disposition'),
        );

        $csvContent = $csvResponse->streamedContent();
        $this->assertStringContainsString('MBR-QRIS-PAID-001', $csvContent);
        $this->assertStringNotContainsString('MBR-VA-PENDING-002', $csvContent);
        $this->assertStringContainsString("'=CMD|", $csvContent);
    }

    public function test_admin_sync_reconciles_settlement_activates_membership_and_logs_audit(): void
    {
        config([
            'services.midtrans.server_key' => 'SB-Mid-server-test-key',
            'services.midtrans.is_production' => false,
        ]);

        $admin = $this->admin();
        $seeker = $this->seeker();
        $payment = Payment::create([
            'user_id' => $seeker->id,
            'order_id' => 'MBR-SYNC-SETTLE-001',
            'amount' => 5000,
            'status' => Payment::PENDING,
            'expires_at' => now()->addHour(),
        ]);

        Http::fake([
            'https://api.sandbox.midtrans.com/v2/'.$payment->order_id.'/status' => Http::response([
                'order_id' => $payment->order_id,
                'transaction_status' => 'settlement',
                'payment_type' => 'qris',
                'gross_amount' => '5000.00',
            ]),
        ]);

        $this->actingAs($admin)
            ->post(route('admin.payments.sync', $payment))
            ->assertRedirect()
            ->assertSessionHas('status');

        $payment->refresh();
        $seeker->refresh();

        $this->assertSame(Payment::PAID, $payment->status);
        $this->assertSame('qris', $payment->method);
        $this->assertNotNull($payment->paid_at);
        $this->assertTrue($seeker->isMember());

        $log = AdminAuditLog::query()
            ->where('action', 'payment.synced')
            ->where('target_id', $payment->id)
            ->first();

        $this->assertNotNull($log);
        $this->assertSame($admin->id, $log->admin_id);
        $this->assertSame('Payment', $log->target_type);
        $this->assertSame(Payment::PENDING, $log->metadata['status_before'] ?? null);
        $this->assertSame(Payment::PAID, $log->metadata['status_after'] ?? null);
    }

    public function test_admin_can_grant_and_revoke_membership_manually_with_audit_log(): void
    {
        $admin = $this->admin();
        $otherAdmin = $this->admin();
        $seeker = $this->seeker();

        $this->actingAs($admin)
            ->post(route('admin.memberships.grant', $otherAdmin), ['reason' => 'Tidak boleh'])
            ->assertNotFound();

        $this->actingAs($admin)
            ->post(route('admin.memberships.grant', $seeker), ['reason' => ''])
            ->assertSessionHasErrors('reason');
        $this->assertFalse($seeker->fresh()->isMember());

        $this->actingAs($admin)
            ->post(route('admin.memberships.grant', $seeker), ['reason' => 'Aktivasi manual bukti transfer'])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertTrue($seeker->fresh()->isMember());
        $this->assertDatabaseHas('admin_audit_logs', [
            'admin_id' => $admin->id,
            'action' => 'membership.granted',
            'target_type' => 'User',
            'target_id' => $seeker->id,
            'reason' => 'Aktivasi manual bukti transfer',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.memberships.revoke', $seeker), ['reason' => ''])
            ->assertSessionHasErrors('reason');
        $this->assertTrue($seeker->fresh()->isMember());

        $this->actingAs($admin)
            ->delete(route('admin.memberships.revoke', $seeker), ['reason' => 'Permintaan refund selesai'])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertFalse($seeker->fresh()->isMember());
        $this->assertDatabaseHas('admin_audit_logs', [
            'admin_id' => $admin->id,
            'action' => 'membership.revoked',
            'target_type' => 'User',
            'target_id' => $seeker->id,
            'reason' => 'Permintaan refund selesai',
        ]);
    }

    public function test_memberships_page_monitors_slow_and_blocked_employers(): void
    {
        $admin = $this->admin();
        $slowEmployer = $this->employer(['name' => 'PT Lambat Respon']);
        $job = JobPost::create([
            'user_id' => $slowEmployer->id,
            'title' => 'Staff Admin',
            'company' => $slowEmployer->name,
            'category' => 'profesional',
            'location' => 'Jakarta',
            'salary' => 'Rp 6.000.000',
        ]);

        foreach (range(1, 5) as $number) {
            $applicant = $this->seeker();
            $application = Application::create([
                'job_post_id' => $job->id,
                'user_id' => $applicant->id,
                'name' => $applicant->name,
                'email' => $applicant->email,
                'phone' => '081234567890',
                'cv_path' => 'cvs/dummy-'.$number.'.pdf',
                'status' => 'baru',
            ]);
            $application->forceFill(['created_at' => now()->subDays(16)])->save();
        }

        $this->actingAs($admin)
            ->get(route('admin.memberships.index'))
            ->assertOk()
            ->assertSee('PT Lambat Respon')
            ->assertSee('Diblokir pasang lowongan');
    }
}
