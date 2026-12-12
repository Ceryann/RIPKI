<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable(['user_id', 'title', 'company', 'category', 'location', 'island', 'province', 'city', 'address', 'latitude', 'longitude', 'salary', 'badge', 'job_type', 'perk', 'image_url', 'description'])]
class JobPost extends Model
{
    /**
     * Baris lamaran dihapus oleh cascade database (tanpa event model), jadi file CV-nya
     * dibersihkan di sini sebelum lowongan dihapus.
     */
    protected static function booted(): void
    {
        static::deleting(function (JobPost $jobPost) {
            $jobPost->applications()->pluck('cv_path')->each(
                fn (?string $path) => $path ? Storage::disk(Application::CV_DISK)->delete($path) : null
            );
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    /**
     * Employer (user) yang membuat lowongan ini.
     */
    public function employer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Lamaran yang masuk ke lowongan ini.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}
