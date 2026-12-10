<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\Totp;
use App\Services\TwoFactorAuthenticator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class TwoFactorAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private const SECRET = 'JBSWY3DPEHPK3PXP';

    protected function setUp(): void
    {
        parent::setUp();

        // Waktu dibekukan di tengah langkah 30 detik agar kode TOTP stabil selama test.
        $this->travelTo(Carbon::create(2026, 12, 10, 12, 0, 10));
    }

    private function totp(): Totp
    {
        return app(Totp::class);
    }

    private function twoFactor(): TwoFactorAuthenticator
    {
        return app(TwoFactorAuthenticator::class);
    }

    private function currentCode(?string $secret = null): string
    {
        return $this->totp()->codeAt($secret ?? self::SECRET, now()->timestamp);
    }

    /**
     * Kode 6 angka yang pasti tidak berlaku pada langkah waktu saat ini (termasuk toleransi).
     */
    private function wrongCode(?string $secret = null): string
    {
        $valid = array_map(
            fn (int $offset): string => $this->totp()->codeAt($secret ?? self::SECRET, now()->timestamp + $offset),
            [-30, 0, 30],
        );

        foreach (['000000', '111111', '222222'] as $candidate) {
            if (! in_array($candidate, $valid, true)) {
                return $candidate;
            }
        }

        $this->fail('Tidak ada kode salah yang bisa dipakai.');
    }

    private function seekerWithTwoFactor(string $role = 'seeker'): User
    {
        return User::factory()->create([
            'role' => $role,
            'password' => Hash::make('password123'),
            'two_factor_secret' => self::SECRET,
            'two_factor_confirmed_at' => now(),
        ]);
    }

    private function attemptLogin(User $user, string $portalRole = 'seeker'): TestResponse
    {
        return $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'password123',
            'role' => $portalRole,
        ]);
    }

    public function test_guest_cannot_open_two_factor_settings(): void
    {
        $this->get(route('two-factor.show'))->assertRedirect(route('login'));
        $this->post(route('two-factor.enable'))->assertRedirect(route('login'));
    }

    public function test_seeker_and_employer_can_open_two_factor_settings(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'seeker']))
            ->get(route('two-factor.show'))
            ->assertOk()
            ->assertSee('Aktifkan Autentikasi Dua Faktor');

        $this->actingAs(User::factory()->create(['role' => 'employer']))
            ->get(route('two-factor.show'))
            ->assertOk()
            ->assertSee('Aktifkan Autentikasi Dua Faktor');
    }

    public function test_enabling_creates_an_encrypted_secret_but_stays_inactive_until_confirmed(): void
    {
        $user = User::factory()->create(['role' => 'seeker']);

        $this->actingAs($user)
            ->post(route('two-factor.enable'))
            ->assertRedirect(route('two-factor.show'));

        $user->refresh();

        $this->assertNotNull($user->two_factor_secret);
        $this->assertNull($user->two_factor_confirmed_at);
        $this->assertFalse($user->hasTwoFactorEnabled());
        $this->assertNotSame(
            $user->two_factor_secret,
            DB::table('users')->where('id', $user->id)->value('two_factor_secret'),
        );

        $this->get(route('two-factor.show'))
            ->assertOk()
            ->assertSee($this->totp()->formatSecret($user->two_factor_secret))
            ->assertSee('otpauth://totp/', false);
    }

    public function test_confirming_with_a_valid_code_activates_two_factor_and_shows_recovery_codes_once(): void
    {
        $user = User::factory()->create(['role' => 'seeker']);

        $this->actingAs($user)->post(route('two-factor.enable'));
        $secret = $user->fresh()->two_factor_secret;

        $this->post(route('two-factor.confirm'), ['code' => $this->currentCode($secret)])
            ->assertRedirect(route('two-factor.show'))
            ->assertSessionHas('two_factor_recovery_codes');

        $codes = session('two_factor_recovery_codes');

        $this->assertCount(TwoFactorAuthenticator::RECOVERY_CODE_COUNT, $codes);
        $this->assertTrue($user->fresh()->hasTwoFactorEnabled());
        $this->assertSame(TwoFactorAuthenticator::RECOVERY_CODE_COUNT, $user->fresh()->remainingRecoveryCodes());

        // Kode pemulihan tidak disimpan sebagai teks asli.
        $this->assertStringNotContainsString(
            str_replace('-', '', $codes[0]),
            (string) DB::table('users')->where('id', $user->id)->value('two_factor_recovery_codes'),
        );

        $this->get(route('two-factor.show'))->assertOk()->assertSee($codes[0]);
        $this->get(route('two-factor.show'))->assertOk()->assertDontSee($codes[0]);
    }

    public function test_confirming_with_a_wrong_code_keeps_two_factor_inactive(): void
    {
        $user = User::factory()->create(['role' => 'seeker']);

        $this->actingAs($user)->post(route('two-factor.enable'));
        $secret = $user->fresh()->two_factor_secret;

        $this->post(route('two-factor.confirm'), ['code' => $this->wrongCode($secret)])
            ->assertSessionHasErrors('code');

        $this->assertFalse($user->fresh()->hasTwoFactorEnabled());
    }

    public function test_cancelling_an_unfinished_setup_removes_the_secret(): void
    {
        $user = User::factory()->create(['role' => 'seeker']);

        $this->actingAs($user)->post(route('two-factor.enable'));
        $this->post(route('two-factor.cancel'))->assertRedirect(route('two-factor.show'));

        $this->assertNull($user->fresh()->two_factor_secret);
    }

    public function test_cancel_does_not_disable_an_already_active_two_factor(): void
    {
        $user = $this->seekerWithTwoFactor();

        $this->actingAs($user)->post(route('two-factor.cancel'));

        $this->assertTrue($user->fresh()->hasTwoFactorEnabled());
    }

    public function test_user_with_unfinished_setup_logs_in_without_a_challenge(): void
    {
        $user = User::factory()->create([
            'role' => 'seeker',
            'password' => Hash::make('password123'),
            'two_factor_secret' => self::SECRET,
            'two_factor_confirmed_at' => null,
        ]);

        $this->attemptLogin($user)->assertRedirect(route('employee.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_with_two_factor_requires_a_code_before_signing_in(): void
    {
        $user = $this->seekerWithTwoFactor();

        $this->attemptLogin($user)->assertRedirect(route('two-factor.challenge'));
        $this->assertGuest();

        $this->get(route('employee.dashboard'))->assertRedirect(route('login'));
        $this->get(route('two-factor.challenge'))->assertOk()->assertSee('Verifikasi Dua Langkah');

        $this->post(route('two-factor.challenge.attempt'), ['code' => $this->currentCode()])
            ->assertRedirect(route('employee.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_employer_with_two_factor_lands_on_the_hr_dashboard(): void
    {
        $employer = $this->seekerWithTwoFactor('employer');

        $this->attemptLogin($employer, 'employer')->assertRedirect(route('two-factor.challenge'));

        $this->post(route('two-factor.challenge.attempt'), ['code' => $this->currentCode()])
            ->assertRedirect(route('hr.dashboard'));

        $this->assertAuthenticatedAs($employer);
    }

    public function test_wrong_portal_tab_is_rejected_before_any_challenge_starts(): void
    {
        $employer = $this->seekerWithTwoFactor('employer');

        $this->attemptLogin($employer, 'seeker')
            ->assertSessionHasErrors('role')
            ->assertSessionMissing(TwoFactorAuthenticator::PENDING_SESSION_KEY);

        $this->assertGuest();
    }

    public function test_wrong_password_never_starts_a_challenge(): void
    {
        $user = $this->seekerWithTwoFactor();

        $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'salah-sandi',
            'role' => 'seeker',
        ])->assertSessionHasErrors('email')
            ->assertSessionMissing(TwoFactorAuthenticator::PENDING_SESSION_KEY);

        $this->assertGuest();
    }

    public function test_wrong_code_is_rejected_and_user_stays_a_guest(): void
    {
        $user = $this->seekerWithTwoFactor();

        $this->attemptLogin($user);

        $this->post(route('two-factor.challenge.attempt'), ['code' => $this->wrongCode()])
            ->assertSessionHasErrors('code');

        $this->assertGuest();
    }

    public function test_challenge_is_cancelled_after_too_many_wrong_codes(): void
    {
        $user = $this->seekerWithTwoFactor();

        $this->attemptLogin($user);

        for ($i = 1; $i < TwoFactorAuthenticator::MAX_CHALLENGE_ATTEMPTS; $i++) {
            $this->post(route('two-factor.challenge.attempt'), ['code' => $this->wrongCode()])
                ->assertSessionHasErrors('code');
        }

        $this->post(route('two-factor.challenge.attempt'), ['code' => $this->wrongCode()])
            ->assertRedirect(route('login', ['role' => 'seeker']));

        // Kode yang benar pun tidak bisa dipakai lagi: harus login dari awal.
        $this->post(route('two-factor.challenge.attempt'), ['code' => $this->currentCode()])
            ->assertRedirect(route('login', ['role' => 'seeker']));

        $this->assertGuest();
    }

    public function test_a_totp_code_cannot_be_used_twice(): void
    {
        $user = $this->seekerWithTwoFactor();
        $code = $this->currentCode();

        $this->attemptLogin($user);
        $this->post(route('two-factor.challenge.attempt'), ['code' => $code])
            ->assertRedirect(route('employee.dashboard'));

        $this->post(route('logout'));

        $this->attemptLogin($user)->assertRedirect(route('two-factor.challenge'));
        $this->post(route('two-factor.challenge.attempt'), ['code' => $code])
            ->assertSessionHasErrors('code');

        $this->assertGuest();
    }

    public function test_recovery_code_signs_in_once_and_accepts_loose_formatting(): void
    {
        $user = $this->seekerWithTwoFactor();
        $codes = $this->twoFactor()->regenerateRecoveryCodes($user);

        $this->attemptLogin($user);
        $this->post(route('two-factor.challenge.attempt'), ['code' => strtoupper(str_replace('-', '', $codes[0]))])
            ->assertRedirect(route('employee.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertSame(TwoFactorAuthenticator::RECOVERY_CODE_COUNT - 1, $user->fresh()->remainingRecoveryCodes());

        $this->post(route('logout'));

        $this->attemptLogin($user);
        $this->post(route('two-factor.challenge.attempt'), ['code' => $codes[0]])
            ->assertSessionHasErrors('code');

        $this->assertGuest();
    }

    public function test_challenge_page_requires_a_pending_login(): void
    {
        $this->get(route('two-factor.challenge'))->assertRedirect(route('login', ['role' => 'seeker']));

        $this->post(route('two-factor.challenge.attempt'), ['code' => $this->currentCode()])
            ->assertRedirect(route('login', ['role' => 'seeker']));

        $this->assertGuest();
    }

    public function test_pending_challenge_expires(): void
    {
        $user = $this->seekerWithTwoFactor();

        $this->attemptLogin($user);

        $this->travel(TwoFactorAuthenticator::CHALLENGE_TTL_MINUTES + 1)->minutes();

        $this->get(route('two-factor.challenge'))->assertRedirect(route('login', ['role' => 'seeker']));
    }

    public function test_disabling_requires_the_current_password(): void
    {
        $user = $this->seekerWithTwoFactor();

        $this->actingAs($user)
            ->delete(route('two-factor.disable'), ['current_password' => 'salah-sandi'])
            ->assertSessionHasErrors('current_password', errorBag: 'disable');

        $this->assertTrue($user->fresh()->hasTwoFactorEnabled());

        $this->delete(route('two-factor.disable'), ['current_password' => 'password123'])
            ->assertRedirect(route('two-factor.show'));

        $user->refresh();

        $this->assertFalse($user->hasTwoFactorEnabled());
        $this->assertNull($user->two_factor_secret);
        $this->assertNull($user->two_factor_recovery_codes);
    }

    public function test_login_after_disabling_goes_straight_to_the_dashboard(): void
    {
        $user = $this->seekerWithTwoFactor();

        $this->actingAs($user)->delete(route('two-factor.disable'), ['current_password' => 'password123']);
        $this->post(route('logout'));

        $this->attemptLogin($user)->assertRedirect(route('employee.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_regenerating_recovery_codes_invalidates_the_old_ones(): void
    {
        $user = $this->seekerWithTwoFactor();
        $oldCodes = $this->twoFactor()->regenerateRecoveryCodes($user);

        $this->actingAs($user)
            ->post(route('two-factor.recovery-codes'), ['current_password' => 'salah-sandi'])
            ->assertSessionHasErrors('current_password', errorBag: 'recovery');

        $this->post(route('two-factor.recovery-codes'), ['current_password' => 'password123'])
            ->assertRedirect(route('two-factor.show'))
            ->assertSessionHas('two_factor_recovery_codes');

        $newCodes = session('two_factor_recovery_codes');

        $this->assertCount(TwoFactorAuthenticator::RECOVERY_CODE_COUNT, $newCodes);
        $this->assertFalse($this->twoFactor()->attemptChallenge($user->fresh(), $oldCodes[0]));
        $this->assertTrue($this->twoFactor()->attemptChallenge($user->fresh(), $newCodes[0]));
    }

    public function test_secret_and_recovery_codes_are_hidden_from_serialization(): void
    {
        $user = $this->seekerWithTwoFactor();
        $this->twoFactor()->regenerateRecoveryCodes($user);

        $array = $user->fresh()->toArray();

        $this->assertArrayNotHasKey('two_factor_secret', $array);
        $this->assertArrayNotHasKey('two_factor_recovery_codes', $array);
    }

    public function test_navbar_links_to_the_security_settings(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'employer']))
            ->get(route('two-factor.show'))
            ->assertSee('Keamanan Akun (2FA)');
    }
}
