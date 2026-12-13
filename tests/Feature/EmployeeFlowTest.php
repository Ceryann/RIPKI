<?php

namespace Tests\Feature;

use App\Mail\PasswordOtpMail;
use App\Models\Application;
use App\Models\JobPost;
use App\Models\PasswordOtp;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Mail\MailManager;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Mailer\Envelope;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\TransportInterface;
use Symfony\Component\Mime\RawMessage;
use Tests\TestCase;

class EmployeeFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_employee_dashboard(): void
    {
        $this->get(route('employee.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_seeker_and_employee_login_redirects_to_employee_dashboard(): void
    {
        $seeker = User::factory()->create([
            'role' => 'seeker',
            'password' => Hash::make('password123'),
        ]);

        $this->post(route('login.attempt'), [
            'email' => $seeker->email,
            'password' => 'password123',
            'role' => 'seeker',
        ])->assertRedirect(route('employee.dashboard'));

        $this->assertAuthenticatedAs($seeker);
        $this->post(route('logout'));

        $employee = User::factory()->create([
            'role' => 'employee',
            'password' => Hash::make('password123'),
        ]);

        $this->post(route('login.attempt'), [
            'email' => $employee->email,
            'password' => 'password123',
            'role' => 'seeker',
        ])->assertRedirect(route('employee.dashboard'));

        $this->assertAuthenticatedAs($employee);
    }

    public function test_register_as_seeker_redirects_to_employee_dashboard(): void
    {
        $this->post(route('register'), [
            'name' => 'Pelamar Baru',
            'email' => 'pelamar@example.com',
            'password' => 'rahasia123',
            'role' => 'seeker',
            'privacy_consent' => '1',
        ])->assertRedirect(route('employee.dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'pelamar@example.com',
            'role' => 'seeker',
        ]);
    }

    public function test_employer_cannot_login_through_seeker_tab_and_cannot_access_employee_dashboard(): void
    {
        $employer = User::factory()->create([
            'role' => 'employer',
            'password' => Hash::make('password123'),
        ]);

        $this->post(route('login.attempt'), [
            'email' => $employer->email,
            'password' => 'password123',
            'role' => 'seeker',
        ])->assertSessionHasErrors('role');

        $this->assertGuest();

        $this->actingAs($employer)
            ->get(route('employee.dashboard'))
            ->assertForbidden();
    }

    public function test_authenticated_employee_visiting_login_is_redirected_to_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'seeker']);

        $this->actingAs($user)
            ->get(route('login'))
            ->assertRedirect(route('employee.dashboard'));
    }

    public function test_employee_dashboard_displays_profile_and_application_history(): void
    {
        $employer = User::factory()->create(['role' => 'employer']);
        $employee = User::factory()->create([
            'name' => 'Siti Aminah',
            'role' => 'seeker',
        ]);

        $jobPost = JobPost::create([
            'user_id' => $employer->id,
            'title' => 'Backend Laravel Developer',
            'company' => 'PT Teknologi Nusantara',
            'category' => 'tech',
            'location' => 'Jakarta',
            'salary' => 'Rp 12.000.000',
        ]);

        Application::create([
            'job_post_id' => $jobPost->id,
            'user_id' => $employee->id,
            'name' => $employee->name,
            'email' => $employee->email,
            'phone' => '081234567890',
            'cv_path' => 'cvs/sample.pdf',
            'status' => 'diproses',
        ]);

        $this->actingAs($employee)
            ->get(route('employee.dashboard'))
            ->assertOk()
            ->assertSee('Siti Aminah')
            ->assertSee('Backend Laravel Developer')
            ->assertSee('PT Teknologi Nusantara')
            ->assertSee('diproses');
    }

    public function test_employee_can_update_name_and_password(): void
    {
        Mail::fake();

        $employee = User::factory()->create([
            'name' => 'Nama Lama',
            'role' => 'seeker',
            'password' => Hash::make('oldpassword'),
        ]);

        $this->actingAs($employee)
            ->patch(route('employee.profile.update'), [
                'name' => 'Nama Baru Pelamar',
            ])
            ->assertSessionHas('profile_status');

        $this->assertSame('Nama Baru Pelamar', $employee->fresh()->name);

        // Langkah 1: sandi saat ini salah -> ditolak dan tidak mengirim OTP
        $this->actingAs($employee)
            ->from(route('two-factor.show'))
            ->post(route('employee.password.start'), [
                'current_password' => 'wrongpassword',
            ])
            ->assertRedirect(route('two-factor.show'))
            ->assertSessionHasErrors('current_password');

        Mail::assertNothingSent();

        // Langkah 1: sandi saat ini benar -> kirim OTP dan tampilkan langkah OTP di Keamanan Akun
        $otp = $this->startChangePasswordFlow($employee, 'oldpassword');

        $this->actingAs($employee)
            ->get(route('two-factor.show'))
            ->assertOk()
            ->assertSee('Masukkan Kode OTP');

        // Langkah 2: verifikasi OTP -> lanjut ke langkah kata sandi baru di Keamanan Akun
        $this->actingAs($employee)
            ->post(route('employee.password.verify.attempt'), [
                'otp' => $otp,
            ])
            ->assertRedirect(route('two-factor.show'));

        $this->assertDatabaseMissing('password_otps', ['email' => $employee->email]);

        // Langkah 3: masukkan kata sandi baru + konfirmasi -> simpan & kembali ke dashboard
        $this->actingAs($employee)
            ->get(route('two-factor.show'))
            ->assertOk()
            ->assertSee('Buat Kata Sandi Baru');

        $this->actingAs($employee)
            ->patch(route('employee.password.update'), [
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect(route('employee.dashboard'))
            ->assertSessionHas('password_status');

        $this->assertTrue(Hash::check('newpassword123', $employee->fresh()->password));

        // Setelah selesai, sesi langkah ubah sandi dibersihkan sehingga kembali ke langkah 1
        $this->actingAs($employee)
            ->get(route('employee.password.reset'))
            ->assertRedirect(route('two-factor.show'));
    }

    public function test_change_password_pages_enforce_step_order_and_new_password_validation(): void
    {
        Mail::fake();

        $employee = User::factory()->create([
            'role' => 'seeker',
            'password' => Hash::make('oldpassword'),
        ]);

        // Belum memasukkan sandi saat ini -> diarahkan ke halaman Keamanan Akun (langkah 1)
        $this->actingAs($employee)
            ->get(route('employee.password.verify'))
            ->assertRedirect(route('two-factor.show'));

        $this->actingAs($employee)
            ->get(route('employee.password.reset'))
            ->assertRedirect(route('two-factor.show'));

        $this->actingAs($employee)
            ->patch(route('employee.password.update'), [
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect(route('two-factor.show'))
            ->assertSessionHasErrors('current_password');

        // Sudah lewat langkah 1, tetapi belum verifikasi OTP -> update tetap ditolak
        $otp = $this->startChangePasswordFlow($employee, 'oldpassword');

        $this->actingAs($employee)
            ->get(route('employee.password.reset'))
            ->assertRedirect(route('two-factor.show'));

        $this->actingAs($employee)
            ->patch(route('employee.password.update'), [
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect(route('two-factor.show'));

        // Setelah verifikasi OTP, validasi panjang & konfirmasi kata sandi baru tetap berlaku
        $this->actingAs($employee)
            ->post(route('employee.password.verify.attempt'), ['otp' => $otp])
            ->assertRedirect(route('two-factor.show'));

        $this->actingAs($employee)
            ->patch(route('employee.password.update'), [
                'password' => 'pendek',
                'password_confirmation' => 'pendek',
            ])
            ->assertSessionHasErrors('password');

        $this->actingAs($employee)
            ->patch(route('employee.password.update'), [
                'password' => 'newpassword123',
                'password_confirmation' => 'tidak-cocok-456',
            ])
            ->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('oldpassword', $employee->fresh()->password));
    }

    public function test_change_password_otp_validation_expiry_and_max_attempts(): void
    {
        Mail::fake();

        $employee = User::factory()->create([
            'role' => 'seeker',
            'password' => Hash::make('oldpassword'),
        ]);

        $otp = $this->startChangePasswordFlow($employee, 'oldpassword');
        $wrongOtp = $otp === '123456' ? '654321' : '123456';

        $this->actingAs($employee)
            ->post(route('employee.password.verify.attempt'), ['otp' => '12ab'])
            ->assertSessionHasErrors('otp');

        $this->actingAs($employee)
            ->post(route('employee.password.verify.attempt'), ['otp' => $wrongOtp])
            ->assertSessionHasErrors('otp');

        $this->assertSame(1, PasswordOtp::where('email', $employee->email)->value('attempts'));

        for ($i = 1; $i < PasswordOtp::MAX_ATTEMPTS; $i++) {
            $this->actingAs($employee)
                ->post(route('employee.password.verify.attempt'), ['otp' => $wrongOtp])
                ->assertSessionHasErrors('otp');
        }

        // Setelah batas salah tercapai, kode asli pun ditolak dan dihapus
        $this->actingAs($employee)
            ->post(route('employee.password.verify.attempt'), ['otp' => $otp])
            ->assertSessionHasErrors('otp');

        $this->assertDatabaseMissing('password_otps', ['email' => $employee->email]);

        // Kirim ulang lalu uji kedaluwarsa
        $this->travel(PasswordOtp::RESEND_COOLDOWN_SECONDS + 1)->seconds();
        $this->actingAs($employee)
            ->post(route('employee.password.resend'))
            ->assertSessionHas('status');

        $freshOtp = null;
        Mail::assertSent(PasswordOtpMail::class, function (PasswordOtpMail $mail) use (&$freshOtp, $employee) {
            $freshOtp = $mail->otp;

            return $mail->hasTo($employee->email);
        });

        $this->travel(PasswordOtp::TTL_MINUTES + 1)->minutes();

        $this->actingAs($employee)
            ->post(route('employee.password.verify.attempt'), ['otp' => $freshOtp])
            ->assertSessionHasErrors('otp');

        $this->assertTrue(Hash::check('oldpassword', $employee->fresh()->password));
    }

    public function test_change_password_resend_respects_cooldown_and_authorization(): void
    {
        Mail::fake();

        $this->post(route('employee.password.start'), ['current_password' => 'anything'])
            ->assertRedirect(route('login'));

        $employer = User::factory()->create([
            'role' => 'employer',
            'password' => Hash::make('oldpassword'),
        ]);
        $this->actingAs($employer)
            ->post(route('employee.password.start'), ['current_password' => 'oldpassword'])
            ->assertForbidden();

        $employee = User::factory()->create([
            'role' => 'seeker',
            'password' => Hash::make('oldpassword'),
        ]);

        $this->startChangePasswordFlow($employee, 'oldpassword');

        $this->actingAs($employee)
            ->post(route('employee.password.resend'))
            ->assertSessionHas('status');

        Mail::assertSentCount(1);

        $this->travel(PasswordOtp::RESEND_COOLDOWN_SECONDS + 1)->seconds();

        $this->actingAs($employee)
            ->post(route('employee.password.resend'))
            ->assertSessionHas('status');

        Mail::assertSentCount(2);
    }

    public function test_start_change_password_returns_error_when_mail_delivery_fails(): void
    {
        $employee = User::factory()->create([
            'role' => 'seeker',
            'password' => Hash::make('oldpassword'),
        ]);

        Exceptions::fake();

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

        $this->actingAs($employee)
            ->from(route('employee.dashboard'))
            ->post(route('employee.password.start'), ['current_password' => 'oldpassword'])
            ->assertRedirect(route('employee.dashboard'))
            ->assertSessionHasErrors('current_password');

        $this->assertDatabaseCount('password_otps', 0);
        Exceptions::assertReported(TransportException::class);
    }

    private function startChangePasswordFlow(User $employee, string $currentPassword): string
    {
        $this->actingAs($employee)
            ->post(route('employee.password.start'), [
                'current_password' => $currentPassword,
            ])
            ->assertRedirect(route('two-factor.show'));

        $otp = null;
        Mail::assertSent(PasswordOtpMail::class, function (PasswordOtpMail $mail) use (&$otp, $employee) {
            $otp = $mail->otp;

            return $mail->hasTo($employee->email) && $mail->purpose === PasswordOtpMail::PURPOSE_CHANGE;
        });

        $this->assertMatchesRegularExpression('/^\d{6}$/', (string) $otp);

        return (string) $otp;
    }

    public function test_employee_can_apply_to_job_from_loker_and_prevents_duplicates(): void
    {
        Storage::fake('local');

        $employer = User::factory()->create(['role' => 'employer']);
        $employee = User::factory()->create(['role' => 'seeker']);

        $jobPost = JobPost::create([
            'user_id' => $employer->id,
            'title' => 'UI/UX Designer',
            'company' => 'PT Kreatif Digital',
            'category' => 'tech',
            'location' => 'Bandung',
            'salary' => 'Rp 9.000.000',
        ]);

        $cvFile = UploadedFile::fake()->create('cv-pelamar.pdf', 250, 'application/pdf');

        $this->actingAs($employee)
            ->post(route('loker.apply', $jobPost), [
                'consent' => '1',
                'name' => $employee->name,
                'email' => $employee->email,
                'phone' => '081298765432',
                'cv' => $cvFile,
            ])
            ->assertRedirect(route('loker'))
            ->assertSessionHas('apply_success');

        $application = Application::first();
        $this->assertNotNull($application);
        $this->assertSame($jobPost->id, $application->job_post_id);
        $this->assertSame($employee->id, $application->user_id);
        $this->assertSame('081298765432', $application->phone);
        $this->assertSame('baru', $application->status);
        Storage::disk('local')->assertExists($application->cv_path);

        // Duplicate application check
        $this->actingAs($employee)
            ->post(route('loker.apply', $jobPost), [
                'consent' => '1',
                'name' => $employee->name,
                'email' => $employee->email,
                'phone' => '081298765432',
                'cv' => UploadedFile::fake()->create('cv-2.pdf', 200, 'application/pdf'),
            ])
            ->assertSessionHas('apply_error');

        $this->assertDatabaseCount('applications', 1);

        // Owner can download CV, another employee gets 403
        $this->actingAs($employee)
            ->get(route('employee.applications.cv', $application))
            ->assertOk();

        $otherEmployee = User::factory()->create(['role' => 'employee']);
        $this->actingAs($otherEmployee)
            ->get(route('employee.applications.cv', $application))
            ->assertForbidden();
    }

    public function test_uploaded_cv_is_stored_on_private_disk_and_served_with_safe_headers(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $employer = User::factory()->create(['role' => 'employer']);
        $employee = User::factory()->create(['role' => 'seeker']);

        $jobPost = JobPost::create([
            'user_id' => $employer->id,
            'title' => 'Data Analyst',
            'company' => 'PT Data Nusantara',
            'category' => 'tech',
            'location' => 'Surabaya',
            'salary' => 'Rp 8.000.000',
        ]);

        $this->actingAs($employee)
            ->post(route('loker.apply', $jobPost), [
                'consent' => '1',
                'name' => $employee->name,
                'email' => $employee->email,
                'phone' => '081200000000',
                'cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHas('apply_success');

        $application = Application::firstOrFail();

        // CV tidak boleh ada di disk publik (yang bisa dibuka lewat /storage/...).
        Storage::disk('local')->assertExists($application->cv_path);
        Storage::disk('public')->assertMissing($application->cv_path);

        $response = $this->actingAs($employee)
            ->get(route('employee.applications.cv', $application))
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
    }

    public function test_database_rejects_duplicate_application_for_same_job_and_user(): void
    {
        $employer = User::factory()->create(['role' => 'employer']);
        $employee = User::factory()->create(['role' => 'seeker']);

        $jobPost = JobPost::create([
            'user_id' => $employer->id,
            'title' => 'QA Engineer',
            'company' => 'PT Mutu Digital',
            'category' => 'tech',
            'location' => 'Medan',
            'salary' => 'Rp 7.000.000',
        ]);

        $attributes = [
            'job_post_id' => $jobPost->id,
            'user_id' => $employee->id,
            'name' => $employee->name,
            'email' => $employee->email,
            'phone' => '081211111111',
            'cv_path' => 'cvs/a.pdf',
            'status' => 'baru',
        ];

        Application::create($attributes);

        $this->expectException(UniqueConstraintViolationException::class);

        Application::create($attributes);
    }

    public function test_login_is_rate_limited_after_five_attempts(): void
    {
        $user = User::factory()->create(['role' => 'seeker']);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.attempt'), [
                'email' => $user->email,
                'password' => 'salah-terus',
            ])->assertSessionHasErrors('email');
        }

        $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'salah-terus',
        ])->assertStatus(429);
    }
}
