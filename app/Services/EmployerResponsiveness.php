<?php

namespace App\Services;

use App\Models\Application;
use Illuminate\Support\Collection;

/**
 * Rapor HR: seberapa sering dan seberapa cepat CV pelamar dibuka.
 * Lamaran yang masih baru dan belum dibuka tidak ikut dinilai, supaya HR tidak
 * dirugikan hanya karena ada lamaran yang baru masuk.
 */
class EmployerResponsiveness
{
    /**
     * @param  array<int, int>  $employerIds
     * @return Collection<int, array{overdue: int, rated: bool, open_rate: int|null, average_days: int|null, low_response: bool, blocked: bool}>
     */
    public function forEmployers(array $employerIds): Collection
    {
        $applications = Application::query()
            ->join('job_posts', 'job_posts.id', '=', 'applications.job_post_id')
            ->whereIn('job_posts.user_id', $employerIds)
            ->get(['applications.created_at', 'applications.viewed_at', 'job_posts.user_id as employer_id'])
            ->groupBy('employer_id');

        return collect($employerIds)
            ->unique()
            ->mapWithKeys(fn (int $id) => [$id => $this->summarize($applications->get($id, collect()))]);
    }

    /**
     * @return array{overdue: int, rated: bool, open_rate: int|null, average_days: int|null, low_response: bool, blocked: bool}
     */
    public function for(int $employerId): array
    {
        return $this->forEmployers([$employerId])->get($employerId);
    }

    /**
     * @param  Collection<int, Application>  $applications
     * @return array{overdue: int, rated: bool, open_rate: int|null, average_days: int|null, low_response: bool, blocked: bool}
     */
    private function summarize(Collection $applications): array
    {
        $opened = $applications->filter(fn (Application $application) => $application->viewed_at !== null);
        $overdue = $applications->filter(fn (Application $application) => $application->isOverdue())->count();
        $total = $opened->count() + $overdue;
        $rated = $total >= (int) config('hiring.rating_min_applications');

        return [
            'overdue' => $overdue,
            'rated' => $rated,
            'open_rate' => $rated ? (int) round($opened->count() / $total * 100) : null,
            'average_days' => $rated && $opened->isNotEmpty()
                ? (int) round($opened->avg(fn (Application $application) => $application->created_at->diffInDays($application->viewed_at, true)))
                : null,
            'low_response' => $overdue >= (int) config('hiring.low_response_overdue'),
            'blocked' => $overdue >= (int) config('hiring.block_posting_overdue'),
        ];
    }
}
