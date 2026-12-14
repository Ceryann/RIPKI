@extends('panel.layout')

@section('title', 'Laporan Lowongan')

@section('content')
    <div class="mb-5 border-b border-[#D8E2EC] pb-4">
        <h1 class="text-2xl font-extrabold tracking-tight text-[#193546]">Laporan Lowongan</h1>
        <p class="mt-1 text-sm text-[#4A6274]">Telaah laporan pelamar terhadap indikasi penipuan, pungutan biaya, atau data tidak sesuai.</p>
    </div>

    <nav class="mb-4 flex flex-wrap gap-2 text-sm" aria-label="Filter status">
        @foreach (\App\Models\JobReport::STATUS_LABELS as $value => $label)
            <a href="{{ route('admin.reports.index', ['status' => $value]) }}"
               @class([
                   'inline-flex h-[34px] items-center justify-center rounded-[6px] px-3.5 text-xs font-semibold transition-colors',
                   'bg-[#193546] text-white' => $status === $value,
                   'border border-[#C5D3E0] bg-white text-[#193546] hover:border-[#065B98] hover:text-[#065B98]' => $status !== $value,
               ])>{{ $label }}</a>
        @endforeach
    </nav>

    <div class="space-y-4">
        @forelse ($reports as $report)
            <article class="rounded-[8px] border border-[#D8E2EC] bg-white p-4">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold text-[#193546]">{{ $report->jobPost?->title ?? 'Lowongan dihapus' }}</h2>
                        <p class="mt-1 flex flex-wrap items-center gap-2 text-xs text-[#4A6274]">
                            <span>{{ $report->jobPost?->company ?? '-' }}</span>
                            @if ($report->jobPost?->employer)
                                <x-verified-badge :user="$report->jobPost->employer" />
                            @endif
                            @if ($report->jobPost?->isHidden())
                                <x-panel.badge tone="red">Sudah disembunyikan</x-panel.badge>
                            @endif
                        </p>
                    </div>
                    <x-panel.badge :tone="$report->statusTone()">{{ $report->statusLabel() }}</x-panel.badge>
                </div>

                <p class="mt-3 text-sm text-[#193546]">
                    <span class="font-semibold">{{ $report->reasonLabel() }}</span>
                    <span class="text-[#4A6274] tabular-nums">&middot; dilaporkan {{ $report->created_at->diffForHumans() }} oleh {{ $report->reporter?->name ?? 'akun yang sudah dihapus' }}</span>
                </p>
                @if (filled($report->detail))
                    <p class="mt-2 whitespace-pre-line rounded-[6px] border border-[#D8E2EC] bg-[#F8FAFC] p-3 text-sm text-[#193546]">{{ $report->detail }}</p>
                @endif

                @if ($report->status === 'baru')
                    <form method="POST" action="{{ route('admin.reports.act', $report) }}" class="mt-4 space-y-2.5 border-t border-[#D8E2EC] pt-3">
                        @csrf
                        <label for="note_{{ $report->id }}" class="block text-xs font-semibold text-[#193546]">Catatan admin (opsional)</label>
                        <input id="note_{{ $report->id }}" name="admin_note" maxlength="500" placeholder="Catat hasil penelaahan atau alasan tindakan..." class="h-[34px] w-full rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs text-[#193546] focus:border-[#065B98] focus:outline-none">
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="submit" class="inline-flex h-[34px] items-center justify-center rounded-[6px] bg-[#DC2626] px-3.5 text-xs font-semibold text-white transition-colors hover:bg-[#B91C1C]">Tindak: sembunyikan lowongan</button>
                            <button type="submit" formaction="{{ route('admin.reports.dismiss', $report) }}" class="inline-flex h-[34px] items-center justify-center rounded-[6px] border border-[#C5D3E0] bg-white px-3.5 text-xs font-semibold text-[#193546] transition-colors hover:border-[#065B98] hover:text-[#065B98]">Tolak laporan</button>
                        </div>
                    </form>
                @else
                    <p class="mt-3 border-t border-[#D8E2EC] pt-2.5 text-xs text-[#4A6274] tabular-nums">
                        Ditangani {{ $report->handler?->name ?? 'admin' }} &middot; {{ $report->handled_at?->format('d/m/Y H:i') }}
                        @if (filled($report->admin_note)) &middot; {{ $report->admin_note }} @endif
                    </p>
                @endif
            </article>
        @empty
            <div class="rounded-[8px] border border-dashed border-[#C5D3E0] bg-white p-8 text-center text-sm text-[#4A6274]">
                Tidak ada laporan dengan status ini.
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $reports->links() }}</div>
@endsection
