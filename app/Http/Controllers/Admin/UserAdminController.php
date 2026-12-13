<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobPost;
use App\Models\User;
use App\Services\UserSessionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserAdminController extends Controller
{
    public function __construct(private readonly UserSessionService $sessions) {}

    public function index(Request $request): View
    {
        $q = $request->query('q');
        $q = is_string($q) ? trim($q) : '';

        $role = $request->query('role');
        $role = is_string($role) && in_array($role, ['seeker', 'employer', 'admin'], true) ? $role : '';

        $users = User::query()
            ->when($role === 'seeker', fn ($query) => $query->whereIn('role', ['seeker', 'employee']))
            ->when(in_array($role, ['employer', 'admin'], true), fn ($query) => $query->where('role', $role))
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $like = '%'.addcslashes($q, '%_\\').'%';
                $w->where('name', 'like', $like)->orWhere('email', 'like', $like);
            }))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.users', ['users' => $users, 'q' => $q, 'role' => $role]);
    }

    /**
     * Nonaktifkan akun: sesi dicabut, dan lowongan milik HR ikut disembunyikan.
     */
    public function disable(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user()) || $user->isAdmin()) {
            return back()->withErrors(['user' => 'Akun admin tidak bisa dinonaktifkan dari panel ini.']);
        }

        $user->forceFill(['disabled_at' => now()])->save();
        $this->sessions->revokeAll($user);

        if ($user->role === 'employer') {
            $user->jobPosts()->whereNull('hidden_at')->update([
                'hidden_at' => now(),
                'hidden_reason' => JobPost::HIDDEN_REASON_ACCOUNT_DISABLED,
            ]);
        }

        return back()->with('status', "Akun {$user->email} dinonaktifkan.");
    }

    /**
     * Aktifkan lagi akun; lowongan yang disembunyikan karena penonaktifan dikembalikan.
     */
    public function enable(User $user): RedirectResponse
    {
        $user->forceFill(['disabled_at' => null])->save();

        if ($user->role === 'employer') {
            $user->jobPosts()
                ->where('hidden_reason', JobPost::HIDDEN_REASON_ACCOUNT_DISABLED)
                ->update(['hidden_at' => null, 'hidden_reason' => null]);
        }

        return back()->with('status', "Akun {$user->email} diaktifkan kembali.");
    }
}
