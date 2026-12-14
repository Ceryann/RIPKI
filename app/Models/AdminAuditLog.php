<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'admin_id',
    'action',
    'target_type',
    'target_id',
    'reason',
    'metadata',
    'ip_address',
    'created_at',
])]
class AdminAuditLog extends Model
{
    public $timestamps = false;

    /**
     * Daftar label aksi moderasi & operasional admin yang tercatat di log audit.
     *
     * @var array<string, string>
     */
    public const ACTION_LABELS = [
        'company.verified' => 'Verifikasi perusahaan',
        'company.rejected' => 'Tolak pengajuan verifikasi perusahaan',
        'company.revoked' => 'Cabut verifikasi perusahaan',
        'user.disabled' => 'Nonaktifkan pengguna',
        'user.enabled' => 'Aktifkan pengguna',
        'job.hidden' => 'Sembunyikan lowongan',
        'job.unhidden' => 'Tampilkan lowongan',
        'job.deleted' => 'Hapus permanen lowongan',
        'report.acted' => 'Tindak laporan',
        'report.dismissed' => 'Tolak laporan',
        'payment.synced' => 'Sinkronisasi transaksi Midtrans',
        'membership.granted' => 'Aktifkan membership manual',
        'membership.revoked' => 'Cabut membership manual',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'created_at' => 'datetime',
        ];
    }

    /**
     * Admin yang melakukan tindakan ini.
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function actionLabel(): string
    {
        return self::ACTION_LABELS[$this->action] ?? $this->action;
    }

    public function actionTone(): string
    {
        return match ($this->action) {
            'company.verified', 'user.enabled', 'job.unhidden', 'membership.granted' => 'green',
            'company.revoked', 'company.rejected', 'user.disabled', 'job.deleted', 'report.acted', 'membership.revoked' => 'red',
            'job.hidden', 'payment.synced' => 'amber',
            default => 'slate',
        };
    }
}
