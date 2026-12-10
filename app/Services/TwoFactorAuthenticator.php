<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Autentikasi dua faktor (TOTP / Google Authenticator) untuk satu pengguna:
 * penyiapan, konfirmasi, kode pemulihan, penonaktifan, dan verifikasi saat login.
 */
class TwoFactorAuthenticator
{
    public const RECOVERY_CODE_COUNT = 8;

    public const PENDING_SESSION_KEY = 'two_factor_login';

    public const CHALLENGE_TTL_MINUTES = 10;

    public const MAX_CHALLENGE_ATTEMPTS = 5;

    /**
     * Tanpa huruf/angka yang mudah tertukar (0/o, 1/l/i).
     */
    private const RECOVERY_ALPHABET = 'abcdefghjkmnpqrstuvwxyz23456789';

    private const RECOVERY_CODE_LENGTH = 10;

    public function __construct(private readonly Totp $totp) {}

    /**
     * Mulai penyiapan: buat rahasia baru. 2FA belum aktif sampai dikonfirmasi.
     */
    public function beginSetup(User $user): void
    {
        $user->forceFill([
            'two_factor_secret' => $this->totp->generateSecret(),
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
            'two_factor_last_used_step' => null,
        ])->save();
    }

    /**
     * Konfirmasi penyiapan dengan kode dari aplikasi autentikator.
     *
     * @return list<string>|null Kode pemulihan (teks asli, hanya ditampilkan sekali), atau null kalau kode salah.
     */
    public function confirmSetup(User $user, string $code): ?array
    {
        if ($user->two_factor_secret === null || $user->hasTwoFactorEnabled()) {
            return null;
        }

        $step = $this->totp->verify($user->two_factor_secret, $code, now()->timestamp);

        if ($step === null) {
            return null;
        }

        $recoveryCodes = $this->generateRecoveryCodes();

        $user->forceFill([
            'two_factor_confirmed_at' => now(),
            'two_factor_last_used_step' => $step,
            'two_factor_recovery_codes' => $this->hashRecoveryCodes($recoveryCodes),
        ])->save();

        return $recoveryCodes;
    }

    /**
     * Ganti seluruh kode pemulihan; kode lama langsung tidak berlaku.
     *
     * @return list<string>
     */
    public function regenerateRecoveryCodes(User $user): array
    {
        $recoveryCodes = $this->generateRecoveryCodes();

        $user->forceFill([
            'two_factor_recovery_codes' => $this->hashRecoveryCodes($recoveryCodes),
        ])->save();

        return $recoveryCodes;
    }

    /**
     * Nonaktifkan 2FA (atau batalkan penyiapan yang belum selesai).
     */
    public function disable(User $user): void
    {
        $user->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
            'two_factor_last_used_step' => null,
        ])->save();
    }

    /**
     * Periksa kode saat login: 6 angka dari autentikator, atau satu kode pemulihan.
     */
    public function attemptChallenge(User $user, string $code): bool
    {
        if (! $user->hasTwoFactorEnabled()) {
            return false;
        }

        $digits = preg_replace('/\s+/', '', $code) ?? '';

        if (preg_match('/^\d{'.Totp::DIGITS.'}$/', $digits)) {
            return $this->verifyTotp($user, $digits);
        }

        return $this->consumeRecoveryCode($user, $code);
    }

    /**
     * Simpan status "sudah benar email & sandi, tinggal kode 2FA" di sesi.
     * Pengguna belum dianggap login sampai kodenya benar.
     */
    public function startChallenge(Request $request, User $user, string $loginRole, bool $remember): void
    {
        $request->session()->regenerate();
        $request->session()->put(self::PENDING_SESSION_KEY, [
            'user_id' => $user->getKey(),
            'login_role' => $loginRole,
            'remember' => $remember,
            'attempts' => 0,
            'expires_at' => now()->addMinutes(self::CHALLENGE_TTL_MINUTES)->timestamp,
        ]);
    }

    /**
     * @return array{user_id: int, login_role: string, remember: bool, attempts: int, expires_at: int}|null
     */
    public function pendingChallenge(Request $request): ?array
    {
        $pending = $request->session()->get(self::PENDING_SESSION_KEY);

        if (! is_array($pending)
            || ! isset($pending['user_id'], $pending['login_role'], $pending['expires_at'])
            || $pending['expires_at'] <= now()->timestamp) {
            $this->forgetChallenge($request);

            return null;
        }

        return [
            'user_id' => (int) $pending['user_id'],
            'login_role' => (string) $pending['login_role'],
            'remember' => (bool) ($pending['remember'] ?? false),
            'attempts' => (int) ($pending['attempts'] ?? 0),
            'expires_at' => (int) $pending['expires_at'],
        ];
    }

    /**
     * Catat satu percobaan salah dan kembalikan jumlah percobaan sampai sekarang.
     */
    public function recordFailedAttempt(Request $request): int
    {
        $attempts = (int) $request->session()->get(self::PENDING_SESSION_KEY.'.attempts', 0) + 1;

        $request->session()->put(self::PENDING_SESSION_KEY.'.attempts', $attempts);

        return $attempts;
    }

    public function forgetChallenge(Request $request): void
    {
        $request->session()->forget(self::PENDING_SESSION_KEY);
    }

    /**
     * Kode TOTP hanya berlaku sekali: langkah waktu yang sudah dipakai ditolak.
     */
    private function verifyTotp(User $user, string $code): bool
    {
        return DB::transaction(function () use ($user, $code): bool {
            $fresh = $this->lockedUser($user);

            if ($fresh === null || ! $fresh->hasTwoFactorEnabled()) {
                return false;
            }

            $step = $this->totp->verify(
                $fresh->two_factor_secret,
                $code,
                now()->timestamp,
                $fresh->two_factor_last_used_step,
            );

            if ($step === null) {
                return false;
            }

            $fresh->forceFill(['two_factor_last_used_step' => $step])->save();

            return true;
        });
    }

    /**
     * Kode pemulihan sekali pakai: dihapus begitu dipakai.
     */
    private function consumeRecoveryCode(User $user, string $code): bool
    {
        $hash = $this->hashRecoveryCode($code);

        return DB::transaction(function () use ($user, $hash): bool {
            $fresh = $this->lockedUser($user);

            if ($fresh === null) {
                return false;
            }

            $hashes = $fresh->two_factor_recovery_codes ?? [];
            $matchedIndex = null;

            foreach ($hashes as $index => $stored) {
                if (hash_equals((string) $stored, $hash)) {
                    $matchedIndex = $index;
                }
            }

            if ($matchedIndex === null) {
                return false;
            }

            unset($hashes[$matchedIndex]);

            $fresh->forceFill(['two_factor_recovery_codes' => array_values($hashes)])->save();

            return true;
        });
    }

    private function lockedUser(User $user): ?User
    {
        return User::query()->whereKey($user->getKey())->lockForUpdate()->first();
    }

    /**
     * @return list<string> Kode berformat "xxxxx-xxxxx".
     */
    private function generateRecoveryCodes(): array
    {
        $codes = [];
        $maxIndex = strlen(self::RECOVERY_ALPHABET) - 1;

        while (count($codes) < self::RECOVERY_CODE_COUNT) {
            $raw = '';

            for ($i = 0; $i < self::RECOVERY_CODE_LENGTH; $i++) {
                $raw .= self::RECOVERY_ALPHABET[random_int(0, $maxIndex)];
            }

            $codes[$raw] = substr($raw, 0, 5).'-'.substr($raw, 5);
        }

        return array_values($codes);
    }

    /**
     * @param  list<string>  $codes
     * @return list<string>
     */
    private function hashRecoveryCodes(array $codes): array
    {
        return array_map(fn (string $code): string => $this->hashRecoveryCode($code), $codes);
    }

    /**
     * HMAC dengan kunci aplikasi: bocornya tabel users saja tidak cukup untuk
     * menebak kode pemulihan secara offline.
     */
    private function hashRecoveryCode(string $code): string
    {
        $normalized = preg_replace('/[^a-z0-9]/', '', strtolower($code)) ?? '';

        return hash_hmac('sha256', $normalized, (string) config('app.key'));
    }
}
