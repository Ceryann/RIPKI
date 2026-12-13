<?php

namespace App\Http\Controllers;

use App\Mail\InterviewNotificationMail;
use App\Models\Application;
use App\Models\Interview;
use App\Services\InterviewNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class HrInterviewController extends Controller
{
    public function __construct(private readonly InterviewNotifier $notifier) {}

    /**
     * HR mengusulkan jadwal wawancara. Pelamar diberi tahu lewat email (antrean)
     * dan harus mengonfirmasi di halaman lamarannya.
     */
    public function store(Request $request, Application $application): RedirectResponse
    {
        Gate::authorize('manage', $application);

        if ($application->interviews()->active()->exists()) {
            return back()
                ->withErrors(['scheduled_at' => 'Masih ada jadwal wawancara yang aktif. Batalkan atau tandai selesai dulu sebelum membuat jadwal baru.'])
                ->withInput();
        }

        $data = $request->validate([
            'scheduled_at' => ['required', 'date', 'after:now'],
            'duration_minutes' => ['required', 'integer', 'between:15,480'],
            'mode' => ['required', Rule::in(array_keys(Interview::MODES))],
            'location' => ['required', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:1000'],
        ], [
            'scheduled_at.required' => 'Tanggal dan jam wawancara wajib diisi.',
            'scheduled_at.date' => 'Format tanggal dan jam tidak valid.',
            'scheduled_at.after' => 'Jadwal wawancara harus di masa depan.',
            'duration_minutes.required' => 'Durasi wawancara wajib diisi.',
            'duration_minutes.between' => 'Durasi wawancara antara 15 menit dan 8 jam.',
            'mode.required' => 'Pilih format wawancara.',
            'location.required' => 'Isi tautan meeting atau alamat lokasi wawancara.',
        ]);

        $interview = $application->interviews()->create($data + ['status' => Interview::STATUS_PROPOSED]);

        $application->update(['status' => 'wawancara']);

        $this->notifier->notifyApplicant($interview, InterviewNotificationMail::KIND_PROPOSED);

        return back()->with('status', 'Jadwal wawancara dikirim ke pelamar. Menunggu konfirmasi.');
    }

    /**
     * Batalkan jadwal yang masih aktif.
     */
    public function cancel(Interview $interview): RedirectResponse
    {
        Gate::authorize('manage', $interview->application);

        if (! $interview->isActive()) {
            return back()->withErrors(['interview' => 'Jadwal ini sudah tidak aktif.']);
        }

        $interview->update(['status' => Interview::STATUS_CANCELLED]);

        $this->notifier->notifyApplicant($interview, InterviewNotificationMail::KIND_CANCELLED);

        return back()->with('status', 'Jadwal wawancara dibatalkan dan pelamar diberi tahu.');
    }

    /**
     * Tandai wawancara yang sudah dikonfirmasi sebagai selesai.
     */
    public function complete(Interview $interview): RedirectResponse
    {
        Gate::authorize('manage', $interview->application);

        if ($interview->status !== Interview::STATUS_CONFIRMED) {
            return back()->withErrors(['interview' => 'Hanya jadwal yang sudah dikonfirmasi pelamar yang bisa ditandai selesai.']);
        }

        $interview->update(['status' => Interview::STATUS_DONE]);

        return back()->with('status', 'Wawancara ditandai selesai.');
    }
}
