<?php

namespace App\Listeners;

use App\Models\LoginActivity;
use App\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Str;

class RecordLoginActivity
{
    /**
     * Hanya login yang disengaja (lewat form, Google, atau kode 2FA) yang dicatat.
     * Pemulihan sesi dari cookie "ingat saya" juga memicu event Login, tapi bukan login baru.
     */
    private const ROUTE_METHODS = [
        'login.attempt' => 'sandi',
        'register' => 'daftar',
        'google.callback' => 'google',
        'two-factor.challenge.attempt' => 'dua-langkah',
    ];

    public function handle(Login $event): void
    {
        $request = request();
        $method = self::ROUTE_METHODS[$request->route()?->getName() ?? ''] ?? null;

        if ($method === null || ! $event->user instanceof User) {
            return;
        }

        LoginActivity::create([
            'user_id' => $event->user->getKey(),
            'method' => $method,
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 500, ''),
        ]);
    }
}
