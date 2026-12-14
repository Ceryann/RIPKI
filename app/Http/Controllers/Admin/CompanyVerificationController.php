<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AdminAuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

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
        $filter = in_array($filter, ['pending', 'verified', 'unverified'], true) ? $filter : '';

        $companies = User::query()
            ->where('role', 'employer')
            ->with('verifiedBy:id,name')
            ->withCount('jobPosts')
            ->when($filter === 'pending', fn ($query) => $query->whereNull('company_verified_at')->where('company_verification_status', 'pending'))
            ->when($filter === 'verified', fn ($query) => $query->whereNotNull('company_verified_at'))
            ->when($filter === 'unverified', fn ($query) => $query->whereNull('company_verified_at'))
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $like = '%'.addcslashes($q, '%_\\').'%';
                $w->where('name', 'like', $like)->orWhere('email', 'like', $like);
            }))
            ->orderByRaw("CASE WHEN company_verification_status = 'pending' AND company_verified_at IS NULL THEN 0 ELSE 1 END ASC")
            ->orderByDesc('company_verification_requested_at')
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
            'company_verification_status' => 'approved',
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
            'company_verification_status' => 'rejected',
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

    /**
     * Tolak pengajuan verifikasi HRD beserta alasan agar HRD bisa memperbaiki dan mengajukan ulang.
     */
    public function reject(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === 'employer', 404);

        $data = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ], [
            'reason.required' => 'Tulis alasan penolakan pengajuan verifikasi.',
            'reason.max' => 'Alasan maksimal 255 karakter.',
        ]);

        $user->forceFill([
            'company_verified_at' => null,
            'company_verified_by' => null,
            'company_verification_status' => 'rejected',
            'company_verification_note' => trim($data['reason']),
        ])->save();

        $this->audit->log(
            $request->user(),
            'company.rejected',
            $user,
            $data['reason'],
            [
                'name' => $user->name,
                'email' => $user->email,
            ],
            $request,
        );

        return back()->with('status', "Pengajuan verifikasi {$user->name} ditolak.");
    }

    /**
     * Lihat dokumen pendukung pengajuan verifikasi HRD (khusus Admin).
     */
    public function document(User $user): StreamedResponse
    {
        abort_unless($user->role === 'employer', 404);

        $path = $user->company_verification_document_path;
        abort_unless($path && Storage::disk(User::VERIFICATION_DISK)->exists($path), 404);

        return Storage::disk(User::VERIFICATION_DISK)->response($path, $user->company_verification_document_name, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
