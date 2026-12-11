<?php

namespace App\Services;

use App\Mail\PasswordOtpMail;
use App\Models\PasswordOtp;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

/**
 * Mengelola pengiriman dan verifikasi kode OTP 6 digit untuk reset maupun ubah kata sandi.
 */
class PasswordOtpService
{
    /**
     * Buat dan kirim OTP baru ke email user, sambil menjaga jeda kirim ulang.
     *
     * @return 'sent'|'cooldown'|'failed'
     */
    public function send(User $user, string $purpose = PasswordOtpMail::PURPOSE_RESET): string
    {
        $email = Str::lower($user->email);
        $existing = PasswordOtp::query()->where('email', $email)->first();

        // Kode dibuat kurang dari RESEND_COOLDOWN_SECONDS lalu -> jangan kirim ulang dulu.
        $cooldownEnds = now()->addMinutes(PasswordOtp::TTL_MINUTES)
            ->subSeconds(PasswordOtp::RESEND_COOLDOWN_SECONDS);

        if ($existing !== null && $existing->expires_at->gt($cooldownEnds)) {
            return 'cooldown';
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        try {
            Mail::to($user->email)->send(new PasswordOtpMail(
                otp: $code,
                name: $user->name,
                minutes: PasswordOtp::TTL_MINUTES,
                purpose: $purpose,
            ));
        } catch (Throwable $exception) {
            report($exception);

            return 'failed';
        }

        PasswordOtp::query()->updateOrCreate(
            ['email' => $email],
            [
                'code' => Hash::make($code),
                'attempts' => 0,
                'expires_at' => now()->addMinutes(PasswordOtp::TTL_MINUTES),
            ],
        );

        return 'sent';
    }

    /**
     * Verifikasi kode OTP sekali pakai. Mengembalikan null jika valid, atau pesan error jika gagal.
     */
    public function verify(string $email, string $code): ?string
    {
        $normalizedEmail = Str::lower($email);
        $otp = PasswordOtp::query()->where('email', $normalizedEmail)->first();

        if ($otp === null || $otp->isExpired()) {
            $otp?->delete();

            return 'Kode OTP tidak valid atau sudah kedaluwarsa. Minta kode baru.';
        }

        if ($otp->attempts >= PasswordOtp::MAX_ATTEMPTS) {
            $otp->delete();

            return 'Terlalu banyak percobaan salah. Minta kode baru.';
        }

        if (! Hash::check($code, $otp->code)) {
            $otp->increment('attempts');

            return 'Kode OTP salah.';
        }

        // Kode sekali pakai: hapus setelah berhasil diverifikasi.
        $otp->delete();

        return null;
    }

    /**
     * Samarkan sebagian alamat email untuk ditampilkan ke pengguna.
     */
    public function maskEmail(?string $email): string
    {
        if ($email === null || ! str_contains($email, '@')) {
            return '';
        }

        [$local, $domain] = explode('@', $email, 2);

        return Str::substr($local, 0, 2).str_repeat('*', max(Str::length($local) - 2, 1)).'@'.$domain;
    }
}
