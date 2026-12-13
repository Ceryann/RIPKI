@extends('panel.layout')

@section('title', 'Moderasi lowongan')

@section('content')
    <h1 class="mb-4 text-2xl font-bold">Moderasi lowongan</h1>

    <form method="GET" action="{{ route('admin.jobs.index') }}" class="mb-4 flex flex-wrap items-end gap-3 rounded-lg border border-slate-200 bg-white p-4">
        <div class="flex-1">
            <label for="q" class="mb-1 block text-sm font-medium">Cari judul atau perusahaan</label>
            <input id="q" name="q" value="{{ $q }}" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
        </div>
        <label class="flex items-center gap-2 pb-2 text-sm"><input type="checkbox" name="hidden" value="1" @checked($onlyHidden)> Hanya yang disembunyikan</label>
        <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Cari</button>
    </form>

    <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-slate-600">
                <tr>
                    <th class="px-4 py-3 font-medium">Lowongan</th>
                    <th class="px-4 py-3 font-medium">Lamaran</th>
                    <th class="px-4 py-3 font-medium">Laporan baru</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3 font-medium">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($jobs as $job)
                    <tr class="align-top">
                        <td class="px-4 py-3">
                            <p class="font-medium">{{ $job->title }}</p>
                            <p class="flex items-center gap-2 text-slate-500">{{ $job->company }} <x-verified-badge :user="$job->employer" /></p>
                        </td>
                        <td class="px-4 py-3">{{ $job->applications_count }}</td>
                        <td class="px-4 py-3">
                            @if ($job->pending_reports_count > 0)
                                <x-panel.badge tone="amber">{{ $job->pending_reports_count }}</x-panel.badge>
                            @else
                                <span class="text-slate-400">0</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if ($job->isHidden())
                                <x-panel.badge tone="red">Disembunyikan</x-panel.badge>
                                <p class="mt-1 max-w-xs text-xs text-slate-500">{{ $job->hidden_reason }}</p>
                            @else
                                <x-panel.badge tone="green">Tayang</x-panel.badge>
                            @endif
                        </td>
                        <td class="space-y-2 px-4 py-3">
                            @if ($job->isHidden())
                                <form method="POST" action="{{ route('admin.jobs.unhide', $job) }}">
                                    @csrf
                                    <button type="submit" class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium hover:bg-slate-50">Tampilkan kembali</button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('admin.jobs.hide', $job) }}" class="flex gap-2">
                                    @csrf
                                    <input name="reason" required maxlength="255" placeholder="Alasan" aria-label="Alasan menyembunyikan" class="w-36 rounded-md border border-slate-300 px-2 py-1.5 text-xs">
                                    <button type="submit" class="rounded-md border border-amber-300 px-3 py-1.5 text-xs font-medium text-amber-800 hover:bg-amber-50">Sembunyikan</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.jobs.destroy', $job) }}" class="flex gap-2" onsubmit="return confirm('Hapus permanen lowongan ini beserta {{ $job->applications_count }} lamaran dan file CV-nya? Tindakan ini tidak bisa dibatalkan.')">
                                @csrf
                                @method('DELETE')
                                <input name="reason" required maxlength="255" placeholder="Alasan hapus permanen" aria-label="Alasan menghapus permanen lowongan" class="w-36 rounded-md border border-slate-300 px-2 py-1.5 text-xs">
                                <button type="submit" class="text-xs font-medium text-red-700 hover:underline">Hapus permanen</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">Tidak ada lowongan yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $jobs->links() }}</div>
@endsection
