<?php

namespace Tests\Feature;

use App\Mail\PasswordOtpMail;
use App\Models\PasswordOtp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\MailManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Envelope;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\TransportInterface;
use Symfony\Component\Mime\RawMessage;
use Tests\TestCase;

class PasswordResetOtpTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
    }

    /**
     * Minta OTP lewat form dan ambil kodenya dari email yang terkirim.
     */
    private function requestOtp(string $prefix, string $email): string
    {
        $this->post(route($prefix.'send'), ['email' => $email])
            ->assertRedirect(route($prefix.'verify'));

        $otp = null;
        Mail::assertSent(PasswordOtpMail::class, function (PasswordOtpMail $mail) use (&$otp) {
            $otp = $mail->otp;

            return true;
        });

        $this->assertMatchesRegularExpression('/^\d{6}$/', $otp);

        return $otp;
    }

    private function wrongCodeFor(string $otp): string
    {
        return $otp === '123456' ? '654321' : '123456';
    }

    private function useFailingMailer(): void
    {
        $manager = new MailManager($this->app);
        $manager->extend('failing', fn (): TransportInterface => new class implements TransportInterface
        {
            public function send(RawMessage $message, ?Envelope $envelope = null): ?SentMessage
            {
                throw new TransportException('SMTP authentication failed.');
            }

            public function __toString(): string
            {
                return 'failing://default';
            }
        });

        config([
            'mail.default' => 'failing',
            'mail.mailers.failing' => ['transport' => 'failing'],
        ]);

        Mail::swap($manager);
    }

    public function test_employer_can_reset_password_with_otp_via_hr_portal(): void
    {
        $employer = User::factory()->create([
            'role' => 'employer',
            'email' => 'hrd@perusahaan.test',
            'password' => Hash::make('sandi-lama-123'),
        ]);

        $this->get(route('hr.password.request'))->assertOk();

        $otp = $this->requestOtp('hr.password.', 'hrd@perusahaan.test');

        $this->get(route('hr.password.verify'))->assertOk();

        $this->post(route('hr.password.verify.attempt'), ['otp' => $otp])
            ->assertRedirect(route('hr.password.reset'));

        // Kode sekali pakai: baris OTP sudah dihapus
        $this->assertDatabaseMissing('password_otps', ['email' => 'hrd@perusahaan.test']);

        $this->get(route('hr.password.reset'))->assertOk();

        $this->post(route('hr.password.reset.attempt'), [
            'password' => 'sandi-baru-456',
            'password_confirmation' => 'sandi-baru-456',
        ])->assertRedirect(route('login', ['role' => 'employer']))
            ->assertSessionHas('status');

        $this->assertTrue(Hash::check('sandi-baru-456', $employer->fresh()->password));
        $this->assertFalse(Hash::check('sandi-lama-123', $employer->fresh()->password));
    }

    public function test_seeker_can_reset_password_with_otp_via_employee_portal(): void
    {
        $seeker = User::factory()->create([
            'role' => 'seeker',
            'email' => 'pelamar@example.test',
            'password' => Hash::make('sandi-lama-123'),
        ]);

        $this->get(route('password.request'))->assertOk();

        $otp = $this->requestOtp('password.', 'pelamar@example.test');

        $this->post(route('password.verify.attempt'), ['otp' => $otp])
            ->assertRedirect(route('password.reset'));

        $this->post(route('password.reset.attempt'), [
            'password' => 'sandi-baru-456',
            'password_confirmation' => 'sandi-baru-456',
        ])->assertRedirect(route('login', ['role' => 'seeker']));

        $this->assertTrue(Hash::check('sandi-baru-456', $seeker->fresh()->password));
    }

    public function test_legacy_employee_role_can_also_reset_through_employee_portal(): void
    {
        $employee = User::factory()->create(['role' => 'employee', 'email' => 'karyawan@example.test']);

        $otp = $this->requestOtp('password.', 'karyawan@example.test');

        $this->post(route('password.verify.attempt'), ['otp' => $otp])
            ->assertRedirect(route('password.reset'));
        $this->post(route('password.reset.attempt'), [
            'password' => 'sandi-baru-456',
            'password_confirmation' => 'sandi-baru-456',
        ])->assertRedirect();

        $this->assertTrue(Hash::check('sandi-baru-456', $employee->fresh()->password));
    }

    public function test_reset_page_requires_verified_otp(): void
    {
        $this->get(route('hr.password.reset'))
            ->assertRedirect(route('hr.password.request'));

        $this->post(route('password.reset.attempt'), [
            'password' => 'sandi-baru-456',
            'password_confirmation' => 'sandi-baru-456',
        ])->assertRedirect(route('password.request'));

        // Sudah minta OTP tapi belum memasukkan kodenya
        User::factory()->create(['role' => 'employer', 'email' => 'hrd@perusahaan.test']);
        $this->requestOtp('hr.password.', 'hrd@perusahaan.test');

        $this->get(route('hr.password.reset'))
            ->assertRedirect(route('hr.password.request'));
    }

    public function test_wrong_otp_is_rejected_and_attempts_are_counted(): void
    {
        User::factory()->create(['role' => 'employer', 'email' => 'hrd@perusahaan.test']);
        $otp = $this->requestOtp('hr.password.', 'hrd@perusahaan.test');

        $this->post(route('hr.password.verify.attempt'), ['otp' => $this->wrongCodeFor($otp)])
            ->assertSessionHasErrors('otp');

        $this->assertSame(1, PasswordOtp::where('email', 'hrd@perusahaan.test')->value('attempts'));

        $this->get(route('hr.password.reset'))
            ->assertRedirect(route('hr.password.request'));
    }

    public function test_otp_is_burned_after_too_many_wrong_attempts(): void
    {
        User::factory()->create(['role' => 'seeker', 'email' => 'pelamar@example.test']);
        $otp = $this->requestOtp('password.', 'pelamar@example.test');

        for ($i = 0; $i < PasswordOtp::MAX_ATTEMPTS; $i++) {
            $this->post(route('password.verify.attempt'), ['otp' => $this->wrongCodeFor($otp)])
                ->assertSessionHasErrors('otp');
        }

        // Kode yang benar pun ditolak setelah batas percobaan habis
        $this->post(route('password.verify.attempt'), ['otp' => $otp])
            ->assertSessionHasErrors('otp');

        $this->assertDatabaseMissing('password_otps', ['email' => 'pelamar@example.test']);
        $this->get(route('password.reset'))->assertRedirect(route('password.request'));
    }

    public function test_expired_otp_is_rejected(): void
    {
        User::factory()->create(['role' => 'employer', 'email' => 'hrd@perusahaan.test']);
        $otp = $this->requestOtp('hr.password.', 'hrd@perusahaan.test');

        $this->travel(PasswordOtp::TTL_MINUTES + 1)->minutes();

        $this->post(route('hr.password.verify.attempt'), ['otp' => $otp])
            ->assertSessionHasErrors('otp');

        $this->get(route('hr.password.reset'))
            ->assertRedirect(route('hr.password.request'));
    }

    public function test_otp_must_be_six_digits(): void
    {
        User::factory()->create(['role' => 'employer', 'email' => 'hrd@perusahaan.test']);
        $this->requestOtp('hr.password.', 'hrd@perusahaan.test');

        $this->post(route('hr.password.verify.attempt'), ['otp' => '12ab'])
            ->assertSessionHasErrors('otp');
    }

    public function test_new_password_must_be_confirmed_and_at_least_eight_characters(): void
    {
        $user = User::factory()->create([
            'role' => 'employer',
            'email' => 'hrd@perusahaan.test',
            'password' => Hash::make('sandi-lama-123'),
        ]);
        $otp = $this->requestOtp('hr.password.', 'hrd@perusahaan.test');
        $this->post(route('hr.password.verify.attempt'), ['otp' => $otp]);

        $this->post(route('hr.password.reset.attempt'), [
            'password' => 'pendek',
            'password_confirmation' => 'pendek',
        ])->assertSessionHasErrors('password');

        $this->post(route('hr.password.reset.attempt'), [
            'password' => 'sandi-baru-456',
            'password_confirmation' => 'beda-sandi-789',
        ])->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('sandi-lama-123', $user->fresh()->password));
    }

    public function test_no_otp_is_sent_to_wrong_portal_or_unknown_email_and_response_does_not_leak(): void
    {
        User::factory()->create(['role' => 'employer', 'email' => 'hrd@perusahaan.test']);
        User::factory()->create(['role' => 'seeker', 'email' => 'pelamar@example.test']);

        // Email HR lewat portal pelamar
        $this->post(route('password.send'), ['email' => 'hrd@perusahaan.test'])
            ->assertRedirect(route('password.verify'))
            ->assertSessionHas('status');

        // Email pelamar lewat portal HR
        $this->post(route('hr.password.send'), ['email' => 'pelamar@example.test'])
            ->assertRedirect(route('hr.password.verify'))
            ->assertSessionHas('status');

        // Email yang tidak terdaftar
        $this->post(route('hr.password.send'), ['email' => 'tidak-ada@example.test'])
            ->assertRedirect(route('hr.password.verify'))
            ->assertSessionHas('status');

        Mail::assertNothingSent();
        $this->assertDatabaseCount('password_otps', 0);
    }

    public function test_resend_respects_cooldown(): void
    {
        User::factory()->create(['role' => 'employer', 'email' => 'hrd@perusahaan.test']);

        $this->requestOtp('hr.password.', 'hrd@perusahaan.test');

        $this->post(route('hr.password.resend'))->assertRedirect();
        Mail::assertSentCount(1);

        $this->travel(PasswordOtp::RESEND_COOLDOWN_SECONDS + 1)->seconds();

        $this->post(route('hr.password.resend'))->assertRedirect();
        Mail::assertSentCount(2);
    }

    public function test_verified_session_from_one_portal_cannot_be_used_on_the_other(): void
    {
        User::factory()->create(['role' => 'seeker', 'email' => 'pelamar@example.test']);

        $otp = $this->requestOtp('password.', 'pelamar@example.test');
        $this->post(route('password.verify.attempt'), ['otp' => $otp])
            ->assertRedirect(route('password.reset'));

        $this->get(route('hr.password.reset'))
            ->assertRedirect(route('hr.password.request'));
    }

    public function test_reset_signs_out_other_sessions_of_the_user(): void
    {
        $user = User::factory()->create(['role' => 'employer', 'email' => 'hrd@perusahaan.test']);

        DB::table('sessions')->insert([
            'id' => 'sesi-lama',
            'user_id' => $user->id,
            'payload' => 'x',
            'last_activity' => now()->timestamp,
        ]);

        $otp = $this->requestOtp('hr.password.', 'hrd@perusahaan.test');
        $this->post(route('hr.password.verify.attempt'), ['otp' => $otp]);
        $this->post(route('hr.password.reset.attempt'), [
            'password' => 'sandi-baru-456',
            'password_confirmation' => 'sandi-baru-456',
        ]);

        $this->assertDatabaseMissing('sessions', ['id' => 'sesi-lama']);
    }

    public function test_logged_in_user_is_redirected_away_from_forgot_password_pages(): void
    {
        $employer = User::factory()->create(['role' => 'employer']);
        $seeker = User::factory()->create(['role' => 'seeker']);

        $this->actingAs($employer)
            ->get(route('hr.password.request'))
            ->assertRedirect(route('hr.dashboard'));

        $this->actingAs($seeker)
            ->get(route('password.request'))
            ->assertRedirect(route('employee.dashboard'));
    }

    public function test_login_page_links_to_forgot_password_pages(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('password.request'), false)
            ->assertSee(route('hr.password.request'), false);
    }

    public function test_send_otp_returns_error_and_does_not_store_otp_when_mail_delivery_fails(): void
    {
        User::factory()->create(['role' => 'seeker', 'email' => 'pelamar@example.test']);
        Exceptions::fake();
        $this->useFailingMailer();

        $response = $this->from(route('password.request'))
            ->post(route('password.send'), ['email' => 'pelamar@example.test']);

        $response->assertRedirect(route('password.request'))
            ->assertSessionHasErrors('email');
        $this->assertDatabaseCount('password_otps', 0);
        Exceptions::assertReported(TransportException::class);
    }

    public function test_resend_otp_returns_error_and_preserves_existing_otp_when_mail_delivery_fails(): void
    {
        User::factory()->create(['role' => 'employer', 'email' => 'hrd@perusahaan.test']);
        $otp = $this->requestOtp('hr.password.', 'hrd@perusahaan.test');
        $this->travel(PasswordOtp::RESEND_COOLDOWN_SECONDS + 1)->seconds();
        Exceptions::fake();
        $this->useFailingMailer();

        $response = $this->from(route('hr.password.verify'))
            ->post(route('hr.password.resend'));

        $response->assertRedirect(route('hr.password.verify'))
            ->assertSessionHasErrors('otp');
        $this->assertTrue(Hash::check($otp, (string) PasswordOtp::where('email', 'hrd@perusahaan.test')->value('code')));
        Exceptions::assertReported(TransportException::class);
    }
}
