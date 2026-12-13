<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'job_post_id',
    'user_id',
    'reason',
    'detail',
    'details',
    'status',
    'handled_by',
    'handled_at',
    'admin_note',
])]
class JobReport extends Model
{
    public const STATUS_NEW = 'baru';

    public const STATUS_ACTED = 'ditindak';

    public const STATUS_DISMISSED = 'ditolak';

    public const STATUS_LABELS = [
        self::STATUS_NEW => 'Baru',
        self::STATUS_ACTED => 'Ditindak',
        self::STATUS_DISMISSED => 'Ditolak',
    ];

    /** Alasan yang bisa dipilih pelapor. */
    public const REASONS = [
        'penipuan' => 'Penipuan atau meminta uang/biaya',
        'pungutan' => 'Meminta uang atau pembayaran',
        'palsu' => 'Perusahaan atau lowongan diduga palsu',
        'menyesatkan' => 'Informasi gaji atau pekerjaan menyesatkan',
        'diskriminatif' => 'Diskriminatif atau melanggar hukum',
        'data' => 'Meminta data pribadi yang tidak wajar',
        'lainnya' => 'Lainnya',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'dismissed_at' => 'datetime',
            'handled_at' => 'datetime',
        ];
    }

    public function jobPost(): BelongsTo
    {
        return $this->belongsTo(JobPost::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function reasonLabel(): string
    {
        return self::REASONS[$this->reason] ?? $this->reason;
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function statusTone(): string
    {
        return match ($this->status) {
            self::STATUS_NEW => 'amber',
            self::STATUS_ACTED => 'green',
            default => 'slate',
        };
    }
}
