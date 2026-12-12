<!DOCTYPE html>
<html lang="id">
<head>
  <title>Pilih Pembayaran — RIPKI Karier Indonesia</title>
  @include('membership._head')
</head>
<body>
  <x-navbar />

  <main class="m-wrap">
    <section class="m-card">
      <div class="m-sim">Simulasi: tidak ada uang sungguhan yang dipotong.</div>
      <h1>Pilih Metode Pembayaran</h1>
      <p class="m-muted">Member RIPKI (selamanya)</p>
      <div class="m-price">Rp {{ number_format($payment->amount, 0, ',', '.') }}</div>

      @if ($errors->any())
        <div class="m-flash">{{ $errors->first() }}</div>
      @endif

      <form method="POST" action="{{ route('member.method', $payment) }}">
        @csrf
        @foreach (['qris' => 'QRIS', 'ewallet' => 'E-Wallet', 'bank' => 'Transfer Bank'] as $type => $heading)
          <div class="m-group">{{ $heading }}</div>
          @foreach ($methods as $key => $method)
            @if ($method['type'] === $type)
              <label class="m-option">
                <input type="radio" name="method" value="{{ $key }}" required @checked($payment->method === $key)>
                <span>{{ $method['label'] }}</span>
              </label>
            @endif
          @endforeach
        @endforeach
        <button type="submit" class="m-btn">Lanjutkan</button>
      </form>
      <a href="{{ route('member.index') }}" class="m-link">Batal</a>
    </section>
  </main>
</body>
</html>
