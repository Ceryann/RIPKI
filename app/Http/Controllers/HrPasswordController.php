<?php

namespace App\Http\Controllers;

use App\Mail\PasswordOtpMail;
use App\Models\PasswordOtp;
use App\Services\PasswordOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class HrPasswordController extends Controller
{
    private const VERIFIED_TTL_MINUTES = 15;

    /**
     * Satu halaman untuk semua langkah. Langkah ditentukan dari status sesi.
     */
    public function show(Request $request, PasswordOtpService $otpService): View
    {
        $step = match (true) {
            $this->isVerified($request) => 'reset',
            $this->hasStarted($request) => 'verify',
            default => 'current',
        };

        return view('hr.ganti-sandi', [
            'step' => $step,
            'maskedEmail' => $otpService->maskEmail($request->user()->email),
            'ttl' => PasswordOtp::TTL_MINUTES,
        ]);
    }

    /**
     * Langkah 1: cek kata sandi saat ini, lalu kirim OTP.
     */
    public function start(Request $request, PasswordOtpService $otpService): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
        ]);

        $user = $request->user();
        $result = $otpService->send($user, PasswordOtpMail::PURPOSE_CHANGE);

        if ($result === 'failed') {
            return back()->withErrors([
                'current_password' => 'Gagal mengirim email kode OTP. Periksa konfigurasi email atau coba beberapa saat lagi.',
            ]);
        }

        $request->session()->forget('hr_password_change');
        $request->session()->put('hr_password_change.user_id', $user->id);
        $request->session()->put(
            'hr_password_change.started_until',
            now()->addMinutes(PasswordOtp::TTL_MINUTES + 5)->timestamp,
        );

        $message = $result === 'cooldown'
            ? 'Gunakan kode OTP yang baru saja dikirim atau tunggu sebentar untuk meminta kode baru.'
            : 'Kode OTP sudah dikirim ke email Anda. Periksa kotak masuk Anda.';

        return redirect()
            ->route('hr.ganti-sandi.show')
            ->with('status', $message);
    }

    /**
     * Langkah 2: verifikasi kode OTP.
     */
    public function verify(Request $request, PasswordOtpService $otpService): RedirectResponse
    {
        if (! $this->hasStarted($request)) {
            return $this->backToStart();
        }

        $data = $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits' => 'Kode OTP terdiri dari 6 angka.',
        ]);

        $error = $otpService->verify($request->user()->email, $data['otp']);

        if ($error !== null) {
            return back()->withErrors(['otp' => $error]);
        }

        $request->session()->put(
            'hr_password_change.verified_until',
            now()->addMinutes(self::VERIFIED_TTL_MINUTES)->timestamp,
        );
        $request->session()->regenerate();

        return redirect()->route('hr.ganti-sandi.show');
    }

    /**
     * Langkah 2 (ulang): kirim ulang OTP.
     */
    public function resend(Request $request, PasswordOtpService $otpService): RedirectResponse
    {
        if (! $this->hasStarted($request)) {
            return $this->backToStart();
        }

        $result = $otpService->send($request->user(), PasswordOtpMail::PURPOSE_CHANGE);

        if ($result === 'failed') {
            return back()->withErrors([
                'otp' => 'Gagal mengirim ulang email kode OTP. Silakan coba beberapa saat lagi.',
            ]);
        }

        $message = $result === 'cooldown'
            ? 'Tunggu sebentar sebelum meminta kode baru.'
            : 'Kode OTP baru sudah dikirim ke email Anda.';

        return back()->with('status', $message);
    }

    /**
     * Langkah 3: simpan kata sandi baru.
     */
    public function update(Request $request): RedirectResponse
    {
        if (! $this->isVerified($request)) {
            return $this->backToStart();
        }

        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $request->user()->update([
            'password' => Hash::make($data['password']),
        ]);

        // Keluarkan sesi lain yang masih memakai sandi lama.
        DB::table('sessions')
            ->where('user_id', $request->user()->id)
            ->where('id', '!=', $request->session()->getId())
            ->delete();

        $request->session()->forget('hr_password_change');
        $request->session()->regenerate();

        return redirect()
            ->route('hr.dashboard')
            ->with('password_status', 'Kata sandi berhasil diperbarui.');
    }

    private function hasStarted(Request $request): bool
    {
        $until = $request->session()->get('hr_password_change.started_until');

        return $request->session()->get('hr_password_change.user_id') === $request->user()?->id
            && is_int($until)
            && $until > now()->timestamp;
    }

    private function isVerified(Request $request): bool
    {
        if (! $this->hasStarted($request)) {
            return false;
        }

        $until = $request->session()->get('hr_password_change.verified_until');

        return is_int($until) && $until > now()->timestamp;
    }

    private function backToStart(): RedirectResponse
    {
        return redirect()
            ->route('hr.ganti-sandi.show')
            ->withErrors(['current_password' => 'Mulai ulang dari langkah pertama: masukkan kata sandi saat ini.']);
    }
}
