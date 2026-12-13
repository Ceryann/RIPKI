@extends('panel.layout')

@section('title', 'Admin')

@section('content')
    <h1 class="mb-4 text-2xl font-bold">Ringkasan admin</h1>

    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($stats as $label => $value)
            <div class="rounded-lg border border-slate-200 bg-white p-4">
                <p class="text-sm text-slate-500">{{ $label }}</p>
                <p class="mt-1 text-2xl font-semibold">{{ number_format($value, 0, ',', '.') }}</p>
            </div>
        @endforeach
    </div>

    <section class="mt-8 rounded-lg border border-slate-200 bg-white">
        <div class="flex items-center justify-between border-b border-slate-200 px-4 py-3">
            <h2 class="font-semibold">Laporan menunggu ditelaah ({{ $pendingReports }})</h2>
            <a href="{{ route('admin.reports.index') }}" class="text-sm font-medium text-indigo-700 hover:underline">Lihat semua</a>
        </div>
        <ul class="divide-y divide-slate-100 text-sm">
            @forelse ($latestReports as $report)
                <li class="flex flex-wrap items-center justify-between gap-2 px-4 py-3">
                    <span><span class="font-medium">{{ $report->jobPost->title }}</span> · {{ $report->jobPost->company }}</span>
                    <span class="text-slate-500">{{ $report->reasonLabel() }} · {{ $report->created_at->diffForHumans() }}</span>
                </li>
            @empty
                <li class="px-4 py-8 text-center text-slate-500">Tidak ada laporan baru.</li>
            @endforelse
        </ul>
    </section>
@endsection
