<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'method', 'ip_address', 'user_agent'])]
class LoginActivity extends Model
{
    use Prunable;

    public const UPDATED_AT = null;

    public const RETENTION_DAYS = 90;

    public const METHOD_LABELS = [
        'sandi' => 'Email & kata sandi',
        'google' => 'Akun Google',
        'dua-langkah' => 'Email, kata sandi & kode 2FA',
        'daftar' => 'Pendaftaran akun baru',
    ];

    /**
     * Dipangkas oleh `php artisan model:prune` (dijadwalkan harian).
     */
    public function prunable(): Builder
    {
        return static::query()->where('created_at', '<', now()->subDays(self::RETENTION_DAYS));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function methodLabel(): string
    {
        return self::METHOD_LABELS[$this->method] ?? $this->method;
    }
}
