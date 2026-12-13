<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyVerificationController extends Controller
{
    /**
     * Daftar akun HR beserta status verifikasi perusahaannya.
     */
    public function index(Request $request): View
    {
        $q = $request->query('q');
        $q = is_string($q) ? trim($q) : '';
        $filter = $request->query('filter');
        $filter = in_array($filter, ['verified', 'unverified'], true) ? $filter : '';

        $companies = User::query()
            ->where('role', 'employer')
            ->withCount('jobPosts')
            ->when($filter === 'verified', fn ($query) => $query->whereNotNull('company_verified_at'))
            ->when($filter === 'unverified', fn ($query) => $query->whereNull('company_verified_at'))
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $like = '%'.addcslashes($q, '%_\\').'%';
                $w->where('name', 'like', $like)->orWhere('email', 'like', $like);
            }))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.companies', ['companies' => $companies, 'q' => $q, 'filter' => $filter]);
    }

    public function verify(User $user): RedirectResponse
    {
        abort_unless($user->role === 'employer', 404);

        $user->forceFill(['company_verified_at' => now()])->save();

        return back()->with('status', "{$user->name} ditandai Terverifikasi.");
    }

    public function revoke(User $user): RedirectResponse
    {
        abort_unless($user->role === 'employer', 404);

        $user->forceFill(['company_verified_at' => null])->save();

        return back()->with('status', "Lencana Terverifikasi {$user->name} dicabut.");
    }
}
