@extends('panel.layout')

@section('title', 'Laporan lowongan')

@section('content')
    <h1 class="mb-4 text-2xl font-bold">Laporan lowongan</h1>

    <nav class="mb-4 flex gap-2 text-sm" aria-label="Filter status">
        @foreach (\App\Models\JobReport::STATUS_LABELS as $value => $label)
            <a href="{{ route('admin.reports.index', ['status' => $value]) }}"
               @class([
                   'rounded-md px-3 py-1.5 font-medium',
                   'bg-indigo-600 text-white' => $status === $value,
                   'border border-slate-300 bg-white text-slate-700 hover:bg-slate-50' => $status !== $value,
               ])>{{ $label }}</a>
        @endforeach
    </nav>

    <div class="space-y-4">
        @forelse ($reports as $report)
            <article class="rounded-lg border border-slate-200 bg-white p-4">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-semibold">{{ $report->jobPost->title }}</h2>
                        <p class="flex flex-wrap items-center gap-2 text-sm text-slate-500">
                            {{ $report->jobPost->company }}
                            <x-verified-badge :user="$report->jobPost->employer" />
                            @if ($report->jobPost->isHidden())
                                <x-panel.badge tone="red">Sudah disembunyikan</x-panel.badge>
                            @endif
                        </p>
                    </div>
                    <x-panel.badge :tone="$report->statusTone()">{{ $report->statusLabel() }}</x-panel.badge>
                </div>

                <p class="mt-3 text-sm"><span class="font-medium">{{ $report->reasonLabel() }}</span> · dilaporkan {{ $report->created_at->diffForHumans() }} oleh {{ $report->reporter?->name ?? 'akun yang sudah dihapus' }}</p>
                @if (filled($report->detail))
                    <p class="mt-2 whitespace-pre-line rounded bg-slate-50 p-3 text-sm text-slate-700">{{ $report->detail }}</p>
                @endif

                @if ($report->status === 'baru')
                    <form method="POST" action="{{ route('admin.reports.act', $report) }}" class="mt-4 space-y-2">
                        @csrf
                        <label for="note_{{ $report->id }}" class="block text-sm font-medium">Catatan admin (opsional)</label>
                        <input id="note_{{ $report->id }}" name="admin_note" maxlength="500" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                        <div class="flex flex-wrap gap-2">
                            <button type="submit" class="rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700">Tindak: sembunyikan lowongan</button>
                            <button type="submit" formaction="{{ route('admin.reports.dismiss', $report) }}" class="rounded-md border border-slate-300 px-3 py-2 text-sm font-medium hover:bg-slate-50">Tolak laporan</button>
                        </div>
                    </form>
                @else
                    <p class="mt-3 text-sm text-slate-500">
                        Ditangani {{ $report->handler?->name ?? 'admin' }} · {{ $report->handled_at?->format('d/m/Y H:i') }}
                        @if (filled($report->admin_note)) · {{ $report->admin_note }} @endif
                    </p>
                @endif
            </article>
        @empty
            <p class="rounded-lg border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">Tidak ada laporan dengan status ini.</p>
        @endforelse
    </div>

    <div class="mt-4">{{ $reports->links() }}</div>
@endsection
