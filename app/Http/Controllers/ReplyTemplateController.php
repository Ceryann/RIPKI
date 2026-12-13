<?php

namespace App\Http\Controllers;

use App\Models\ReplyTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReplyTemplateController extends Controller
{
    /**
     * Daftar template balasan milik HR beserta form tambah.
     */
    public function index(Request $request): View
    {
        return view('hr.templates', [
            'templates' => ReplyTemplate::query()
                ->where('user_id', $request->user()->id)
                ->orderBy('name')
                ->get(),
            'defaults' => ReplyTemplate::DEFAULTS,
            'types' => ReplyTemplate::TYPES,
            'limit' => ReplyTemplate::MAX_PER_USER,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (ReplyTemplate::query()->where('user_id', $user->id)->count() >= ReplyTemplate::MAX_PER_USER) {
            return back()
                ->withErrors(['name' => 'Batas '.ReplyTemplate::MAX_PER_USER.' template tercapai. Hapus yang tidak terpakai dulu.'])
                ->withInput();
        }

        ReplyTemplate::create(['user_id' => $user->id] + $this->validated($request));

        return redirect()->route('hr.templates.index')->with('status', 'Template disimpan.');
    }

    public function update(Request $request, ReplyTemplate $replyTemplate): RedirectResponse
    {
        abort_unless($replyTemplate->user_id === $request->user()->id, 403);

        $replyTemplate->update($this->validated($request));

        return redirect()->route('hr.templates.index')->with('status', 'Template diperbarui.');
    }

    public function destroy(Request $request, ReplyTemplate $replyTemplate): RedirectResponse
    {
        abort_unless($replyTemplate->user_id === $request->user()->id, 403);

        $replyTemplate->delete();

        return redirect()->route('hr.templates.index')->with('status', 'Template dihapus.');
    }

    /**
     * @return array{name: string, type: string, body: string}
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::in(array_keys(ReplyTemplate::TYPES))],
            'body' => ['required', 'string', 'max:2000'],
        ], [
            'name.required' => 'Nama template wajib diisi.',
            'type.required' => 'Pilih jenis template.',
            'body.required' => 'Isi template wajib diisi.',
            'body.max' => 'Isi template maksimal 2000 karakter.',
        ]);
    }
}
