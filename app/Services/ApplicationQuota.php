<?php

namespace App\Services;

use App\Models\Application;
use App\Models\User;

/**
 * Kuota lamaran harian non-member, dihitung per lowongan berbeda.
 */
class ApplicationQuota
{
    public function limit(): int
    {
        return (int) config('membership.daily_job_limit');
    }

    public function remaining(User $user): int
    {
        return max(0, $this->limit() - $this->usedToday($user));
    }

    /**
     * Apakah user masih boleh melamar lowongan baru hari ini.
     */
    public function allows(User $user): bool
    {
        if ($user->isMember()) {
            return true;
        }

        return $this->usedToday($user) < $this->limit();
    }

    private function usedToday(User $user): int
    {
        $startOfDay = now(config('membership.timezone'))
            ->startOfDay()
            ->setTimezone(config('app.timezone'));

        return Application::query()
            ->where('user_id', $user->id)
            ->where('created_at', '>=', $startOfDay)
            ->distinct('job_post_id')
            ->count('job_post_id');
    }
}
