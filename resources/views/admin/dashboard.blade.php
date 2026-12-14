@extends('panel.layout')

@section('title', 'Admin')

@section('content')
    <h1 class="mb-4 text-2xl font-bold">Ringkasan admin</h1>

    <section aria-labelledby="heading-acd" class="mb-6">
        <h2 id="heading-acd" class="mb-2 text-sm font-semibold uppercase tracking-wider text-slate-500">Bagian ACD (Keuangan &amp; Membership)</h2>
        <div class="grid gap-3 sm:grid-cols-3">
            @foreach ($acdStats as $stat)
                <a href="{{ $stat['url'] }}" class="group block rounded-lg border border-indigo-200 bg-white p-4 transition hover:border-indigo-400 hover:shadow-sm">
                    <p class="text-sm text-slate-500 group-hover:text-indigo-700">{{ $stat['label'] }}</p>
                    <p class="mt-1 text-2xl font-semibold text-slate-900">{{ $stat['display'] }}</p>
                </a>
            @endforeach
        </div>
    </section>

    <section aria-labelledby="heading-pengawasan">
        <h2 id="heading-pengawasan" class="mb-2 text-sm font-semibold uppercase tracking-wider text-slate-500">Pengawasan &amp; Moderasi</h2>
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($stats as $stat)
                <a href="{{ $stat['url'] }}" class="group block rounded-lg border border-slate-200 bg-white p-4 transition hover:border-indigo-300 hover:shadow-sm">
                    <p class="text-sm text-slate-500 group-hover:text-indigo-700">{{ $stat['label'] }}</p>
                    <p class="mt-1 text-2xl font-semibold text-slate-900">{{ number_format($stat['value'], 0, ',', '.') }}</p>
                </a>
            @endforeach
        </div>
    </section>

    <section class="mt-8 rounded-lg border border-slate-200 bg-white">
        <div class="flex items-center justify-between border-b border-slate-200 px-4 py-3">
            <h2 class="font-semibold">Laporan menunggu ditelaah ({{ $pendingReports }})</h2>
            <a href="{{ route('admin.reports.index') }}" class="text-sm font-medium text-indigo-700 hover:underline">Lihat semua</a>
        </div>
        <ul class="divide-y divide-slate-100 text-sm">
            @forelse ($latestReports as $report)
                <li class="flex flex-wrap items-center justify-between gap-2 px-4 py-3">
                    <span><span class="font-medium">{{ $report->jobPost?->title ?? 'Lowongan dihapus' }}</span> · {{ $report->jobPost?->company ?? '-' }}</span>
                    <span class="text-slate-500">{{ $report->reasonLabel() }} · {{ $report->created_at->diffForHumans() }}</span>
                </li>
            @empty
                <li class="px-4 py-8 text-center text-slate-500">Tidak ada laporan baru.</li>
            @endforelse
        </ul>
    </section>
@endsection
