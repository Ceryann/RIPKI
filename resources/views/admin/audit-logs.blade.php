@extends('panel.layout')

@section('title', 'Log Audit Admin')

@section('content')
    <div class="mb-5 border-b border-[#D8E2EC] pb-4">
        <h1 class="text-2xl font-extrabold tracking-tight text-[#193546]">Log Audit Admin</h1>
        <p class="mt-1 text-sm text-[#4A6274]">Rekam jejak seluruh tindakan moderasi pengawas dan rekonsiliasi Bagian ACD.</p>
    </div>

    <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="mb-4 flex flex-wrap items-end gap-3 rounded-[8px] border border-[#D8E2EC] bg-white p-4">
        <div class="min-w-[220px] flex-1">
            <label for="q" class="mb-1 block text-xs font-semibold text-[#193546]">Cari admin, alasan, target, atau IP</label>
            <input id="q" name="q" value="{{ $q }}" placeholder="Contoh: penipuan, User, email admin, atau ID target" class="h-[34px] w-full rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs text-[#193546] focus:border-[#065B98] focus:outline-none">
        </div>
        <div>
            <label for="action" class="mb-1 block text-xs font-semibold text-[#193546]">Aksi</label>
            <select id="action" name="action" class="h-[34px] rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs text-[#193546] focus:border-[#065B98] focus:outline-none">
                <option value="">Semua aksi</option>
                @foreach ($actions as $key => $label)
                    <option value="{{ $key }}" @selected($action === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center gap-2">
            <button type="submit" class="inline-flex h-[34px] items-center justify-center rounded-[6px] bg-[#193546] px-3.5 text-xs font-semibold text-white transition-colors hover:bg-[#065B98]">Cari</button>
            @if ($q !== '' || $action !== '')
                <a href="{{ route('admin.audit-logs.index') }}" class="inline-flex h-[34px] items-center justify-center rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs font-semibold text-[#193546] transition-colors hover:border-[#065B98] hover:text-[#065B98]">Reset</a>
            @endif
        </div>
    </form>

    <div class="rounded-[8px] border border-[#D8E2EC] bg-white">
        <div class="w-full overflow-x-auto">
            <table class="w-full divide-y divide-[#D8E2EC] text-sm">
            <thead class="bg-[#EEF3F8] text-left text-[11px] font-bold uppercase tracking-[0.06em] text-[#193546]">
                <tr>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Admin</th>
                    <th class="px-4 py-3">Aksi</th>
                    <th class="px-4 py-3">Target</th>
                    <th class="px-4 py-3">Alasan / Catatan</th>
                    <th class="px-4 py-3">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#D8E2EC]">
                @forelse ($logs as $log)
                    <tr class="align-top hover:bg-[#F8FAFC]">
                        <td class="whitespace-nowrap px-4 py-3 text-xs text-[#4A6274] tabular-nums">
                            {{ $log->created_at?->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-[#193546]">{{ $log->admin?->name ?? 'Admin dihapus' }}</p>
                            @if ($log->admin?->email)
                                <p class="text-xs text-[#4A6274]">{{ $log->admin->email }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <x-panel.badge :tone="$log->actionTone()">{{ $log->actionLabel() }}</x-panel.badge>
                            <p class="mt-1 font-mono text-[11px] text-[#4A6274]">{{ $log->action }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-[#193546] tabular-nums">{{ $log->target_type }}@if ($log->target_id !== null) #{{ $log->target_id }}@endif</p>
                            @if (is_array($log->metadata))
                                @if (! empty($log->metadata['order_id']))
                                    <p class="text-xs text-[#4A6274] tabular-nums">{{ $log->metadata['order_id'] }}@if (! empty($log->metadata['status_before']) && ! empty($log->metadata['status_after'])) ({{ $log->metadata['status_before'] }} &rarr; {{ $log->metadata['status_after'] }})@endif</p>
                                @elseif (! empty($log->metadata['title']))
                                    <p class="text-xs text-[#4A6274]">{{ $log->metadata['title'] }}@if (! empty($log->metadata['company'])) &middot; {{ $log->metadata['company'] }}@endif</p>
                                @elseif (! empty($log->metadata['email']))
                                    <p class="text-xs text-[#4A6274]">{{ $log->metadata['email'] }}</p>
                                @elseif (! empty($log->metadata['job_post_id']))
                                    <p class="text-xs text-[#4A6274] tabular-nums">Lowongan #{{ $log->metadata['job_post_id'] }}</p>
                                @endif
                            @endif
                        </td>
                        <td class="max-w-xs px-4 py-3 text-xs text-[#193546]">
                            {{ $log->reason ?? '—' }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 font-mono text-xs text-[#4A6274] tabular-nums">
                            {{ $log->ip_address ?? '—' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-sm text-[#4A6274]">Belum ada catatan log audit yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>

    <div class="mt-4">{{ $logs->links() }}</div>
@endsection
