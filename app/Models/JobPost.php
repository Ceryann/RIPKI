<?php

namespace App\Models;

use App\Services\JobRegionResolver;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'user_id',
    'title',
    'company',
    'category',
    'location',
    'island',
    'province',
    'city',
    'address',
    'latitude',
    'longitude',
    'salary',
    'badge',
    'job_type',
    'perk',
    'image_url',
    'description',
    'education',
    'experience',
    'responsibilities',
    'requirements',
    'benefits',
    'apply_url',
    'apply_note',
])]
class JobPost extends Model
{
    /**
     * Daftarkan hook model untuk resolusi wilayah otomatis dan pembersihan CV saat lowongan dihapus.
     */
    protected static function booted(): void
    {
        // Lowongan yang dibuat lewat seeder/tinker/admin cukup mengisi `location`;
        // wilayah peta diturunkan otomatis. Data yang sudah diisi HR tidak ditimpa.
        static::saving(function (JobPost $job): void {
            if (filled($job->island) && filled($job->province) && filled($job->city)) {
                return;
            }

            $region = app(JobRegionResolver::class)->resolve($job->location);

            if ($region !== null) {
                $job->fill($region);
            }
        });

        // Baris lamaran dihapus oleh cascade database (tanpa event model), jadi file CV-nya
        // dibersihkan di sini sebelum lowongan dihapus.
        static::deleting(function (JobPost $jobPost): void {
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
            'responsibilities' => 'array',
            'requirements' => 'array',
            'benefits' => 'array',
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
