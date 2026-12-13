<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Membaca dan mencabut sesi login aktif milik satu akun.
 * Hanya bekerja bila SESSION_DRIVER=database (bawaan proyek ini).
 */
class UserSessionService
{
    public function isSupported(): bool
    {
        return config('session.driver') === 'database';
    }

    /**
     * Sesi yang belum kedaluwarsa, terbaru lebih dulu. `ref` adalah hash id sesi
     * supaya id asli tidak pernah muncul di halaman atau URL.
     *
     * @return Collection<int, array{ref: string, ip: ?string, device: string, last_active: Carbon, current: bool}>
     */
    public function activeSessions(User $user, string $currentSessionId): Collection
    {
        if (! $this->isSupported()) {
            return collect();
        }

        $oldestAllowed = now()->timestamp - ((int) config('session.lifetime', 120) * 60);

        return $this->table()
            ->where('user_id', $user->getKey())
            ->where('last_activity', '>=', $oldestAllowed)
            ->orderByDesc('last_activity')
            ->get(['id', 'ip_address', 'user_agent', 'last_activity'])
            ->map(fn ($row) => [
                'ref' => $this->reference($row->id),
                'ip' => $row->ip_address,
                'device' => $this->describeAgent((string) $row->user_agent),
                'last_active' => Carbon::createFromTimestamp((int) $row->last_activity),
                'current' => $row->id === $currentSessionId,
            ]);
    }

    /**
     * Cabut satu sesi berdasarkan `ref`. Sesi yang sedang dipakai tidak boleh dicabut di sini.
     */
    public function revoke(User $user, string $reference, string $currentSessionId): bool
    {
        if (! $this->isSupported()) {
            return false;
        }

        $sessionId = $this->table()
            ->where('user_id', $user->getKey())
            ->pluck('id')
            ->first(fn (string $id) => hash_equals($this->reference($id), $reference));

        if ($sessionId === null || $sessionId === $currentSessionId) {
            return false;
        }

        return $this->table()->where('id', $sessionId)->delete() > 0;
    }

    /**
     * Keluarkan semua perangkat lain. Token "ingat saya" diganti supaya cookie lama tidak berlaku.
     */
    public function revokeOthers(User $user, string $currentSessionId): int
    {
        $this->rotateRememberToken($user);

        if (! $this->isSupported()) {
            return 0;
        }

        return $this->table()
            ->where('user_id', $user->getKey())
            ->where('id', '!=', $currentSessionId)
            ->delete();
    }

    /**
     * Keluarkan akun dari semua perangkat (dipakai saat admin menonaktifkan akun).
     */
    public function revokeAll(User $user): int
    {
        $this->rotateRememberToken($user);

        if (! $this->isSupported()) {
            return 0;
        }

        return $this->table()->where('user_id', $user->getKey())->delete();
    }

    private function rotateRememberToken(User $user): void
    {
        $user->forceFill(['remember_token' => Str::random(60)])->save();
    }

    private function table(): Builder
    {
        return DB::connection(config('session.connection'))
            ->table(config('session.table', 'sessions'));
    }

    private function reference(string $sessionId): string
    {
        return hash('sha256', $sessionId);
    }

    private function describeAgent(string $agent): string
    {
        $browser = match (true) {
            str_contains($agent, 'Edg/') => 'Edge',
            str_contains($agent, 'OPR/') => 'Opera',
            str_contains($agent, 'Firefox/') => 'Firefox',
            str_contains($agent, 'Chrome/') => 'Chrome',
            str_contains($agent, 'Safari/') => 'Safari',
            default => 'Browser lain',
        };

        $system = match (true) {
            str_contains($agent, 'Android') => 'Android',
            str_contains($agent, 'iPhone'), str_contains($agent, 'iPad') => 'iOS',
            str_contains($agent, 'Windows') => 'Windows',
            str_contains($agent, 'Mac OS X') => 'macOS',
            str_contains($agent, 'Linux') => 'Linux',
            default => 'perangkat tidak dikenal',
        };

        return $browser.' di '.$system;
    }
}
