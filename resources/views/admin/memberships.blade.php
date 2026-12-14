@extends('panel.layout')

@section('title', 'Kelola Membership (ACD)')

@section('content')
    <div class="mb-5 border-b border-[#D8E2EC] pb-4">
        <h1 class="text-2xl font-extrabold tracking-tight text-[#193546]">Kelola Membership &amp; Operasional (Bagian ACD)</h1>
        <p class="mt-1 text-sm text-[#4A6274]">Kelola aktivasi atau pencabutan status membership secara manual serta pantau responsivitas penyedia kerja (HR).</p>
    </div>

    <div class="mb-6 grid gap-3 sm:grid-cols-3">
        <div class="rounded-[8px] border border-[#D8E2EC] border-l-[3px] border-l-[#0DB8D3] bg-white p-4">
            <p class="text-[11px] font-bold uppercase tracking-[0.06em] text-[#4A6274]">Member aktif</p>
            <p class="mt-1.5 text-2xl font-bold tracking-tight text-[#193546] tabular-nums">{{ number_format($activeMembersCount, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-[8px] border border-[#D8E2EC] border-l-[3px] border-l-[#193546] bg-white p-4">
            <p class="text-[11px] font-bold uppercase tracking-[0.06em] text-[#4A6274]">Pengguna free</p>
            <p class="mt-1.5 text-2xl font-bold tracking-tight text-[#193546] tabular-nums">{{ number_format($freeUsersCount, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-[8px] border border-[#D8E2EC] border-l-[3px] border-l-[#D97706] bg-white p-4">
            <p class="text-[11px] font-bold uppercase tracking-[0.06em] text-[#4A6274]">HR kurang responsif / diblokir</p>
            <p class="mt-1.5 text-2xl font-bold tracking-tight text-[#193546] tabular-nums">{{ number_format($slowEmployers->count(), 0, ',', '.') }}</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.memberships.index') }}" class="mb-4 flex flex-wrap items-end gap-3 rounded-[8px] border border-[#D8E2EC] bg-white p-4">
        <div class="min-w-[200px] flex-1">
            <label for="q" class="mb-1 block text-xs font-semibold text-[#193546]">Cari nama atau email</label>
            <input id="q" name="q" value="{{ $q }}" placeholder="Ketik nama atau email akun..." class="h-[34px] w-full rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs text-[#193546] focus:border-[#065B98] focus:outline-none">
        </div>
        <div>
            <label for="membership" class="mb-1 block text-xs font-semibold text-[#193546]">Status membership</label>
            <select id="membership" name="membership" class="h-[34px] rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs text-[#193546] focus:border-[#065B98] focus:outline-none">
                <option value="">Semua</option>
                <option value="member" @selected($membership === 'member')>Member aktif</option>
                <option value="free" @selected($membership === 'free')>Free</option>
            </select>
        </div>
        <div>
            <label for="role" class="mb-1 block text-xs font-semibold text-[#193546]">Peran</label>
            <select id="role" name="role" class="h-[34px] rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs text-[#193546] focus:border-[#065B98] focus:outline-none">
                <option value="">Semua</option>
                <option value="seeker" @selected($role === 'seeker')>Pencari kerja</option>
                <option value="employer" @selected($role === 'employer')>HR</option>
            </select>
        </div>
        <div class="flex items-center gap-2">
            <button type="submit" class="inline-flex h-[34px] items-center justify-center rounded-[6px] bg-[#193546] px-3.5 text-xs font-semibold text-white transition-colors hover:bg-[#065B98]">Cari</button>
            @if ($q !== '' || $membership !== '' || $role !== '')
                <a href="{{ route('admin.memberships.index') }}" class="inline-flex h-[34px] items-center justify-center rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs font-semibold text-[#193546] transition-colors hover:border-[#065B98] hover:text-[#065B98]">Reset</a>
            @endif
        </div>
    </form>

    <div class="rounded-[8px] border border-[#D8E2EC] bg-white">
        <div class="w-full overflow-x-auto">
            <table class="w-full divide-y divide-[#D8E2EC] text-sm">
                <thead class="bg-[#EEF3F8] text-left text-[11px] font-bold uppercase tracking-[0.06em] text-[#193546]">
                    <tr>
                        <th class="px-4 py-3">Pengguna</th>
                        <th class="px-4 py-3">Peran</th>
                        <th class="px-4 py-3">Status Membership</th>
                        <th class="px-4 py-3 text-right">Tindakan Manual</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D8E2EC]">
                    @forelse ($users as $account)
                        <tr class="align-top hover:bg-[#F8FAFC]">
                            <td class="px-4 py-3">
                                <p class="font-semibold text-[#193546]">{{ $account->name }}</p>
                                <p class="text-xs text-[#4A6274]">{{ $account->email }}</p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-xs font-medium text-[#193546]">{{ $account->role === 'employer' ? 'HR' : 'Pencari kerja' }}</td>
                            <td class="px-4 py-3">
                                @if ($account->isMember())
                                    <x-panel.badge tone="green">Member</x-panel.badge>
                                    <p class="mt-1 text-xs text-[#4A6274] tabular-nums">sejak {{ $account->member_since->format('d/m/Y H:i') }}</p>
                                @else
                                    <x-panel.badge>Free</x-panel.badge>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                @if ($account->isMember())
                                    <form method="POST" action="{{ route('admin.memberships.revoke', $account) }}" class="flex items-center justify-end gap-2" onsubmit="return confirm('Cabut status membership akun ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <input name="reason" required maxlength="255" placeholder="Alasan pencabutan" aria-label="Alasan pencabutan membership" class="h-[34px] w-36 rounded-[6px] border border-[#C5D3E0] bg-white px-2.5 text-xs text-[#193546] focus:border-[#065B98] focus:outline-none">
                                        <button type="submit" class="inline-flex h-[34px] items-center justify-center whitespace-nowrap rounded-[6px] bg-[#D97706] px-3 text-xs font-semibold text-white transition-colors hover:bg-[#B45309]">Cabut</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.memberships.grant', $account) }}" class="flex items-center justify-end gap-2">
                                        @csrf
                                        <input name="reason" required maxlength="255" placeholder="Alasan aktivasi manual" aria-label="Alasan aktivasi membership" class="h-[34px] w-36 rounded-[6px] border border-[#C5D3E0] bg-white px-2.5 text-xs text-[#193546] focus:border-[#065B98] focus:outline-none">
                                        <button type="submit" class="inline-flex h-[34px] items-center justify-center whitespace-nowrap rounded-[6px] bg-[#1B7FDC] px-3 text-xs font-semibold text-white transition-colors hover:bg-[#065B98]">Aktifkan</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-10 text-center text-sm text-[#4A6274]">Tidak ada pengguna yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>

    <section class="mt-8 overflow-hidden rounded-[8px] border border-[#D8E2EC] bg-white">
        <div class="border-b border-[#D8E2EC] bg-[#EEF3F8] px-4 py-3">
            <h2 class="text-xs font-bold uppercase tracking-[0.06em] text-[#193546]">Pantauan operasional: HR kurang responsif / diblokir</h2>
            <p class="mt-0.5 text-xs text-[#4A6274] tabular-nums">HR dengan lamaran terbengkalai (belum dibuka lebih dari {{ config('hiring.unopened_days') }} hari).</p>
        </div>
        <div class="w-full overflow-x-auto">
            <table class="w-full divide-y divide-[#D8E2EC] text-sm">
                <thead class="bg-[#F8FAFC] text-left text-[11px] font-bold uppercase tracking-[0.06em] text-[#193546]">
                    <tr>
                        <th class="px-4 py-3">Perusahaan (HR)</th>
                        <th class="px-4 py-3">Lamaran terbengkalai</th>
                        <th class="px-4 py-3">Rasio buka CV</th>
                        <th class="px-4 py-3">Status operasional</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D8E2EC]">
                    @forelse ($slowEmployers as $item)
                        <tr class="hover:bg-[#F8FAFC]">
                            <td class="px-4 py-3">
                                <p class="flex items-center gap-2 font-semibold text-[#193546]">{{ $item['employer']->name }} <x-verified-badge :user="$item['employer']" /></p>
                                <p class="text-xs text-[#4A6274]">{{ $item['employer']->email }}</p>
                            </td>
                            <td class="px-4 py-3 font-semibold text-[#193546] tabular-nums">{{ $item['report']['overdue'] }}</td>
                            <td class="px-4 py-3 text-xs font-medium text-[#4A6274] tabular-nums">
                                {{ $item['report']['open_rate'] !== null ? $item['report']['open_rate'].'%' : 'Belum dinilai' }}
                            </td>
                            <td class="px-4 py-3">
                                @if ($item['report']['blocked'])
                                    <x-panel.badge tone="red">Diblokir pasang lowongan</x-panel.badge>
                                @else
                                    <x-panel.badge tone="amber">Kurang responsif</x-panel.badge>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-sm text-[#4A6274]">Semua HR dalam kondisi responsif.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
