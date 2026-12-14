<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\TwoFactorAuthenticator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    /**
     * Arahkan ke halaman persetujuan Google (peran dibawa lewat session).
     */
    public function redirect(Request $request): RedirectResponse
    {
        $role = $request->query('role') === 'employer' ? 'employer' : 'seeker';
        $request->session()->put('google_role', $role);

        return Socialite::driver('google')->redirect();
    }

    /**
     * Terima balasan Google, lalu login atau buat akun baru.
     */
    public function callback(Request $request, TwoFactorAuthenticator $twoFactor): RedirectResponse
    {
        $role = $request->session()->pull('google_role', 'seeker');

        $fail = fn (string $message) => redirect()
            ->route('login', ['role' => $role])
            ->withErrors(['email' => $message]);

        if ($request->has('error')) {
            return $fail('Login dengan Google dibatalkan.');
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            report($e);

            // Saat APP_DEBUG=true tampilkan penyebab aslinya (hanya untuk development)
            return $fail(config('app.debug')
                ? 'Login Google gagal: '.class_basename($e).' — '.$e->getMessage()
                : 'Login dengan Google gagal. Silakan coba lagi.');
        }

        $raw = $googleUser->user;
        $emailVerified = (bool) ($raw['email_verified'] ?? $raw['verified_email'] ?? false);

        if (! $googleUser->getEmail() || ! $emailVerified) {
            return $fail('Email akun Google ini belum terverifikasi.');
        }

        $user = User::where('google_id', $googleUser->getId())->first()
            ?? User::where('email', $googleUser->getEmail())->first();

        if ($user) {
            if ($user->isAdmin()) {
                return $fail('Akun admin tidak dapat masuk menggunakan Google. Silakan masuk dengan email dan kata sandi.');
            }

            if ($user->isDisabled()) {
                return $fail('Akun ini dinonaktifkan oleh admin RIPKI. Hubungi admin bila ini keliru.');
            }

            // Peran akun harus sesuai tab yang dipilih (sama seperti login biasa)
            if (($role === 'employer') !== ($user->role === 'employer')) {
                return $fail($user->role === 'employer'
                    ? 'Akun ini terdaftar sebagai Penyedia Kerja (HR). Silakan masuk melalui tab Penyedia Kerja (HR).'
                    : 'Akun ini terdaftar sebagai Pencari Kerja. Silakan masuk melalui tab Pencari Kerja.');
            }

            // Tautkan akun lama (daftar manual) ke akun Google yang emailnya sama
            if (! $user->google_id) {
                $user->google_id = $googleUser->getId();
            }
        } else {
            $user = new User([
                'name' => $googleUser->getName() ?: $googleUser->getEmail(),
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
            ]);
            $user->role = $role;
        }

        if (! $user->email_verified_at) {
            $user->email_verified_at = now();
        }

        $user->save();

        if ($user->hasTwoFactorEnabled()) {
            $twoFactor->startChallenge(
                $request,
                $user,
                $user->role === 'employer' ? 'employer' : 'seeker',
                true,
            );

            return redirect()->route('two-factor.challenge');
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route($user->homeRoute());
    }
}
