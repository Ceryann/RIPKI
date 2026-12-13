@extends('panel.layout')

@section('title', 'Kelola membership (ACD)')

@section('content')
    <h1 class="text-2xl font-bold">Kelola membership & operasional (Bagian ACD)</h1>
    <p class="mb-4 mt-1 text-sm text-slate-600">Kelola aktivasi atau pencabutan status membership secara manual serta pantau responsivitas penyedia kerja (HR).</p>

    <div class="mb-6 grid gap-3 sm:grid-cols-3">
        <div class="rounded-lg border border-slate-200 bg-white p-4">
            <p class="text-sm text-slate-500">Member aktif</p>
            <p class="mt-1 text-2xl font-semibold text-emerald-700">{{ number_format($activeMembersCount, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4">
            <p class="text-sm text-slate-500">Pengguna free</p>
            <p class="mt-1 text-2xl font-semibold text-slate-900">{{ number_format($freeUsersCount, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4">
            <p class="text-sm text-slate-500">HR kurang responsif / diblokir</p>
            <p class="mt-1 text-2xl font-semibold text-amber-700">{{ number_format($slowEmployers->count(), 0, ',', '.') }}</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.memberships.index') }}" class="mb-4 flex flex-wrap items-end gap-3 rounded-lg border border-slate-200 bg-white p-4">
        <div class="flex-1">
            <label for="q" class="mb-1 block text-sm font-medium">Cari nama atau email</label>
            <input id="q" name="q" value="{{ $q }}" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label for="membership" class="mb-1 block text-sm font-medium">Status membership</label>
            <select id="membership" name="membership" class="rounded-md border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua</option>
                <option value="member" @selected($membership === 'member')>Member aktif</option>
                <option value="free" @selected($membership === 'free')>Free</option>
            </select>
        </div>
        <div>
            <label for="role" class="mb-1 block text-sm font-medium">Peran</label>
            <select id="role" name="role" class="rounded-md border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua</option>
                <option value="seeker" @selected($role === 'seeker')>Pencari kerja</option>
                <option value="employer" @selected($role === 'employer')>HR</option>
            </select>
        </div>
        <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Cari</button>
    </form>

    <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-slate-600">
                <tr>
                    <th class="px-4 py-3 font-medium">Pengguna</th>
                    <th class="px-4 py-3 font-medium">Peran</th>
                    <th class="px-4 py-3 font-medium">Status Membership</th>
                    <th class="px-4 py-3 text-right font-medium">Tindakan Manual</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($users as $account)
                    <tr class="align-top">
                        <td class="px-4 py-3">
                            <p class="font-medium">{{ $account->name }}</p>
                            <p class="text-xs text-slate-500">{{ $account->email }}</p>
                        </td>
                        <td class="px-4 py-3">{{ $account->role === 'employer' ? 'HR' : 'Pencari kerja' }}</td>
                        <td class="px-4 py-3">
                            @if ($account->isMember())
                                <x-panel.badge tone="green">Member</x-panel.badge>
                                <p class="mt-1 text-xs text-slate-500">sejak {{ $account->member_since->format('d/m/Y H:i') }}</p>
                            @else
                                <x-panel.badge>Free</x-panel.badge>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            @if ($account->isMember())
                                <form method="POST" action="{{ route('admin.memberships.revoke', $account) }}" class="flex justify-end gap-2" onsubmit="return confirm('Cabut status membership akun ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <input name="reason" required maxlength="255" placeholder="Alasan pencabutan" aria-label="Alasan pencabutan membership" class="w-44 rounded-md border border-slate-300 px-2 py-1.5 text-xs">
                                    <button type="submit" class="rounded-md border border-red-300 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50">Cabut</button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('admin.memberships.grant', $account) }}" class="flex justify-end gap-2">
                                    @csrf
                                    <input name="reason" required maxlength="255" placeholder="Alasan aktivasi manual" aria-label="Alasan aktivasi membership" class="w-44 rounded-md border border-slate-300 px-2 py-1.5 text-xs">
                                    <button type="submit" class="rounded-md bg-emerald-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-emerald-700">Aktifkan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-10 text-center text-slate-500">Tidak ada pengguna yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>

    <section class="mt-8 rounded-lg border border-slate-200 bg-white">
        <div class="border-b border-slate-200 px-4 py-3">
            <h2 class="font-semibold">Pantauan operasional: HR kurang responsif / diblokir</h2>
            <p class="text-xs text-slate-500">HR dengan lamaran terbengkalai (belum dibuka lebih dari {{ config('hiring.unopened_days') }} hari).</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-4 py-3 font-medium">Perusahaan (HR)</th>
                        <th class="px-4 py-3 font-medium">Lamaran terbengkalai</th>
                        <th class="px-4 py-3 font-medium">Rasio buka CV</th>
                        <th class="px-4 py-3 font-medium">Status operasional</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($slowEmployers as $item)
                        <tr>
                            <td class="px-4 py-3">
                                <p class="flex items-center gap-2 font-medium">{{ $item['employer']->name }} <x-verified-badge :user="$item['employer']" /></p>
                                <p class="text-xs text-slate-500">{{ $item['employer']->email }}</p>
                            </td>
                            <td class="px-4 py-3 font-medium">{{ $item['report']['overdue'] }}</td>
                            <td class="px-4 py-3 text-slate-600">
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
                        <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">Semua HR dalam kondisi responsif.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
