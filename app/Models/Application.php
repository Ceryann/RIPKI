<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable(['job_post_id', 'user_id', 'name', 'email', 'phone', 'cv_path', 'status', 'consented_at'])]
class Application extends Model
{
    /**
     * Disk privat tempat file CV disimpan (tanpa URL publik).
     */
    public const CV_DISK = 'local';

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
}