<?php

namespace Tests\Feature;

use App\Mail\PasswordOtpMail;
use App\Models\PasswordOtp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class HrPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_non_employer_cannot_access_hr_change_password(): void
    {
        $this->get(route('hr.ganti-sandi.show'))
            ->assertRedirect(route('login', ['role' => 'employer']));

        $seeker = User::factory()->create([
            'role' => 'seeker',
            'password' => Hash::make('oldpassword'),
        ]);

        $this->actingAs($seeker)
            ->get(route('hr.ganti-sandi.show'))
            ->assertForbidden();

        $this->actingAs($seeker)
            ->post(route('hr.ganti-sandi.start'), ['current_password' => 'oldpassword'])
            ->assertForbidden();
    }

    public function test_employer_can_complete_change_password_flow_and_invalidates_other_sessions(): void
    {
        Mail::fake();

        $employer = User::factory()->create([
            'role' => 'employer',
            'password' => Hash::make('oldpassword'),
        ]);

        DB::table('sessions')->insert([
            'id' => 'other-device-session',
            'user_id' => $employer->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'TestBrowser',
            'payload' => base64_encode('test'),
            'last_activity' => now()->timestamp,
        ]);

        $this->actingAs($employer)
            ->get(route('hr.ganti-sandi.show'))
            ->assertRedirect(route('two-factor.show'));

        $this->actingAs($employer)
            ->get(route('two-factor.show'))
            ->assertOk()
            ->assertSee('Keamanan Akun')
            ->assertSee('Ganti Kata Sandi')
            ->assertSee('Autentikasi Dua Faktor');

        $otp = $this->startHrChangePasswordFlow($employer, 'oldpassword');

        $this->actingAs($employer)
            ->get(route('two-factor.show'))
            ->assertOk()
            ->assertSee('Masukkan Kode OTP');

        $this->actingAs($employer)
            ->post(route('hr.ganti-sandi.verify'), ['otp' => $otp])
            ->assertRedirect(route('two-factor.show'));

        $this->actingAs($employer)
            ->get(route('two-factor.show'))
            ->assertOk()
            ->assertSee('Buat Kata Sandi Baru');

        $this->actingAs($employer)
            ->patch(route('hr.ganti-sandi.update'), [
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect(route('hr.dashboard'))
            ->assertSessionHas('password_status');

        $this->assertTrue(Hash::check('newpassword123', $employer->fresh()->password));
        $this->assertDatabaseMissing('sessions', ['id' => 'other-device-session']);
    }

    public function test_change_password_enforces_step_order_and_validation(): void
    {
        Mail::fake();

        $employer = User::factory()->create([
            'role' => 'employer',
            'password' => Hash::make('oldpassword'),
        ]);

        // Kata sandi saat ini salah
        $this->actingAs($employer)
            ->post(route('hr.ganti-sandi.start'), ['current_password' => 'wrongpassword'])
            ->assertSessionHasErrors('current_password');

        // Belum memulai -> verifikasi & update diarahkan ke awal
        $this->actingAs($employer)
            ->post(route('hr.ganti-sandi.verify'), ['otp' => '123456'])
            ->assertRedirect(route('two-factor.show'))
            ->assertSessionHasErrors('current_password');

        $this->actingAs($employer)
            ->patch(route('hr.ganti-sandi.update'), [
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect(route('two-factor.show'))
            ->assertSessionHasErrors('current_password');

        // Sudah mulai tetapi belum verifikasi OTP -> update tetap ditolak
        $otp = $this->startHrChangePasswordFlow($employer, 'oldpassword');

        $this->actingAs($employer)
            ->patch(route('hr.ganti-sandi.update'), [
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect(route('two-factor.show'))
            ->assertSessionHasErrors('current_password');

        // Setelah verifikasi OTP, validasi panjang & konfirmasi kata sandi baru tetap berlaku
        $this->actingAs($employer)
            ->post(route('hr.ganti-sandi.verify'), ['otp' => $otp])
            ->assertRedirect(route('two-factor.show'));

        $this->actingAs($employer)
            ->patch(route('hr.ganti-sandi.update'), [
                'password' => 'pendek',
                'password_confirmation' => 'pendek',
            ])
            ->assertSessionHasErrors('password');

        $this->actingAs($employer)
            ->patch(route('hr.ganti-sandi.update'), [
                'password' => 'newpassword123',
                'password_confirmation' => 'tidak-cocok',
            ])
            ->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('oldpassword', $employer->fresh()->password));
    }

    public function test_otp_validation_max_attempts_expiry_and_resend_cooldown(): void
    {
        Mail::fake();

        $employer = User::factory()->create([
            'role' => 'employer',
            'password' => Hash::make('oldpassword'),
        ]);

        $otp = $this->startHrChangePasswordFlow($employer, 'oldpassword');
        $wrongOtp = $otp === '123456' ? '654321' : '123456';

        // Resend dalam masa cooldown tidak mengirim email baru
        $this->actingAs($employer)
            ->post(route('hr.ganti-sandi.resend'))
            ->assertSessionHas('status');

        Mail::assertSentCount(1);

        // OTP salah hingga batas maksimal
        for ($i = 0; $i < PasswordOtp::MAX_ATTEMPTS; $i++) {
            $this->actingAs($employer)
                ->post(route('hr.ganti-sandi.verify'), ['otp' => $wrongOtp])
                ->assertSessionHasErrors('otp');
        }

        // Setelah batas salah tercapai, kode asli ditolak dan dihapus
        $this->actingAs($employer)
            ->post(route('hr.ganti-sandi.verify'), ['otp' => $otp])
            ->assertSessionHasErrors('otp');

        $this->assertDatabaseMissing('password_otps', ['email' => $employer->email]);

        // Kirim ulang setelah cooldown lalu uji kedaluwarsa OTP
        $this->travel(PasswordOtp::RESEND_COOLDOWN_SECONDS + 1)->seconds();
        $this->actingAs($employer)
            ->post(route('hr.ganti-sandi.resend'))
            ->assertSessionHas('status');

        Mail::assertSentCount(2);

        $newOtp = null;
        Mail::assertSent(PasswordOtpMail::class, function (PasswordOtpMail $mail) use (&$newOtp): bool {
            $newOtp = $mail->otp;

            return true;
        });

        $this->travel(PasswordOtp::TTL_MINUTES + 1)->minutes();
        $this->actingAs($employer)
            ->post(route('hr.ganti-sandi.verify'), ['otp' => $newOtp])
            ->assertSessionHasErrors('otp');
    }

    private function startHrChangePasswordFlow(User $employer, string $currentPassword): string
    {
        $this->actingAs($employer)
            ->post(route('hr.ganti-sandi.start'), ['current_password' => $currentPassword])
            ->assertRedirect(route('two-factor.show'))
            ->assertSessionHas('status');

        $otp = null;
        Mail::assertSent(PasswordOtpMail::class, function (PasswordOtpMail $mail) use ($employer, &$otp): bool {
            $otp = $mail->otp;

            return $mail->hasTo($employer->email);
        });

        $this->assertNotNull($otp);

        return $otp;
    }
}
