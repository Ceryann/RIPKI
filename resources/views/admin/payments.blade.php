@extends('panel.layout')

@section('title', 'Transaksi Pembayaran (ACD)')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3 border-b border-[#D8E2EC] pb-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-[#193546]">Transaksi Pembayaran (Bagian ACD)</h1>
            <p class="mt-1 text-sm text-[#4A6274]">Pantau transaksi Midtrans, lakukan rekonsiliasi status manual, dan ekspor laporan keuangan.</p>
        </div>
        <a href="{{ route('admin.payments.export', request()->query()) }}"
           class="inline-flex h-[34px] items-center justify-center rounded-[6px] border border-[#C5D3E0] bg-white px-3.5 text-xs font-semibold text-[#193546] transition-colors hover:border-[#065B98] hover:text-[#065B98]">
            Ekspor CSV
        </a>
    </div>

    <div class="mb-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-[8px] border border-[#D8E2EC] border-l-[3px] border-l-[#0DB8D3] bg-white p-4">
            <p class="text-[11px] font-bold uppercase tracking-[0.06em] text-[#4A6274]">Total pendapatan lunas</p>
            <p class="mt-1.5 text-2xl font-bold tracking-tight text-[#193546] tabular-nums">Rp {{ number_format($summary['total_paid_amount'], 0, ',', '.') }}</p>
        </div>
        <div class="rounded-[8px] border border-[#D8E2EC] border-l-[3px] border-l-[#065B98] bg-white p-4">
            <p class="text-[11px] font-bold uppercase tracking-[0.06em] text-[#4A6274]">Pendapatan bulan ini</p>
            <p class="mt-1.5 text-2xl font-bold tracking-tight text-[#193546] tabular-nums">Rp {{ number_format($summary['monthly_paid_amount'], 0, ',', '.') }}</p>
        </div>
        <div class="rounded-[8px] border border-[#D8E2EC] border-l-[3px] border-l-[#D97706] bg-white p-4">
            <p class="text-[11px] font-bold uppercase tracking-[0.06em] text-[#4A6274]">Transaksi pending</p>
            <p class="mt-1.5 text-2xl font-bold tracking-tight text-[#193546] tabular-nums">{{ number_format($summary['pending_count'], 0, ',', '.') }}</p>
        </div>
        <div class="rounded-[8px] border border-[#D8E2EC] border-l-[3px] border-l-[#193546] bg-white p-4">
            <p class="text-[11px] font-bold uppercase tracking-[0.06em] text-[#4A6274]">Transaksi kedaluwarsa</p>
            <p class="mt-1.5 text-2xl font-bold tracking-tight text-[#193546] tabular-nums">{{ number_format($summary['expired_count'], 0, ',', '.') }}</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.payments.index') }}" class="mb-4 grid gap-3 rounded-[8px] border border-[#D8E2EC] bg-white p-4 sm:grid-cols-2 lg:grid-cols-6">
        <div class="lg:col-span-2">
            <label for="q" class="mb-1 block text-xs font-semibold text-[#193546]">Cari Order ID, nama, atau email</label>
            <input id="q" name="q" value="{{ $filters['q'] }}" placeholder="Contoh: MBR-... atau email" class="h-[34px] w-full rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs text-[#193546] focus:border-[#065B98] focus:outline-none">
        </div>
        <div>
            <label for="status" class="mb-1 block text-xs font-semibold text-[#193546]">Status</label>
            <select id="status" name="status" class="h-[34px] w-full rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs text-[#193546] focus:border-[#065B98] focus:outline-none">
                <option value="">Semua status</option>
                <option value="{{ \App\Models\Payment::PAID }}" @selected($filters['status'] === \App\Models\Payment::PAID)>Lunas (paid)</option>
                <option value="{{ \App\Models\Payment::PENDING }}" @selected($filters['status'] === \App\Models\Payment::PENDING)>Menunggu (pending)</option>
                <option value="{{ \App\Models\Payment::EXPIRED }}" @selected($filters['status'] === \App\Models\Payment::EXPIRED)>Kedaluwarsa (expired)</option>
            </select>
        </div>
        <div>
            <label for="method" class="mb-1 block text-xs font-semibold text-[#193546]">Metode</label>
            <select id="method" name="method" class="h-[34px] w-full rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs text-[#193546] focus:border-[#065B98] focus:outline-none">
                <option value="">Semua metode</option>
                @foreach ($methodOptions as $value => $label)
                    <option value="{{ $value }}" @selected($filters['method'] === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="from" class="mb-1 block text-xs font-semibold text-[#193546]">Dari tanggal</label>
            <input id="from" type="date" name="from" value="{{ $filters['from'] }}" class="h-[34px] w-full rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs text-[#193546] tabular-nums focus:border-[#065B98] focus:outline-none">
        </div>
        <div>
            <label for="to" class="mb-1 block text-xs font-semibold text-[#193546]">Sampai tanggal</label>
            <input id="to" type="date" name="to" value="{{ $filters['to'] }}" class="h-[34px] w-full rounded-[6px] border border-[#C5D3E0] bg-white px-3 text-xs text-[#193546] tabular-nums focus:border-[#065B98] focus:outline-none">
        </div>
        <div class="flex items-end gap-2 sm:col-span-2 lg:col-span-6">
            <button type="submit" class="inline-flex h-[34px] items-center justify-center rounded-[6px] bg-[#193546] px-3.5 text-xs font-semibold text-white transition-colors hover:bg-[#065B98]">Terapkan filter</button>
            <a href="{{ route('admin.payments.index') }}" class="inline-flex h-[34px] items-center justify-center rounded-[6px] border border-[#C5D3E0] bg-white px-3.5 text-xs font-semibold text-[#193546] transition-colors hover:border-[#065B98] hover:text-[#065B98]">Reset</a>
        </div>
    </form>

    <div class="rounded-[8px] border border-[#D8E2EC] bg-white">
        <div class="w-full overflow-x-auto">
            <table class="w-full divide-y divide-[#D8E2EC] text-sm">
                <thead class="bg-[#EEF3F8] text-left text-[11px] font-bold uppercase tracking-[0.06em] text-[#193546]">
                    <tr>
                        <th class="px-4 py-3">Order ID</th>
                        <th class="px-4 py-3">Pengguna</th>
                        <th class="px-4 py-3">Nominal</th>
                        <th class="px-4 py-3">Metode</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Waktu</th>
                        <th class="px-4 py-3 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D8E2EC]">
                    @forelse ($payments as $payment)
                        @php
                            $tone = match ($payment->status) {
                                \App\Models\Payment::PAID => 'green',
                                \App\Models\Payment::PENDING => 'amber',
                                default => 'slate',
                            };
                            $statusText = match ($payment->status) {
                                \App\Models\Payment::PAID => 'Lunas',
                                \App\Models\Payment::PENDING => 'Menunggu',
                                default => 'Kedaluwarsa',
                            };
                        @endphp
                        <tr class="align-top hover:bg-[#F8FAFC]">
                            <td class="whitespace-nowrap px-4 py-3 font-mono text-xs font-semibold text-[#193546] tabular-nums">{{ $payment->order_id }}</td>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-[#193546]">{{ $payment->user?->name ?? 'Akun dihapus' }}</p>
                                <p class="text-xs text-[#4A6274]">{{ $payment->user?->email ?? '—' }}</p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 font-semibold text-[#193546] tabular-nums">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-xs font-medium text-[#4A6274]">{{ $payment->methodLabel() }}</td>
                            <td class="px-4 py-3">
                                <x-panel.badge :tone="$tone">{{ $statusText }}</x-panel.badge>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-xs text-[#4A6274] tabular-nums">
                                <p>Dibuat: {{ $payment->created_at?->format('d/m/Y H:i') }}</p>
                                @if ($payment->paid_at)
                                    <p class="font-semibold text-emerald-700">Lunas: {{ $payment->paid_at->format('d/m/Y H:i') }}</p>
                                @elseif ($payment->expires_at)
                                    <p>Batas: {{ $payment->expires_at->format('d/m/Y H:i') }}</p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right">
                                <form method="POST" action="{{ route('admin.payments.sync', $payment) }}" class="inline-flex justify-end">
                                    @csrf
                                    <button type="submit" class="inline-flex h-[34px] items-center justify-center whitespace-nowrap rounded-[6px] bg-[#1B7FDC] px-3 text-xs font-semibold text-white transition-colors hover:bg-[#065B98]">
                                        Sinkron Midtrans
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-sm text-[#4A6274]">Tidak ada transaksi pembayaran yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $payments->links() }}</div>
@endsection
