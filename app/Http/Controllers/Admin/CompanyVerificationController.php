<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AdminAuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyVerificationController extends Controller
{
    public function __construct(private readonly AdminAuditLogger $audit) {}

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
            ->with('verifiedBy:id,name')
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

    public function verify(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === 'employer', 404);

        $data = $request->validate([
            'note' => ['nullable', 'string', 'max:255'],
        ], [
            'note.max' => 'Catatan verifikasi maksimal 255 karakter.',
        ]);

        $user->forceFill([
            'company_verified_at' => now(),
            'company_verified_by' => $request->user()->id,
            'company_verification_note' => $data['note'] ?? null,
        ])->save();

        $this->audit->log(
            $request->user(),
            'company.verified',
            $user,
            $data['note'] ?? null,
            [
                'name' => $user->name,
                'email' => $user->email,
            ],
            $request,
        );

        return back()->with('status', "{$user->name} ditandai Terverifikasi.");
    }

    public function revoke(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === 'employer', 404);

        $data = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ], [
            'reason.required' => 'Tulis alasan pencabutan verifikasi perusahaan.',
            'reason.max' => 'Alasan maksimal 255 karakter.',
        ]);

        $user->forceFill([
            'company_verified_at' => null,
            'company_verified_by' => null,
            'company_verification_note' => $data['reason'],
        ])->save();

        $this->audit->log(
            $request->user(),
            'company.revoked',
            $user,
            $data['reason'],
            [
                'name' => $user->name,
                'email' => $user->email,
            ],
            $request,
        );

        return back()->with('status', "Lencana Terverifikasi {$user->name} dicabut.");
    }
}
