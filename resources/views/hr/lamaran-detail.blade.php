@extends('panel.layout')

@section('title', 'Lamaran '.$application->name)

@section('content')
    <a href="{{ route('hr.lamaran.index') }}" class="text-sm text-indigo-700 hover:underline">&larr; Kembali ke daftar pelamar</a>

    <div class="mt-3 grid gap-6 lg:grid-cols-5">
        <div class="space-y-6 lg:col-span-2">
            <section class="rounded-lg border border-slate-200 bg-white p-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h1 class="text-xl font-bold">{{ $application->name }}</h1>
                        <p class="text-sm text-slate-500">Melamar {{ $application->jobPost->title }}</p>
                    </div>
                    <x-panel.badge :tone="$application->statusTone()">{{ $application->statusLabel() }}</x-panel.badge>
                </div>
                <dl class="mt-4 space-y-1 text-sm">
                    <div class="flex gap-2"><dt class="w-24 text-slate-500">Email</dt><dd>{{ $application->email }}</dd></div>
                    <div class="flex gap-2"><dt class="w-24 text-slate-500">WhatsApp</dt><dd>{{ $application->phone }}</dd></div>
                    <div class="flex gap-2"><dt class="w-24 text-slate-500">Melamar</dt><dd>{{ $application->created_at->format('d/m/Y H:i') }}</dd></div>
                </dl>
                <a href="{{ route('hr.lamaran.cv', $application) }}" target="_blank" rel="noopener"
                   class="mt-4 inline-block rounded-md border border-slate-300 px-3 py-2 text-sm font-medium hover:bg-slate-50">Lihat CV (PDF)</a>

                <form method="POST" action="{{ route('hr.lamaran.status', $application) }}" class="mt-4 flex items-end gap-2 border-t border-slate-100 pt-4">
                    @csrf
                    @method('PATCH')
                    <div class="flex-1">
                        <label for="status" class="mb-1 block text-sm font-medium">Ubah status</label>
                        <select id="status" name="status" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                            @foreach ($statuses as $value => $label)
                                <option value="{{ $value }}" @selected($application->status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Simpan status</button>
                </form>
            </section>

            <section class="rounded-lg border border-slate-200 bg-white p-4">
                <h2 class="font-semibold">Jadwal wawancara</h2>

                @forelse ($interviews as $interview)
                    <div class="mt-3 rounded-md border border-slate-200 p-3 text-sm">
                        <div class="flex items-center justify-between gap-2">
                            <p class="font-medium">{{ $interview->scheduleLabel() }}</p>
                            <x-panel.badge :tone="$interview->statusTone()">{{ $interview->statusLabel() }}</x-panel.badge>
                        </div>
                        <p class="text-slate-600">{{ $interview->duration_minutes }} menit · {{ $interview->modeLabel() }}</p>
                        <p class="break-words text-slate-600">
                            @if ($interview->locationUrl())
                                <a href="{{ $interview->locationUrl() }}" target="_blank" rel="noopener noreferrer" class="text-indigo-700 hover:underline">{{ $interview->location }}</a>
                            @else
                                {{ $interview->location }}
                            @endif
                        </p>
                        @if (filled($interview->note))
                            <p class="mt-1 whitespace-pre-line text-slate-600">{{ $interview->note }}</p>
                        @endif
                        @if (filled($interview->response_note))
                            <p class="mt-1 whitespace-pre-line rounded bg-slate-50 p-2 text-slate-700"><span class="font-medium">Catatan pelamar:</span> {{ $interview->response_note }}</p>
                        @endif

                        @if ($interview->isActive())
                            <div class="mt-3 flex flex-wrap gap-2">
                                @if ($interview->status === 'dikonfirmasi')
                                    <form method="POST" action="{{ route('hr.wawancara.complete', $interview) }}">
                                        @csrf
                                        <button type="submit" class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium hover:bg-slate-50">Tandai selesai</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('hr.wawancara.cancel', $interview) }}" onsubmit="return confirm('Batalkan jadwal ini? Pelamar akan diberi tahu lewat email.')">
                                    @csrf
                                    <button type="submit" class="rounded-md border border-red-300 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50">Batalkan jadwal</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="mt-2 text-sm text-slate-500">Belum ada jadwal wawancara.</p>
                @endforelse

                @unless ($hasActiveInterview)
                    <form method="POST" action="{{ route('hr.wawancara.store', $application) }}" class="mt-4 space-y-3 border-t border-slate-100 pt-4">
                        @csrf
                        <h3 class="text-sm font-semibold">Usulkan jadwal baru</h3>
                        <div>
                            <label for="scheduled_at" class="mb-1 block text-sm font-medium">Tanggal dan jam</label>
                            <input id="scheduled_at" type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="duration_minutes" class="mb-1 block text-sm font-medium">Durasi</label>
                                <select id="duration_minutes" name="duration_minutes" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                                    @foreach ([30, 45, 60, 90, 120] as $minutes)
                                        <option value="{{ $minutes }}" @selected((int) old('duration_minutes', 60) === $minutes)>{{ $minutes }} menit</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="mode" class="mb-1 block text-sm font-medium">Format</label>
                                <select id="mode" name="mode" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                                    @foreach ($modes as $value => $label)
                                        <option value="{{ $value }}" @selected(old('mode', 'online') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div>
                            <label for="location" class="mb-1 block text-sm font-medium">Tautan meeting atau alamat</label>
                            <input id="location" name="location" value="{{ old('location') }}" maxlength="255" required class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm" placeholder="https://meet.google.com/…">
                        </div>
                        <div>
                            <label for="note" class="mb-1 block text-sm font-medium">Catatan untuk pelamar (opsional)</label>
                            <textarea id="note" name="note" rows="2" maxlength="1000" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">{{ old('note') }}</textarea>
                        </div>
                        <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Kirim usulan jadwal</button>
                    </form>
                @endunless
            </section>
        </div>

        <div class="space-y-3 lg:col-span-3">
            <div class="rounded-lg border border-slate-200 bg-white p-4">
                <label for="template-picker" class="mb-1 block text-sm font-medium">Isi pesan dari template</label>
                <select id="template-picker" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Pilih template…</option>
                    @foreach ($templates as $template)
                        <option value="{{ $loop->index }}" data-body="{{ $template['body'] }}">{{ $template['name'] }}</option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-slate-500">Teks masuk ke kolom pesan dan masih bisa diedit sebelum dikirim. <a href="{{ route('hr.templates.index') }}" class="text-indigo-700 hover:underline">Kelola template</a></p>
            </div>

            @include('panel.thread', ['application' => $application, 'messages' => $messages, 'viewerRole' => 'hr'])
        </div>
    </div>

    <script>
        (() => {
            const picker = document.getElementById('template-picker');
            const box = document.getElementById('message-body');
            if (!picker || !box) return;
            picker.addEventListener('change', () => {
                const option = picker.selectedOptions[0];
                if (option && option.dataset.body) {
                    box.value = option.dataset.body;
                    box.focus();
                }
            });
        })();
    </script>
@endsection
