@extends('panel.layout')

@section('title', 'Lamaran '.$application->jobPost->title)

@section('content')
    <a href="{{ route('employee.dashboard') }}" class="text-sm text-indigo-700 hover:underline">&larr; Kembali ke dashboard</a>

    <div class="mt-3 grid gap-6 lg:grid-cols-5">
        <div class="space-y-6 lg:col-span-2">
            <section class="rounded-lg border border-slate-200 bg-white p-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h1 class="text-xl font-bold">{{ $application->jobPost->title }}</h1>
                        <p class="flex flex-wrap items-center gap-2 text-sm text-slate-500">
                            {{ $application->jobPost->company }}
                            <x-verified-badge :user="$application->jobPost->employer" />
                        </p>
                    </div>
                    <x-panel.badge :tone="$application->statusTone()">{{ $application->statusLabel() }}</x-panel.badge>
                </div>
                <p class="mt-3 text-sm text-slate-500">Dikirim {{ $application->created_at->format('d/m/Y H:i') }}</p>
                <a href="{{ route('employee.applications.cv', $application) }}" target="_blank" rel="noopener"
                   class="mt-3 inline-block rounded-md border border-slate-300 px-3 py-2 text-sm font-medium hover:bg-slate-50">Lihat CV yang saya kirim</a>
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

                        @if ($interview->status === 'diusulkan' && $interview->scheduled_at->isFuture())
                            <form method="POST" action="{{ route('employee.interviews.confirm', $interview) }}" class="mt-3 space-y-2">
                                @csrf
                                <label for="response_note_{{ $interview->id }}" class="block text-xs font-medium text-slate-600">Catatan untuk HR (opsional)</label>
                                <textarea id="response_note_{{ $interview->id }}" name="response_note" rows="2" maxlength="500" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm"></textarea>
                                <div class="flex flex-wrap gap-2">
                                    <button type="submit" class="rounded-md bg-emerald-600 px-3 py-2 text-sm font-medium text-white hover:bg-emerald-700">Konfirmasi hadir</button>
                                    <button type="submit" formaction="{{ route('employee.interviews.decline', $interview) }}" class="rounded-md border border-red-300 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-50">Tolak jadwal</button>
                                </div>
                            </form>
                        @elseif ($interview->status === 'diusulkan')
                            <p class="mt-2 text-xs text-slate-500">Jadwal ini sudah lewat. Hubungi HR lewat pesan untuk jadwal baru.</p>
                        @endif
                    </div>
                @empty
                    <p class="mt-2 text-sm text-slate-500">Belum ada jadwal wawancara. Bila HR mengusulkan jadwal, Anda akan menerimanya lewat email dan di sini.</p>
                @endforelse
            </section>
        </div>

        <div class="lg:col-span-3">
            @include('panel.thread', ['application' => $application, 'messages' => $messages, 'viewerRole' => 'seeker'])
        </div>
    </div>
@endsection
