@extends('panel.layout')

@section('title', 'Moderasi Lowongan')

@section('content')
    <div class="mb-5 border-b border-[#D8E2EC] pb-4">
        <h1 class="text-2xl font-extrabold tracking-tight text-[#193546]">Moderasi Lowongan</h1>
        <p class="mt-1 text-sm text-[#4A6274]">Sembunyikan, pulihkan, atau hapus permanen lowongan beserta catatan audit.</p>
    </div>

    <form method="GET" action="{{ route('admin.jobs.index') }}" class="mb-4 flex flex-wrap items-end gap-3 rounded-[8px] border border-[#D8E2EC] bg-white p-4">
        <div class="min-w-[220px] flex-1">
            <label for="q" class="mb-1 block text-xs font-semibold text-[#193546]">Cari judul atau perusahaan</label>
            <input id="q" name="q" value="{{ $q }}" placeholder="Ketik judul posisi atau nama perusahaan..." class="h-[34px] w-full rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs text-[#193546] focus:border-[#065B98] focus:outline-none">
        </div>
        <label class="flex h-[34px] items-center gap-2 rounded-[6px] border border-[#D8E2EC] bg-[#F8FAFC] px-3 text-xs font-medium text-[#193546]">
            <input type="checkbox" name="hidden" value="1" @checked($onlyHidden) class="accent-[#065B98]">
            <span>Hanya yang disembunyikan</span>
        </label>
        <div class="flex items-center gap-2">
            <button type="submit" class="inline-flex h-[34px] items-center justify-center rounded-[6px] bg-[#193546] px-3.5 text-xs font-semibold text-white transition-colors hover:bg-[#065B98]">Cari</button>
            @if ($q !== '' || $onlyHidden)
                <a href="{{ route('admin.jobs.index') }}" class="inline-flex h-[34px] items-center justify-center rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs font-semibold text-[#193546] transition-colors hover:border-[#065B98] hover:text-[#065B98]">Reset</a>
            @endif
        </div>
    </form>

    <div class="rounded-[8px] border border-[#D8E2EC] bg-white">
        <div class="w-full overflow-x-auto">
            <table class="w-full divide-y divide-[#D8E2EC] text-sm">
                <thead class="bg-[#EEF3F8] text-left text-[11px] font-bold uppercase tracking-[0.06em] text-[#193546]">
                    <tr>
                        <th class="px-4 py-3">Lowongan</th>
                        <th class="px-4 py-3">Lamaran</th>
                        <th class="px-4 py-3">Laporan Baru</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D8E2EC]">
                    @forelse ($jobs as $job)
                        <tr class="align-top hover:bg-[#F8FAFC]">
                            <td class="px-4 py-3">
                                <p class="font-semibold text-[#193546]">{{ $job->title }}</p>
                                <p class="mt-0.5 flex flex-wrap items-center gap-2 text-xs text-[#4A6274]">
                                    <span>{{ $job->company }}</span>
                                    <x-verified-badge :user="$job->employer" />
                                </p>
                            </td>
                            <td class="px-4 py-3 font-semibold text-[#193546] tabular-nums">{{ $job->applications_count }}</td>
                            <td class="px-4 py-3 tabular-nums">
                                @if ($job->pending_reports_count > 0)
                                    <x-panel.badge tone="amber">{{ $job->pending_reports_count }}</x-panel.badge>
                                @else
                                    <span class="text-xs text-[#4A6274]">0</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if ($job->isHidden())
                                    <x-panel.badge tone="red">Disembunyikan</x-panel.badge>
                                    @if (filled($job->hidden_reason))
                                        <p class="mt-1 max-w-[200px] text-xs text-[#4A6274]">{{ $job->hidden_reason }}</p>
                                    @endif
                                @else
                                    <x-panel.badge tone="green">Tayang</x-panel.badge>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-col items-end gap-2">
                                    @if ($job->isHidden())
                                        <form method="POST" action="{{ route('admin.jobs.unhide', $job) }}" class="flex items-center justify-end gap-2">
                                            @csrf
                                            <button type="submit" class="inline-flex h-[34px] items-center justify-center whitespace-nowrap rounded-[6px] bg-[#1B7FDC] px-3 text-xs font-semibold text-white transition-colors hover:bg-[#065B98]">Tampilkan kembali</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.jobs.hide', $job) }}" class="flex items-center justify-end gap-2">
                                            @csrf
                                            <input name="reason" required maxlength="255" placeholder="Alasan sembunyikan" aria-label="Alasan menyembunyikan" class="h-[34px] w-36 rounded-[6px] border border-[#C5D3E0] bg-white px-2.5 text-xs text-[#193546] focus:border-[#065B98] focus:outline-none">
                                            <button type="submit" class="inline-flex h-[34px] items-center justify-center whitespace-nowrap rounded-[6px] bg-[#D97706] px-3 text-xs font-semibold text-white transition-colors hover:bg-[#B45309]">Sembunyikan</button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('admin.jobs.destroy', $job) }}" class="flex items-center justify-end gap-2" onsubmit="return confirm('Hapus permanen lowongan ini beserta {{ $job->applications_count }} lamaran dan file CV-nya? Tindakan ini tidak bisa dibatalkan.')">
                                        @csrf
                                        @method('DELETE')
                                        <input name="reason" required maxlength="255" placeholder="Alasan hapus permanen" aria-label="Alasan menghapus permanen lowongan" class="h-[34px] w-36 rounded-[6px] border border-[#C5D3E0] bg-white px-2.5 text-xs text-[#193546] focus:border-[#065B98] focus:outline-none">
                                        <button type="submit" class="inline-flex h-[34px] items-center justify-center whitespace-nowrap rounded-[6px] bg-[#DC2626] px-3 text-xs font-semibold text-white transition-colors hover:bg-[#B91C1C]">Hapus permanen</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-sm text-[#4A6274]">Tidak ada lowongan yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $jobs->links() }}</div>
@endsection
