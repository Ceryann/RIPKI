<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'application_id',
    'scheduled_at',
    'duration_minutes',
    'mode',
    'location',
    'note',
    'status',
    'response_note',
    'responded_at',
    'reminder_sent_at',
])]
class Interview extends Model
{
    public const STATUS_PROPOSED = 'diusulkan';

    public const STATUS_CONFIRMED = 'dikonfirmasi';

    public const STATUS_DECLINED = 'ditolak';

    public const STATUS_CANCELLED = 'dibatalkan';

    public const STATUS_DONE = 'selesai';

    /** Jadwal yang masih berjalan: hanya satu per lamaran. */
    public const ACTIVE_STATUSES = [self::STATUS_PROPOSED, self::STATUS_CONFIRMED];

    public const STATUS_LABELS = [
        self::STATUS_PROPOSED => 'Menunggu konfirmasi',
        self::STATUS_CONFIRMED => 'Dikonfirmasi',
        self::STATUS_DECLINED => 'Ditolak pelamar',
        self::STATUS_CANCELLED => 'Dibatalkan',
        self::STATUS_DONE => 'Selesai',
    ];

    public const MODES = [
        'online' => 'Online (video call)',
        'onsite' => 'Tatap muka (di lokasi)',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'responded_at' => 'datetime',
            'reminder_sent_at' => 'datetime',
            'duration_minutes' => 'integer',
        ];
    }

    /**
     * Lamaran yang diwawancarai.
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', self::ACTIVE_STATUSES);
    }

    public function isActive(): bool
    {
        return in_array($this->status, self::ACTIVE_STATUSES, true);
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function statusTone(): string
    {
        return match ($this->status) {
            self::STATUS_PROPOSED => 'amber',
            self::STATUS_CONFIRMED => 'green',
            self::STATUS_DECLINED, self::STATUS_CANCELLED => 'red',
            default => 'slate',
        };
    }

    public function modeLabel(): string
    {
        return self::MODES[$this->mode] ?? $this->mode;
    }

    /**
     * Waktu wawancara dalam bahasa Indonesia, mengikuti zona waktu aplikasi.
     */
    public function scheduleLabel(): string
    {
        return $this->scheduled_at->copy()->locale('id')->translatedFormat('l, d F Y, H:i');
    }

    /**
     * Lokasi yang berupa tautan http(s) (untuk wawancara online), selain itu null.
     */
    public function locationUrl(): ?string
    {
        return preg_match('#^https?://#i', $this->location) === 1 ? $this->location : null;
    }
}
