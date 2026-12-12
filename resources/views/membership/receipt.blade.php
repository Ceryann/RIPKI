<!DOCTYPE html>
<html lang="id">
<head>
  <title>Struk (Simulasi) — RIPKI Karier Indonesia</title>
  @include('membership._head')
</head>
<body>
  <x-navbar />

  <main class="m-wrap">
    <section class="m-card">
      <div class="m-sim">Struk simulasi, bukan bukti pembayaran sungguhan.</div>
      <h1><i class="fa-solid fa-circle-check"></i> Pembayaran Berhasil</h1>
      <p class="m-muted">Anda sekarang member RIPKI.</p>
      <div class="m-price">Rp {{ number_format($payment->amount, 0, ',', '.') }}</div>
      <div class="m-row"><span>Nomor pesanan</span><strong>{{ $payment->order_id }}</strong></div>
      <div class="m-row"><span>Metode</span><strong>{{ $payment->methodLabel() }}</strong></div>
      <div class="m-row"><span>Waktu bayar</span><strong>{{ $payment->paid_at->timezone(config('membership.timezone'))->format('d M Y, H:i') }} WIB</strong></div>
      <div class="m-row"><span>Status</span><strong>LUNAS (simulasi)</strong></div>
      <a href="{{ route('member.index') }}" class="m-btn">Selesai</a>
      <a href="#" class="m-link" onclick="window.print(); return false;">Cetak struk</a>
    </section>
  </main>
</body>
</html>
