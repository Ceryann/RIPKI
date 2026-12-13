<?php

namespace App\Http\Controllers;

use App\Models\JobPost;
use App\Models\JobReport;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JobReportController extends Controller
{
    /**
     * Form laporan untuk satu lowongan.
     */
    public function create(Request $request, JobPost $jobPost): View
    {
        return view('loker-laporkan', [
            'job' => $jobPost,
            'reasons' => JobReport::REASONS,
            'alreadyReported' => JobReport::query()
                ->where('job_post_id', $jobPost->id)
                ->where('user_id', $request->user()->id)
                ->exists(),
        ]);
    }

    /**
     * Simpan laporan dari halaman khusus /loker/{jobPost}/laporkan (masuk panel admin).
     */
    public function store(Request $request, JobPost $jobPost): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'reason' => ['required', Rule::in(array_keys(JobReport::REASONS))],
            'detail' => [
                Rule::requiredIf($request->input('reason') === 'lainnya'),
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'reason.required' => 'Pilih alasan laporan.',
            'reason.in' => 'Alasan laporan tidak valid.',
            'detail.required' => 'Jelaskan alasan Anda pada kolom keterangan.',
            'detail.max' => 'Keterangan maksimal 1000 karakter.',
        ]);

        $alreadyReported = JobReport::query()
            ->where('job_post_id', $jobPost->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($alreadyReported) {
            return back()->withErrors(['reason' => 'Anda sudah melaporkan lowongan ini. Tim kami sedang menelaahnya.']);
        }

        try {
            JobReport::create([
                'job_post_id' => $jobPost->id,
                'user_id' => $user->id,
                'reason' => $data['reason'],
                'detail' => $data['detail'] ?? null,
                'details' => $data['detail'] ?? null,
                'status' => JobReport::STATUS_NEW,
            ]);
        } catch (UniqueConstraintViolationException) {
            // Dua request bersamaan: constraint unik di database yang menentukan.
            return back()->withErrors(['reason' => 'Anda sudah melaporkan lowongan ini. Tim kami sedang menelaahnya.']);
        }

        return redirect()
            ->route('loker.report.create', $jobPost)
            ->with('report_success', true);
    }

    /**
     * Simpan laporan cepat dari halaman detail lowongan (/loker/{jobPost}/lapor).
     * Satu akun hanya dihitung sekali.
     */
    public function quickStore(Request $request, JobPost $jobPost): RedirectResponse
    {
        $data = $request->validateWithBag('report', [
            'reason' => ['required', Rule::in(array_keys(JobReport::REASONS))],
            'details' => ['nullable', 'string', 'max:1000'],
        ], [
            'reason.required' => 'Pilih alasan laporan.',
        ]);

        $report = JobReport::firstOrCreate(
            ['job_post_id' => $jobPost->id, 'user_id' => $request->user()->id],
            [
                'reason' => $data['reason'],
                'details' => $data['details'] ?? null,
                'detail' => $data['details'] ?? null,
                'status' => JobReport::STATUS_NEW,
            ],
        );

        $message = $report->wasRecentlyCreated
            ? 'Terima kasih, laporan Anda sudah kami catat.'
            : 'Anda sudah pernah melaporkan lowongan ini.';

        if ($jobPost->isHidden()) {
            return redirect()->route('loker')->with('report_status', $message.' Lowongan ini disembunyikan sementara untuk ditinjau.');
        }

        return redirect()->route('loker.show', $jobPost)->with('report_status', $message);
    }
}
