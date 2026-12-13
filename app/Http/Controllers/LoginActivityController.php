<?php

namespace App\Http\Controllers;

use App\Services\UserSessionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Halaman keamanan akun: riwayat login, sesi aktif, dan keluar dari perangkat lain.
 * Dipakai bersama oleh pencari kerja, HR, dan admin.
 */
class LoginActivityController extends Controller
{
    public function __construct(private readonly UserSessionService $sessions) {}

    public function show(Request $request): View
    {
        $user = $request->user();

        return view('security.activity', [
            'user' => $user,
            'sessionsSupported' => $this->sessions->isSupported(),
            'sessions' => $this->sessions->activeSessions($user, $request->session()->getId()),
            'activities' => $user->loginActivities()->latest('created_at')->latest('id')->limit(20)->get(),
            'hasPassword' => $user->password !== null,
        ]);
    }

    /**
     * Keluarkan semua perangkat lain; perangkat ini tetap login.
     * Konfirmasi dengan kata sandi (akun Google tanpa sandi: ketik KELUAR).
     */
    public function logoutOthers(Request $request): RedirectResponse
    {
        $user = $request->user();

        $rules = $user->password === null
            ? ['confirmation' => ['required', Rule::in(['KELUAR'])]]
            : ['current_password' => ['required', 'current_password']];

        $request->validateWithBag('logoutOthers', $rules, [
            'current_password.required' => 'Masukkan kata sandi Anda untuk melanjutkan.',
            'current_password.current_password' => 'Kata sandi tidak sesuai.',
            'confirmation.required' => 'Ketik KELUAR untuk mengonfirmasi.',
            'confirmation.in' => 'Ketik KELUAR (huruf besar) untuk mengonfirmasi.',
        ]);

        if (! $this->sessions->isSupported()) {
            return back()->withErrors(['sessions' => 'Fitur ini membutuhkan SESSION_DRIVER=database.']);
        }

        $count = $this->sessions->revokeOthers($user, $request->session()->getId());

        return back()->with('status', $count > 0
            ? "{$count} sesi di perangkat lain telah dikeluarkan."
            : 'Tidak ada sesi lain yang aktif. Cookie "ingat saya" lama tetap sudah dibatalkan.');
    }

    /**
     * Keluarkan satu perangkat tertentu.
     */
    public function revokeSession(Request $request, string $reference): RedirectResponse
    {
        $revoked = $this->sessions->revoke($request->user(), $reference, $request->session()->getId());

        return $revoked
            ? back()->with('status', 'Sesi di perangkat tersebut telah dikeluarkan.')
            : back()->withErrors(['sessions' => 'Sesi tidak ditemukan atau sedang Anda pakai.']);
    }
}
