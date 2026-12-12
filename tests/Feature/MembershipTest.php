<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\CvProfile;
use App\Models\JobPost;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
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

    public function test_simulated_payment_activates_membership_once(): void
    {
        $seeker = User::factory()->create(['role' => 'seeker']);

        $this->actingAs($seeker)->get(route('member.index'))->assertOk()->assertSee('Rp 5.000');
        $this->actingAs($seeker)->post(route('member.checkout'));
        $this->actingAs($seeker)->post(route('member.checkout'));

        $this->assertSame(1, Payment::count());
        $payment = Payment::firstOrFail();
        $this->assertFalse($seeker->fresh()->isMember());

        // Tanpa metode pembayaran, tagihan tidak bisa dilunasi.
        $this->actingAs($seeker)->post(route('member.pay', $payment))->assertRedirect(route('member.payment', $payment));
        $this->assertFalse($seeker->fresh()->isMember());

        $this->actingAs($seeker)->get(route('member.payment', $payment))->assertOk()->assertSee('Pilih Metode Pembayaran');
        $this->actingAs($seeker)->post(route('member.method', $payment), ['method' => 'qris']);
        $this->actingAs($seeker)->get(route('member.payment', $payment))->assertOk()->assertSee('Bayar dengan QRIS');

        $this->actingAs($seeker)->post(route('member.pay', $payment))->assertRedirect(route('member.receipt', $payment));
        $paidAt = $payment->fresh()->paid_at;

        $this->travel(1)->hours();
        $this->actingAs($seeker)->post(route('member.pay', $payment));

        $this->assertTrue($seeker->fresh()->isMember());
        $this->assertSame(Payment::PAID, $payment->fresh()->status);
        $this->assertTrue($paidAt->equalTo($payment->fresh()->paid_at));
        $this->actingAs($seeker)->get(route('member.receipt', $payment))->assertOk()->assertSee('Pembayaran Berhasil');
    }

    public function test_unknown_payment_method_is_rejected(): void
    {
        $seeker = User::factory()->create(['role' => 'seeker']);
        $this->actingAs($seeker)->post(route('member.checkout'));
        $payment = Payment::firstOrFail();

        $this->actingAs($seeker)
            ->post(route('member.method', $payment), ['method' => 'pulsa'])
            ->assertSessionHasErrors('method');

        $this->assertNull($payment->fresh()->method);
    }

    public function test_expired_payment_cannot_be_paid_and_checkout_makes_a_new_one(): void
    {
        $seeker = User::factory()->create(['role' => 'seeker']);
        $this->actingAs($seeker)->post(route('member.checkout'));
        $payment = Payment::firstOrFail();
        $this->actingAs($seeker)->post(route('member.method', $payment), ['method' => 'bca']);

        $this->travel(16)->minutes();

        $this->actingAs($seeker)->post(route('member.pay', $payment))->assertRedirect(route('member.index'));
        $this->assertFalse($seeker->fresh()->isMember());
        $this->assertSame(Payment::EXPIRED, $payment->fresh()->status);

        $this->actingAs($seeker)->post(route('member.checkout'));
        $this->assertSame(2, Payment::count());
    }

    public function test_user_cannot_pay_another_users_payment(): void
    {
        $owner = User::factory()->create(['role' => 'seeker']);
        $other = User::factory()->create(['role' => 'seeker']);

        $this->actingAs($owner)->post(route('member.checkout'));
        $payment = Payment::firstOrFail();

        $this->actingAs($other)->get(route('member.payment', $payment))->assertForbidden();
        $this->actingAs($other)->post(route('member.method', $payment), ['method' => 'qris'])->assertForbidden();
        $this->actingAs($other)->post(route('member.pay', $payment))->assertForbidden();
        $this->actingAs($other)->get(route('member.receipt', $payment))->assertForbidden();
        $this->assertFalse($owner->fresh()->isMember());
    }

    public function test_payment_is_unavailable_when_simulation_is_disabled(): void
    {
        config(['membership.simulation' => false]);
        $seeker = User::factory()->create(['role' => 'seeker']);

        $this->actingAs($seeker)->post(route('member.checkout'))->assertNotFound();
        $this->assertDatabaseCount('payments', 0);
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
