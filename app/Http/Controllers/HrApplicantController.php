<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Services\EmployerResponsiveness;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HrApplicantController extends Controller
{
    /**
     * Daftar pelamar pada lowongan milik HR yang sedang login.
     */
    public function index(Request $request, EmployerResponsiveness $responsiveness): View
    {
        $employer = $request->user();

        $q = $request->query('q');
        $q = is_string($q) ? trim($q) : '';
        $jobId = (int) $request->query('job');
        $stage = $request->query('stage');
        $stage = is_string($stage) && array_key_exists($stage, Application::STATUSES) ? $stage : '';

        $applications = Application::query()
            ->whereHas('jobPost', fn (Builder $query) => $query->where('user_id', $employer->id))
            ->with('jobPost')
            ->when($jobId > 0, fn (Builder $query) => $query->where('job_post_id', $jobId))
            ->when($stage !== '', fn (Builder $query) => $query->where('status', $stage))
            ->when($q !== '', function (Builder $query) use ($q) {
                $like = '%'.addcslashes($q, '%_\\').'%';
                $query->where(fn (Builder $w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like));
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('hr.pelamar', [
            'applications' => $applications,
            'jobs' => $employer->jobPosts()->withCount('openReports')->orderBy('title')->get(),
            'report' => $responsiveness->for($employer->id),
            'q' => $q,
            'jobId' => $jobId,
            'stage' => $stage,
        ]);
    }

    /**
     * Buka CV pelamar. Pembukaan pertama dicatat sebagai `viewed_at`.
     */
    public function cv(Request $request, Application $application): StreamedResponse
    {
        $this->authorizeOwner($request, $application);

        $disk = Storage::disk(Application::CV_DISK);
        abort_unless($application->cv_path && $disk->exists($application->cv_path), 404);

        Application::query()
            ->whereKey($application->id)
            ->whereNull('viewed_at')
            ->update(['viewed_at' => now()]);

        return $disk->response($application->cv_path, null, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="cv-'.$application->id.'.pdf"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    /**
     * Ubah tahap seleksi. Hanya bisa setelah CV dibuka.
     */
    public function updateStatus(Request $request, Application $application): RedirectResponse
    {
        $this->authorizeOwner($request, $application);

        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Application::STATUSES))],
        ]);

        if ($application->viewed_at === null) {
            return back()->withErrors(['status' => 'Buka CV pelamar terlebih dahulu sebelum mengubah status.']);
        }

        $application->update(['status' => $data['status']]);

        return back()->with('status', 'Status lamaran '.$application->name.' diperbarui.');
    }

    private function authorizeOwner(Request $request, Application $application): void
    {
        abort_unless($application->jobPost?->user_id === $request->user()->id, 403);
    }
}
