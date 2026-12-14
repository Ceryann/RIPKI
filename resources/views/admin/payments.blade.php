@extends('panel.layout')

@section('title', 'Transaksi pembayaran (ACD)')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold">Transaksi pembayaran (Bagian ACD)</h1>
            <p class="mt-1 text-sm text-slate-600">Pantau transaksi Midtrans, lakukan rekonsiliasi status manual, dan ekspor laporan keuangan.</p>
        </div>
        <a href="{{ route('admin.payments.export', request()->query()) }}"
           class="rounded-md border border-emerald-300 bg-emerald-50 px-4 py-2 text-sm font-medium text-emerald-800 hover:bg-emerald-100">
            Ekspor CSV
        </a>
    </div>

    <div class="mb-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-lg border border-slate-200 bg-white p-4">
            <p class="text-sm text-slate-500">Total pendapatan lunas</p>
            <p class="mt-1 text-2xl font-semibold text-emerald-700">Rp {{ number_format($summary['total_paid_amount'], 0, ',', '.') }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4">
            <p class="text-sm text-slate-500">Pendapatan bulan ini</p>
            <p class="mt-1 text-2xl font-semibold text-slate-900">Rp {{ number_format($summary['monthly_paid_amount'], 0, ',', '.') }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4">
            <p class="text-sm text-slate-500">Transaksi pending</p>
            <p class="mt-1 text-2xl font-semibold text-amber-700">{{ number_format($summary['pending_count'], 0, ',', '.') }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4">
            <p class="text-sm text-slate-500">Transaksi kedaluwarsa</p>
            <p class="mt-1 text-2xl font-semibold text-slate-700">{{ number_format($summary['expired_count'], 0, ',', '.') }}</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.payments.index') }}" class="mb-4 grid gap-3 rounded-lg border border-slate-200 bg-white p-4 sm:grid-cols-2 lg:grid-cols-6">
        <div class="lg:col-span-2">
            <label for="q" class="mb-1 block text-sm font-medium">Cari Order ID, nama, atau email</label>
            <input id="q" name="q" value="{{ $filters['q'] }}" placeholder="Contoh: MBR-... atau email" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label for="status" class="mb-1 block text-sm font-medium">Status</label>
            <select id="status" name="status" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua status</option>
                <option value="{{ \App\Models\Payment::PAID }}" @selected($filters['status'] === \App\Models\Payment::PAID)>Lunas (paid)</option>
                <option value="{{ \App\Models\Payment::PENDING }}" @selected($filters['status'] === \App\Models\Payment::PENDING)>Menunggu (pending)</option>
                <option value="{{ \App\Models\Payment::EXPIRED }}" @selected($filters['status'] === \App\Models\Payment::EXPIRED)>Kedaluwarsa (expired)</option>
            </select>
        </div>
        <div>
            <label for="method" class="mb-1 block text-sm font-medium">Metode</label>
            <select id="method" name="method" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                <option value="">Semua metode</option>
                @foreach ($methodOptions as $value => $label)
                    <option value="{{ $value }}" @selected($filters['method'] === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="from" class="mb-1 block text-sm font-medium">Dari tanggal</label>
            <input id="from" type="date" name="from" value="{{ $filters['from'] }}" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label for="to" class="mb-1 block text-sm font-medium">Sampai tanggal</label>
            <input id="to" type="date" name="to" value="{{ $filters['to'] }}" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div class="flex items-end gap-2 sm:col-span-2 lg:col-span-6">
            <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Terapkan filter</button>
            <a href="{{ route('admin.payments.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Reset</a>
        </div>
    </form>

    <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-slate-600">
                <tr>
                    <th class="px-4 py-3 font-medium">Order ID</th>
                    <th class="px-4 py-3 font-medium">Pengguna</th>
                    <th class="px-4 py-3 font-medium">Nominal</th>
                    <th class="px-4 py-3 font-medium">Metode</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3 font-medium">Waktu</th>
                    <th class="px-4 py-3 text-right font-medium">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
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
                    <tr class="align-top">
                        <td class="whitespace-nowrap px-4 py-3 font-mono text-xs text-slate-700">{{ $payment->order_id }}</td>
                        <td class="px-4 py-3">
                            <p class="font-medium">{{ $payment->user?->name ?? 'Akun dihapus' }}</p>
                            <p class="text-xs text-slate-500">{{ $payment->user?->email ?? '—' }}</p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 font-medium">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $payment->methodLabel() }}</td>
                        <td class="px-4 py-3">
                            <x-panel.badge :tone="$tone">{{ $statusText }}</x-panel.badge>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-xs text-slate-500">
                            <p>Dibuat: {{ $payment->created_at?->format('d/m/Y H:i') }}</p>
                            @if ($payment->paid_at)
                                <p class="text-emerald-700">Lunas: {{ $payment->paid_at->format('d/m/Y H:i') }}</p>
                            @elseif ($payment->expires_at)
                                <p>Batas: {{ $payment->expires_at->format('d/m/Y H:i') }}</p>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <form method="POST" action="{{ route('admin.payments.sync', $payment) }}">
                                @csrf
                                <button type="submit" class="rounded-md border border-indigo-300 px-3 py-1.5 text-xs font-medium text-indigo-700 hover:bg-indigo-50">
                                    Sinkron Midtrans
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-slate-500">Tidak ada transaksi pembayaran yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $payments->links() }}</div>
@endsection
