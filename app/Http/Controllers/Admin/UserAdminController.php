<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobPost;
use App\Models\User;
use App\Services\AdminAuditLogger;
use App\Services\UserSessionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserAdminController extends Controller
{
    public function __construct(
        private readonly UserSessionService $sessions,
        private readonly AdminAuditLogger $audit,
    ) {}

    public function index(Request $request): View
    {
        $q = $request->query('q');
        $q = is_string($q) ? trim($q) : '';

        $role = $request->query('role');
        $role = is_string($role) && in_array($role, ['seeker', 'employer', 'admin'], true) ? $role : '';

        $status = $request->query('status');
        $status = is_string($status) && in_array($status, ['aktif', 'nonaktif'], true) ? $status : '';

        $users = User::query()
            ->when($role === 'seeker', fn ($query) => $query->whereIn('role', ['seeker', 'employee']))
            ->when(in_array($role, ['employer', 'admin'], true), fn ($query) => $query->where('role', $role))
            ->when($status === 'aktif', fn ($query) => $query->whereNull('disabled_at'))
            ->when($status === 'nonaktif', fn ($query) => $query->whereNotNull('disabled_at'))
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $like = '%'.addcslashes($q, '%_\\').'%';
                $w->where('name', 'like', $like)->orWhere('email', 'like', $like);
            }))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.users', [
            'users' => $users,
            'q' => $q,
            'role' => $role,
            'status' => $status,
        ]);
    }

    /**
     * Nonaktifkan akun: sesi dicabut, dan lowongan milik HR ikut disembunyikan.
     */
    public function disable(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user()) || $user->isAdmin()) {
            return back()->withErrors(['user' => 'Akun admin tidak bisa dinonaktifkan dari panel ini.']);
        }

        $data = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ], [
            'reason.required' => 'Tulis alasan penonaktifan akun.',
            'reason.max' => 'Alasan maksimal 255 karakter.',
        ]);

        $user->forceFill([
            'disabled_at' => now(),
            'disabled_reason' => $data['reason'],
        ])->save();
        $this->sessions->revokeAll($user);

        $hiddenJobsCount = 0;

        if ($user->role === 'employer') {
            $hiddenJobsCount = $user->jobPosts()->whereNull('hidden_at')->update([
                'hidden_at' => now(),
                'hidden_reason' => JobPost::HIDDEN_REASON_ACCOUNT_DISABLED,
            ]);
        }

        $this->audit->log(
            $request->user(),
            'user.disabled',
            $user,
            $data['reason'],
            [
                'email' => $user->email,
                'role' => $user->role,
                'hidden_jobs_count' => $hiddenJobsCount,
            ],
            $request,
        );

        return back()->with('status', "Akun {$user->email} dinonaktifkan.");
    }

    /**
     * Aktifkan lagi akun; lowongan yang disembunyikan karena penonaktifan dikembalikan.
     */
    public function enable(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:255'],
        ], [
            'reason.max' => 'Alasan maksimal 255 karakter.',
        ]);

        $user->forceFill([
            'disabled_at' => null,
            'disabled_reason' => null,
        ])->save();

        $restoredJobsCount = 0;

        if ($user->role === 'employer') {
            $restoredJobsCount = $user->jobPosts()
                ->where('hidden_reason', JobPost::HIDDEN_REASON_ACCOUNT_DISABLED)
                ->update(['hidden_at' => null, 'hidden_reason' => null]);
        }

        $this->audit->log(
            $request->user(),
            'user.enabled',
            $user,
            $data['reason'] ?? null,
            [
                'email' => $user->email,
                'role' => $user->role,
                'restored_jobs_count' => $restoredJobsCount,
            ],
            $request,
        );

        return back()->with('status', "Akun {$user->email} diaktifkan kembali.");
    }
}
