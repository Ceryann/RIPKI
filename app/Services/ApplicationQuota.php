<?php

namespace App\Services;

use App\Models\Application;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Kuota lamaran harian non-member, dihitung per perusahaan (bukan per posisi).
 */
class ApplicationQuota
{
    public function limit(): int
    {
        return (int) config('membership.daily_company_limit');
    }

    public function remaining(User $user): int
    {
        return max(0, $this->limit() - $this->companiesToday($user)->count());
    }

    /**
     * Apakah user masih boleh melamar ke perusahaan ini. Perusahaan yang sudah
     * dilamar hari ini tidak memakan kuota lagi.
     */
    public function allows(User $user, string $company): bool
    {
        if ($user->isMember()) {
            return true;
        }

        $companies = $this->companiesToday($user);

        return $companies->contains($this->normalize($company))
            || $companies->count() < $this->limit();
    }

    /**
     * @return Collection<int, string>
     */
    private function companiesToday(User $user): Collection
    {
        $startOfDay = now(config('membership.timezone'))
            ->startOfDay()
            ->setTimezone(config('app.timezone'));

        return Application::query()
            ->join('job_posts', 'job_posts.id', '=', 'applications.job_post_id')
            ->where('applications.user_id', $user->id)
            ->where('applications.created_at', '>=', $startOfDay)
            ->pluck('job_posts.company')
            ->map(fn (string $company) => $this->normalize($company))
            ->unique()
            ->values();
    }

    private function normalize(string $company): string
    {
        return Str::lower(Str::squish($company));
    }
}
