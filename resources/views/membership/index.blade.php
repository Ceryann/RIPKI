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
      @if ($isEmployer)
        @if ($user->isMember())
          <h1><i class="fa-solid fa-crown"></i> Anda Member HR RIPKI</h1>
          <p class="m-muted">Aktif selamanya sejak {{ $user->member_since->timezone(config('membership.timezone'))->format('d M Y') }}.</p>
          <ul class="m-list">
            <li><i class="fa-solid fa-check"></i>Pasang lowongan tanpa batas (lebih dari {{ $maxJobs }} loker)</li>
            <li><i class="fa-solid fa-check"></i>Pelamar tanpa batas per lowongan (lebih dari {{ $maxApplicantsPerJob }} pelamar)</li>
            <li><i class="fa-solid fa-check"></i>Lowongan tetap tayang di bursa tanpa terhenti kuota pelamar</li>
          </ul>
          <a href="{{ route('hr.pasang') }}" class="m-btn">Pasang Lowongan</a>
          <a href="{{ route('hr.dashboard') }}" class="m-link">Kembali ke Dashboard HR</a>
          @if ($receipt)
            <a href="{{ route('member.receipt', $receipt) }}" class="m-link">Lihat struk pembayaran</a>
          @endif
        @else
          <h1>Jadi Member HR RIPKI</h1>
          <p class="m-muted">Lowongan aktif Anda saat ini: <strong>{{ $activeJobsCount }} dari {{ $maxJobs }} lowongan</strong> (maks. {{ $maxApplicantsPerJob }} pelamar per lowongan).</p>
          <div class="m-price">Rp {{ number_format($price, 0, ',', '.') }}</div>
          <p class="m-muted">Sekali bayar, berlaku selamanya.</p>
          <ul class="m-list">
            <li><i class="fa-solid fa-check"></i>Pasang lowongan tanpa batas (non-member maks. {{ $maxJobs }} loker)</li>
            <li><i class="fa-solid fa-check"></i>Pelamar tanpa batas per lowongan (non-member maks. {{ $maxApplicantsPerJob }} pelamar)</li>
            <li><i class="fa-solid fa-check"></i>Lowongan tetap tampil di bursa lowongan meskipun pelamar melebihi {{ $maxApplicantsPerJob }}</li>
          </ul>
          @if ($ready)
            <form method="POST" action="{{ route('member.checkout') }}">
              @csrf
              <button type="submit" class="m-btn">Bayar Sekarang</button>
            </form>
          @else
            <p class="m-muted">Pembayaran belum tersedia.</p>
          @endif
        @endif
      @else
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
          @if ($ready)
            <form method="POST" action="{{ route('member.checkout') }}">
              @csrf
              <button type="submit" class="m-btn">Bayar Sekarang</button>
            </form>
          @else
            <p class="m-muted">Pembayaran belum tersedia.</p>
          @endif
        @endif
      @endif
    </section>
  </main>

  <x-footer />
</body>
</html>
