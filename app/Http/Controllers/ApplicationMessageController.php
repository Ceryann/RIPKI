<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ApplicationMessageController extends Controller
{
    /**
     * Polling pesan baru (JSON), dipanggil berkala oleh halaman percakapan.
     * Pesan lawan bicara yang ikut terambil ditandai sudah dibaca.
     */
    public function index(Request $request, Application $application): JsonResponse
    {
        Gate::authorize('converse', $application);

        $viewerRole = ApplicationMessage::roleFor($request->user());
        $after = (int) $request->query('after', 0);

        $messages = $application->messages()
            ->where('id', '>', $after)
            ->oldest('id')
            ->limit(100)
            ->get();

        $application->messages()
            ->where('sender_role', '!=', $viewerRole)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()
            ->json([
                'messages' => $messages->map(fn (ApplicationMessage $message) => [
                    'id' => $message->id,
                    'body' => $message->body,
                    'mine' => $message->sender_role === $viewerRole,
                    'who' => $message->senderLabel(),
                    'time' => $message->created_at?->format('d/m/Y H:i'),
                ])->values(),
            ])
            ->header('Cache-Control', 'no-store');
    }

    /**
     * Kirim pesan baru dalam percakapan lamaran.
     */
    public function store(Request $request, Application $application): RedirectResponse
    {
        Gate::authorize('converse', $application);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ], [
            'body.required' => 'Pesan tidak boleh kosong.',
            'body.max' => 'Pesan maksimal 2000 karakter.',
        ]);

        $application->messages()->create([
            'user_id' => $request->user()->id,
            'sender_role' => ApplicationMessage::roleFor($request->user()),
            'body' => $data['body'],
        ]);

        return back()->with('status', 'Pesan terkirim.');
    }
}
