<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\CvProfile;
use App\Models\JobPost;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class MembershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_member_can_apply_to_only_five_companies_per_day(): void
    {
        Storage::fake('local');
        $seeker = User::factory()->create(['role' => 'seeker']);

        foreach (range(1, 5) as $number) {
            $this->applyTo($seeker, $this->job("PT {$number}"))->assertSessionHas('apply_success');
        }

        $this->applyTo($seeker, $this->job('PT 6'))->assertSessionHas('apply_error');

        // Posisi lain di perusahaan yang sudah dilamar hari ini tidak memakan kuota.
        $this->applyTo($seeker, $this->job('pt  1'))->assertSessionHas('apply_success');

        $this->assertSame(6, Application::count());
    }

    public function test_quota_resets_at_midnight_jakarta_time(): void
    {
        Storage::fake('local');
        $seeker = User::factory()->create(['role' => 'seeker']);

        $this->travelTo(Carbon::parse('2026-12-12 16:50:00', 'UTC')); // 23.50 WIB

        foreach (range(1, 5) as $number) {
            $this->applyTo($seeker, $this->job("PT {$number}"))->assertSessionHas('apply_success');
        }

        $nextJob = $this->job('PT 6');
        $this->applyTo($seeker, $nextJob)->assertSessionHas('apply_error');

        $this->travelTo(Carbon::parse('2026-12-12 17:01:00', 'UTC')); // 00.01 WIB

        $this->applyTo($seeker, $nextJob)->assertSessionHas('apply_success');
    }

    public function test_member_has_no_daily_limit(): void
    {
        Storage::fake('local');
        $member = User::factory()->member()->create(['role' => 'seeker']);

        foreach (range(1, 7) as $number) {
            $this->applyTo($member, $this->job("PT {$number}"))->assertSessionHas('apply_success');
        }
    }

    public function test_non_member_cannot_use_cv_builder(): void
    {
        $seeker = User::factory()->create(['role' => 'seeker']);

        $this->actingAs($seeker)->get(route('employee.cv.builder'))->assertRedirect(route('member.index'));
        $this->actingAs($seeker)->post(route('employee.cv.save'), [])->assertRedirect(route('member.index'));
        $this->actingAs($seeker)->post(route('employee.cv.pdf'), [])->assertRedirect(route('member.index'));

        $this->assertDatabaseCount('cv_profiles', 0);
    }

    public function test_non_member_can_still_apply_with_saved_cv(): void
    {
        Storage::fake('local');
        $seeker = User::factory()->create(['role' => 'seeker']);
        CvProfile::create([
            'user_id' => $seeker->id,
            'data' => ['lang' => 'id', 'name' => 'Rina', 'email' => 'rina@example.com', 'phone' => '081200000000'],
        ]);

        $this->actingAs($seeker)->post(route('loker.apply', $this->job('PT Satu')), [
            'consent' => '1',
            'name' => $seeker->name,
            'email' => $seeker->email,
            'phone' => '081200000000',
            'cv_source' => 'ats',
        ])->assertSessionHas('apply_success');
    }

    public function test_checkout_sends_user_to_midtrans_without_granting_membership(): void
    {
        $this->fakeMidtrans();
        $seeker = User::factory()->create(['role' => 'seeker']);

        $this->actingAs($seeker)->post(route('member.checkout'))
            ->assertRedirect('https://app.sandbox.midtrans.com/snap/v2/vtweb/token');

        $this->assertSame(1, Payment::count());
        $this->assertFalse($seeker->fresh()->isMember());
        Http::assertSent(fn (Request $request) => $request['transaction_details']['gross_amount'] === 5000);
    }

    public function test_valid_notification_activates_membership_once(): void
    {
        [$seeker, $payment] = $this->pendingPayment();
        $this->fakeMidtrans($this->status($payment, 'settlement'));

        $this->post(route('midtrans.notification'), $this->notificationFor($payment))->assertOk();
        $paidAt = $payment->fresh()->paid_at;

        $this->travel(1)->hours();
        $this->post(route('midtrans.notification'), $this->notificationFor($payment))->assertOk();

        $this->assertTrue($seeker->fresh()->isMember());
        $this->assertSame(Payment::PAID, $payment->fresh()->status);
        $this->assertTrue($paidAt->equalTo($payment->fresh()->paid_at));
        $this->actingAs($seeker)->get(route('member.receipt', $payment))->assertOk()->assertSee('LUNAS');
    }

    public function test_forged_notification_is_rejected(): void
    {
        [$seeker, $payment] = $this->pendingPayment();
        $this->fakeMidtrans($this->status($payment, 'settlement'));

        $this->post(route('midtrans.notification'), ['signature_key' => 'palsu'] + $this->notificationFor($payment))
            ->assertForbidden();

        $this->assertFalse($seeker->fresh()->isMember());
    }

    public function test_unpaid_status_or_wrong_amount_does_not_activate(): void
    {
        [$seeker, $payment] = $this->pendingPayment();

        Http::fake(['api.sandbox.midtrans.com/*' => Http::sequence()
            ->push($this->status($payment, 'pending'))
            ->push(['gross_amount' => '1.00'] + $this->status($payment, 'settlement'))]);
        config(['services.midtrans.server_key' => 'kunci-tes']);

        $this->post(route('midtrans.notification'), $this->notificationFor($payment))->assertOk();
        $this->post(route('midtrans.notification'), $this->notificationFor($payment))->assertOk();

        $this->assertFalse($seeker->fresh()->isMember());
        $this->assertSame(Payment::PENDING, $payment->fresh()->status);
    }

    public function test_returning_from_midtrans_checks_status(): void
    {
        [$seeker, $payment] = $this->pendingPayment();
        $this->fakeMidtrans($this->status($payment, 'settlement'));

        $this->actingAs($seeker)->get(route('member.finish', ['order_id' => $payment->order_id]))
            ->assertRedirect(route('member.payment', $payment));
        $this->actingAs($seeker)->get(route('member.payment', $payment))
            ->assertRedirect(route('member.receipt', $payment));

        $this->assertTrue($seeker->fresh()->isMember());
    }

    public function test_user_cannot_see_another_users_payment(): void
    {
        [, $payment] = $this->pendingPayment();
        $other = User::factory()->create(['role' => 'seeker']);

        $this->actingAs($other)->get(route('member.payment', $payment))->assertForbidden();
        $this->actingAs($other)->get(route('member.receipt', $payment))->assertForbidden();
    }

    public function test_payment_is_unavailable_without_server_key(): void
    {
        config(['services.midtrans.server_key' => null]);
        $seeker = User::factory()->create(['role' => 'seeker']);

        $this->actingAs($seeker)->post(route('member.checkout'))->assertNotFound();
        $this->assertDatabaseCount('payments', 0);
    }

    /**
     * @param  array<string, string>|null  $status
     */
    private function fakeMidtrans(?array $status = null): void
    {
        config(['services.midtrans.server_key' => 'kunci-tes', 'services.midtrans.is_production' => false]);

        Http::fake([
            'app.sandbox.midtrans.com/*' => Http::response(['redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/token'], 201),
            'api.sandbox.midtrans.com/*' => Http::response($status ?? ['status_code' => '404']),
        ]);
    }

    /**
     * @return array{User, Payment}
     */
    private function pendingPayment(): array
    {
        $seeker = User::factory()->create(['role' => 'seeker']);
        $payment = Payment::create([
            'user_id' => $seeker->id,
            'order_id' => 'MBR-TES',
            'amount' => 5000,
            'status' => Payment::PENDING,
            'expires_at' => now()->addHour(),
            'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/token',
        ]);

        return [$seeker, $payment];
    }

    /**
     * @return array<string, string>
     */
    private function status(Payment $payment, string $state): array
    {
        return [
            'order_id' => $payment->order_id,
            'status_code' => '200',
            'gross_amount' => '5000.00',
            'transaction_status' => $state,
            'payment_type' => 'qris',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function notificationFor(Payment $payment): array
    {
        $body = $this->status($payment, 'settlement');

        return $body + ['signature_key' => hash('sha512', $body['order_id'].$body['status_code'].$body['gross_amount'].'kunci-tes')];
    }

    private function job(string $company): JobPost
    {
        return JobPost::create([
            'user_id' => User::factory()->create(['role' => 'employer'])->id,
            'title' => 'Staff',
            'company' => $company,
            'category' => 'tech',
            'location' => 'Jakarta',
            'salary' => 'Rp 8.000.000',
        ]);
    }

    private function applyTo(User $user, JobPost $jobPost): TestResponse
    {
        return $this->actingAs($user)->post(route('loker.apply', $jobPost), [
            'consent' => '1',
            'name' => $user->name,
            'email' => $user->email,
            'phone' => '081200000000',
            'cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
        ]);
    }
}
