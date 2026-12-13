@extends('panel.layout')

@section('title', 'Pengguna')

@section('content')
    <h1 class="mb-4 text-2xl font-bold">Pengguna</h1>

    <form method="GET" action="{{ route('admin.users.index') }}" class="mb-4 flex flex-wrap items-end gap-3 rounded-lg border border-slate-200 bg-white p-4">
        <div class="flex-1">
            <label for="q" class="mb-1 block text-sm font-medium">Cari nama atau email</label>
            <input id="q" name="q" value="{{ $q }}" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label for="role" class="mb-1 block text-sm font-medium">Peran</label>
            <select id="role" name="role" class="rounded-md border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua</option>
                <option value="seeker" @selected($role === 'seeker')>Pencari kerja</option>
                <option value="employer" @selected($role === 'employer')>HR</option>
                <option value="admin" @selected($role === 'admin')>Admin</option>
            </select>
        </div>
        <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Cari</button>
    </form>

    <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-slate-600">
                <tr>
                    <th class="px-4 py-3 font-medium">Akun</th>
                    <th class="px-4 py-3 font-medium">Peran</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3 font-medium">Terdaftar</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($users as $account)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-medium">{{ $account->name }}</p>
                            <p class="text-slate-500">{{ $account->email }}</p>
                        </td>
                        <td class="px-4 py-3">{{ match ($account->role) { 'employer' => 'HR', 'admin' => 'Admin', default => 'Pencari kerja' } }}</td>
                        <td class="px-4 py-3">
                            @if ($account->isDisabled())
                                <x-panel.badge tone="red">Dinonaktifkan</x-panel.badge>
                            @else
                                <x-panel.badge tone="green">Aktif</x-panel.badge>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-slate-500">{{ $account->created_at?->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            @if ($account->isDisabled())
                                <form method="POST" action="{{ route('admin.users.enable', $account) }}">
                                    @csrf
                                    <button type="submit" class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium hover:bg-slate-50">Aktifkan</button>
                                </form>
                            @elseif (! $account->isAdmin())
                                <form method="POST" action="{{ route('admin.users.disable', $account) }}" onsubmit="return confirm('Nonaktifkan akun ini? Semua sesinya dikeluarkan{{ $account->role === 'employer' ? ' dan lowongannya disembunyikan' : '' }}.')">
                                    @csrf
                                    <button type="submit" class="rounded-md border border-red-300 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50">Nonaktifkan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">Tidak ada pengguna yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>
@endsection
