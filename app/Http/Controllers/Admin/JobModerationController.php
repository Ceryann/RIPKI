<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobPost;
use App\Models\JobReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobModerationController extends Controller
{
    /**
     * Semua lowongan (termasuk yang disembunyikan) dengan jumlah laporan dan lamaran.
     */
    public function index(Request $request): View
    {
        $q = $request->query('q');
        $q = is_string($q) ? trim($q) : '';
        $onlyHidden = $request->query('hidden') === '1';

        $jobs = JobPost::query()
            ->with('employer:id,name,company_verified_at')
            ->withCount([
                'applications',
                'reports as pending_reports_count' => fn ($query) => $query->where('status', JobReport::STATUS_NEW),
            ])
            ->when($onlyHidden, fn ($query) => $query->whereNotNull('hidden_at'))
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

        return back()->with('status', 'Lowongan disembunyikan dari pencari kerja.');
    }

    public function unhide(JobPost $jobPost): RedirectResponse
    {
        $jobPost->forceFill(['hidden_at' => null, 'hidden_reason' => null])->save();

        return back()->with('status', 'Lowongan ditampilkan kembali.');
    }

    /**
     * Hapus permanen: ikut menghapus lamaran dan file CV-nya. Gunakan "sembunyikan" bila ragu.
     */
    public function destroy(JobPost $jobPost): RedirectResponse
    {
        $jobPost->delete();

        return back()->with('status', 'Lowongan dihapus permanen.');
    }
}
