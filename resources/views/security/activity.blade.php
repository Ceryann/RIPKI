@extends('panel.layout')

@section('title', 'Keamanan akun')

@section('content')
    @php($bag = $errors->getBag('logoutOthers'))

    <h1 class="text-2xl font-bold">Keamanan akun</h1>
    <p class="mb-6 mt-1 text-sm text-slate-600">
        Pantau perangkat yang sedang login dan riwayat masuk ke akun Anda.
        <a href="{{ route('two-factor.show') }}" class="text-indigo-700 hover:underline">Atur autentikasi dua faktor</a>
    </p>

    <section class="mb-8 rounded-lg border border-slate-200 bg-white">
        <div class="border-b border-slate-200 px-4 py-3">
            <h2 class="font-semibold">Perangkat yang sedang login</h2>
        </div>

        @if (! $sessionsSupported)
            <p class="px-4 py-6 text-sm text-slate-600">Daftar sesi hanya tersedia bila <code class="rounded bg-slate-100 px-1">SESSION_DRIVER=database</code>.</p>
        @else
            <ul class="divide-y divide-slate-100">
                @foreach ($sessions as $session)
                    <li class="flex flex-wrap items-center justify-between gap-3 px-4 py-3 text-sm">
                        <div>
                            <p class="font-medium">
                                {{ $session['device'] }}
                                @if ($session['current'])
                                    <x-panel.badge tone="green" class="ml-1">Perangkat ini</x-panel.badge>
                                @endif
                            </p>
                            <p class="text-slate-500">IP {{ $session['ip'] ?? 'tidak diketahui' }} · aktif {{ $session['last_active']->diffForHumans() }}</p>
                        </div>
                        @unless ($session['current'])
                            <form method="POST" action="{{ route('security.sessions.revoke', $session['ref']) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium hover:bg-slate-50">Keluarkan</button>
                            </form>
                        @endunless
                    </li>
                @endforeach
            </ul>

            @if ($sessions->count() > 1)
                <form method="POST" action="{{ route('security.logout-others') }}" class="space-y-2 border-t border-slate-200 p-4">
                    @csrf
                    <h3 class="text-sm font-semibold">Keluar dari semua perangkat lain</h3>
                    @if ($hasPassword)
                        <label for="current_password" class="block text-sm text-slate-600">Masukkan kata sandi Anda untuk konfirmasi.</label>
                        <input id="current_password" type="password" name="current_password" autocomplete="current-password" required class="w-full max-w-sm rounded-md border border-slate-300 px-3 py-2 text-sm">
                        @if ($bag->has('current_password'))
                            <p class="text-sm text-red-700">{{ $bag->first('current_password') }}</p>
                        @endif
                    @else
                        <label for="confirmation" class="block text-sm text-slate-600">Ketik KELUAR untuk konfirmasi.</label>
                        <input id="confirmation" name="confirmation" autocomplete="off" required class="w-full max-w-sm rounded-md border border-slate-300 px-3 py-2 text-sm">
                        @if ($bag->has('confirmation'))
                            <p class="text-sm text-red-700">{{ $bag->first('confirmation') }}</p>
                        @endif
                    @endif
                    <button type="submit" class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">Keluarkan semua perangkat lain</button>
                </form>
            @endif
        @endif
    </section>

    <section class="rounded-lg border border-slate-200 bg-white">
        <div class="border-b border-slate-200 px-4 py-3">
            <h2 class="font-semibold">Riwayat login terakhir</h2>
            <p class="text-xs text-slate-500">Disimpan {{ \App\Models\LoginActivity::RETENTION_DAYS }} hari. Bila ada login yang tidak Anda kenali, ganti kata sandi dan keluarkan semua perangkat lain.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-4 py-3 font-medium">Waktu</th>
                        <th class="px-4 py-3 font-medium">Cara masuk</th>
                        <th class="px-4 py-3 font-medium">IP</th>
                        <th class="px-4 py-3 font-medium">Perangkat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($activities as $activity)
                        <tr>
                            <td class="whitespace-nowrap px-4 py-3">{{ $activity->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3">{{ $activity->methodLabel() }}</td>
                            <td class="px-4 py-3">{{ $activity->ip_address ?? '-' }}</td>
                            <td class="max-w-xs truncate px-4 py-3 text-slate-500" title="{{ $activity->user_agent }}">{{ $activity->user_agent ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">Belum ada login tercatat. Riwayat mulai terisi dari login berikutnya.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
