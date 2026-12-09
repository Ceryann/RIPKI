<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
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
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email', 'role', 'mode');
        }

        $user = $request->user();
        $selectedRole = $request->input('role');

        if (is_string($selectedRole) && $selectedRole !== '') {
            $isSelectedEmployer = $selectedRole === 'employer';
            $isUserEmployer = $user->role === 'employer';

            if ($isSelectedEmployer !== $isUserEmployer) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $message = $isUserEmployer
                    ? 'Akun ini terdaftar sebagai Penyedia Kerja (HR). Silakan masuk melalui tab Penyedia Kerja (HR).'
                    : 'Akun ini terdaftar sebagai Pencari Kerja. Silakan masuk melalui tab Pencari Kerja.';

                return back()
                    ->withErrors(['role' => $message])
                    ->onlyInput('email', 'role', 'mode');
            }
        }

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
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['seeker', 'employee', 'employer'])],
        ]);

        $user = User::create($data);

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
     * Arahkan user sesuai perannya.
     */
    private function redirectByRole(User $user): RedirectResponse
    {
        return redirect()->route($user->role === 'employer' ? 'hr.dashboard' : 'employee.dashboard');
    }
}