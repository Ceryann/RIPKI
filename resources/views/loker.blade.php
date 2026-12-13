<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Bursa Lowongan Kerja Resmi - RIPKI Indonesia</title>
  <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
  <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/favicon-192.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('assets/apple-touch-icon.png') }}">
  <meta name="description" content="Temukan ribuan lowongan pekerjaan resmi BUMN, Tech, Swasta Nasional dan Multinasional terverifikasi di RIPKI Indonesia.">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@700;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">

  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
  <script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>

  <style>
    *, *::before, *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    :root {
      --ink: #111111;
      --white: #ffffff;
      --arctic-cyan: #0DB8D3;
      --arctic-blue: #1B7FDC;
      --arctic-royal: #065B98;
      --arctic-dark: #193546;
      --arctic-glow-soft: rgba(13, 184, 211, 0.18);
      --muted: #526470;
      --muted-2: #627480;
      --wash: #F2F9FC;
      --giant: #e4eef3;
      --hairline: #d6e4ec;
      --hl: 1;
    }

    html {
      overflow-x: clip;
      background-color: var(--white);
      color: var(--ink);
      font-family: 'Poppins', sans-serif;
    }

    body {
      overflow-x: clip;
      margin: 0;
      padding: 0;
      -webkit-font-smoothing: antialiased;
      background-color: #F6FAFC;
    }

    .portal-gateway {
      position: relative;
      z-index: 5;
      background:
        radial-gradient(circle at 82% 24%, rgba(13, 184, 211, 0.45) 0%, rgba(27, 127, 220, 0.22) 38%, transparent 70%),
        linear-gradient(180deg, #193546 0%, #065B98 38%, #1B7FDC 68%, #9CE3F0 88%, #F6FAFC 100%);
      color: var(--white);
      padding: 145px 24px 65px;
      text-align: center;
    }

    .portal-banner-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 8px 20px;
      border-radius: 999px;
      background: rgba(13, 184, 211, 0.22);
      border: 1px solid rgba(13, 184, 211, 0.6);
      backdrop-filter: blur(6px);
      font-family: 'Lato', sans-serif;
      font-weight: 700;
      font-size: 11px;
      letter-spacing: .12em;
      text-transform: uppercase;
      color: #ffffff;
      margin-bottom: 24px;
    }

    .portal-gateway h2 {
      font-family: 'Lato', sans-serif;
      font-weight: 800;
      font-size: clamp(32px, 5vw, 62px);
      line-height: 1.1;
      letter-spacing: -.02em;
      max-width: 950px;
      margin: 0 auto 16px;
      text-shadow: 0 4px 20px rgba(25, 53, 70, 0.35);
    }

    .portal-gateway p {
      font-family: 'Poppins', sans-serif;
      font-size: clamp(14px, 1.8vw, 17px);
      color: #e6f7fc;
      max-width: 680px;
      margin: 0 auto 36px;
      line-height: 1.6;
    }

    #portal {
      position: relative;
      z-index: 5;
      background: #F6FAFC;
      color: #193546;
      font-family: 'Poppins', sans-serif;
      padding: 0 0 90px;
    }

    .portal-container {
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 24px;
    }

    .portal-search-box {
      background: #ffffff;
      border-radius: 24px;
      box-shadow: 0 15px 40px -10px rgba(25, 53, 70, 0.14);
      border: 1px solid rgba(6, 91, 152, 0.12);
      padding: 26px 30px;
      margin-top: -45px;
      position: relative;
      z-index: 10;
    }

    .portal-tabs {
      display: flex;
      gap: 10px;
      overflow-x: auto;
      padding-bottom: 16px;
      border-bottom: 1px solid #e2eef4;
    }

    .p-tab {
      padding: 10px 18px;
      border-radius: 12px;
      font-family: 'Lato', sans-serif;
      font-weight: 600;
      font-size: 13px;
      border: none;
      background: transparent;
      color: #546d7a;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      white-space: nowrap;
      transition: all .2s;
    }

    .p-tab.active {
      background: #e6f4fa;
      color: var(--arctic-royal);
      font-weight: 700;
    }

    .p-tab:hover:not(.active) {
      background: #F6FAFC;
      color: var(--arctic-blue);
    }

    .portal-inputs {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)) 160px;
      gap: 16px;
      margin-top: 20px;
      align-items: center;
    }

    .p-field {
      background: #F6FAFC;
      border: 1px solid #d9e7ef;
      border-radius: 14px;
      padding: 10px 14px;
      transition: all .2s;
    }

    .p-field:focus-within {
      border-color: var(--arctic-cyan);
      background: #ffffff;
      box-shadow: 0 0 0 3px rgba(13, 184, 211, 0.14);
    }

    .p-field label {
      display: block;
      font-size: 10px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .06em;
      color: #6b8492;
    }

    .p-field input, .p-field select {
      width: 100%;
      border: none;
      background: transparent;
      font-family: 'Poppins', sans-serif;
      font-size: 13px;
      color: #193546;
      outline: none;
      margin-top: 4px;
    }

    .p-search-btn {
      height: 54px;
      background: linear-gradient(135deg, #065B98 0%, #1B7FDC 55%, #0DB8D3 100%);
      color: #ffffff;
      border: none;
      border-radius: 14px;
      font-family: 'Lato', sans-serif;
      font-weight: 700;
      font-size: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      cursor: pointer;
      box-shadow: 0 8px 25px -4px rgba(27, 127, 220, 0.38);
    }

    .cards-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(min(100%, 285px), 1fr));
      gap: 24px;
      margin-top: 36px;
    }

    .j-card {
      position: relative;
      background: #ffffff;
      border-radius: 20px;
      overflow: hidden;
      border: 1px solid #dfebf2;
      box-shadow: 0 6px 20px -4px rgba(25, 53, 70, 0.06);
      display: flex;
      flex-direction: column;
      will-change: transform, opacity;
      transition: box-shadow .3s ease, border-color .3s ease;
    }

    .j-card:hover {
      box-shadow: 0 18px 35px -8px rgba(6, 91, 152, 0.16);
      border-color: #9ed9ea;
    }

    .j-card:focus-within {
      border-color: #0DB8D3;
    }

    /* Seluruh kartu bisa diklik lewat tautan judul (stretched link) */
    .j-card .card-link {
      color: inherit;
      text-decoration: none;
    }

    .j-card .card-link::after {
      content: "";
      position: absolute;
      inset: 0;
      z-index: 1;
    }

    .j-card .card-link:focus-visible {
      outline: none;
    }

    .j-card-img {
      height: 160px;
      position: relative;
      overflow: hidden;
    }

    .j-card-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform .6s ease;
    }

    .j-card:hover .j-card-img img { transform: scale(1.08); }

    .j-badge {
      position: absolute;
      top: 12px;
      left: 12px;
      padding: 4px 10px;
      border-radius: 999px;
      font-family: 'Lato', sans-serif;
      font-size: 10px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .05em;
    }

    .j-badge.bumn { background: #065B98; color: #fff; }
    .j-badge.fresh { background: #0DB8D3; color: #fff; }
    .j-badge.pro { background: #1B7FDC; color: #fff; }

    .j-card-body {
      padding: 18px 20px;
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .j-company {
      font-size: 11.5px;
      font-weight: 600;
      color: #6b8492;
      display: flex;
      align-items: center;
      gap: 6px;
      margin-bottom: 4px;
    }

    .j-title {
      font-family: 'Lato', sans-serif;
      font-size: 16px;
      font-weight: 700;
      color: #193546;
      line-height: 1.3;
    }

    .j-excerpt {
      font-size: 12px;
      line-height: 1.55;
      color: #546d7a;
      margin-top: 8px;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .j-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin: 12px 0;
      font-size: 11px;
      color: #546d7a;
    }

    .j-meta span {
      background: #eef6fa;
      padding: 4px 8px;
      border-radius: 6px;
    }

    .j-footer {
      padding-top: 14px;
      border-top: 1px solid #e6f0f5;
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: auto;
    }

    .j-stipend { font-size: 11px; color: #6b8492; }

    .j-stipend strong {
      display: block;
      font-size: 13.5px;
      color: var(--arctic-royal);
      font-weight: 700;
    }

    .j-detail-cta {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 8px 16px;
      border-radius: 10px;
      font-family: 'Lato', sans-serif;
      font-size: 12px;
      font-weight: 700;
      border: 1.5px solid var(--arctic-royal);
      background: transparent;
      color: var(--arctic-royal);
      transition: background .2s, color .2s;
      white-space: nowrap;
    }

    .j-card:hover .j-detail-cta {
      background: var(--arctic-royal);
      color: #ffffff;
    }

    .j-applied-tag {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 8px 14px;
      border-radius: 10px;
      font-family: 'Lato', sans-serif;
      font-size: 12px;
      font-weight: 700;
      background: #eaf4f8;
      color: #546d7a;
      white-space: nowrap;
    }

    /* Daftar lowongan: tampil dua baris dulu, sisanya lewat tombol "Tampilkan lebih banyak".
       Aturan :not(.is-managed) menjaga tampilan sebelum JS jalan (jumlah kolom grid:
       4 kolom di >=1260px, 3 kolom di 993-1259px, 1 kolom di <=992px). */
    .cards-grid .j-card.is-extra { display: none; }

    @media (min-width: 1260px) {
      .cards-grid:not(.is-managed) .j-card:nth-child(n+9) { display: none; }
    }

    @media (min-width: 993px) and (max-width: 1259px) {
      .cards-grid:not(.is-managed) .j-card:nth-child(n+7) { display: none; }
    }

    @media (max-width: 992px) {
      .cards-grid:not(.is-managed) .j-card:nth-child(n+5) { display: none; }
    }

    .more-wrap {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 24px;
      flex-wrap: wrap;
      margin-top: 26px;
    }

    .more-wrap[hidden] { display: none; }

    .more-btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 4px 2px;
      border: none;
      background: transparent;
      color: var(--arctic-royal);
      font-family: 'Lato', sans-serif;
      font-weight: 700;
      font-size: 14px;
      cursor: pointer;
      transition: color .2s;
    }

    .more-btn[hidden] { display: none; }

    .more-btn:hover,
    .more-btn:focus-visible {
      color: var(--arctic-ocean);
      text-decoration: underline;
      text-underline-offset: 4px;
      outline: none;
    }

    .more-btn.less {
      color: #546d7a;
    }

    .more-btn.less:hover,
    .more-btn.less:focus-visible {
      color: var(--arctic-royal);
    }

    .employer-banner {
      margin-top: 80px;
      background:
        radial-gradient(circle at 85% 20%, rgba(13, 184, 211, 0.45) 0%, transparent 55%),
        linear-gradient(135deg, #193546 0%, #065B98 52%, #1B7FDC 100%);
      border-radius: 28px;
      padding: 45px 40px;
      color: #ffffff;
      display: grid;
      grid-template-columns: 1fr auto;
      gap: 30px;
      align-items: center;
      box-shadow: 0 18px 42px -8px rgba(25, 53, 70, 0.28);
    }

    /* ================= STRIP LOGO MITRA ================= */
    .partner-strip {
      margin-top: 70px;
      background: #ffffff;
      border-radius: 20px;
      border: 1px solid #dfebf2;
      padding: 36px 24px 40px;
      text-align: center;
    }

    .partner-strip .partner-caption {
      font-family: 'Lato', sans-serif;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: .1em;
      color: #6b8492;
      text-transform: uppercase;
    }

    .partner-grid {
      display: grid;
      grid-template-columns: repeat(6, minmax(0, 1fr));
      gap: 16px;
      margin-top: 26px;
      align-items: stretch;
    }

    .partner-logo {
      display: flex;
      align-items: center;
      justify-content: center;
      height: 76px;
      padding: 14px 18px;
      border: 1px solid #e6f0f5;
      border-radius: 14px;
      background: #F6FAFC;
      transition: border-color .25s, box-shadow .25s, transform .25s, background .25s;
    }

    .partner-logo:hover {
      background: #ffffff;
      border-color: #9ed9ea;
      box-shadow: 0 10px 22px -10px rgba(6, 91, 152, .22);
      transform: translateY(-3px);
    }

    .partner-logo img {
      max-width: 100%;
      max-height: 40px;
      width: auto;
      height: auto;
      object-fit: contain;
      /* Abu-abu dulu supaya rapi dan seragam; warna asli muncul saat disorot. */
      filter: grayscale(1);
      opacity: .75;
      transition: filter .25s, opacity .25s;
    }

    .partner-logo:hover img,
    .partner-logo:focus-within img {
      filter: none;
      opacity: 1;
    }

    /* Cadangan teks bila file logo belum ada / gagal dimuat */
    .partner-logo .partner-name {
      display: none;
      font-family: 'Lato', sans-serif;
      font-weight: 800;
      font-size: 13px;
      line-height: 1.25;
      color: #065B98;
      text-transform: uppercase;
    }

    .partner-logo.is-text .partner-name { display: block; }

    @media (max-width: 992px) {
      .portal-gateway { padding: 115px 20px 40px !important; }
      .portal-gateway h2 { font-size: 26px !important; }
      .portal-gateway p { font-size: 13.5px !important; }
      .portal-search-box { margin-top: -25px !important; padding: 18px !important; border-radius: 20px !important; }
      .portal-inputs { grid-template-columns: 1fr !important; gap: 10px !important; }
      .p-tab { padding: 8px 14px !important; font-size: 12px !important; }
      .cards-grid { grid-template-columns: 1fr !important; gap: 18px !important; }
      .employer-banner { grid-template-columns: 1fr !important; padding: 28px 20px !important; border-radius: 20px !important; }
      .employer-banner h3 { font-size: 22px !important; }
      .partner-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }

    @media (max-width: 520px) {
      .partner-strip { padding: 28px 16px 30px; }
      .partner-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
      .partner-logo { height: 68px; }
    }

    @media (prefers-reduced-motion: reduce) {
      .partner-logo, .partner-logo img { transition: none; }
      .partner-logo:hover { transform: none; }
    }
  </style>
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
  <noscript><style>.cards-grid .j-card { display: flex !important; } .more-wrap { display: none !important; }</style></noscript>
</head>
<body>

  <x-navbar />

  <div class="portal-gateway">
    <div class="portal-banner-badge">
      <i class="fa-solid fa-briefcase"></i> BURSA LOWONGAN KERJA RESMI INDONESIA
    </div>
    <h2>Temukan Lowongan Pekerjaan Impian Anda Hari Ini</h2>
    <p>
      Eksplorasi ribuan peluang karier terverifikasi dengan informasi kompensasi terbuka, lingkungan kerja suportif, dan jenjang karier berkelanjutan di seluruh penjuru Indonesia.
    </p>
  </div>

  <section id="portal">
    <div class="portal-container">

      <div class="portal-search-box">
        <div class="portal-tabs">
          @php
            $tabs = [
              'all' => ['Semua Lowongan', 'fa-layer-group', null],
              'freshgrad' => ['Fresh Graduate (ODP/MT)', 'fa-seedling', '#0DB8D3'],
              'bumn' => ['BUMN & Nasional', 'fa-building-columns', '#065B98'],
              'profesional' => ['Profesional Senior', 'fa-user-tie', '#1B7FDC'],
              'remote' => ['Remote / WFH', 'fa-laptop-house', '#193546'],
            ];
          @endphp
          @foreach ($tabs as $key => [$label, $icon, $color])
            <a href="{{ route('loker', array_merge(request()->except(['cat']), ['cat' => $key])) }}#portal" class="p-tab {{ $cat === $key ? 'active' : '' }}" style="text-decoration: none;"><i class="fa-solid {{ $icon }}" @if ($color) style="color: {{ $color }};" @endif></i> {{ $label }}</a>
          @endforeach
        </div>

        <form method="GET" action="{{ route('loker') }}#portal">
          <input type="hidden" name="cat" value="{{ $cat }}">
          <div class="portal-inputs">
            <div class="p-field">
              <label>Posisi / Keahlian / Jabatan</label>
              <input type="text" id="jobQuery" name="q" value="{{ $q }}" placeholder="Software Engineer, Data Analyst, Admin...">
            </div>
            <div class="p-field">
              <label>Kategori Industri</label>
              <select id="progType" name="industry">
                <option value="">Semua Kategori Industri</option>
                @foreach ($industries as $value => $label)
                  <option value="{{ $value }}" @selected($industry === $value)>{{ $label }}</option>
                @endforeach
              </select>
            </div>
            <div class="p-field">
              <label>Kota / Penempatan</label>
              <select id="locType" name="loc">
                <option value="">Seluruh Indonesia</option>
                @foreach ($locations as $value => $label)
                  <option value="{{ $value }}" @selected($loc === $value)>{{ $label }}</option>
                @endforeach
              </select>
            </div>
            <button type="submit" class="p-search-btn" id="portalSearchBtn">
              <i class="fa-solid fa-magnifying-glass"></i> Cari Lowongan
            </button>
          </div>
        </form>
      </div>

      <div class="section-heading-row" style="margin-top: 50px; display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 10px;">
        <div>
          <span style="font-size: 11px; font-weight: 700; color: #0DB8D3; text-transform: uppercase; letter-spacing: .08em;">
            ✦ LOWONGAN PEKERJAAN TERVERIFIKASI
          </span>
          <h3 style="font-family: 'Lato', sans-serif; font-size: 26px; font-weight: 800; color: #065B98; margin-top: 4px;">
            Daftar Lowongan Paling Banyak Dibutuhkan
          </h3>
        </div>
        <span style="font-size: 13px; color: #546d7a;" aria-live="polite">Menampilkan <strong id="shownCount">{{ $jobs->count() }}</strong> dari <strong>{{ $jobs->count() }}</strong> posisi</span>
      </div>

      @unless (auth()->user()->isMember())
        <div style="margin-top: 20px; padding: 14px 18px; border-radius: 14px; background: #ffffff; border: 1px solid #0DB8D3; color: #193546; font-size: 13.5px; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
          <span>Sisa kuota hari ini: <strong>{{ $quotaRemaining }} perusahaan</strong></span>
          <a href="{{ route('member.index') }}" style="color: #065B98; font-weight: 700;">Jadi Member &rarr;</a>
        </div>
      @endunless

      @if (session('apply_success'))
        <div style="margin-top: 20px; padding: 14px 18px; border-radius: 14px; background: rgba(16, 135, 91, 0.1); border: 1px solid rgba(16, 135, 91, 0.35); color: #0e724d; font-size: 13.5px; font-weight: 600; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
          <span><i class="fa-solid fa-circle-check"></i> {{ session('apply_success') }}</span>
          <a href="{{ route('employee.dashboard') }}" style="color: #0e724d; font-weight: 700; text-decoration: underline;">Lihat di Dashboard Pelamar &rarr;</a>
        </div>
      @endif

      @if (session('apply_error'))
        <div style="margin-top: 20px; padding: 14px 18px; border-radius: 14px; background: rgba(220, 38, 38, 0.08); border: 1px solid rgba(220, 38, 38, 0.3); color: #b91c1c; font-size: 13.5px; font-weight: 600;">
          <i class="fa-solid fa-circle-exclamation"></i> {{ session('apply_error') }}
        </div>
      @endif

      <div class="cards-grid" id="cardsGrid">
        @forelse ($jobs as $job)
          @php
            $badgeClass = str_contains($job->category, 'freshgrad')
              ? 'fresh'
              : (str_contains($job->category, 'profesional') ? 'pro' : 'bumn');
          @endphp
          <div class="j-card {{ $job->category }}">
            <div class="j-card-img">
              <img
                src="{{ $job->image_url }}"
                alt="{{ $job->company }}"
                loading="lazy"
                referrerpolicy="no-referrer"
                onerror="this.onerror=null;this.src='{{ $job->defaultImageUrl() }}';"
              >
              @if ($job->badge)
                <span class="j-badge {{ $badgeClass }}">{{ $job->badge }}</span>
              @endif
            </div>
            <div class="j-card-body">
              <div>
                <div class="j-company"><i class="fa-solid fa-building"></i> {{ $job->company }}</div>
                <h4 class="j-title"><a href="{{ route('loker.show', $job) }}" class="card-link">{{ $job->title }}</a></h4>
                <p class="j-excerpt">{{ \Illuminate\Support\Str::limit($job->description, 110) }}</p>
                <div class="j-meta">
                  <span><i class="fa-solid fa-location-dot"></i> {{ $job->location }}</span>
                  <span><i class="fa-solid fa-briefcase"></i> {{ $job->job_type }}</span>
                  @if ($job->perk)
                    <span><i class="fa-solid fa-circle-check"></i> {{ $job->perk }}</span>
                  @endif
                </div>
              </div>
              <div class="j-footer">
                <div class="j-stipend">
                  <span>Estimasi Gaji Pokok</span>
                  <strong>{{ $job->salary }}</strong>
                </div>
                @if (in_array($job->id, $appliedJobIds ?? [], true))
                  <span class="j-applied-tag"><i class="fa-solid fa-check"></i> Sudah Dilamar</span>
                @else
                  <span class="j-detail-cta">Lihat Detail <i class="fa-solid fa-arrow-right" style="font-size: 10px;"></i></span>
                @endif
              </div>
            </div>
          </div>
        @empty
          <p style="grid-column: 1 / -1; text-align: center; color: #546d7a; padding: 40px 0;">
            Tidak ada lowongan yang cocok dengan pencarian Anda.
          </p>
        @endforelse
      </div>

      @if ($jobs->count() > 0)
        <div class="more-wrap" id="moreWrap" hidden>
          <button type="button" class="more-btn" id="moreBtn" aria-controls="cardsGrid">
            Tampilkan lebih banyak <i class="fa-solid fa-chevron-down" style="font-size: 11px;"></i>
          </button>
          <button type="button" class="more-btn less" id="lessBtn" aria-controls="cardsGrid" hidden>
            Tampilkan lebih sedikit <i class="fa-solid fa-chevron-up" style="font-size: 11px;"></i>
          </button>
        </div>
      @endif

      {{-- Peta lowongan 3D: pulau > provinsi > kota > pin lowongan (di bawah daftar loker) --}}
      @include('partials.island-map')

      <div class="employer-banner" id="careerCta">
        @if (auth()->user()->isMember())
          <div>
            <span style="font-family: 'Lato', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: .12em; color: #9ce3f0; text-transform: uppercase;">
              FITUR EKSKLUSIF MEMBER
            </span>
            <h3 style="font-family: 'Lato', sans-serif; font-size: 26px; font-weight: 800; margin-top: 6px; line-height: 1.2;">
              Buat &amp; Perbarui CV ATS Anda Sebelum Melamar
            </h3>
            <p style="font-family: 'Poppins', sans-serif; font-size: 13.5px; color: #d8eff7; margin-top: 8px; max-width: 600px;">
              Susun CV rapi dan ramah sistem penyaringan HR dalam hitungan menit, lalu gunakan langsung saat melamar ke perusahaan impian Anda.
            </p>
          </div>
          <div>
            <a href="{{ route('employee.cv.builder') }}" style="display: block; text-align: center; text-decoration: none; background: #ffffff; color: #065B98; border: none; padding: 14px 28px; border-radius: 999px; font-family: 'Lato', sans-serif; font-weight: 700; font-size: 13px; cursor: pointer; box-shadow: 0 8px 20px rgba(25, 53, 70, 0.25); width: 100%;">
              Buka CV ATS Builder &rarr;
            </a>
          </div>
        @else
          <div>
            <span style="font-family: 'Lato', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: .12em; color: #9ce3f0; text-transform: uppercase;">
              AKSELERASI KARIER PENCARI KERJA
            </span>
            <h3 style="font-family: 'Lato', sans-serif; font-size: 26px; font-weight: 800; margin-top: 6px; line-height: 1.2;">
              Buat CV ATS Profesional &amp; Lamar Lowongan Tanpa Batas
            </h3>
            <p style="font-family: 'Poppins', sans-serif; font-size: 13.5px; color: #d8eff7; margin-top: 8px; max-width: 600px;">
              Tingkatkan peluang lolos seleksi HR dengan pembuat CV ATS otomatis dan akses lamaran tanpa batas kuota harian untuk seluruh lowongan terverifikasi.
            </p>
          </div>
          <div>
            <a href="{{ route('member.index') }}" style="display: block; text-align: center; text-decoration: none; background: #ffffff; color: #065B98; border: none; padding: 14px 28px; border-radius: 999px; font-family: 'Lato', sans-serif; font-weight: 700; font-size: 13px; cursor: pointer; box-shadow: 0 8px 20px rgba(25, 53, 70, 0.25); width: 100%;">
              Jadi Member Sekarang &rarr;
            </a>
          </div>
        @endif
      </div>

      {{-- Strip logo mitra. Taruh logo di public/assets/partners/ (ganti ekstensi di bawah bila perlu).
           Bila file belum ada, kartu otomatis menampilkan nama perusahaan. --}}
      @php
        $partners = [
          ['name' => 'Telkom Indonesia',   'file' => 'telkom.svg'],
          ['name' => 'Bank Mandiri',       'file' => 'mandiri.svg'],
          ['name' => 'Pertamina',          'file' => 'pertamina.svg'],
          ['name' => 'Astra International', 'file' => 'astra.svg'],
          ['name' => 'GoTo Group',         'file' => 'goto.svg'],
          ['name' => 'Pelindo',            'file' => 'pelindo.svg'],
        ];
      @endphp

      <div class="partner-strip">
        <p class="partner-caption">
          Telah Bekerjasama dengan Lebih dari 8.200+ Perusahaan Kredibel di Seluruh Indonesia
        </p>

        <div class="partner-grid">
          @foreach ($partners as $partner)
            <div class="partner-logo" title="{{ $partner['name'] }}">
              <img
                src="{{ asset('assets/partners/'.$partner['file']) }}"
                alt="Logo {{ $partner['name'] }}"
                loading="lazy"
                onerror="this.parentElement.classList.add('is-text'); this.remove();"
              >
              <span class="partner-name">{{ $partner['name'] }}</span>
            </div>
          @endforeach
        </div>
      </div>

    </div>
  </section>

  <div id="applyModal" style="display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(25, 53, 70, 0.72); backdrop-filter: blur(8px); align-items: center; justify-content: center; padding: 20px; overflow-y: auto;">
    <div style="background: #ffffff; border-radius: 20px; max-width: 520px; width: 100%; max-height: calc(100vh - 40px); max-height: calc(100dvh - 40px); overflow-y: auto; padding: 32px; box-shadow: 0 20px 60px rgba(25, 53, 70, 0.35); position: relative;">
      <button onclick="closeApplyModal()" style="position: absolute; top: 20px; right: 20px; border: none; background: #ebf4f8; width: 36px; height: 36px; border-radius: 50%; font-size: 16px; cursor: pointer; color: #065B98;"><i class="fa-solid fa-xmark"></i></button>
      <div style="display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; border-radius: 999px; background: rgba(13, 184, 211, 0.12); color: #065B98; font-size: 11px; font-weight: 700; margin-bottom: 12px;">
        <i class="fa-solid fa-file-signature" style="color: #0DB8D3;"></i> LAMAR PEKERJAAN RESMI
      </div>
      <h3 id="modalJobTitle" style="font-family: 'Lato', sans-serif; font-size: 22px; font-weight: 800; color: #193546; margin-bottom: 4px;">{{ old('job_title', 'Posisi Pekerjaan') }}</h3>
      <p id="modalCompany" style="font-size: 13px; color: #546d7a; margin-bottom: 20px;">{{ old('job_company', 'Nama Perusahaan') }}</p>

      @if ($errors->any())
        <div style="margin-bottom: 14px; padding: 10px 14px; border-radius: 10px; background: rgba(220, 38, 38, 0.08); border: 1px solid rgba(220, 38, 38, 0.3); color: #b91c1c; font-size: 12.5px; font-weight: 500;">
          {{ $errors->first() }}
        </div>
      @endif

      <form id="applyForm" method="POST" action="{{ old('job_post_id') ? route('loker.apply', ['jobPost' => old('job_post_id')]) : '#' }}" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 14px;">
        @csrf
        <input type="hidden" name="job_post_id" id="modalJobId" value="{{ old('job_post_id') }}">
        <input type="hidden" name="job_title" id="modalJobTitleInput" value="{{ old('job_title') }}">
        <input type="hidden" name="job_company" id="modalJobCompanyInput" value="{{ old('job_company') }}">

        <div>
          <label style="font-size: 12px; font-weight: 600; color: #193546; display: block; margin-bottom: 6px;">Nama Lengkap</label>
          <input type="text" id="applicantName" name="name" value="{{ old('name', auth()->user()->name) }}" required placeholder="Contoh: Budi Santoso" style="width: 100%; padding: 12px 16px; border: 1.5px solid #d9e7ef; border-radius: 10px; font-size: 13px; outline: none; box-sizing: border-box;">
        </div>
        <div>
          <label style="font-size: 12px; font-weight: 600; color: #193546; display: block; margin-bottom: 6px;">Email Aktif</label>
          <input type="email" id="applicantEmail" name="email" value="{{ old('email', auth()->user()->email) }}" required placeholder="budi.santoso@email.com" style="width: 100%; padding: 12px 16px; border: 1.5px solid #d9e7ef; border-radius: 10px; font-size: 13px; outline: none; box-sizing: border-box;">
        </div>
        <div>
          <label style="font-size: 12px; font-weight: 600; color: #193546; display: block; margin-bottom: 6px;">Nomor WhatsApp</label>
          <input type="tel" id="applicantPhone" name="phone" value="{{ old('phone', $cvProfile?->data['phone'] ?? '') }}" required placeholder="0812-XXXX-XXXX" style="width: 100%; padding: 12px 16px; border: 1.5px solid #d9e7ef; border-radius: 10px; font-size: 13px; outline: none; box-sizing: border-box;">
        </div>
        @if ($cvProfile)
          @php $selectedCvSource = old('cv_source', 'ats'); @endphp
          <div style="display: flex; flex-direction: column; gap: 10px;">
            <label style="font-size: 12px; font-weight: 600; color: #193546; display: block;">Pilih CV untuk Lamaran</label>
            <label style="display: flex; align-items: flex-start; gap: 10px; padding: 11px 14px; border-radius: 12px; border: 1.5px solid #0DB8D3; background: #F2F9FC; cursor: pointer;">
              <input type="radio" name="cv_source" value="ats" @checked($selectedCvSource === 'ats') style="margin-top: 3px; accent-color: #065B98;">
              <span style="font-size: 12.5px; color: #193546; line-height: 1.45;">
                <strong>Gunakan CV ATS Tersimpan</strong> ({{ $cvProfile->data['name'] ?? auth()->user()->name }})
                <span style="display: block; font-size: 11.5px; color: #546d7a; margin-top: 2px;">PDF ATS dibuat otomatis saat lamaran dikirim. @if (auth()->user()->isMember())<a href="{{ route('employee.cv.builder') }}" style="color: #065B98; font-weight: 600;">Edit CV ATS &rarr;</a>@endif</span>
              </span>
            </label>
            <label style="display: flex; align-items: center; gap: 10px; padding: 10px 14px; border-radius: 12px; border: 1.5px solid #d9e7ef; background: #ffffff; cursor: pointer;">
              <input type="radio" name="cv_source" value="upload" @checked($selectedCvSource === 'upload') style="accent-color: #065B98;">
              <span style="font-size: 12.5px; color: #193546; font-weight: 600;">Upload File CV Sendiri (PDF, maks. 5 MB)</span>
            </label>
            <div id="cvUploadWrap" style="display: {{ $selectedCvSource === 'upload' ? 'block' : 'none' }};">
              <input type="file" id="applicantCv" name="cv" @required($selectedCvSource === 'upload') accept=".pdf" style="width: 100%; padding: 10px; border: 1.5px dashed #0DB8D3; border-radius: 10px; font-size: 12px; background: #F6FAFC; box-sizing: border-box;">
            </div>
          </div>
        @else
          <div>
            <input type="hidden" name="cv_source" value="upload">
            <label style="font-size: 12px; font-weight: 600; color: #193546; display: block; margin-bottom: 6px;">Upload CV / Portofolio (PDF, maks. 5 MB)</label>
            <input type="file" id="applicantCv" name="cv" required accept=".pdf" style="width: 100%; padding: 10px; border: 1.5px dashed #0DB8D3; border-radius: 10px; font-size: 12px; background: #F6FAFC; box-sizing: border-box;">
            @if (auth()->user()->isMember())
              <a href="{{ route('employee.cv.builder') }}" style="display: inline-block; margin-top: 8px; font-size: 12px; font-weight: 600; color: #065B98; text-decoration: none;">
                <i class="fa-solid fa-wand-magic-sparkles" style="color: #0DB8D3;"></i> Belum punya CV? Buat CV ATS otomatis &rarr;
              </a>
            @else
              <a href="{{ route('member.index') }}" style="display: inline-block; margin-top: 8px; font-size: 12px; font-weight: 600; color: #065B98; text-decoration: none;">
                <i class="fa-solid fa-wand-magic-sparkles" style="color: #0DB8D3;"></i> Belum punya CV? Jadi member untuk membuat CV ATS &rarr;
              </a>
            @endif
          </div>
        @endif
        <label style="display: flex; align-items: flex-start; gap: 10px; font-size: 12px; color: #193546; line-height: 1.5; cursor: pointer;">
          <input type="checkbox" name="consent" value="1" required @checked(old('consent')) style="margin-top: 3px; accent-color: #065B98;">
          <span>Saya menyetujui RIPKI memproses data saya (nama, email, nomor WhatsApp, dan CV) serta membagikannya kepada perusahaan pemilik lowongan ini untuk keperluan rekrutmen, sesuai <a href="{{ route('privacy') }}" target="_blank" rel="noopener" style="color: #065B98; font-weight: 600;">Kebijakan Privasi</a>.</span>
        </label>
        <button type="submit" style="margin-top: 10px; padding: 14px; border: none; border-radius: 999px; background: linear-gradient(135deg, #065B98 0%, #1B7FDC 55%, #0DB8D3 100%); color: #ffffff; font-weight: 700; font-size: 14px; cursor: pointer; box-shadow: 0 4px 15px rgba(27, 127, 220, 0.38);">
          Kirim Lamaran Sekarang &rarr;
        </button>
      </form>
    </div>
  </div>

  <script>
    // Paginasi "Tampilkan lebih banyak" dipisah dari CDN eksternal agar tombol selalu muncul.
    (function () {
      const cardsGrid = document.getElementById("cardsGrid");
      if (!cardsGrid) return;

      const jobCards = cardsGrid.querySelectorAll(".j-card");
      const ROWS = 2;
      const MIN_ONE_COLUMN = 4;
      const gridCols = getComputedStyle(cardsGrid).gridTemplateColumns.split(" ").filter(Boolean).length || 1;
      const perPage = gridCols === 1 ? MIN_ONE_COLUMN : gridCols * ROWS;

      jobCards.forEach((card, i) => card.classList.toggle("is-extra", i >= perPage));
      cardsGrid.classList.add("is-managed");

      const moreWrap = document.getElementById("moreWrap");
      const moreBtn = document.getElementById("moreBtn");
      const lessBtn = document.getElementById("lessBtn");
      const shownCount = document.getElementById("shownCount");

      function syncCounts() {
        const hidden = cardsGrid.querySelectorAll(".j-card.is-extra").length;
        const shown = jobCards.length - hidden;
        const canToggle = jobCards.length > perPage;

        if (shownCount) shownCount.textContent = shown;
        if (moreWrap) moreWrap.hidden = !canToggle;
        if (!canToggle) return;

        if (moreBtn) moreBtn.hidden = hidden === 0;
        if (lessBtn) lessBtn.hidden = shown <= perPage;
      }
      syncCounts();

      if (moreBtn) {
        moreBtn.addEventListener("click", () => {
          const next = Array.from(cardsGrid.querySelectorAll(".j-card.is-extra")).slice(0, perPage);
          next.forEach(card => card.classList.remove("is-extra"));

          if (typeof window.__animateMoreCards === "function") {
            window.__animateMoreCards(next);
          }

          syncCounts();

          if (window.ScrollTrigger) {
            window.ScrollTrigger.refresh();
          }
        });
      }

      if (lessBtn) {
        lessBtn.addEventListener("click", () => {
          jobCards.forEach((card, i) => card.classList.toggle("is-extra", i >= perPage));

          const heading = document.querySelector(".section-heading-row") || cardsGrid;
          const top = heading.getBoundingClientRect().top + window.scrollY - 96;
          window.scrollTo({ top: Math.max(0, top), behavior: "smooth" });

          syncCounts();

          if (window.ScrollTrigger) {
            window.ScrollTrigger.refresh();
          }
        });
      }
    })();
  </script>

  <script type="module">
    import { animate, inView, hover, stagger } from "https://cdn.jsdelivr.net/npm/motion@11.11.13/+esm";

    gsap.registerPlugin(ScrollTrigger);

    const lenis = new Lenis({
      duration: 1.15,
      smoothWheel: true
    });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => { lenis.raf(time * 1000); });
    gsap.ticker.lagSmoothing(0);

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        const targetId = this.getAttribute('href');
        if (targetId.length > 1 && document.querySelector(targetId)) {
          e.preventDefault();
          lenis.scrollTo(targetId, { offset: -90 });
        }
      });
    });

    gsap.from(".p2-nav-container", {
      y: -30,
      opacity: 0,
      duration: 0.85,
      ease: "power3.out"
    });

    gsap.from(".portal-gateway .portal-banner-badge, .portal-gateway h2, .portal-gateway p", {
      y: 28,
      opacity: 0,
      duration: 0.85,
      stagger: 0.14,
      ease: "power3.out"
    });

    gsap.from(".portal-search-box", {
      y: 35,
      opacity: 0,
      duration: 0.8,
      delay: 0.25,
      ease: "power3.out"
    });

    gsap.from(".section-heading-row", {
      scrollTrigger: {
        trigger: ".section-heading-row",
        start: "top 88%",
        once: true
      },
      y: 24,
      opacity: 0,
      duration: 0.7,
      ease: "power2.out"
    });

    gsap.from(".employer-banner", {
      scrollTrigger: {
        trigger: ".employer-banner",
        start: "top 85%",
        once: true
      },
      y: 40,
      opacity: 0,
      duration: 0.85,
      ease: "power3.out"
    });

    gsap.from(".partner-strip", {
      scrollTrigger: {
        trigger: ".partner-strip",
        start: "top 90%",
        once: true
      },
      y: 30,
      opacity: 0,
      duration: 0.75,
      ease: "power2.out"
    });

    const cardsGrid = document.getElementById("cardsGrid");
    const jobCards = document.querySelectorAll(".j-card");

    window.__animateMoreCards = (next) => {
      next.forEach(card => {
        card.style.opacity = "0";
        card.style.transform = "translateY(24px) scale(0.97)";
      });

      animate(
        next,
        { opacity: [0, 1], y: [24, 0], scale: [0.97, 1] },
        { duration: 0.55, delay: stagger(0.07), easing: [0.22, 1, 0.36, 1] }
      );
    };

    jobCards.forEach(card => {
      if (card.classList.contains("is-extra")) return;
      card.style.opacity = "0";
      card.style.transform = "translateY(32px) scale(0.97)";
    });

    inView(cardsGrid, () => {
      animate(
        ".j-card:not(.is-extra)",
        { opacity: [0, 1], y: [32, 0], scale: [0.97, 1] },
        {
          duration: 0.65,
          delay: stagger(0.1),
          easing: [0.22, 1, 0.36, 1]
        }
      );
    }, { amount: 0.15 });

    jobCards.forEach((card) => {
      hover(card, (element) => {
        animate(
          element,
          { y: -8, scale: 1.015 },
          { duration: 0.28, easing: [0.22, 1, 0.36, 1] }
        );
        return () => {
          animate(
            element,
            { y: 0, scale: 1 },
            { duration: 0.28, easing: [0.22, 1, 0.36, 1] }
          );
        };
      });
    });

    const searchBtn = document.getElementById("portalSearchBtn");
    if (searchBtn) {
      hover(searchBtn, (el) => {
        animate(el, { scale: 1.03 }, { duration: 0.2 });
        return () => animate(el, { scale: 1 }, { duration: 0.2 });
      });
    }
  </script>

  <script>
    const currentUser = @js(['name' => auth()->user()->name, 'email' => auth()->user()->email]);
    const APPLY_URL_TEMPLATE = @js(route('loker.apply', ['jobPost' => '__JOB__']));
    const nameField = document.getElementById('applicantName');
    const emailField = document.getElementById('applicantEmail');
    if (nameField && !nameField.value) nameField.value = currentUser.name;
    if (emailField && !emailField.value) emailField.value = currentUser.email;

    const cvSourceRadios = document.querySelectorAll('input[name="cv_source"][type="radio"]');
    const cvUploadWrap = document.getElementById('cvUploadWrap');
    const cvFileInput = document.getElementById('applicantCv');
    function syncCvSource() {
      const selected = document.querySelector('input[name="cv_source"][type="radio"]:checked');
      if (!selected || !cvUploadWrap || !cvFileInput) return;
      const isUpload = selected.value === 'upload';
      cvUploadWrap.style.display = isUpload ? 'block' : 'none';
      cvFileInput.required = isUpload;
      if (!isUpload) cvFileInput.value = '';
    }
    cvSourceRadios.forEach((radio) => radio.addEventListener('change', syncCvSource));
    syncCvSource();

    // 6. Modal Interaction
    window.openApplyModal = function(jobId, title, company) {
      const modal = document.getElementById('applyModal');
      const form = document.getElementById('applyForm');
      if (modal && form) {
        form.action = APPLY_URL_TEMPLATE.replace('__JOB__', jobId);
        document.getElementById('modalJobId').value = jobId;
        document.getElementById('modalJobTitle').innerText = title;
        document.getElementById('modalCompany').innerText = company;
        document.getElementById('modalJobTitleInput').value = title;
        document.getElementById('modalJobCompanyInput').value = company;
        modal.style.display = 'flex';
      }
    };

    window.closeApplyModal = function() {
      const modal = document.getElementById('applyModal');
      if (modal) modal.style.display = 'none';
    };

    @if ($errors->any() && old('job_post_id'))
      document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('applyModal');
        if (modal) modal.style.display = 'flex';
      });
    @endif
  </script>
</body>
</html>