<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Dashboard Pelamar — RIPKI Karier Indonesia</title>
  <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
  <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/favicon-192.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('assets/apple-touch-icon.png') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@700;800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --arctic-cyan: #0DB8D3;
      --arctic-ocean: #1B7FDC;
      --arctic-royal: #065B98;
      --arctic-slate: #193546;
      --bg-light: #F4F9FC;
      --text-dark: #193546;
      --muted: #557082;
      --border: #dce9f2;
    }

    html {
      overflow-x: clip;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--bg-light);
      color: var(--text-dark);
      min-height: 100vh;
      overflow-x: clip;
      -webkit-font-smoothing: antialiased;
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
      border: 1px solid rgba(6, 91, 152, 0.14);
      box-shadow: 0 12px 35px -6px rgba(25, 53, 70, 0.2), 0 4px 12px rgba(6, 91, 152, 0.08);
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
      background: linear-gradient(135deg, #065B98 0%, #1B7FDC 55%, #0DB8D3 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 12px rgba(13, 184, 211, 0.34);
    }

    .p2-brand-text { display: flex; flex-direction: column; }

    .p2-brand-name {
      font-family: 'Lato', sans-serif;
      font-weight: 900;
      font-size: 18px;
      letter-spacing: .06em;
      color: #065B98;
      line-height: 1;
    }

    .p2-brand-sub {
      font-family: 'Poppins', sans-serif;
      font-weight: 700;
      font-size: 8.5px;
      letter-spacing: .12em;
      color: #0DB8D3;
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
      color: #5b707d;
      text-decoration: none;
      transition: all .2s;
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 6px 14px;
      border-radius: 999px;
    }

    .p2-nav-link:hover {
      color: #065B98;
      background: #eaf4fa;
    }

    .p2-nav-link.active {
      color: #193546;
      font-weight: 700;
    }

    .p2-pill-badge {
      background: linear-gradient(135deg, #065B98 0%, #0DB8D3 100%);
      color: #ffffff;
      font-size: 10px;
      font-weight: 700;
      padding: 2px 8px;
      border-radius: 999px;
      margin-left: auto;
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
      background: #ebf4f8;
      color: #065B98;
      display: grid;
      place-items: center;
      cursor: pointer;
      font-size: 14px;
      position: relative;
      transition: background 0.2s, color 0.2s, transform 0.15s;
      text-decoration: none;
    }

    .nav-circle-btn:hover {
      background: #d8ecf5;
      color: #1B7FDC;
      transform: translateY(-1px);
    }

    .profile-trigger {
      display: flex;
      align-items: center;
      gap: 9px;
      padding: 3px 10px 3px 3px;
      border-radius: 999px;
      background: #eaf4fa;
      border: 1.5px solid rgba(6, 91, 152, 0.15);
      cursor: pointer;
      transition: all 0.2s;
    }

    .profile-trigger:hover {
      border-color: #0DB8D3;
      background: #ffffff;
    }

    .profile-avatar {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: linear-gradient(135deg, #065B98 0%, #0DB8D3 100%);
      color: #ffffff;
      font-family: 'Lato', sans-serif;
      font-weight: 900;
      font-size: 13px;
      display: grid;
      place-items: center;
      text-transform: uppercase;
      box-shadow: 0 2px 8px rgba(13, 184, 211, 0.32);
    }

    .profile-name-short {
      font-family: 'Poppins', sans-serif;
      font-size: 12.5px;
      font-weight: 600;
      color: #065B98;
      max-width: 120px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .profile-dropdown {
      position: absolute;
      top: calc(100% + 12px);
      right: 0;
      width: 265px;
      background: #ffffff;
      border-radius: 20px;
      border: 1px solid rgba(6, 91, 152, 0.14);
      box-shadow: 0 20px 45px -8px rgba(25, 53, 70, 0.24);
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
      border-bottom: 1px solid #e6f0f7;
      margin-bottom: 6px;
    }

    .profile-header-info strong {
      display: block;
      font-size: 13.5px;
      color: #193546;
      font-weight: 700;
    }

    .profile-header-info span {
      display: block;
      font-size: 11.5px;
      color: #557082;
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
      color: #065B98;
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
    }

    .profile-menu-item:hover {
      background: #eaf4fa;
      color: #1B7FDC;
    }

    .profile-menu-item.active-item {
      background: #eaf4fa;
      color: #193546;
      font-weight: 700;
    }

    .profile-menu-item.danger {
      color: #c92a42;
      font-weight: 600;
      margin-top: 4px;
      border-top: 1px solid #e6f0f7;
      border-radius: 0 0 12px 12px;
      padding-top: 12px;
    }

    .profile-menu-item.danger:hover {
      background: rgba(201, 42, 66, 0.08);
      color: #a61e34;
    }

    /* ================= HERO SECTION ================= */
    .emp-hero {
      background: linear-gradient(180deg, #193546 0%, #065B98 48%, #1B7FDC 76%, #F4F9FC 100%);
      color: #ffffff;
      padding: 136px 24px 86px;
    }

    .emp-hero-inner {
      max-width: 1240px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 24px;
      flex-wrap: wrap;
    }

    .emp-hero-user {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .avatar-lg {
      width: 70px;
      height: 70px;
      border-radius: 20px;
      background: rgba(255, 255, 255, 0.16);
      border: 1px solid rgba(255, 255, 255, 0.3);
      display: grid;
      place-items: center;
      font-family: 'Lato', sans-serif;
      font-size: 25px;
      font-weight: 900;
      flex-shrink: 0;
      box-shadow: 0 8px 24px rgba(25, 53, 70, 0.2);
    }

    .emp-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 6px 14px;
      border-radius: 999px;
      background: rgba(13, 184, 211, 0.22);
      border: 1px solid rgba(13, 184, 211, 0.6);
      font-family: 'Lato', sans-serif;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: .08em;
      text-transform: uppercase;
      color: #dff9fd;
      margin-bottom: 10px;
    }

    .emp-hero h1 {
      font-family: 'Lato', sans-serif;
      font-size: clamp(24px, 3.4vw, 36px);
      font-weight: 900;
      line-height: 1.18;
      text-shadow: 0 4px 16px rgba(25, 53, 70, 0.25);
    }

    .emp-hero-sub {
      font-size: 13.5px;
      color: #e2f5fb;
      margin-top: 6px;
    }

    .hero-cta {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      background: #ffffff;
      color: #065B98;
      text-decoration: none;
      font-family: 'Lato', sans-serif;
      font-weight: 800;
      font-size: 13.5px;
      padding: 13px 24px;
      border-radius: 999px;
      box-shadow: 0 10px 24px rgba(25, 53, 70, 0.24);
      transition: transform .18s, box-shadow .18s;
    }

    .hero-cta:hover {
      transform: translateY(-2px);
      box-shadow: 0 14px 28px rgba(25, 53, 70, 0.3);
    }

    /* ================= MAIN CONTAINER & STATS ================= */
    .emp-container {
      max-width: 1240px;
      margin: 0 auto;
      padding: 0 24px 90px;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr));
      gap: 20px;
      margin-top: -45px;
      position: relative;
      z-index: 10;
    }

    .stat-card {
      background: #ffffff;
      border-radius: 22px;
      padding: 24px;
      border: 1px solid var(--border);
      box-shadow: 0 12px 32px -8px rgba(25, 53, 70, 0.1);
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .stat-icon {
      width: 52px;
      height: 52px;
      border-radius: 16px;
      display: grid;
      place-items: center;
      font-size: 20px;
      flex-shrink: 0;
    }

    .stat-icon.royal { background: rgba(6, 91, 152, 0.12); color: #065B98; }
    .stat-icon.cyan { background: rgba(13, 184, 211, 0.14); color: #0DB8D3; }
    .stat-icon.ocean { background: rgba(27, 127, 220, 0.12); color: #1B7FDC; }

    .stat-info span {
      display: block;
      font-size: 12px;
      color: var(--muted);
      font-weight: 500;
    }

    .stat-info strong {
      display: block;
      font-family: 'Lato', sans-serif;
      font-size: 26px;
      font-weight: 900;
      color: var(--text-dark);
      margin-top: 2px;
    }

    /* ================= SECTION CARDS ================= */
    .card {
      background: #ffffff;
      border: 1px solid var(--border);
      border-radius: 22px;
      padding: 28px;
      margin-top: 28px;
      box-shadow: 0 10px 28px -8px rgba(25, 53, 70, 0.08);
    }

    .card-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
      margin-bottom: 20px;
    }

    .card-title {
      font-family: 'Lato', sans-serif;
      font-size: 20px;
      font-weight: 800;
      color: var(--arctic-royal);
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .card-sub {
      font-size: 13px;
      color: var(--muted);
      margin-top: 4px;
    }

    /* ================= TABLE ================= */
    .table-wrap { overflow-x: auto; }

    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 680px;
    }

    th {
      text-align: left;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .06em;
      color: #6b8492;
      padding: 12px 14px;
      border-bottom: 1px solid #e1edf4;
    }

    td {
      padding: 15px 14px;
      border-bottom: 1px solid #eef5f9;
      font-size: 13px;
      vertical-align: middle;
    }

    tr:last-child td { border-bottom: none; }

    .job-title-cell {
      font-family: 'Lato', sans-serif;
      font-weight: 800;
      font-size: 14.5px;
      color: var(--text-dark);
    }

    .job-company-cell {
      font-size: 12px;
      color: var(--muted);
      margin-top: 2px;
    }

    .status-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 5px 12px;
      border-radius: 999px;
      font-size: 11.5px;
      font-weight: 700;
      text-transform: capitalize;
    }

    .status-baru { background: #e0f2fe; color: #0369a1; }
    .status-diproses { background: #fef3c7; color: #92400e; }
    .status-wawancara { background: #dbeafe; color: #1e40af; }
    .status-diterima { background: #d1fae5; color: #065f46; }
    .status-ditolak { background: #fee2e2; color: #991b1b; }
    .status-default { background: #eaf4fa; color: var(--arctic-royal); }

    .cv-link {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 12px;
      font-weight: 600;
      color: var(--arctic-royal);
      text-decoration: none;
      padding: 6px 12px;
      border-radius: 8px;
      background: rgba(27, 127, 220, 0.1);
      transition: background 0.15s, color 0.15s;
    }

    .cv-link:hover {
      background: var(--arctic-ocean);
      color: #ffffff;
    }

    .empty-state {
      text-align: center;
      padding: 42px 20px;
      color: var(--muted);
    }

    .empty-state i {
      font-size: 36px;
      color: #9ec5da;
      margin-bottom: 12px;
    }

    /* ================= ACCOUNT SETTINGS ================= */
    .settings-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(min(100%, 340px), 1fr));
      gap: 24px;
      margin-top: 28px;
    }

    .settings-grid .card { margin-top: 0; }

    .form-group { margin-bottom: 15px; }

    .form-group label {
      display: block;
      font-size: 12px;
      font-weight: 600;
      color: var(--arctic-slate);
      margin-bottom: 6px;
    }

    .form-group input {
      width: 100%;
      padding: 12px 14px;
      border-radius: 12px;
      border: 1.5px solid #cfe0ec;
      background: #F6FAFC;
      font-family: 'Poppins', sans-serif;
      font-size: 13.5px;
      color: var(--text-dark);
      outline: none;
      transition: border-color .2s, background .2s;
    }

    .form-group input:focus {
      border-color: var(--arctic-cyan);
      background: #ffffff;
    }

    .form-group input[readonly] {
      background: #eaf4fa;
      color: var(--muted);
      cursor: not-allowed;
    }

    .field-error {
      font-size: 11.5px;
      color: #b91c1c;
      margin-top: 5px;
    }

    .alert {
      padding: 11px 14px;
      border-radius: 12px;
      font-size: 12.5px;
      font-weight: 500;
      margin-bottom: 16px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .alert-success {
      background: rgba(16, 135, 91, 0.1);
      border: 1px solid rgba(16, 135, 91, 0.35);
      color: #0e724d;
    }

    .alert-error {
      background: rgba(220, 38, 38, 0.08);
      border: 1px solid rgba(220, 38, 38, 0.3);
      color: #b91c1c;
    }

    .btn-primary {
      padding: 12px 22px;
      border: none;
      border-radius: 999px;
      background: linear-gradient(135deg, #065B98 0%, #1B7FDC 60%, #0DB8D3 100%);
      color: #ffffff;
      font-family: 'Lato', sans-serif;
      font-size: 13.5px;
      font-weight: 800;
      cursor: pointer;
      box-shadow: 0 8px 20px -4px rgba(27, 127, 220, 0.38);
      transition: transform .15s, box-shadow .15s;
    }

    .btn-primary:hover {
      transform: translateY(-1px);
      box-shadow: 0 10px 24px -4px rgba(27, 127, 220, 0.45);
    }

    @media (max-width: 992px) {
      .p2-header { padding: 12px 14px 0; }
      .p2-nav-links, .profile-name-short { display: none; }
      .emp-hero { padding: 115px 20px 75px; }
    }

    @media (max-width: 480px) {
      .p2-brand-sub { display: none; }
      .p2-nav-container { padding: 8px 10px; gap: 8px; }
      .emp-container { padding: 0 14px 64px; }
      .card { padding: 20px 18px; }
    }
  </style>
</head>
<body>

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
        <a href="{{ route('employee.dashboard') }}" class="p2-nav-link active">Dashboard Pelamar</a>
        <a href="{{ route('loker') }}" class="p2-nav-link">Bursa Lowongan <span class="p2-pill-badge">45K+</span></a>
        <a href="{{ route('about') }}" class="p2-nav-link">Tentang RIPKI</a>
      </nav>

      <div class="p2-nav-actions">
        <a href="{{ route('loker') }}" class="nav-circle-btn" title="Cari Lowongan">
          <i class="fa-solid fa-magnifying-glass"></i>
        </a>

        <button type="button" class="profile-trigger" id="profileMenuBtn" aria-expanded="false">
          <div class="profile-avatar">{{ strtoupper(mb_substr($user->name, 0, 2)) }}</div>
          <span class="profile-name-short">{{ $user->name }}</span>
          <i class="fa-solid fa-chevron-down" style="font-size: 10px; color: #557082; margin-right: 4px;"></i>
        </button>

        <div class="profile-dropdown" id="profileDropdown">
          <div class="profile-header-info">
            <strong>{{ $user->name }}</strong>
            <span>{{ $user->email }}</span>
          </div>
          <a href="{{ route('employee.dashboard') }}" class="profile-menu-item active-item">
            <i class="fa-regular fa-id-badge"></i> Dashboard Pelamar
          </a>
          <a href="{{ route('loker') }}" class="profile-menu-item">
            <i class="fa-solid fa-briefcase"></i> Bursa Lowongan
          </a>
          <a href="{{ route('home') }}" class="profile-menu-item">
            <i class="fa-solid fa-house"></i> Halaman Beranda
          </a>
          <a href="{{ route('about') }}" class="profile-menu-item">
            <i class="fa-solid fa-circle-info"></i> Tentang RIPKI
          </a>
          <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
            @csrf
            <button type="submit" class="profile-menu-item danger">
              <i class="fa-solid fa-right-from-bracket"></i> Keluar Akun
            </button>
          </form>
        </div>
      </div>
    </div>
  </header>

  <section class="emp-hero">
    <div class="emp-hero-inner">
      <div class="emp-hero-user">
        <div class="avatar-lg">{{ strtoupper(mb_substr($user->name, 0, 2)) }}</div>
        <div>
          <div class="emp-badge">
            <i class="fa-solid fa-user-check"></i> Akun Pelamar ({{ $user->role }})
          </div>
          <h1>Halo, {{ $user->name }}</h1>
          <p class="emp-hero-sub">{{ $user->email }} &bull; Bergabung sejak {{ $user->created_at?->format('d M Y') }}</p>
        </div>
      </div>
      <a href="{{ route('loker') }}" class="hero-cta">
        <i class="fa-solid fa-magnifying-glass"></i> Cari & Lamar Lowongan
      </a>
    </div>
  </section>

  <main class="emp-container">
    @php
      $totalApplications = $applications->count();
      $newApplications = $applications->where('status', 'baru')->count();
      $processedApplications = $applications->whereNotIn('status', ['baru', 'ditolak'])->count();
    @endphp

    <section class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon royal"><i class="fa-solid fa-paper-plane"></i></div>
        <div class="stat-info">
          <span>Total Lamaran Terkirim</span>
          <strong>{{ $totalApplications }}</strong>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon cyan"><i class="fa-solid fa-clock"></i></div>
        <div class="stat-info">
          <span>Status Baru (Menunggu HRD)</span>
          <strong>{{ $newApplications }}</strong>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon ocean"><i class="fa-solid fa-circle-check"></i></div>
        <div class="stat-info">
          <span>Dalam Tahap Lanjut / Diterima</span>
          <strong>{{ $processedApplications }}</strong>
        </div>
      </div>
    </section>

    <!-- Daftar Riwayat Lamaran -->
    <section class="card">
      <div class="card-header">
        <div>
          <h2 class="card-title"><i class="fa-solid fa-file-lines"></i> Riwayat Lamaran Pekerjaan</h2>
          <p class="card-sub">Pantau semua lamaran yang pernah Anda kirim beserta pembaruan status dari tim HRD.</p>
        </div>
      </div>

      @if ($applications->isEmpty())
        <div class="empty-state">
          <i class="fa-regular fa-folder-open"></i>
          <p style="font-weight: 600; color: var(--text-dark); margin-bottom: 6px;">Belum ada lamaran yang dikirim.</p>
          <p style="font-size: 13px; margin-bottom: 18px;">Jelajahi Bursa Lowongan RIPKI dan kirim lamaran pertama Anda hari ini.</p>
          <a href="{{ route('loker') }}" class="btn-primary" style="display: inline-block; text-decoration: none;">Buka Bursa Lowongan</a>
        </div>
      @else
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Posisi & Perusahaan</th>
                <th>Lokasi & Gaji</th>
                <th>Kontak Pelamar</th>
                <th>Tanggal Lamar</th>
                <th>CV</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($applications as $application)
                @php
                  $statusKey = strtolower((string) $application->status);
                  $statusClass = match ($statusKey) {
                    'baru' => 'status-baru',
                    'diproses', 'review' => 'status-diproses',
                    'wawancara', 'interview' => 'status-wawancara',
                    'diterima', 'accepted' => 'status-diterima',
                    'ditolak', 'rejected' => 'status-ditolak',
                    default => 'status-default',
                  };
                @endphp
                <tr>
                  <td>
                    <div class="job-title-cell">{{ $application->jobPost?->title ?? 'Lowongan tidak tersedia' }}</div>
                    <div class="job-company-cell">{{ $application->jobPost?->company ?? '-' }}</div>
                  </td>
                  <td>
                    <div>{{ $application->jobPost?->location ?? '-' }}</div>
                    <div style="font-size: 11.5px; color: var(--muted);">{{ $application->jobPost?->salary ?? '-' }}</div>
                  </td>
                  <td>
                    <div>{{ $application->email }}</div>
                    <div style="font-size: 11.5px; color: var(--muted);">{{ $application->phone }}</div>
                  </td>
                  <td>{{ $application->created_at?->format('d M Y, H:i') }}</td>
                  <td>
                    <a href="{{ route('employee.applications.cv', $application) }}" target="_blank" class="cv-link">
                      <i class="fa-regular fa-file-pdf"></i> Lihat CV
                    </a>
                  </td>
                  <td>
                    <span class="status-badge {{ $statusClass }}">{{ $application->status }}</span>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </section>

    <!-- Pengaturan Profil & Keamanan Akun -->
    <section class="settings-grid">
      <!-- Form Ganti Nama -->
      <div class="card">
        <div class="card-header">
          <div>
            <h2 class="card-title"><i class="fa-regular fa-user"></i> Data Profil Pelamar</h2>
            <p class="card-sub">Perbarui nama lengkap akun pelamar Anda.</p>
          </div>
        </div>

        @if (session('profile_status'))
          <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i> {{ session('profile_status') }}
          </div>
        @endif

        <form method="POST" action="{{ route('employee.profile.update') }}">
          @csrf
          @method('PATCH')

          <div class="form-group">
            <label for="profileName">Nama Lengkap</label>
            <input type="text" id="profileName" name="name" value="{{ old('name', $user->name) }}" required>
            @error('name')
              <div class="field-error">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group">
            <label for="profileEmail">Alamat Email</label>
            <input type="email" id="profileEmail" value="{{ $user->email }}" readonly>
          </div>

          <button type="submit" class="btn-primary">Simpan Perubahan Nama</button>
        </form>
      </div>

      <!-- Form Ganti Password -->
      <div class="card">
        <div class="card-header">
          <div>
            <h2 class="card-title"><i class="fa-solid fa-lock"></i> Ubah Kata Sandi</h2>
            <p class="card-sub">Gunakan minimal 8 karakter untuk menjaga keamanan akun Anda.</p>
          </div>
        </div>

        @if (session('password_status'))
          <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i> {{ session('password_status') }}
          </div>
        @endif

        <form method="POST" action="{{ route('employee.password.update') }}">
          @csrf
          @method('PATCH')

          <div class="form-group">
            <label for="currentPassword">Kata Sandi Saat Ini</label>
            <input type="password" id="currentPassword" name="current_password" required>
            @error('current_password')
              <div class="field-error">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group">
            <label for="newPassword">Kata Sandi Baru</label>
            <input type="password" id="newPassword" name="password" required minlength="8">
            @error('password')
              <div class="field-error">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group">
            <label for="confirmPassword">Konfirmasi Kata Sandi Baru</label>
            <input type="password" id="confirmPassword" name="password_confirmation" required minlength="8">
          </div>

          <button type="submit" class="btn-primary">Perbarui Kata Sandi</button>
        </form>
      </div>
    </section>
  </main>

  <script>
    const profileMenuBtn = document.getElementById('profileMenuBtn');
    const profileDropdown = document.getElementById('profileDropdown');

    if (profileMenuBtn && profileDropdown) {
      profileMenuBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        const isOpen = profileDropdown.classList.toggle('show');
        profileMenuBtn.setAttribute('aria-expanded', isOpen);
      });

      document.addEventListener('click', function (e) {
        if (!profileDropdown.contains(e.target) && !profileMenuBtn.contains(e.target)) {
          profileDropdown.classList.remove('show');
          profileMenuBtn.setAttribute('aria-expanded', 'false');
        }
      });
    }
  </script>

</body>
</html>
