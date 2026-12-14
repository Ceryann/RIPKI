@extends('panel.layout')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="mb-5 border-b border-[#D8E2EC] pb-4">
        <h1 class="text-2xl font-extrabold tracking-tight text-[#193546]">Ringkasan Admin</h1>
        <p class="mt-1 text-sm text-[#4A6274]">Kendali pengawasan portal, verifikasi mitra perusahaan, dan operasional keuangan ACD.</p>
    </div>

    <section aria-labelledby="heading-acd" class="mb-6">
        <h2 id="heading-acd" class="mb-2.5 text-[11px] font-bold uppercase tracking-[0.08em] text-[#4A6274]">Bagian ACD (Keuangan &amp; Membership)</h2>
        <div class="grid gap-3 sm:grid-cols-3">
            @foreach ($acdStats as $stat)
                <a href="{{ $stat['url'] }}" class="group block rounded-[8px] border border-[#D8E2EC] border-l-[3px] border-l-[#0DB8D3] bg-white p-4 transition-colors hover:border-[#065B98]">
                    <p class="text-[11px] font-bold uppercase tracking-[0.06em] text-[#4A6274] group-hover:text-[#065B98]">{{ $stat['label'] }}</p>
                    <p class="mt-1.5 text-2xl font-bold tracking-tight text-[#193546] tabular-nums">{{ $stat['display'] }}</p>
                </a>
            @endforeach
        </div>
    </section>

    <section aria-labelledby="heading-pengawasan">
        <h2 id="heading-pengawasan" class="mb-2.5 text-[11px] font-bold uppercase tracking-[0.08em] text-[#4A6274]">Pengawasan &amp; Moderasi</h2>
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($stats as $stat)
                @php
                    $isTotalMetric = str_contains($stat['label'], 'Pencari') || str_contains($stat['label'], 'Penyedia');
                    $accentClass = $isTotalMetric ? 'border-l-[#193546]' : 'border-l-[#065B98]';
                @endphp
                <a href="{{ $stat['url'] }}" class="group block rounded-[8px] border border-[#D8E2EC] border-l-[3px] {{ $accentClass }} bg-white p-4 transition-colors hover:border-[#065B98]">
                    <p class="text-[11px] font-bold uppercase tracking-[0.06em] text-[#4A6274] group-hover:text-[#065B98]">{{ $stat['label'] }}</p>
                    <p class="mt-1.5 text-2xl font-bold tracking-tight text-[#193546] tabular-nums">{{ number_format($stat['value'], 0, ',', '.') }}</p>
                </a>
            @endforeach
        </div>
    </section>

    <section class="mt-7 rounded-[8px] border border-[#D8E2EC] bg-white">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#D8E2EC] bg-[#EEF3F8] px-4 py-3">
            <h2 class="text-xs font-bold uppercase tracking-[0.06em] text-[#193546]">
                Laporan menunggu ditelaah (<span class="tabular-nums">{{ $pendingReports }}</span>)
            </h2>
            <a href="{{ route('admin.reports.index') }}" class="text-xs font-semibold text-[#1B7FDC] hover:text-[#065B98] hover:underline">Lihat semua &rarr;</a>
        </div>
        <ul class="divide-y divide-[#D8E2EC] text-sm">
            @forelse ($latestReports as $report)
                <li class="flex flex-wrap items-center justify-between gap-2 px-4 py-3 hover:bg-[#F8FAFC]">
                    <span class="text-[#193546]">
                        <span class="font-semibold">{{ $report->jobPost?->title ?? 'Lowongan dihapus' }}</span>
                        <span class="text-[#4A6274]">&middot; {{ $report->jobPost?->company ?? '-' }}</span>
                    </span>
                    <span class="text-xs text-[#4A6274] tabular-nums">{{ $report->reasonLabel() }} &middot; {{ $report->created_at->diffForHumans() }}</span>
                </li>
            @empty
                <li class="px-4 py-8 text-center text-sm text-[#4A6274]">Tidak ada laporan baru.</li>
            @endforelse
        </ul>
    </section>
@endsection
