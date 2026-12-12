<!DOCTYPE html>
<html lang="id">
<head>
  <title>Member — RIPKI Karier Indonesia</title>
  @include('membership._head')
</head>
<body>
  <x-navbar />

  <main class="m-wrap">
    @if (session('member_status'))
      <div class="m-flash">{{ session('member_status') }}</div>
    @endif
    @if (session('member_notice') && ! $user->isMember())
      <div class="m-flash">{{ session('member_notice') }}</div>
    @endif

    <section class="m-card">
      @if ($user->isMember())
        <h1><i class="fa-solid fa-crown"></i> Anda Member RIPKI</h1>
        <p class="m-muted">Aktif selamanya sejak {{ $user->member_since->timezone(config('membership.timezone'))->format('d M Y') }}.</p>
        <ul class="m-list">
          <li><i class="fa-solid fa-check"></i>Lamaran tanpa batas harian</li>
          <li><i class="fa-solid fa-check"></i>Buat dan edit CV ATS</li>
        </ul>
        <a href="{{ route('employee.cv.builder') }}" class="m-btn">Buat CV ATS</a>
        <a href="{{ route('loker') }}" class="m-link">Cari lowongan</a>
        @if ($receipt)
          <a href="{{ route('member.receipt', $receipt) }}" class="m-link">Lihat struk pembayaran</a>
        @endif
      @else
        <h1>Jadi Member RIPKI</h1>
        <p class="m-muted">Sisa kuota Anda hari ini: <strong>{{ $remaining }} dari {{ $limit }} perusahaan</strong>.</p>
        <div class="m-price">Rp {{ number_format($price, 0, ',', '.') }}</div>
        <p class="m-muted">Sekali bayar, berlaku selamanya.</p>
        <ul class="m-list">
          <li><i class="fa-solid fa-check"></i>Lamaran tanpa batas harian</li>
          <li><i class="fa-solid fa-check"></i>Buat dan edit CV ATS</li>
        </ul>
        @if ($simulation)
          <form method="POST" action="{{ route('member.checkout') }}">
            @csrf
            <button type="submit" class="m-btn">Bayar Sekarang</button>
          </form>
        @else
          <p class="m-muted">Pembayaran belum tersedia.</p>
        @endif
      @endif
    </section>
  </main>
</body>
</html>
