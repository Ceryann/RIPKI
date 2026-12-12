<?php

namespace App\Models;

use App\Services\JobRegionResolver;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
     * Lowongan yang dibuat lewat seeder/tinker/admin cukup mengisi `location`;
     * wilayah peta diturunkan otomatis. Data yang sudah diisi HR tidak ditimpa.
     */
    protected static function booted(): void
    {
        static::saving(function (JobPost $job): void {
            if (filled($job->island) && filled($job->province) && filled($job->city)) {
                return;
            }

            $region = app(JobRegionResolver::class)->resolve($job->location);

            if ($region !== null) {
                $job->fill($region);
            }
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
