<!DOCTYPE html>
<html lang="id">
<head>
  <title>Bayar {{ $payment->methodLabel() }} — RIPKI Karier Indonesia</title>
  @include('membership._head')
</head>
<body>
  <x-navbar />

  <main class="m-wrap">
    <section class="m-card">
      <div class="m-sim">Simulasi: jangan transfer atau mengirim uang sungguhan.</div>
      <h1>Bayar dengan {{ $payment->methodLabel() }}</h1>
      <p class="m-muted">Selesaikan dalam <strong id="countdown" data-expires="{{ $payment->expires_at->getTimestamp() }}">{{ config('membership.expiry_minutes') }}:00</strong></p>
      <div class="m-price">Rp {{ number_format($payment->amount, 0, ',', '.') }}</div>

      @if ($type === 'qris')
        <div class="m-qr" id="qr" data-text="SIMULASI RIPKI {{ $payment->order_id }} Rp{{ $payment->amount }}"></div>
        <ol class="m-steps">
          <li>Buka e-wallet atau m-banking Anda.</li>
          <li>Pilih menu Scan atau QRIS, lalu arahkan ke kode di atas.</li>
          <li>Periksa nominalnya, lalu konfirmasi.</li>
        </ol>
      @else
        <p class="m-muted">{{ $type === 'bank' ? 'Nomor Virtual Account' : 'Kode pembayaran' }}</p>
        <div class="m-code">{{ $payment->paymentCode() }}</div>
        <ol class="m-steps">
          @if ($type === 'bank')
            <li>Buka m-banking atau ATM {{ strtoupper($payment->method) }}.</li>
            <li>Pilih Transfer, lalu Virtual Account.</li>
            <li>Masukkan nomor di atas, periksa nominalnya, lalu konfirmasi.</li>
          @else
            <li>Buka aplikasi {{ $payment->methodLabel() }}.</li>
            <li>Pilih Bayar, lalu masukkan kode pembayaran di atas.</li>
            <li>Periksa nominalnya, lalu konfirmasi.</li>
          @endif
        </ol>
      @endif

      <form method="POST" action="{{ route('member.pay', $payment) }}" id="payForm">
        @csrf
        <button type="submit" class="m-btn" id="payBtn">Saya Sudah Bayar (Simulasi)</button>
      </form>
      <a href="{{ route('member.payment', ['payment' => $payment, 'ganti' => 1]) }}" class="m-link">Ganti metode pembayaran</a>
    </section>
  </main>

  @if ($type === 'qris')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
  @endif
  <script>
    (function () {
      var qr = document.getElementById('qr');
      if (qr && window.QRCode) {
        new QRCode(qr, { text: qr.dataset.text, width: 200, height: 200 });
      }

      var timer = document.getElementById('countdown');
      var expires = Number(timer.dataset.expires) * 1000;
      function tick() {
        var left = Math.max(0, Math.round((expires - Date.now()) / 1000));
        timer.textContent = String(Math.floor(left / 60)).padStart(2, '0') + ':' + String(left % 60).padStart(2, '0');
        if (left === 0) {
          clearInterval(interval);
          document.getElementById('payBtn').disabled = true;
          timer.textContent = 'waktu habis';
        }
      }
      var interval = setInterval(tick, 1000);
      tick();

      // Jeda singkat meniru pengecekan status ke penyedia pembayaran.
      var form = document.getElementById('payForm');
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var button = document.getElementById('payBtn');
        button.disabled = true;
        button.textContent = 'Memverifikasi pembayaran...';
        setTimeout(function () { form.submit(); }, 1500);
      });
    })();
  </script>
</body>
</html>
