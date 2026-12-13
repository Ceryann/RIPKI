<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationMessage;
use App\Models\Interview;
use App\Models\ReplyTemplate;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HrApplicationController extends Controller
{
    /**
     * Daftar pelamar yang masuk ke lowongan milik HR yang login.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $status = $request->query('status');
        $status = is_string($status) && isset(Application::STATUSES[$status]) ? $status : '';

        $jobId = $request->query('job');
        $jobId = is_string($jobId) && ctype_digit($jobId) ? (int) $jobId : 0;

        $q = $request->query('q');
        $q = is_string($q) ? trim($q) : '';

        $applications = Application::query()
            ->whereHas('jobPost', fn ($query) => $query->where('user_id', $user->id))
            ->with([
                'jobPost:id,title',
                'interviews' => fn ($query) => $query->active()->orderBy('scheduled_at'),
            ])
            ->withCount(['messages as unread_messages_count' => fn ($query) => $query
                ->where('sender_role', ApplicationMessage::ROLE_SEEKER)
                ->whereNull('read_at')])
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($jobId > 0, fn ($query) => $query->where('job_post_id', $jobId))
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('name', 'like', $this->like($q))
                    ->orWhere('email', 'like', $this->like($q));
            }))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('hr.lamaran', [
            'applications' => $applications,
            'jobs' => $user->jobPosts()->orderBy('title')->get(['id', 'title']),
            'statuses' => Application::STATUSES,
            'status' => $status,
            'jobId' => $jobId,
            'q' => $q,
        ]);
    }

    /**
     * Detail satu lamaran: data pelamar, jadwal wawancara, dan percakapan.
     */
    public function show(Request $request, Application $application): View
    {
        Gate::authorize('manage', $application);

        $application->load('jobPost');

        // Membuka halaman ini = pesan pelamar dianggap sudah dibaca HR.
        $application->messages()
            ->where('sender_role', ApplicationMessage::ROLE_SEEKER)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('hr.lamaran-detail', [
            'application' => $application,
            'messages' => $application->messages()->oldest('id')->get(),
            'interviews' => $application->interviews()->latest('scheduled_at')->get(),
            'hasActiveInterview' => $application->interviews()->active()->exists(),
            'templates' => $this->templatesFor($request->user(), $application),
            'statuses' => Application::STATUSES,
            'modes' => Interview::MODES,
        ]);
    }

    /**
     * Tampilkan CV pelamar (hanya untuk HR pemilik lowongan).
     */
    public function cv(Application $application): StreamedResponse
    {
        Gate::authorize('manage', $application);

        abort_unless(Storage::disk(Application::CV_DISK)->exists($application->cv_path), 404);

        return Storage::disk(Application::CV_DISK)->response($application->cv_path, null, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="cv-'.$application->id.'.pdf"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    /**
     * Ubah status lamaran.
     */
    public function updateStatus(Request $request, Application $application): RedirectResponse
    {
        Gate::authorize('manage', $application);

        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Application::STATUSES))],
        ], [
            'status.required' => 'Pilih status lamaran.',
            'status.in' => 'Status lamaran tidak valid.',
        ]);

        $application->update(['status' => $data['status']]);

        return back()->with('status', 'Status lamaran diperbarui.');
    }

    /**
     * Template bawaan + milik HR, dengan placeholder sudah diisi data pelamar ini.
     *
     * @return array<int, array{name: string, type: string, body: string}>
     */
    private function templatesFor(User $user, Application $application): array
    {
        $own = ReplyTemplate::query()
            ->where('user_id', $user->id)
            ->orderBy('name')
            ->get(['name', 'type', 'body'])
            ->map(fn (ReplyTemplate $template) => [
                'name' => $template->name,
                'type' => $template->type,
                'body' => $template->body,
            ])
            ->all();

        return collect(ReplyTemplate::DEFAULTS)
            ->concat($own)
            ->map(fn (array $template) => [
                'name' => $template['name'],
                'type' => $template['type'],
                'body' => ReplyTemplate::render($template['body'], $application),
            ])
            ->all();
    }

    private function like(string $value): string
    {
        return '%'.addcslashes($value, '%_\\').'%';
    }
}
