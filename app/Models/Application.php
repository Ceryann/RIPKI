<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable(['job_post_id', 'user_id', 'name', 'email', 'phone', 'cv_path', 'status', 'consented_at'])]
class Application extends Model
{
    /**
     * Disk privat tempat file CV disimpan (tanpa URL publik).
     */
    public const CV_DISK = 'local';

    /**
     * Tahap seleksi yang bisa dipilih HR. Lamaran baru berstatus `baru`.
     */
    public const STATUSES = [
        'diproses' => 'Diproses',
        'wawancara' => 'Wawancara',
        'diterima' => 'Diterima',
        'ditolak' => 'Ditolak',
    ];

    /**
     * CV belum dibuka HR melewati tenggat.
     */
    public function isOverdue(): bool
    {
        return $this->viewed_at === null
            && $this->created_at !== null
            && $this->created_at->lt(now()->subDays((int) config('hiring.unopened_days')));
    }

    /**
     * Label status untuk ditampilkan: Terkirim, CV dibuka, lalu tahap seleksi.
     */
    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ($this->viewed_at ? 'CV dibuka' : 'Terkirim');
    }

    /**
     * Hapus file CV bersama barisnya supaya tidak ada file yatim.
     * Catatan: hanya berlaku bila dihapus lewat model, bukan query massal.
     */
    protected static function booted(): void
    {
        static::deleting(function (Application $application) {
            if ($application->cv_path) {
                Storage::disk(self::CV_DISK)->delete($application->cv_path);
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'consented_at' => 'datetime',
            'viewed_at' => 'datetime',
        ];
    }

    /**
     * Lowongan yang dilamar.
     */
    public function jobPost(): BelongsTo
    {
        return $this->belongsTo(JobPost::class);
    }

    /**
     * Akun pelamar (bisa kosong kalau user dihapus).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Jadwal wawancara untuk lamaran ini (baris dihapus oleh cascade database).
     */
    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class);
    }

    /**
     * Percakapan HR dan pelamar untuk lamaran ini.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(ApplicationMessage::class);
    }

    public function statusTone(): string
    {
        return match ($this->status) {
            'baru' => 'blue',
            'diproses', 'wawancara' => 'amber',
            'diterima' => 'green',
            'ditolak' => 'red',
            default => 'slate',
        };
    }
}
