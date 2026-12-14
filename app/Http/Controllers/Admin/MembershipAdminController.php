<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AdminAuditLogger;
use App\Services\EmployerResponsiveness;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MembershipAdminController extends Controller
{
    public function __construct(
        private readonly EmployerResponsiveness $responsiveness,
        private readonly AdminAuditLogger $audit,
    ) {}

    /**
     * Daftar status membership pengguna non-admin serta pantauan responsivitas HR untuk Bagian ACD.
     */
    public function index(Request $request): View
    {
        $membership = $request->query('membership');
        $membership = is_string($membership) && in_array($membership, ['member', 'free'], true) ? $membership : '';

        $role = $request->query('role');
        $role = is_string($role) && in_array($role, ['seeker', 'employer'], true) ? $role : '';

        $q = $request->query('q');
        $q = is_string($q) ? trim($q) : '';

        $users = User::query()
            ->whereNotIn('role', ['admin'])
            ->when($membership === 'member', fn ($query) => $query->whereNotNull('member_since'))
            ->when($membership === 'free', fn ($query) => $query->whereNull('member_since'))
            ->when($role === 'seeker', fn ($query) => $query->whereIn('role', ['seeker', 'employee']))
            ->when($role === 'employer', fn ($query) => $query->where('role', 'employer'))
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q): void {
                $like = '%'.addcslashes($q, '%_\\').'%';
                $w->where('name', 'like', $like)->orWhere('email', 'like', $like);
            }))
            ->orderByDesc('member_since')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $activeMembersCount = User::query()
            ->whereNotIn('role', ['admin'])
            ->whereNotNull('member_since')
            ->count();

        $freeUsersCount = User::query()
            ->whereNotIn('role', ['admin'])
            ->whereNull('member_since')
            ->count();

        $employersWithApplications = User::query()
            ->where('role', 'employer')
            ->whereHas('jobPosts.applications')
            ->get(['id', 'name', 'email', 'company_verified_at']);

        $reports = $this->responsiveness->forEmployers($employersWithApplications->pluck('id')->all());

        $slowEmployers = $employersWithApplications
            ->map(function (User $employer) use ($reports): array {
                $report = $reports->get($employer->id);

                return [
                    'employer' => $employer,
                    'report' => $report,
                ];
            })
            ->filter(fn (array $item): bool => ($item['report']['low_response'] ?? false) || ($item['report']['blocked'] ?? false))
            ->sortByDesc(fn (array $item): array => [
                $item['report']['blocked'] ? 1 : 0,
                $item['report']['overdue'],
            ])
            ->values();

        return view('admin.memberships', [
            'users' => $users,
            'membership' => $membership,
            'role' => $role,
            'q' => $q,
            'activeMembersCount' => $activeMembersCount,
            'freeUsersCount' => $freeUsersCount,
            'slowEmployers' => $slowEmployers,
        ]);
    }

    /**
     * Aktifkan membership pengguna secara manual oleh Bagian ACD.
     */
    public function grant(Request $request, User $user): RedirectResponse
    {
        abort_if($user->isAdmin(), 404);

        $data = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ], [
            'reason.required' => 'Tulis alasan aktivasi membership manual.',
            'reason.max' => 'Alasan maksimal 255 karakter.',
        ]);

        if (! $user->isMember()) {
            $user->forceFill(['member_since' => now()])->save();
        }

        $this->audit->log(
            $request->user(),
            'membership.granted',
            $user,
            $data['reason'],
            [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
            $request,
        );

        return back()->with('status', "Membership {$user->email} berhasil diaktifkan.");
    }

    /**
     * Cabut status membership pengguna secara manual oleh Bagian ACD.
     */
    public function revoke(Request $request, User $user): RedirectResponse
    {
        abort_if($user->isAdmin(), 404);

        $data = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ], [
            'reason.required' => 'Tulis alasan pencabutan membership.',
            'reason.max' => 'Alasan maksimal 255 karakter.',
        ]);

        $user->forceFill(['member_since' => null])->save();

        $this->audit->log(
            $request->user(),
            'membership.revoked',
            $user,
            $data['reason'],
            [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
            $request,
        );

        return back()->with('status', "Membership {$user->email} dicabut.");
    }
}
