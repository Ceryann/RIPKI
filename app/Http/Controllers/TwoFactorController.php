<?php

namespace App\Http\Controllers;

use App\Models\PasswordOtp;
use App\Services\PasswordOtpService;
use App\Services\Totp;
use App\Services\TwoFactorAuthenticator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Pengaturan autentikasi dua faktor (Google Authenticator) untuk user yang sudah login.
 * Dipakai bersama oleh pencari kerja dan HR; fitur ini opsional.
 *
 * Alur: aktifkan (buat kunci) -> tambahkan ke aplikasi -> konfirmasi dengan kode 6 angka.
 */
class TwoFactorController extends Controller
{
    public function __construct(
        private readonly TwoFactorAuthenticator $twoFactor,
        private readonly Totp $totp,
    ) {}

    /**
     * Tampilkan status 2FA dan langkah penyiapan yang sedang berjalan.
     * Untuk HR dan pencari kerja, halaman ini juga memuat alur ganti kata sandi (Keamanan Akun terpadu).
     */
    public function show(Request $request, PasswordOtpService $otpService): View
    {
        $user = $request->user();
        $setupSecret = $user->hasTwoFactorEnabled() ? null : $user->two_factor_secret;
        $isEmployer = $user->role === 'employer';
        $isEmployee = in_array($user->role, ['seeker', 'employee'], true);
        $showPasswordSection = $isEmployer || $isEmployee;

        $passwordStep = match (true) {
            $isEmployer => HrPasswordController::stepFor($request),
            $isEmployee => EmployeeController::passwordStepFor($request),
            default => null,
        };

        $passwordRoutes = $isEmployer
            ? [
                'start' => 'hr.ganti-sandi.start',
                'verify' => 'hr.ganti-sandi.verify',
                'resend' => 'hr.ganti-sandi.resend',
                'update' => 'hr.ganti-sandi.update',
            ]
            : [
                'start' => 'employee.password.start',
                'verify' => 'employee.password.verify.attempt',
                'resend' => 'employee.password.resend',
                'update' => 'employee.password.update',
            ];

        return view('two-factor.settings', [
            'user' => $user,
            'enabled' => $user->hasTwoFactorEnabled(),
            'setupSecret' => $setupSecret === null ? null : $this->totp->formatSecret($setupSecret),
            'setupUri' => $setupSecret === null
                ? null
                : $this->totp->provisioningUri((string) config('app.name'), $user->email, $setupSecret),
            'recoveryCodes' => session('two_factor_recovery_codes'),
            'remainingRecoveryCodes' => $user->remainingRecoveryCodes(),
            'showPasswordSection' => $showPasswordSection,
            'passwordStep' => $passwordStep,
            'passwordRoutes' => $passwordRoutes,
            'maskedEmail' => $showPasswordSection ? $otpService->maskEmail($user->email) : null,
            'otpTtl' => PasswordOtp::TTL_MINUTES,
        ]);
    }

    /**
     * Mulai penyiapan: buat kunci baru (belum aktif sampai dikonfirmasi).
     */
    public function enable(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasTwoFactorEnabled()) {
            return redirect()->route('two-factor.show');
        }

        $this->twoFactor->beginSetup($user);

        return redirect()->route('two-factor.show');
    }

    /**
     * Konfirmasi penyiapan dengan kode dari aplikasi autentikator.
     */
    public function confirm(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20'],
        ], [
            'code.required' => 'Kode dari aplikasi autentikator wajib diisi.',
        ]);

        $recoveryCodes = $this->twoFactor->confirmSetup($request->user(), $data['code']);

        if ($recoveryCodes === null) {
            return back()->withErrors(['code' => 'Kode salah atau sudah kedaluwarsa. Periksa jam di ponsel Anda lalu coba lagi.']);
        }

        return redirect()
            ->route('two-factor.show')
            ->with('two_factor_status', 'Autentikasi dua faktor berhasil diaktifkan.')
            ->with('two_factor_recovery_codes', $recoveryCodes);
    }

    /**
     * Batalkan penyiapan yang belum selesai.
     */
    public function cancel(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->hasTwoFactorEnabled()) {
            $this->twoFactor->disable($user);
        }

        return redirect()->route('two-factor.show');
    }

    /**
     * Buat ulang kode pemulihan (kode lama tidak berlaku lagi).
     */
    public function regenerateRecoveryCodes(Request $request): RedirectResponse
    {
        $request->validateWithBag('recovery', [
            'current_password' => ['required', 'current_password'],
        ], $this->passwordMessages());

        $user = $request->user();

        abort_unless($user->hasTwoFactorEnabled(), 404);

        return redirect()
            ->route('two-factor.show')
            ->with('two_factor_status', 'Kode pemulihan baru sudah dibuat. Kode yang lama tidak berlaku lagi.')
            ->with('two_factor_recovery_codes', $this->twoFactor->regenerateRecoveryCodes($user));
    }

    /**
     * Nonaktifkan 2FA setelah konfirmasi kata sandi.
     */
    public function disable(Request $request): RedirectResponse
    {
        $request->validateWithBag('disable', [
            'current_password' => ['required', 'current_password'],
        ], $this->passwordMessages());

        $this->twoFactor->disable($request->user());

        return redirect()
            ->route('two-factor.show')
            ->with('two_factor_status', 'Autentikasi dua faktor dinonaktifkan.');
    }

    /**
     * @return array<string, string>
     */
    private function passwordMessages(): array
    {
        return [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
        ];
    }
}
