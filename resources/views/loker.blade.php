<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Bursa Lowongan Kerja Resmi - RIPKI Indonesia</title>
  <meta name="description" content="Temukan ribuan lowongan pekerjaan resmi BUMN, Tech, Swasta Nasional dan Multinasional terverifikasi di RIPKI Indonesia.">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@700;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  
  <!-- CDN GSAP + ScrollTrigger & Lenis -->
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
      --aurora-purple: #382054;
      --aurora-berry: #A92648;
      --aurora-deep: #1e0e2e;
      --aurora-light-purple: #5c358a;
      --aurora-light-berry: #c93259;
      --aurora-glow-soft: rgba(169, 38, 72, 0.18);
      --muted: #5d6270;
      --muted-2: #6b6f78;
      --wash: #FAF5F8;
      --giant: #ece9f0;
      --hairline: #e3dbe8;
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
      background-color: #FAF9FC;
    }

    /* ================= FLOATING PILL NAVBAR ================= */
    .p2-header {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 100;
      padding: 18px 24px 0;
      pointer-events: none;
    }

    .p2-nav-container {
      pointer-events: auto;
      max-width: 1240px;
      margin: 0 auto;
      padding: 10px 14px 10px 18px;
      background: rgba(255, 255, 255, 0.96);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border-radius: 999px;
      border: 1px solid rgba(56, 32, 84, 0.12);
      box-shadow: 0 12px 35px -6px rgba(24, 10, 38, 0.22), 0 4px 12px rgba(56, 32, 84, 0.08);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
    }

    .p2-brand {
      display: flex;
      align-items: center;
      gap: 11px;
      text-decoration: none;
      flex-shrink: 0;
    }

    .p2-logo-icon {
      width: 40px;
      height: 40px;
      border-radius: 12px;
      background: linear-gradient(135deg, #382054 0%, #A92648 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 12px rgba(169, 38, 72, 0.32);
    }

    .p2-brand-text { display: flex; flex-direction: column; }

    .p2-brand-name {
      font-family: 'Lato', sans-serif;
      font-weight: 900;
      font-size: 18px;
      letter-spacing: .06em;
      color: #382054;
      line-height: 1;
    }

    .p2-brand-sub {
      font-family: 'Poppins', sans-serif;
      font-weight: 700;
      font-size: 8.5px;
      letter-spacing: .12em;
      color: #A92648;
      margin-top: 3px;
    }

    .p2-nav-links {
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .p2-nav-link {
      font-family: 'Poppins', sans-serif;
      font-size: 13px;
      font-weight: 500;
      color: #6b6378;
      text-decoration: none;
      transition: all .2s;
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 6px 10px;
      border-radius: 999px;
    }

    .p2-nav-link:hover {
      color: #382054;
      background: #f5f1fa;
    }

    .p2-nav-link.active {
      color: #231336;
      font-weight: 700;
    }

    .p2-nav-sep {
      color: #c5bcd1;
      font-size: 11px;
      user-select: none;
    }

    .p2-pill-badge {
      background: linear-gradient(135deg, #382054 0%, #A92648 100%);
      color: #ffffff;
      font-size: 10px;
      font-weight: 700;
      padding: 2px 8px;
      border-radius: 999px;
    }

    .p2-nav-actions {
      display: flex;
      align-items: center;
      gap: 8px;
      position: relative;
    }

    .nav-circle-btn {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      border: none;
      background: #f3eff8;
      color: #382054;
      display: grid;
      place-items: center;
      cursor: pointer;
      font-size: 14px;
      position: relative;
      transition: background 0.2s, color 0.2s, transform 0.15s;
      text-decoration: none;
    }

    .nav-circle-btn:hover {
      background: #e6ddf2;
      color: #A92648;
      transform: translateY(-1px);
    }

    .notif-dot {
      position: absolute;
      top: 8px;
      right: 9px;
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: #A92648;
      border: 1.5px solid #ffffff;
    }

    .profile-trigger {
      display: flex;
      align-items: center;
      gap: 9px;
      padding: 3px 10px 3px 3px;
      border-radius: 999px;
      background: #f5f1fa;
      border: 1.5px solid rgba(56, 32, 84, 0.12);
      cursor: pointer;
      transition: all 0.2s;
    }

    .profile-trigger:hover {
      border-color: #A92648;
      background: #ffffff;
    }

    .profile-avatar {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: linear-gradient(135deg, #382054 0%, #A92648 100%);
      color: #ffffff;
      font-family: 'Lato', sans-serif;
      font-weight: 900;
      font-size: 13px;
      display: grid;
      place-items: center;
      text-transform: uppercase;
      box-shadow: 0 2px 8px rgba(169, 38, 72, 0.3);
    }

    .profile-name-short {
      font-family: 'Poppins', sans-serif;
      font-size: 12.5px;
      font-weight: 600;
      color: #382054;
      max-width: 110px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .profile-dropdown {
      position: absolute;
      top: calc(100% + 12px);
      right: 0;
      width: 245px;
      background: #ffffff;
      border-radius: 20px;
      border: 1px solid rgba(56, 32, 84, 0.12);
      box-shadow: 0 20px 45px -8px rgba(24, 10, 38, 0.25);
      padding: 8px;
      display: none;
      flex-direction: column;
      z-index: 200;
      animation: dropFade 0.18s ease-out;
    }

    .profile-dropdown.show { display: flex; }

    @keyframes dropFade {
      from { opacity: 0; transform: translateY(-6px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .profile-header-info {
      padding: 12px 14px;
      border-bottom: 1px solid #f0ebf6;
      margin-bottom: 6px;
    }

    .profile-header-info strong {
      display: block;
      font-size: 13.5px;
      color: #231336;
      font-weight: 700;
    }

    .profile-header-info span {
      display: block;
      font-size: 11.5px;
      color: #7d738e;
      margin-top: 2px;
      word-break: break-all;
    }

    .profile-menu-item {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 14px;
      border-radius: 12px;
      font-size: 13px;
      font-weight: 500;
      color: #382054;
      text-decoration: none;
      background: transparent;
      border: none;
      width: 100%;
      text-align: left;
      cursor: pointer;
      font-family: 'Poppins', sans-serif;
      transition: background 0.15s, color 0.15s;
    }

    .profile-menu-item i {
      width: 16px;
      text-align: center;
      color: #7d738e;
    }

    .profile-menu-item:hover {
      background: #f5f1fa;
      color: #A92648;
    }

    .profile-menu-item:hover i { color: #A92648; }

    .profile-menu-item.danger {
      color: #A92648;
      font-weight: 600;
      margin-top: 4px;
      border-top: 1px solid #f0ebf6;
      border-radius: 0 0 12px 12px;
      padding-top: 12px;
    }

    .profile-menu-item.danger i { color: #A92648; }
    .profile-menu-item.danger:hover { background: rgba(169, 38, 72, 0.08); }

    /* ================= SECTION 4: TRANSITION GATEWAY ================= */
    .portal-gateway {
      position: relative;
      z-index: 5;
      background: linear-gradient(180deg, #180a26 0%, #2f1747 45%, #FAF9FC 100%);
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
      background: rgba(169, 38, 72, 0.28);
      border: 1px solid rgba(169, 38, 72, 0.55);
      font-family: 'Lato', sans-serif;
      font-weight: 700;
      font-size: 11px;
      letter-spacing: .12em;
      text-transform: uppercase;
      color: #ffd6e0;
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
    }

    .portal-gateway p {
      font-family: 'Poppins', sans-serif;
      font-size: clamp(14px, 1.8vw, 17px);
      color: #decfe9;
      max-width: 680px;
      margin: 0 auto 36px;
      line-height: 1.6;
    }

    /* ================= SECTION 5: BURSA INFO LOWONGAN KERJA LENGKAP ================= */
    #portal {
      position: relative;
      z-index: 5;
      background: #FAF9FC;
      color: #2D2738;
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
      box-shadow: 0 15px 40px -10px rgba(56, 32, 84, 0.12);
      border: 1px solid rgba(56, 32, 84, 0.1);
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
      border-bottom: 1px solid #ede8f5;
    }

    .p-tab {
      padding: 10px 18px;
      border-radius: 12px;
      font-family: 'Lato', sans-serif;
      font-weight: 600;
      font-size: 13px;
      border: none;
      background: transparent;
      color: #665b77;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      white-space: nowrap;
      transition: all .2s;
    }

    .p-tab.active {
      background: #f1eaf7;
      color: var(--aurora-purple);
      font-weight: 700;
    }

    .p-tab:hover:not(.active) {
      background: #FAF9FC;
      color: var(--aurora-berry);
    }

    .portal-inputs {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)) 160px;
      gap: 16px;
      margin-top: 20px;
      align-items: center;
    }

    .p-field {
      background: #FAF9FC;
      border: 1px solid #e5dfed;
      border-radius: 14px;
      padding: 10px 14px;
      transition: all .2s;
    }

    .p-field:focus-within {
      border-color: var(--aurora-berry);
      background: #ffffff;
      box-shadow: 0 0 0 3px rgba(169, 38, 72, 0.1);
    }

    .p-field label {
      display: block;
      font-size: 10px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .06em;
      color: #887d99;
    }

    .p-field input, .p-field select {
      width: 100%;
      border: none;
      background: transparent;
      font-family: 'Poppins', sans-serif;
      font-size: 13px;
      color: #231336;
      outline: none;
      margin-top: 4px;
    }

    .p-search-btn {
      height: 54px;
      background: linear-gradient(135deg, #382054 0%, #A92648 100%);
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
      box-shadow: 0 8px 25px -4px rgba(169, 38, 72, 0.35);
    }

    /* Lowongan Kerja Cards Grid (Animasi diatur oleh Motion) */
    .cards-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(285px, 1fr));
      gap: 24px;
      margin-top: 36px;
    }

    .j-card {
      background: #ffffff;
      border-radius: 20px;
      overflow: hidden;
      border: 1px solid #ebe6f2;
      box-shadow: 0 6px 20px -4px rgba(56, 32, 84, 0.05);
      display: flex;
      flex-direction: column;
      will-change: transform, opacity;
      transition: box-shadow .3s ease, border-color .3s ease;
    }

    .j-card:hover {
      box-shadow: 0 18px 35px -8px rgba(56, 32, 84, 0.14);
      border-color: #d1b8e8;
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

    .j-badge.bumn { background: #382054; color: #fff; }
    .j-badge.fresh { background: #10875b; color: #fff; }
    .j-badge.pro { background: #A92648; color: #fff; }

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
      color: #887d99;
      display: flex;
      align-items: center;
      gap: 6px;
      margin-bottom: 4px;
    }

    .j-title {
      font-family: 'Lato', sans-serif;
      font-size: 16px;
      font-weight: 700;
      color: #231336;
      line-height: 1.3;
    }

    .j-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin: 12px 0;
      font-size: 11px;
      color: #6a6177;
    }

    .j-meta span {
      background: #f5f2fa;
      padding: 4px 8px;
      border-radius: 6px;
    }

    .j-footer {
      padding-top: 14px;
      border-top: 1px solid #f0ecf6;
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: auto;
    }

    .j-stipend { font-size: 11px; color: #777; }

    .j-stipend strong {
      display: block;
      font-size: 13.5px;
      color: var(--aurora-purple);
      font-weight: 700;
    }

    .j-apply-btn {
      padding: 8px 16px;
      border-radius: 10px;
      font-family: 'Lato', sans-serif;
      font-size: 12px;
      font-weight: 700;
      border: 1.5px solid var(--aurora-purple);
      background: transparent;
      color: var(--aurora-purple);
      cursor: pointer;
      transition: background .2s, color .2s;
    }

    .j-apply-btn:hover {
      background: var(--aurora-purple);
      color: #ffffff;
    }

    .employer-banner {
      margin-top: 80px;
      background: linear-gradient(135deg, #2a1542 0%, #382054 50%, #701c34 100%);
      border-radius: 28px;
      padding: 45px 40px;
      color: #ffffff;
      display: grid;
      grid-template-columns: 1fr auto;
      gap: 30px;
      align-items: center;
      box-shadow: 0 15px 40px rgba(56, 32, 84, 0.2);
    }

    @media (max-width: 992px) {
      .p2-header { padding: 12px 14px 0; }
      .p2-nav-links { display: none; }
      .profile-name-short { display: none; }
      .portal-gateway { padding: 115px 20px 40px !important; }
      .portal-gateway h2 { font-size: 26px !important; }
      .portal-gateway p { font-size: 13.5px !important; }
      .portal-search-box { margin-top: -25px !important; padding: 18px !important; border-radius: 20px !important; }
      .portal-inputs { grid-template-columns: 1fr !important; gap: 10px !important; }
      .p-tab { padding: 8px 14px !important; font-size: 12px !important; }
      .cards-grid { grid-template-columns: 1fr !important; gap: 18px !important; }
      .employer-banner { grid-template-columns: 1fr !important; padding: 28px 20px !important; border-radius: 20px !important; }
      .employer-banner h3 { font-size: 22px !important; }
    }
  </style>
</head>
<body>

  <!-- Floating Pill Top Navigation Bar -->
  <header class="p2-header">
    <div class="p2-nav-container">
      <a href="{{ route('home') }}" class="p2-brand">
        <div class="p2-logo-icon">
          <img src="{{ asset('assets/logo-growth.png') }}" alt="RIPKI" style="height: 24px; width: auto; object-fit: contain; filter: brightness(0) invert(1);">
        </div>
        <div class="p2-brand-text">
          <span class="p2-brand-name">RIPKI</span>
          <span class="p2-brand-sub">KARIER INDONESIA</span>
        </div>
      </a>

      <nav class="p2-nav-links">
        <a href="{{ route('home') }}#pinned" class="p2-nav-link">Tentang RIPKI</a>
        <span class="p2-nav-sep"><i class="fa-solid fa-chevron-right"></i></span>
        <a href="{{ route('loker') }}" class="p2-nav-link active">Bursa Lowongan <span class="p2-pill-badge">45K+</span></a>
        <span class="p2-nav-sep"><i class="fa-solid fa-chevron-right"></i></span>
        <a href="#employer" class="p2-nav-link">Untuk Perusahaan (HR)</a>
      </nav>

      <div class="p2-nav-actions">
        <a href="#portal" class="nav-circle-btn" title="Cari Lowongan">
          <i class="fa-solid fa-magnifying-glass"></i>
        </a>
        <button type="button" class="nav-circle-btn" title="Notifikasi Lowongan Baru" onclick="alert('Belum ada notifikasi lamaran baru.')">
          <i class="fa-regular fa-bell"></i>
          <span class="notif-dot"></span>
        </button>

        <button type="button" class="profile-trigger" id="profileMenuBtn" aria-expanded="false">
          <div class="profile-avatar" id="avatarInitials">{{ strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}</div>
          <span class="profile-name-short" id="navShortName">{{ auth()->user()->name }}</span>
          <i class="fa-solid fa-chevron-down" style="font-size: 10px; color: #7d738e; margin-right: 4px;"></i>
        </button>

        <div class="profile-dropdown" id="profileDropdown">
          <div class="profile-header-info">
            <strong id="dropdownUserName">{{ auth()->user()->name }}</strong>
            <span id="dropdownUserEmail">{{ auth()->user()->email }}</span>
          </div>
          <a href="{{ auth()->user()->role === 'employer' ? route('hr.dashboard') : route('employee.dashboard') }}" class="profile-menu-item">
            <i class="fa-regular fa-id-badge"></i> Profil & Data Pelamar
          </a>
          <a href="#portal" class="profile-menu-item" onclick="closeProfileMenu()">
            <i class="fa-solid fa-briefcase"></i> Eksplorasi Lowongan
          </a>
          <a href="{{ route('home') }}" class="profile-menu-item">
            <i class="fa-solid fa-house"></i> Halaman Beranda
          </a>
          <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
            @csrf
            <button type="submit" class="profile-menu-item danger" id="logoutBtn">
              <i class="fa-solid fa-right-from-bracket"></i> Keluar Akun
            </button>
          </form>
        </div>
      </div>
    </div>
  </header>

  <!-- ================= SECTION 4: TRANSITION GATEWAY ================= -->
  <div class="portal-gateway">
    <div class="portal-banner-badge">
      <i class="fa-solid fa-briefcase"></i> BURSA LOWONGAN KERJA RESMI INDONESIA
    </div>
    <h2>Temukan Lowongan Pekerjaan Impian Anda Hari Ini</h2>
    <p>
      Eksplorasi ribuan peluang karier terverifikasi dengan informasi kompensasi terbuka, lingkungan kerja suportif, dan jenjang karier berkelanjutan di seluruh penjuru Indonesia.
    </p>
  </div>

  <!-- ================= SECTION 5: BURSA INFO LOWONGAN KERJA LENGKAP ================= -->
  <section id="portal">
    <div class="portal-container">
      
      <!-- Smart Search Box -->
      <div class="portal-search-box">
        <div class="portal-tabs">
          @php
            $tabs = [
              'all' => ['Semua Lowongan', 'fa-layer-group', null],
              'freshgrad' => ['Fresh Graduate (ODP/MT)', 'fa-seedling', '#10875b'],
              'bumn' => ['BUMN & Nasional', 'fa-building-columns', '#382054'],
              'profesional' => ['Profesional Senior', 'fa-user-tie', '#A92648'],
              'remote' => ['Remote / WFH', 'fa-laptop-house', '#8b3dc8'],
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
          <span style="font-size: 11px; font-weight: 700; color: #A92648; text-transform: uppercase; letter-spacing: .08em;">
            ✦ LOWONGAN PEKERJAAN TERVERIFIKASI
          </span>
          <h3 style="font-family: 'Lato', sans-serif; font-size: 26px; font-weight: 800; color: #382054; margin-top: 4px;">
            Daftar Lowongan Paling Banyak Dibutuhkan
          </h3>
        </div>
        <span style="font-size: 13px; color: #666;">Menampilkan <strong>{{ $jobs->count() }}</strong> posisi</span>
      </div>

      @if (session('apply_success'))
        <div style="margin-top: 20px; padding: 14px 18px; border-radius: 14px; background: rgba(16, 135, 91, 0.1); border: 1px solid rgba(16, 135, 91, 0.35); color: #0e724d; font-size: 13.5px; font-weight: 600; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
          <span><i class="fa-solid fa-circle-check"></i> {{ session('apply_success') }}</span>
          <a href="{{ route('employee.dashboard') }}" style="color: #0e724d; font-weight: 700; text-decoration: underline;">Lihat di Dashboard Pelamar &rarr;</a>
        </div>
      @endif

      @if (session('apply_error'))
        <div style="margin-top: 20px; padding: 14px 18px; border-radius: 14px; background: rgba(169, 38, 72, 0.1); border: 1px solid rgba(169, 38, 72, 0.35); color: #A92648; font-size: 13.5px; font-weight: 600;">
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
              @if ($job->image_url)
                <img src="{{ $job->image_url }}" alt="{{ $job->company }}">
              @else
                <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #382054 0%, #A92648 100%);"></div>
              @endif
              @if ($job->badge)
                <span class="j-badge {{ $badgeClass }}">{{ $job->badge }}</span>
              @endif
            </div>
            <div class="j-card-body">
              <div>
                <div class="j-company"><i class="fa-solid fa-building"></i> {{ $job->company }}</div>
                <h4 class="j-title">{{ $job->title }}</h4>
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
                  <button type="button" class="j-apply-btn" disabled style="opacity: 0.65; cursor: not-allowed; background: #f3eff8;">Sudah Dilamar</button>
                @else
                  <button type="button" class="j-apply-btn" onclick="openApplyModal({{ $job->id }}, @js($job->title), @js($job->company))">Lamar Loker</button>
                @endif
              </div>
            </div>
          </div>
        @empty
          <p style="grid-column: 1 / -1; text-align: center; color: #665b77; padding: 40px 0;">
            Tidak ada lowongan yang cocok dengan pencarian Anda.
          </p>
        @endforelse
      </div>

      <div class="employer-banner" id="employer">
        <div>
          <span style="font-family: 'Lato', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: .12em; color: #ffd6e0; text-transform: uppercase;">
            PORTAL REKRUTER & PERUSAHAAN
          </span>
          <h3 style="font-family: 'Lato', sans-serif; font-size: 26px; font-weight: 800; margin-top: 6px; line-height: 1.2;">
            Pasang Lowongan Kerja & Temukan Kandidat Terbaik Bangsa
          </h3>
          <p style="font-family: 'Poppins', sans-serif; font-size: 13.5px; color: #decde8; margin-top: 8px; max-width: 600px;">
            Akses langsung ke database 500.000+ pencari kerja aktif siap kerja, didukung sistem penyaringan berbasis AI untuk mempercepat proses rekrutmen hingga 3 kali lebih efisien.
          </p>
        </div>
        <div>
          <button onclick="alert('Selamat datang di Portal HR RIPKI! Silakan lengkapi profil resmi perusahaan Anda.')" style="background: #ffffff; color: #382054; border: none; padding: 14px 28px; border-radius: 999px; font-family: 'Lato', sans-serif; font-weight: 700; font-size: 13px; cursor: pointer; box-shadow: 0 8px 20px rgba(0,0,0,0.25); width: 100%;">
            Pasang Iklan Lowongan Kerja ↗
          </button>
        </div>
      </div>

      <div class="partner-strip" style="margin-top: 70px; background: #ffffff; border-radius: 20px; border: 1px solid #ebe6f2; padding: 36px 20px; text-align: center;">
        <p style="font-family: 'Lato', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: .1em; color: #887d99; text-transform: uppercase;">
          Telah Bekerjasama dengan Lebih dari 8.200+ Perusahaan Kredibel di Seluruh Indonesia
        </p>
        <div style="display: flex; justify-content: center; align-items: center; gap: 24px; flex-wrap: wrap; margin-top: 24px; opacity: 0.85; font-family: 'Lato', sans-serif; font-weight: 800; font-size: 14px; color: #382054;">
          <span>TELKOM INDONESIA</span>
          <span>BANK MANDIRI</span>
          <span>PERTAMINA</span>
          <span>ASTRA INTERNATIONAL</span>
          <span>GOTO GROUP</span>
          <span>PELINDO</span>
        </div>
      </div>

    </div>
  </section>

  <!-- Interactive Modal Lamar Pekerjaan -->
  <div id="applyModal" style="display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(30, 14, 46, 0.7); backdrop-filter: blur(8px); align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #ffffff; border-radius: 20px; max-width: 520px; width: 100%; padding: 32px; box-shadow: 0 20px 60px rgba(56, 32, 84, 0.35); position: relative;">
      <button onclick="closeApplyModal()" style="position: absolute; top: 20px; right: 20px; border: none; background: #f0ebf5; width: 36px; height: 36px; border-radius: 50%; font-size: 16px; cursor: pointer; color: #382054;"><i class="fa-solid fa-xmark"></i></button>
      <div style="display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; border-radius: 999px; background: rgba(169, 38, 72, 0.1); color: #A92648; font-size: 11px; font-weight: 700; margin-bottom: 12px;">
        <i class="fa-solid fa-file-signature"></i> LAMAR PEKERJAAN RESMI
      </div>
      <h3 id="modalJobTitle" style="font-family: 'Lato', sans-serif; font-size: 22px; font-weight: 800; color: #382054; margin-bottom: 4px;">{{ old('job_title', 'Posisi Pekerjaan') }}</h3>
      <p id="modalCompany" style="font-size: 13px; color: #666; margin-bottom: 20px;">{{ old('job_company', 'Nama Perusahaan') }}</p>

      @if ($errors->any())
        <div style="margin-bottom: 14px; padding: 10px 14px; border-radius: 10px; background: rgba(169, 38, 72, 0.1); border: 1px solid rgba(169, 38, 72, 0.35); color: #A92648; font-size: 12.5px; font-weight: 500;">
          {{ $errors->first() }}
        </div>
      @endif

      <form id="applyForm" method="POST" action="{{ old('job_post_id') ? route('loker.apply', ['jobPost' => old('job_post_id')]) : '#' }}" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 14px;">
        @csrf
        <input type="hidden" name="job_post_id" id="modalJobId" value="{{ old('job_post_id') }}">
        <input type="hidden" name="job_title" id="modalJobTitleInput" value="{{ old('job_title') }}">
        <input type="hidden" name="job_company" id="modalJobCompanyInput" value="{{ old('job_company') }}">

        <div>
          <label style="font-size: 12px; font-weight: 600; color: #382054; display: block; margin-bottom: 6px;">Nama Lengkap</label>
          <input type="text" id="applicantName" name="name" value="{{ old('name', auth()->user()->name) }}" required placeholder="Contoh: Budi Santoso" style="width: 100%; padding: 12px 16px; border: 1.5px solid #e2dbe6; border-radius: 10px; font-size: 13px; outline: none; box-sizing: border-box;">
        </div>
        <div>
          <label style="font-size: 12px; font-weight: 600; color: #382054; display: block; margin-bottom: 6px;">Email Aktif</label>
          <input type="email" id="applicantEmail" name="email" value="{{ old('email', auth()->user()->email) }}" required placeholder="budi.santoso@email.com" style="width: 100%; padding: 12px 16px; border: 1.5px solid #e2dbe6; border-radius: 10px; font-size: 13px; outline: none; box-sizing: border-box;">
        </div>
        <div>
          <label style="font-size: 12px; font-weight: 600; color: #382054; display: block; margin-bottom: 6px;">Nomor WhatsApp</label>
          <input type="tel" id="applicantPhone" name="phone" value="{{ old('phone') }}" required placeholder="0812-XXXX-XXXX" style="width: 100%; padding: 12px 16px; border: 1.5px solid #e2dbe6; border-radius: 10px; font-size: 13px; outline: none; box-sizing: border-box;">
        </div>
        <div>
          <label style="font-size: 12px; font-weight: 600; color: #382054; display: block; margin-bottom: 6px;">Upload CV / Portofolio (PDF, maks. 5 MB)</label>
          <input type="file" id="applicantCv" name="cv" required accept=".pdf" style="width: 100%; padding: 10px; border: 1.5px dashed #A92648; border-radius: 10px; font-size: 12px; background: #FAF9FC; box-sizing: border-box;">
        </div>
        <button type="submit" style="margin-top: 10px; padding: 14px; border: none; border-radius: 999px; background: linear-gradient(135deg, #382054 0%, #A92648 100%); color: #ffffff; font-weight: 700; font-size: 14px; cursor: pointer; box-shadow: 0 4px 15px rgba(169, 38, 72, 0.4);">
          Kirim Lamaran Sekarang &rarr;
        </button>
      </form>
    </div>
  </div>

  <!-- Script Animasi: Lenis + GSAP ScrollTrigger + Motion (Card Entrance & Hover) -->
  <script type="module">
    import { animate, inView, hover, stagger } from "https://cdn.jsdelivr.net/npm/motion@11.11.13/+esm";

    gsap.registerPlugin(ScrollTrigger);

    // 1. Inisialisasi Lenis Smooth Scroll
    const lenis = new Lenis({
      duration: 1.15,
      smoothWheel: true
    });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => { lenis.raf(time * 1000); });
    gsap.ticker.lagSmoothing(0);

    // Smooth scroll untuk anchor link (#portal, #employer)
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        const targetId = this.getAttribute('href');
        if (targetId.length > 1 && document.querySelector(targetId)) {
          e.preventDefault();
          lenis.scrollTo(targetId, { offset: -90 });
        }
      });
    });

    // 2. GSAP + ScrollTrigger untuk Navbar, Hero Gateway, Search Box, & Banner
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

    // 3. MOTION: Animasi Masuk Kartu Lowongan (Stagger) & Interaksi Hover Membal
    const cardsGrid = document.getElementById("cardsGrid");
    const jobCards = document.querySelectorAll(".j-card");

    // Set kondisi awal kartu sebelum terlihat di layar
    jobCards.forEach(card => {
      card.style.opacity = "0";
      card.style.transform = "translateY(32px) scale(0.97)";
    });

    // Trigger masuk kartu berurutan saat masuk viewport
    inView(cardsGrid, () => {
      animate(
        ".j-card",
        { opacity: [0, 1], y: [32, 0], scale: [0.97, 1] },
        {
          duration: 0.65,
          delay: stagger(0.1),
          easing: [0.22, 1, 0.36, 1]
        }
      );
    }, { amount: 0.15 });

    // Efek Hover menggunakan Motion untuk setiap kartu lowongan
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

    // Efek Hover tombol Cari Lowongan
    const searchBtn = document.getElementById("portalSearchBtn");
    if (searchBtn) {
      hover(searchBtn, (el) => {
        animate(el, { scale: 1.03 }, { duration: 0.2 });
        return () => animate(el, { scale: 1 }, { duration: 0.2 });
      });
    }
  </script>

  <script>
    // 1. Data pengguna dari server (untuk form lamaran dan ringkasan profil)
    const currentUser = @js(['name' => auth()->user()->name, 'email' => auth()->user()->email]);
    const APPLY_URL_TEMPLATE = @js(route('loker.apply', ['jobPost' => '__JOB__']));
    const nameField = document.getElementById('applicantName');
    const emailField = document.getElementById('applicantEmail');
    if (nameField && !nameField.value) nameField.value = currentUser.name;
    if (emailField && !emailField.value) emailField.value = currentUser.email;

    // 2. Kontrol Buka/Tutup List Profil Dropdown
    const profileMenuBtn = document.getElementById('profileMenuBtn');
    const profileDropdown = document.getElementById('profileDropdown');

    function closeProfileMenu() {
      profileDropdown.classList.remove('show');
      profileMenuBtn.setAttribute('aria-expanded', 'false');
    }

    profileMenuBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      const isOpen = profileDropdown.classList.toggle('show');
      profileMenuBtn.setAttribute('aria-expanded', isOpen);
    });

    document.addEventListener('click', (e) => {
      if (!profileDropdown.contains(e.target) && !profileMenuBtn.contains(e.target)) {
        closeProfileMenu();
      }
    });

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