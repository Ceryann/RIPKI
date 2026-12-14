<!DOCTYPE html>
<html lang="id">
<head>
  <title>Status Pembayaran — RIPKI Karier Indonesia</title>
  @include('membership._head')
</head>
<body>
  <x-navbar />

  <main class="m-wrap">
    <section class="m-card">
      <h1>{{ $open ? 'Menunggu Pembayaran' : 'Pembayaran Kedaluwarsa' }}</h1>
      <p class="m-muted">
        {{ $open
            ? 'Member aktif otomatis setelah pembayaran diterima. Kalau Anda sudah membayar, tekan Cek Status.'
            : 'Batas waktu tagihan ini sudah lewat. Buat pembayaran baru dari halaman member.' }}
      </p>
      <div class="m-price">Rp {{ number_format($payment->amount, 0, ',', '.') }}</div>
      <div class="m-row"><span>Nomor pesanan</span><strong>{{ $payment->order_id }}</strong></div>

      @if ($open)
        <div class="m-row"><span>Bayar sebelum</span><strong>{{ $payment->expires_at->timezone(config('membership.timezone'))->format('d M Y, H:i') }} WIB</strong></div>
        <a href="{{ $payment->redirect_url }}" class="m-btn">Lanjutkan Pembayaran</a>
        <a href="{{ route('member.payment', $payment) }}" class="m-link">Cek Status</a>
      @else
        <a href="{{ route('member.index') }}" class="m-btn">Ke Halaman Member</a>
      @endif
    </section>
  </main>

  <x-footer />
</body>
</html>
