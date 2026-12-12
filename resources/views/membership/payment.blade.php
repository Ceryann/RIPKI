<!DOCTYPE html>
<html lang="id">
<head>
  <title>Pembayaran (Simulasi) — RIPKI Karier Indonesia</title>
  @include('membership._head')
</head>
<body>
  <x-navbar />

  <main class="m-wrap">
    <section class="m-card">
      <h1>Pembayaran (Simulasi)</h1>
      <p class="m-muted">Halaman ini hanya simulasi. Tidak ada uang yang dipotong dan tidak perlu memasukkan data rekening atau kartu.</p>
      <ul class="m-list">
        <li>Nomor pesanan: <strong>{{ $payment->order_id }}</strong></li>
        <li>Produk: <strong>Member RIPKI (selamanya)</strong></li>
      </ul>
      <div class="m-price">Rp {{ number_format($payment->amount, 0, ',', '.') }}</div>
      <form method="POST" action="{{ route('member.pay', $payment) }}">
        @csrf
        <button type="submit" class="m-btn">Simulasikan Pembayaran Berhasil</button>
      </form>
      <a href="{{ route('member.index') }}" class="m-link">Batal</a>
    </section>
  </main>
</body>
</html>
