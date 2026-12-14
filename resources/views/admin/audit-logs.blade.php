@extends('panel.layout')

@section('title', 'Log audit admin')

@section('content')
    <h1 class="mb-4 text-2xl font-bold">Log audit admin</h1>

    <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="mb-4 flex flex-wrap items-end gap-3 rounded-lg border border-slate-200 bg-white p-4">
        <div class="flex-1">
            <label for="q" class="mb-1 block text-sm font-medium">Cari admin, alasan, target, atau IP</label>
            <input id="q" name="q" value="{{ $q }}" placeholder="Contoh: penipuan, User, email admin, atau ID target" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label for="action" class="mb-1 block text-sm font-medium">Aksi</label>
            <select id="action" name="action" class="rounded-md border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua aksi</option>
                @foreach ($actions as $key => $label)
                    <option value="{{ $key }}" @selected($action === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Cari</button>
    </form>

    <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-slate-600">
                <tr>
                    <th class="px-4 py-3 font-medium">Waktu</th>
                    <th class="px-4 py-3 font-medium">Admin</th>
                    <th class="px-4 py-3 font-medium">Aksi</th>
                    <th class="px-4 py-3 font-medium">Target</th>
                    <th class="px-4 py-3 font-medium">Alasan / Catatan</th>
                    <th class="px-4 py-3 font-medium">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($logs as $log)
                    <tr class="align-top">
                        <td class="whitespace-nowrap px-4 py-3 text-slate-600">
                            {{ $log->created_at?->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-medium">{{ $log->admin?->name ?? 'Admin dihapus' }}</p>
                            @if ($log->admin?->email)
                                <p class="text-xs text-slate-500">{{ $log->admin->email }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <x-panel.badge :tone="$log->actionTone()">{{ $log->actionLabel() }}</x-panel.badge>
                            <p class="mt-1 font-mono text-xs text-slate-400">{{ $log->action }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-medium">{{ $log->target_type }}@if ($log->target_id !== null) #{{ $log->target_id }}@endif</p>
                            @if (is_array($log->metadata))
                                @if (! empty($log->metadata['order_id']))
                                    <p class="text-xs text-slate-500">{{ $log->metadata['order_id'] }}@if (! empty($log->metadata['status_before']) && ! empty($log->metadata['status_after'])) ({{ $log->metadata['status_before'] }} &rarr; {{ $log->metadata['status_after'] }})@endif</p>
                                @elseif (! empty($log->metadata['title']))
                                    <p class="text-xs text-slate-500">{{ $log->metadata['title'] }}@if (! empty($log->metadata['company'])) · {{ $log->metadata['company'] }}@endif</p>
                                @elseif (! empty($log->metadata['email']))
                                    <p class="text-xs text-slate-500">{{ $log->metadata['email'] }}</p>
                                @elseif (! empty($log->metadata['job_post_id']))
                                    <p class="text-xs text-slate-500">Lowongan #{{ $log->metadata['job_post_id'] }}</p>
                                @endif
                            @endif
                        </td>
                        <td class="max-w-xs px-4 py-3 text-slate-700">
                            {{ $log->reason ?? '—' }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 font-mono text-xs text-slate-500">
                            {{ $log->ip_address ?? '—' }}
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Belum ada catatan log audit yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $logs->links() }}</div>
@endsection
