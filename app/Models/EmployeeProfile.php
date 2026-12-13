<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'user_id',
    'photo_path',
    'bio',
    'about',
    'experiences',
    'educations',
    'certifications',
    'skills',
])]
class EmployeeProfile extends Model
{
    /**
     * Disk privat untuk foto profil dan file sertifikat portofolio.
     */
    public const MEDIA_DISK = 'local';

    protected static function booted(): void
    {
        static::deleting(function (EmployeeProfile $profile): void {
            if ($profile->photo_path) {
                Storage::disk(self::MEDIA_DISK)->delete($profile->photo_path);
            }

            foreach ($profile->certifications ?? [] as $cert) {
                if (! empty($cert['file_path'])) {
                    Storage::disk(self::MEDIA_DISK)->delete($cert['file_path']);
                }
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'experiences' => 'array',
            'educations' => 'array',
            'certifications' => 'array',
            'skills' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
