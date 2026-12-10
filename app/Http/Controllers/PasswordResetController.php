<?php

namespace App\Http\Controllers;

use App\Mail\PasswordOtpMail;
use App\Models\PasswordOtp;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

/**
 * Reset kata sandi dengan kode OTP lewat email.
 *
 * Alur: (1) masukkan email -> (2) masukkan kode OTP -> (3) buat sandi baru.
 * Satu controller dipakai oleh dua portal: HR (employer) dan pencari kerja
 * (seeker/employee). Portal ditentukan dari default rute `portal`.
 */
class PasswordResetController extends Controller
{
    private const PORTALS = [
        'hr' => [
            'label' => 'Penyedia Kerja (HR)',
            'roles' => ['employer'],
            'route_prefix' => 'hr.password.',
            'login_role' => 'employer',
        ],
        'employee' => [
            'label' => 'Pencari Kerja',
            'roles' => ['seeker', 'employee'],
            'route_prefix' => 'password.',
            'login_role' => 'seeker',
        ],
    ];

    private const VERIFIED_TTL_MINUTES = 15;

    private const SENT_MESSAGE = 'Jika email terdaftar, kode OTP sudah dikirim. Periksa kotak masuk Anda.';

    /**
     * Langkah 1: form masukkan email.
     */
    public function showRequest(Request $request): View
    {
        return $this->page($request, 'auth.password.request');
    }

    /**
     * Langkah 1: kirim kode OTP ke email (jika terdaftar di portal ini).
     */
    public function sendOtp(Request $request): RedirectResponse
    {
        $portal = $this->portal($request);

        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $email = Str::lower($data['email']);

        $sent = $this->issueOtp($email, $portal);

        if ($sent === 'failed') {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Gagal mengirim email kode OTP. Periksa konfigurasi email atau coba beberapa saat lagi.']);
        }

        $this->rememberFlow($request, $portal, $email);

        // Respons sama untuk email terdaftar maupun tidak, supaya email tidak bisa ditebak.
        return redirect()
            ->route($this->routes($portal)['prefix'].'verify')
            ->with('status', self::SENT_MESSAGE);
    }

    /**
     * Langkah 1 (ulang): kirim ulang kode OTP.
     */
    public function resendOtp(Request $request): RedirectResponse
    {
        $portal = $this->portal($request);
        $email = $this->flowEmail($request, $portal);

        if ($email === null) {
            return $this->backToStart($portal);
        }

        $sent = $this->issueOtp($email, $portal);

        if ($sent === 'failed') {
            return back()->withErrors(['otp' => 'Gagal mengirim ulang email kode OTP. Silakan coba beberapa saat lagi.']);
        }

        $message = $sent === 'cooldown'
            ? 'Tunggu sebentar sebelum meminta kode baru.'
            : self::SENT_MESSAGE;

        return back()->with('status', $message);
    }

    /**
     * Langkah 2: form masukkan kode OTP.
     */
    public function showVerify(Request $request): View|RedirectResponse
    {
        $portal = $this->portal($request);
        $email = $this->flowEmail($request, $portal);

        if ($email === null) {
            return $this->backToStart($portal);
        }

        return $this->page($request, 'auth.password.verify', [
            'maskedEmail' => $this->maskEmail($email),
            'ttl' => PasswordOtp::TTL_MINUTES,
        ]);
    }

    /**
     * Langkah 2: cek kode OTP.
     */
    public function verifyOtp(Request $request): RedirectResponse
    {
        $portal = $this->portal($request);
        $email = $this->flowEmail($request, $portal);

        if ($email === null) {
            return $this->backToStart($portal);
        }

        $data = $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits' => 'Kode OTP terdiri dari 6 angka.',
        ]);

        $otp = PasswordOtp::query()->where('email', $email)->first();

        if ($otp === null || $otp->isExpired()) {
            $otp?->delete();

            return back()->withErrors(['otp' => 'Kode OTP tidak valid atau sudah kedaluwarsa. Minta kode baru.']);
        }

        if ($otp->attempts >= PasswordOtp::MAX_ATTEMPTS) {
            $otp->delete();

            return back()->withErrors(['otp' => 'Terlalu banyak percobaan salah. Minta kode baru.']);
        }

        if (! Hash::check($data['otp'], $otp->code)) {
            $otp->increment('attempts');

            return back()->withErrors(['otp' => 'Kode OTP salah.']);
        }

        // Kode sekali pakai: hapus, lalu izinkan langkah 3 untuk sementara waktu.
        $otp->delete();

        $request->session()->put('password_reset.verified_until', now()->addMinutes(self::VERIFIED_TTL_MINUTES)->timestamp);
        $request->session()->regenerate();

        return redirect()->route($this->routes($portal)['prefix'].'reset');
    }

    /**
     * Langkah 3: form sandi baru (hanya setelah OTP benar).
     */
    public function showReset(Request $request): View|RedirectResponse
    {
        $portal = $this->portal($request);

        if (! $this->isVerified($request, $portal)) {
            return $this->backToStart($portal);
        }

        return $this->page($request, 'auth.password.reset', [
            'maskedEmail' => $this->maskEmail($this->flowEmail($request, $portal)),
        ]);
    }

    /**
     * Langkah 3: simpan sandi baru.
     */
    public function resetPassword(Request $request): RedirectResponse
    {
        $portal = $this->portal($request);

        if (! $this->isVerified($request, $portal)) {
            return $this->backToStart($portal);
        }

        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $email = $this->flowEmail($request, $portal);
        $user = $this->findUser($email, $portal);

        if ($user === null) {
            return $this->backToStart($portal);
        }

        // Cast `hashed` pada model User yang meng-hash sandi.
        $user->forceFill([
            'password' => $data['password'],
            'remember_token' => Str::random(60),
        ])->save();

        // Keluarkan sesi lain yang masih aktif dengan sandi lama.
        DB::table('sessions')->where('user_id', $user->id)->delete();

        $this->forgetFlow($request);

        return redirect()
            ->route('login', ['role' => self::PORTALS[$portal]['login_role']])
            ->with('status', 'Kata sandi berhasil diubah. Silakan masuk dengan sandi baru.');
    }

    /* ------------------------------------------------------------------ */

    /**
     * Buat dan kirim OTP baru kalau akun ada di portal ini.
     *
     * @return 'sent'|'cooldown'|'skipped'|'failed'
     */
    private function issueOtp(string $email, string $portal): string
    {
        $user = $this->findUser($email, $portal);

        if ($user === null) {
            return 'skipped';
        }

        $existing = PasswordOtp::query()->where('email', $email)->first();

        // Kode dibuat kurang dari RESEND_COOLDOWN_SECONDS lalu -> jangan kirim ulang dulu.
        $cooldownEnds = now()->addMinutes(PasswordOtp::TTL_MINUTES)
            ->subSeconds(PasswordOtp::RESEND_COOLDOWN_SECONDS);

        if ($existing !== null && $existing->expires_at->gt($cooldownEnds)) {
            return 'cooldown';
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        try {
            Mail::to($user->email)->send(new PasswordOtpMail($code, $user->name));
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

    private function findUser(?string $email, string $portal): ?User
    {
        if ($email === null) {
            return null;
        }

        return User::query()
            ->where('email', $email)
            ->whereIn('role', self::PORTALS[$portal]['roles'])
            ->first();
    }

    private function portal(Request $request): string
    {
        $portal = $request->route('portal');

        abort_unless(is_string($portal) && isset(self::PORTALS[$portal]), 404);

        return $portal;
    }

    /**
     * @return array{prefix: string}
     */
    private function routes(string $portal): array
    {
        return ['prefix' => self::PORTALS[$portal]['route_prefix']];
    }

    private function rememberFlow(Request $request, string $portal, string $email): void
    {
        $request->session()->forget('password_reset.verified_until');
        $request->session()->put('password_reset.portal', $portal);
        $request->session()->put('password_reset.email', $email);
    }

    private function flowEmail(Request $request, string $portal): ?string
    {
        if ($request->session()->get('password_reset.portal') !== $portal) {
            return null;
        }

        $email = $request->session()->get('password_reset.email');

        return is_string($email) ? $email : null;
    }

    private function isVerified(Request $request, string $portal): bool
    {
        if ($this->flowEmail($request, $portal) === null) {
            return false;
        }

        $until = $request->session()->get('password_reset.verified_until');

        return is_int($until) && $until > now()->timestamp;
    }

    private function forgetFlow(Request $request): void
    {
        $request->session()->forget('password_reset');
        $request->session()->regenerate();
    }

    private function backToStart(string $portal): RedirectResponse
    {
        return redirect()
            ->route($this->routes($portal)['prefix'].'request')
            ->withErrors(['email' => 'Sesi reset sandi tidak ditemukan atau sudah habis. Mulai lagi dari awal.']);
    }

    private function maskEmail(?string $email): string
    {
        if ($email === null || ! str_contains($email, '@')) {
            return '';
        }

        [$local, $domain] = explode('@', $email, 2);

        return Str::substr($local, 0, 2).str_repeat('*', max(Str::length($local) - 2, 1)).'@'.$domain;
    }

    /**
     * @param  array<string, mixed>  $extra
     */
    private function page(Request $request, string $view, array $extra = []): View
    {
        $portal = $this->portal($request);
        $prefix = self::PORTALS[$portal]['route_prefix'];

        return view($view, $extra + [
            'portal' => $portal,
            'portalLabel' => self::PORTALS[$portal]['label'],
            'routePrefix' => $prefix,
            'loginRole' => self::PORTALS[$portal]['login_role'],
            'email' => $request->session()->get('password_reset.email'),
        ]);
    }
}
