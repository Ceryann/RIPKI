<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\TwoFactorAuthenticator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Langkah kedua login untuk user yang mengaktifkan 2FA: kode dari Google
 * Authenticator atau salah satu kode pemulihan. User baru dianggap login
 * setelah kodenya benar.
 */
class TwoFactorChallengeController extends Controller
{
    public function __construct(private readonly TwoFactorAuthenticator $twoFactor) {}

    /**
     * Tampilkan form kode 2FA.
     */
    public function show(Request $request): View|RedirectResponse
    {
        $pending = $this->twoFactor->pendingChallenge($request);

        if ($pending === null) {
            return $this->backToLogin('seeker', 'Sesi verifikasi sudah habis. Silakan masuk lagi.');
        }

        return view('two-factor.challenge', ['loginRole' => $pending['login_role']]);
    }

    /**
     * Periksa kode lalu selesaikan login.
     */
    public function verify(Request $request): RedirectResponse
    {
        $pending = $this->twoFactor->pendingChallenge($request);

        if ($pending === null) {
            return $this->backToLogin('seeker', 'Sesi verifikasi sudah habis. Silakan masuk lagi.');
        }

        $data = $request->validate([
            'code' => ['required', 'string', 'max:32'],
        ], [
            'code.required' => 'Kode wajib diisi.',
        ]);

        $user = User::query()->find($pending['user_id']);

        if ($user === null || ! $user->hasTwoFactorEnabled()) {
            $this->twoFactor->forgetChallenge($request);

            return $this->backToLogin($pending['login_role'], 'Sesi verifikasi tidak valid. Silakan masuk lagi.');
        }

        if (! $this->twoFactor->attemptChallenge($user, $data['code'])) {
            if ($this->twoFactor->recordFailedAttempt($request) >= TwoFactorAuthenticator::MAX_CHALLENGE_ATTEMPTS) {
                $this->twoFactor->forgetChallenge($request);

                return $this->backToLogin($pending['login_role'], 'Terlalu banyak kode salah. Silakan masuk lagi.');
            }

            return back()->withErrors(['code' => 'Kode salah atau sudah kedaluwarsa.']);
        }

        $this->twoFactor->forgetChallenge($request);

        Auth::login($user, $pending['remember']);
        $request->session()->regenerate();

        return redirect()->route($user->role === 'employer' ? 'hr.dashboard' : 'employee.dashboard');
    }

    private function backToLogin(string $loginRole, string $message): RedirectResponse
    {
        return redirect()
            ->route('login', ['role' => $loginRole])
            ->withErrors(['email' => $message]);
    }
}
