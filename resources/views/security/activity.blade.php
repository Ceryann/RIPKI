@extends('panel.layout')

@section('title', 'Keamanan Akun')

@section('content')
    @php($bag = $errors->getBag('logoutOthers'))

    <div class="mb-5 border-b border-[#D8E2EC] pb-4">
        <h1 class="text-2xl font-extrabold tracking-tight text-[#193546]">Keamanan Akun</h1>
        <p class="mt-1 text-sm text-[#4A6274]">
            Pantau perangkat yang sedang login dan riwayat masuk ke akun Anda.
            <a href="{{ route('two-factor.show') }}" class="font-semibold text-[#1B7FDC] hover:text-[#065B98] hover:underline">Atur autentikasi dua faktor &rarr;</a>
        </p>
    </div>

    <section class="mb-6 overflow-hidden rounded-[8px] border border-[#D8E2EC] bg-white">
        <div class="border-b border-[#D8E2EC] bg-[#EEF3F8] px-4 py-3">
            <h2 class="text-xs font-bold uppercase tracking-[0.06em] text-[#193546]">Perangkat yang sedang login</h2>
        </div>

        @if (! $sessionsSupported)
            <p class="px-4 py-6 text-sm text-[#4A6274]">Daftar sesi hanya tersedia bila <code class="rounded-[4px] border border-[#D8E2EC] bg-[#F8FAFC] px-1.5 py-0.5 text-xs text-[#193546]">SESSION_DRIVER=database</code>.</p>
        @else
            <ul class="divide-y divide-[#D8E2EC]">
                @foreach ($sessions as $session)
                    <li class="flex flex-wrap items-center justify-between gap-3 px-4 py-3 text-sm hover:bg-[#F8FAFC]">
                        <div>
                            <p class="font-semibold text-[#193546]">
                                {{ $session['device'] }}
                                @if ($session['current'])
                                    <x-panel.badge tone="green" class="ml-1.5">Perangkat ini</x-panel.badge>
                                @endif
                            </p>
                            <p class="mt-0.5 text-xs text-[#4A6274] tabular-nums">IP {{ $session['ip'] ?? 'tidak diketahui' }} &middot; aktif {{ $session['last_active']->diffForHumans() }}</p>
                        </div>
                        @unless ($session['current'])
                            <form method="POST" action="{{ route('security.sessions.revoke', $session['ref']) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex h-[34px] items-center justify-center rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs font-semibold text-[#193546] transition-colors hover:border-[#065B98] hover:text-[#065B98]">Keluarkan</button>
                            </form>
                        @endunless
                    </li>
                @endforeach
            </ul>

            @if ($sessions->count() > 1)
                <form method="POST" action="{{ route('security.logout-others') }}" class="space-y-3 border-t border-[#D8E2EC] bg-[#F8FAFC] p-4">
                    @csrf
                    <h3 class="text-sm font-bold text-[#193546]">Keluar dari semua perangkat lain</h3>
                    @if ($hasPassword)
                        <div>
                            <label for="current_password" class="mb-1 block text-xs font-medium text-[#4A6274]">Masukkan kata sandi Anda untuk konfirmasi.</label>
                            <input id="current_password" type="password" name="current_password" autocomplete="current-password" required class="h-[34px] w-full max-w-sm rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs text-[#193546] focus:border-[#065B98] focus:outline-none">
                            @if ($bag->has('current_password'))
                                <p class="mt-1 text-xs font-medium text-[#DC2626]">{{ $bag->first('current_password') }}</p>
                            @endif
                        </div>
                    @else
                        <div>
                            <label for="confirmation" class="mb-1 block text-xs font-medium text-[#4A6274]">Ketik KELUAR untuk konfirmasi.</label>
                            <input id="confirmation" name="confirmation" autocomplete="off" required class="h-[34px] w-full max-w-sm rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs text-[#193546] focus:border-[#065B98] focus:outline-none">
                            @if ($bag->has('confirmation'))
                                <p class="mt-1 text-xs font-medium text-[#DC2626]">{{ $bag->first('confirmation') }}</p>
                            @endif
                        </div>
                    @endif
                    <button type="submit" class="inline-flex h-[34px] items-center justify-center rounded-[6px] bg-[#DC2626] px-3.5 text-xs font-semibold text-white transition-colors hover:bg-[#B91C1C]">Keluarkan semua perangkat lain</button>
                </form>
            @endif
        @endif
    </section>

    <section class="overflow-hidden rounded-[8px] border border-[#D8E2EC] bg-white">
        <div class="border-b border-[#D8E2EC] bg-[#EEF3F8] px-4 py-3">
            <h2 class="text-xs font-bold uppercase tracking-[0.06em] text-[#193546]">Riwayat login terakhir</h2>
            <p class="mt-0.5 text-xs text-[#4A6274] tabular-nums">Disimpan {{ \App\Models\LoginActivity::RETENTION_DAYS }} hari. Bila ada login yang tidak Anda kenali, ganti kata sandi dan keluarkan semua perangkat lain.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#D8E2EC] text-sm">
                <thead class="bg-[#EEF3F8] text-left text-[11px] font-bold uppercase tracking-[0.06em] text-[#193546]">
                    <tr>
                        <th class="px-4 py-3">Waktu</th>
                        <th class="px-4 py-3">Cara masuk</th>
                        <th class="px-4 py-3">IP</th>
                        <th class="px-4 py-3">Perangkat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D8E2EC]">
                    @forelse ($activities as $activity)
                        <tr class="hover:bg-[#F8FAFC]">
                            <td class="whitespace-nowrap px-4 py-3 text-xs text-[#4A6274] tabular-nums">{{ $activity->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3 text-xs font-semibold text-[#193546]">{{ $activity->methodLabel() }}</td>
                            <td class="px-4 py-3 font-mono text-xs text-[#4A6274] tabular-nums">{{ $activity->ip_address ?? '-' }}</td>
                            <td class="max-w-xs truncate px-4 py-3 text-xs text-[#4A6274]" title="{{ $activity->user_agent }}">{{ $activity->user_agent ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-sm text-[#4A6274]">Belum ada login tercatat. Riwayat mulai terisi dari login berikutnya.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
