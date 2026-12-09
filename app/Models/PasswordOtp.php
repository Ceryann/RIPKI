<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['email', 'code', 'attempts', 'expires_at'])]
class PasswordOtp extends Model
{
    /**
     * Jumlah maksimal salah input sebelum kode dihanguskan.
     */
    public const MAX_ATTEMPTS = 5;

    /**
     * Masa berlaku kode OTP (menit).
     */
    public const TTL_MINUTES = 10;

    /**
     * Jeda minimal sebelum kode baru boleh dikirim ulang (detik).
     */
    public const RESEND_COOLDOWN_SECONDS = 60;

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }
}
