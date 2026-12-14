<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\TwoFactorAuthenticator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login/daftar.
     */
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->user()) {
            return $this->redirectByRole($request->user());
        }

        return view('login');
    }

    /**
     * Proses login.
     */
    public function login(Request $request, TwoFactorAuthenticator $twoFactor): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Cek email & sandi dulu tanpa login: user dengan 2FA baru boleh login setelah kodenya benar.
        if (! Auth::validate($credentials)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email', 'role', 'mode');
        }

        /** @var User $user */
        $user = Auth::getLastAttempted();

        // Akun yang dinonaktifkan admin tidak boleh masuk (dicek setelah sandi benar
        // supaya status akun tidak bisa ditebak tanpa sandi).
        if ($user->isDisabled()) {
            return back()
                ->withErrors(['email' => 'Akun ini dinonaktifkan oleh admin RIPKI. Hubungi admin bila ini keliru.'])
                ->onlyInput('email', 'role', 'mode');
        }

        $selectedRole = $request->input('role');

        if (is_string($selectedRole) && $selectedRole !== '') {
            if ($user->isAdmin()) {
                if ($selectedRole === 'employer') {
                    return back()
                        ->withErrors(['role' => 'Akun ini adalah akun Admin RIPKI. Silakan masuk melalui formulir login default (bukan tab Penyedia Kerja / HR).'])
                        ->onlyInput('email', 'role', 'mode');
                }
            } else {
                $isSelectedEmployer = $selectedRole === 'employer';
                $isUserEmployer = $user->role === 'employer';

                if ($isSelectedEmployer !== $isUserEmployer) {
                    $message = $isUserEmployer
                        ? 'Akun ini terdaftar sebagai Penyedia Kerja (HR). Silakan masuk melalui tab Penyedia Kerja (HR).'
                        : 'Akun ini terdaftar sebagai Pencari Kerja. Silakan masuk melalui tab Pencari Kerja.';

                    return back()
                        ->withErrors(['role' => $message])
                        ->onlyInput('email', 'role', 'mode');
                }
            }
        }

        if ($user->hasTwoFactorEnabled()) {
            $twoFactor->startChallenge(
                $request,
                $user,
                $user->role === 'employer' ? 'employer' : 'seeker',
                $request->boolean('remember'),
            );

            return redirect()->route('two-factor.challenge');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return $this->redirectByRole($user);
    }

    /**
     * Proses pendaftaran akun baru.
     */
    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['bail', 'required', 'string', 'min:8', Password::defaults()],
            'role' => ['required', Rule::in(['seeker', 'employee', 'employer'])],
            'privacy_consent' => ['accepted'],
        ], [
            'privacy_consent.accepted' => 'Anda harus menyetujui Kebijakan Privasi untuk mendaftar.',
        ]);

        $user = new User(Arr::only($data, ['name', 'email', 'password']));
        $user->role = $data['role'];
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectByRole($user);
    }

    /**
     * Keluar dari akun.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    /**
     * Arahkan user sesuai perannya (pencari kerja, HR, atau admin).
     */
    private function redirectByRole(User $user): RedirectResponse
    {
        return redirect()->route($user->homeRoute());
    }
}
