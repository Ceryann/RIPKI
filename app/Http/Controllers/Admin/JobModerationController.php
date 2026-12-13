<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobPost;
use App\Models\JobReport;
use App\Services\AdminAuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class JobModerationController extends Controller
{
    public function __construct(private readonly AdminAuditLogger $audit) {}

    /**
     * Semua lowongan (termasuk yang disembunyikan) dengan jumlah laporan dan lamaran.
     */
    public function index(Request $request): View
    {
        $q = $request->query('q');
        $q = is_string($q) ? trim($q) : '';
        $onlyHidden = $request->query('hidden') === '1';
        $reportThreshold = (int) config('hiring.report_hide_threshold');

        $jobs = JobPost::query()
            ->with('employer:id,name,company_verified_at')
            ->withCount([
                'applications',
                'reports as pending_reports_count' => fn ($query) => $query->where('status', JobReport::STATUS_NEW),
            ])
            ->when($onlyHidden, fn ($query) => $query->where(function ($hidden) use ($reportThreshold): void {
                $hidden->whereNotNull('hidden_at')
                    ->orHas('openReports', '>=', $reportThreshold);
            }))
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $like = '%'.addcslashes($q, '%_\\').'%';
                $w->where('title', 'like', $like)->orWhere('company', 'like', $like);
            }))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.jobs', ['jobs' => $jobs, 'q' => $q, 'onlyHidden' => $onlyHidden]);
    }

    public function hide(Request $request, JobPost $jobPost): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ], [
            'reason.required' => 'Tulis alasan menyembunyikan lowongan.',
        ]);

        $jobPost->forceFill(['hidden_at' => now(), 'hidden_reason' => $data['reason']])->save();

        $this->audit->log(
            $request->user(),
            'job.hidden',
            $jobPost,
            $data['reason'],
            [
                'title' => $jobPost->title,
                'company' => $jobPost->company,
                'user_id' => $jobPost->user_id,
            ],
            $request,
        );

        return back()->with('status', 'Lowongan disembunyikan dari pencari kerja.');
    }

    public function unhide(Request $request, JobPost $jobPost): RedirectResponse
    {
        if ($jobPost->employer?->isDisabled()) {
            return back()->withErrors([
                'job' => 'Lowongan tidak dapat ditampilkan kembali selama akun penyedia kerjanya dinonaktifkan.',
            ]);
        }

        $now = now();
        $dismissedReportsCount = 0;

        DB::transaction(function () use ($request, $jobPost, $now, &$dismissedReportsCount): void {
            $jobPost->forceFill(['hidden_at' => null, 'hidden_reason' => null])->save();

            $dismissedReportsCount = $jobPost->openReports()->update([
                'dismissed_at' => $now,
                'status' => JobReport::STATUS_DISMISSED,
                'handled_by' => $request->user()->id,
                'handled_at' => $now,
            ]);
        });

        $this->audit->log(
            $request->user(),
            'job.unhidden',
            $jobPost,
            null,
            [
                'title' => $jobPost->title,
                'company' => $jobPost->company,
                'user_id' => $jobPost->user_id,
                'dismissed_reports_count' => $dismissedReportsCount,
            ],
            $request,
        );

        return back()->with('status', 'Lowongan ditampilkan kembali.');
    }

    /**
     * Hapus permanen: ikut menghapus lamaran dan file CV-nya. Gunakan "sembunyikan" bila ragu.
     */
    public function destroy(Request $request, JobPost $jobPost): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ], [
            'reason.required' => 'Tulis alasan menghapus permanen lowongan.',
            'reason.max' => 'Alasan maksimal 255 karakter.',
        ]);

        $snapshot = [
            'title' => $jobPost->title,
            'company' => $jobPost->company,
            'user_id' => $jobPost->user_id,
        ];

        $jobPost->delete();

        $this->audit->log(
            $request->user(),
            'job.deleted',
            $jobPost,
            $data['reason'],
            $snapshot,
            $request,
        );

        return back()->with('status', 'Lowongan dihapus permanen.');
    }
}
