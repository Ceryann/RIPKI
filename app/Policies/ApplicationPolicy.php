<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    /**
     * HR pemilik lowongan: boleh mengelola lamaran (status, wawancara, CV).
     */
    public function manage(User $user, Application $application): bool
    {
        return $user->role === 'employer'
            && $application->jobPost?->user_id === $user->id;
    }

    /**
     * Dua pihak dalam lamaran ini: HR pemilik lowongan dan pelamarnya.
     */
    public function converse(User $user, Application $application): bool
    {
        if ($this->manage($user, $application)) {
            return true;
        }

        return in_array($user->role, ['seeker', 'employee'], true)
            && $application->user_id === $user->id;
    }
}
