<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobReport;
use App\Services\AdminAuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(private readonly AdminAuditLogger $audit) {}

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $status = is_string($status) && isset(JobReport::STATUS_LABELS[$status]) ? $status : JobReport::STATUS_NEW;

        $reports = JobReport::query()
            ->where('status', $status)
            ->with(['jobPost.employer:id,name,company_verified_at', 'reporter:id,name,email', 'handler:id,name'])
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.reports', ['reports' => $reports, 'status' => $status]);
    }

    /**
     * Tindak laporan: lowongan disembunyikan dan semua laporan baru untuk lowongan itu ditutup.
     */
    public function act(Request $request, JobReport $jobReport): RedirectResponse
    {
        $data = $this->validated($request);
        $job = $jobReport->jobPost;

        if ($job === null) {
            return back()->withErrors(['report' => 'Lowongan yang dilaporkan sudah tidak tersedia.']);
        }

        $now = now();
        $closedReportsCount = 0;

        DB::transaction(function () use ($request, $jobReport, $job, $data, $now, &$closedReportsCount): void {
            if ($job->hidden_at === null) {
                $job->forceFill([
                    'hidden_at' => $now,
                    'hidden_reason' => 'Dilaporkan: '.$jobReport->reasonLabel(),
                ])->save();
            }

            $closedReportsCount = JobReport::query()
                ->where('job_post_id', $job->id)
                ->where(function ($query) use ($jobReport): void {
                    $query->where('status', JobReport::STATUS_NEW)
                        ->orWhereNull('dismissed_at')
                        ->orWhereKey($jobReport->id);
                })
                ->update([
                    'status' => JobReport::STATUS_ACTED,
                    'handled_by' => $request->user()->id,
                    'handled_at' => $now,
                    'admin_note' => $data['admin_note'] ?? null,
                ]);
        });

        $this->audit->log(
            $request->user(),
            'report.acted',
            $jobReport,
            $data['admin_note'] ?? null,
            [
                'job_post_id' => $job->id,
                'job_title' => $job->title,
                'admin_note' => $data['admin_note'] ?? null,
                'closed_reports_count' => $closedReportsCount,
            ],
            $request,
        );

        return back()->with('status', 'Laporan ditindak: lowongan disembunyikan.');
    }

    /**
     * Tolak laporan (tidak ada pelanggaran); lowongan tetap tayang.
     */
    public function dismiss(Request $request, JobReport $jobReport): RedirectResponse
    {
        $data = $this->validated($request);
        $now = now();

        $jobReport->forceFill([
            'status' => JobReport::STATUS_DISMISSED,
            'handled_by' => $request->user()->id,
            'handled_at' => $now,
            'dismissed_at' => $now,
            'admin_note' => $data['admin_note'] ?? null,
        ])->save();

        $this->audit->log(
            $request->user(),
            'report.dismissed',
            $jobReport,
            $data['admin_note'] ?? null,
            [
                'job_post_id' => $jobReport->job_post_id,
                'admin_note' => $data['admin_note'] ?? null,
            ],
            $request,
        );

        return back()->with('status', 'Laporan ditolak.');
    }

    /**
     * @return array{admin_note?: string|null}
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'admin_note' => ['nullable', 'string', 'max:500'],
        ], [
            'admin_note.max' => 'Catatan maksimal 500 karakter.',
        ]);
    }
}
