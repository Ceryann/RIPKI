<?php

namespace App\Models;

use App\Services\JobImageResolver;
use App\Services\JobRegionResolver;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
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
     * Alasan yang dipakai saat lowongan disembunyikan karena akun HR-nya dinonaktifkan.
     * Dipakai juga untuk memulihkannya saat akun diaktifkan lagi.
     */
    public const HIDDEN_REASON_ACCOUNT_DISABLED = 'Akun penyedia kerja dinonaktifkan';

    /** Disk & folder untuk gambar sampul lowongan yang diunggah HR. */
    public const IMAGE_DISK = 'local';

    public const IMAGE_DIR = 'job-images';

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
        // dan gambar sampul lowongan dibersihkan di sini sebelum lowongan dihapus.
        static::deleting(function (JobPost $jobPost): void {
            $jobPost->applications()->pluck('cv_path')->each(
                fn (?string $path) => $path ? Storage::disk(Application::CV_DISK)->delete($path) : null
            );

            $rawImage = $jobPost->getRawOriginal('image_url');
            if (is_string($rawImage) && str_starts_with($rawImage, self::IMAGE_DIR.'/')) {
                Storage::disk(self::IMAGE_DISK)->delete($rawImage);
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
            'hidden_at' => 'datetime',
        ];
    }

    /**
     * Gambar lowongan. Kalau `image_url` kosong, dipakai ilustrasi bawaan yang
     * cocok dengan bidang kerjanya; nilai di database tidak diubah.
     *
     * @return Attribute<string, never>
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(function (?string $value, array $attributes): string {
            if (filled($value)) {
                if (str_starts_with($value, self::IMAGE_DIR.'/')) {
                    return route('loker.image', ['filename' => basename($value)]);
                }

                return $value;
            }

            return app(JobImageResolver::class)->resolve(
                $attributes['title'] ?? null,
                $attributes['company'] ?? null,
                $attributes['category'] ?? null,
            );
        });
    }

    /**
     * Ilustrasi bawaan yang cocok dengan bidang lowongan (dipakai juga untuk fallback onerror).
     */
    public function defaultImageUrl(): string
    {
        return app(JobImageResolver::class)->resolve(
            $this->title,
            $this->company,
            $this->category,
        );
    }

    /**
     * Employer (user) yang membuat lowongan ini.
     */
    public function employer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Laporan pelamar yang belum ditinjau atau belum dinyatakan tidak terbukti.
     */
    public function openReports(): HasMany
    {
        return $this->hasMany(JobReport::class)->whereNull('dismissed_at');
    }

    /**
     * Lowongan yang tidak sedang disembunyikan moderator, laporan,
     * maupun penuh karena batas pelamar HR non-member.
     */
    #[Scope]
    protected function visible(Builder $query): void
    {
        $maxFreeApplicants = (int) config('membership.hr_max_applicants_per_job');

        $query->whereNull('hidden_at')
            ->has('openReports', '<', (int) config('hiring.report_hide_threshold'))
            ->where(function (Builder $q) use ($maxFreeApplicants): void {
                $q->whereNull('user_id')
                    ->orWhereHas('employer', fn (Builder $employer) => $employer->whereNotNull('member_since'))
                    ->orHas('applications', '<', $maxFreeApplicants);
            });
    }

    /**
     * Apakah lowongan milik HR non-member ini sudah mencapai batas pelamar (80).
     */
    public function hasReachedFreeApplicantLimit(): bool
    {
        if ($this->user_id === null) {
            return false;
        }

        $employer = $this->relationLoaded('employer')
            ? $this->employer
            : $this->employer()->first(['id', 'member_since']);

        if ($employer === null || $employer->isMember()) {
            return false;
        }

        $count = isset($this->applications_count)
            ? (int) $this->applications_count
            : $this->applications()->count();

        return $count >= (int) config('membership.hr_max_applicants_per_job');
    }

    /**
     * Apakah lowongan disembunyikan oleh moderator atau sementara karena laporan.
     */
    public function isHidden(): bool
    {
        return $this->hidden_at !== null
            || $this->openReports()->count() >= (int) config('hiring.report_hide_threshold');
    }

    /**
     * Lamaran yang masuk ke lowongan ini.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    /**
     * Laporan pencari kerja atas lowongan ini.
     */
    public function reports(): HasMany
    {
        return $this->hasMany(JobReport::class);
    }
}
