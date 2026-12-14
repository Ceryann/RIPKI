@extends('panel.layout')

@section('title', 'Pengguna')

@section('content')
    <div class="mb-5 border-b border-[#D8E2EC] pb-4">
        <h1 class="text-2xl font-extrabold tracking-tight text-[#193546]">Pengguna</h1>
        <p class="mt-1 text-sm text-[#4A6274]">Kelola akun pencari kerja dan penyedia kerja (HR), termasuk aktivasi atau penangguhan akun.</p>
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="mb-4 flex flex-wrap items-end gap-3 rounded-[8px] border border-[#D8E2EC] bg-white p-4">
        <div class="min-w-[200px] flex-1">
            <label for="q" class="mb-1 block text-xs font-semibold text-[#193546]">Cari nama atau email</label>
            <input id="q" name="q" value="{{ $q }}" placeholder="Ketik nama atau alamat email..." class="h-[34px] w-full rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs text-[#193546] focus:border-[#065B98] focus:outline-none">
        </div>
        <div>
            <label for="role" class="mb-1 block text-xs font-semibold text-[#193546]">Peran</label>
            <select id="role" name="role" class="h-[34px] rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs text-[#193546] focus:border-[#065B98] focus:outline-none">
                <option value="">Semua</option>
                <option value="seeker" @selected($role === 'seeker')>Pencari kerja</option>
                <option value="employer" @selected($role === 'employer')>HR</option>
                <option value="admin" @selected($role === 'admin')>Admin</option>
            </select>
        </div>
        <div>
            <label for="status" class="mb-1 block text-xs font-semibold text-[#193546]">Status</label>
            <select id="status" name="status" class="h-[34px] rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs text-[#193546] focus:border-[#065B98] focus:outline-none">
                <option value="">Semua</option>
                <option value="aktif" @selected($status === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected($status === 'nonaktif')>Dinonaktifkan</option>
            </select>
        </div>
        <div class="flex items-center gap-2">
            <button type="submit" class="inline-flex h-[34px] items-center justify-center rounded-[6px] bg-[#193546] px-3.5 text-xs font-semibold text-white transition-colors hover:bg-[#065B98]">Cari</button>
            @if ($q !== '' || $role !== '' || $status !== '')
                <a href="{{ route('admin.users.index') }}" class="inline-flex h-[34px] items-center justify-center rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs font-semibold text-[#193546] transition-colors hover:border-[#065B98] hover:text-[#065B98]">Reset</a>
            @endif
        </div>
    </form>

    <div class="rounded-[8px] border border-[#D8E2EC] bg-white">
        <div class="w-full overflow-x-auto">
            <table class="w-full divide-y divide-[#D8E2EC] text-sm">
                <thead class="bg-[#EEF3F8] text-left text-[11px] font-bold uppercase tracking-[0.06em] text-[#193546]">
                    <tr>
                        <th class="px-4 py-3">Akun</th>
                        <th class="px-4 py-3">Peran</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Terdaftar</th>
                        <th class="px-4 py-3 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D8E2EC]">
                    @forelse ($users as $account)
                        <tr class="align-top hover:bg-[#F8FAFC]">
                            <td class="px-4 py-3">
                                <p class="font-semibold text-[#193546]">{{ $account->name }}</p>
                                <p class="text-xs text-[#4A6274]">{{ $account->email }}</p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-xs font-medium text-[#193546]">{{ match ($account->role) { 'employer' => 'HR', 'admin' => 'Admin', default => 'Pencari kerja' } }}</td>
                            <td class="px-4 py-3">
                                @if ($account->isDisabled())
                                    <x-panel.badge tone="red">Dinonaktifkan</x-panel.badge>
                                    @if (filled($account->disabled_reason))
                                        <p class="mt-1 max-w-[200px] text-xs text-[#4A6274]">{{ $account->disabled_reason }}</p>
                                    @endif
                                @else
                                    <x-panel.badge tone="green">Aktif</x-panel.badge>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-xs text-[#4A6274] tabular-nums">{{ $account->created_at?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-right">
                                @if ($account->isDisabled())
                                    <form method="POST" action="{{ route('admin.users.enable', $account) }}" class="flex items-center justify-end gap-2">
                                        @csrf
                                        <input name="reason" maxlength="255" placeholder="Catatan (opsional)" aria-label="Catatan pengaktifan akun" class="h-[34px] w-36 rounded-[6px] border border-[#C5D3E0] bg-white px-2.5 text-xs text-[#193546] focus:border-[#065B98] focus:outline-none">
                                        <button type="submit" class="inline-flex h-[34px] items-center justify-center whitespace-nowrap rounded-[6px] bg-[#1B7FDC] px-3 text-xs font-semibold text-white transition-colors hover:bg-[#065B98]">Aktifkan</button>
                                    </form>
                                @elseif (! $account->isAdmin())
                                    <form method="POST" action="{{ route('admin.users.disable', $account) }}" class="flex items-center justify-end gap-2" onsubmit="return confirm('Nonaktifkan akun ini? Semua sesinya dikeluarkan{{ $account->role === 'employer' ? ' dan lowongannya disembunyikan' : '' }}.')">
                                        @csrf
                                        <input name="reason" required maxlength="255" placeholder="Alasan nonaktifkan" aria-label="Alasan penonaktifan akun" class="h-[34px] w-36 rounded-[6px] border border-[#C5D3E0] bg-white px-2.5 text-xs text-[#193546] focus:border-[#065B98] focus:outline-none">
                                        <button type="submit" class="inline-flex h-[34px] items-center justify-center whitespace-nowrap rounded-[6px] bg-[#DC2626] px-3 text-xs font-semibold text-white transition-colors hover:bg-[#B91C1C]">Nonaktifkan</button>
                                    </form>
                                @else
                                    <span class="text-xs font-medium text-[#4A6274]">&mdash;</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-sm text-[#4A6274]">Tidak ada pengguna yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>
@endsection
