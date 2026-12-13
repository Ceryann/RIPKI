<?php

namespace App\Http\Controllers;

use App\Mail\InterviewNotificationMail;
use App\Models\Application;
use App\Models\ApplicationMessage;
use App\Models\Interview;
use App\Services\InterviewNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class EmployeeApplicationController extends Controller
{
    public function __construct(private readonly InterviewNotifier $notifier) {}

    /**
     * Detail satu lamaran milik pelamar: status, jadwal wawancara, dan percakapan dengan HR.
     */
    public function show(Request $request, Application $application): View
    {
        Gate::authorize('converse', $application);

        $application->load('jobPost.employer');

        // Membuka halaman ini = pesan HR dianggap sudah dibaca pelamar.
        $application->messages()
            ->where('sender_role', ApplicationMessage::ROLE_HR)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('employee.application-detail', [
            'application' => $application,
            'messages' => $application->messages()->oldest('id')->get(),
            'interviews' => $application->interviews()->latest('scheduled_at')->get(),
        ]);
    }

    public function confirmInterview(Request $request, Interview $interview): RedirectResponse
    {
        return $this->respond($request, $interview, Interview::STATUS_CONFIRMED);
    }

    public function declineInterview(Request $request, Interview $interview): RedirectResponse
    {
        return $this->respond($request, $interview, Interview::STATUS_DECLINED);
    }

    /**
     * Jawab usulan jadwal: konfirmasi atau tolak (dengan catatan opsional). HR diberi tahu lewat email.
     */
    private function respond(Request $request, Interview $interview, string $newStatus): RedirectResponse
    {
        $application = $interview->application;

        Gate::authorize('converse', $application);
        abort_unless($application->user_id === $request->user()->id, 403);

        if ($interview->status !== Interview::STATUS_PROPOSED) {
            return back()->withErrors(['interview' => 'Jadwal ini sudah dijawab atau tidak aktif lagi.']);
        }

        if ($interview->scheduled_at->isPast()) {
            return back()->withErrors(['interview' => 'Jadwal ini sudah lewat. Minta HR membuat jadwal baru lewat pesan.']);
        }

        $data = $request->validate([
            'response_note' => ['nullable', 'string', 'max:500'],
        ], [
            'response_note.max' => 'Catatan maksimal 500 karakter.',
        ]);

        $interview->update([
            'status' => $newStatus,
            'response_note' => $data['response_note'] ?? null,
            'responded_at' => now(),
        ]);

        $this->notifier->notifyEmployer(
            $interview,
            $newStatus === Interview::STATUS_CONFIRMED
                ? InterviewNotificationMail::KIND_CONFIRMED
                : InterviewNotificationMail::KIND_DECLINED,
        );

        return back()->with('status', $newStatus === Interview::STATUS_CONFIRMED
            ? 'Jadwal wawancara dikonfirmasi. Sampai jumpa!'
            : 'Jadwal ditolak. Anda bisa menjelaskan alasannya lewat pesan ke HR.');
    }
}
