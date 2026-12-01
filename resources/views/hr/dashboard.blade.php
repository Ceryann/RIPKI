<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Dashboard HR & Perusahaan - RIPKI Indonesia</title>
  <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
  <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/favicon-192.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('assets/apple-touch-icon.png') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@700;800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- CDN GSAP + ScrollTrigger & Lenis -->
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
  <script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>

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

    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--bg-light);
      color: var(--text-dark);
      overflow-x: clip;
      -webkit-font-smoothing: antialiased;
    }

    /* ================= FLOATING PILL NAVBAR (ARCTIC DEPTHS) ================= */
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
      background: linear-gradient(135deg, #065B98 0%, #0DB8D3 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 12px rgba(13, 184, 211, 0.32);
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
      color: #557082;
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

    .btn-post-nav {
      padding: 11px 20px;
      border-radius: 999px;
      border: none;
      background: linear-gradient(135deg, #065B98 0%, #1B7FDC 60%, #0DB8D3 100%);
      color: #ffffff;
      font-family: 'Lato', sans-serif;
      font-size: 13px;
      font-weight: 700;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      box-shadow: 0 4px 14px rgba(13, 184, 211, 0.32);
      transition: transform 0.2s, box-shadow 0.2s;
    }

    .btn-post-nav:hover {
      transform: translateY(-1px);
      box-shadow: 0 6px 18px rgba(27, 127, 220, 0.4);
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

    .profile-trigger:hover { border-color: #0DB8D3; background: #ffffff; }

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
    }

    .profile-name-short {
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
    }

    .profile-dropdown.show { display: flex; }

    .profile-header-info {
      padding: 12px 14px;
      border-bottom: 1px solid #e6f0f7;
      margin-bottom: 6px;
    }
    .profile-header-info strong { display: block; font-size: 13.5px; color: #193546; font-weight: 700; }
    .profile-header-info span { display: block; font-size: 11.5px; color: #557082; margin-top: 2px; }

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
    }
    .profile-menu-item i {
      width: 16px;
      text-align: center;
    }
    .profile-menu-item:hover { background: #eaf4fa; color: #1B7FDC; }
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

    /* ================= HERO BANNER HR (ARCTIC DEPTHS) ================= */
    .hr-hero {
      background: linear-gradient(180deg, #193546 0%, #065B98 48%, #1B7FDC 76%, #F4F9FC 100%);
      color: #ffffff;
      padding: 140px 24px 85px;
    }

    .hr-hero-inner {
      max-width: 1240px;
      margin: 0 auto;
    }

    .hr-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 7px 16px;
      border-radius: 999px;
      background: rgba(13, 184, 211, 0.22);
      border: 1px solid rgba(13, 184, 211, 0.6);
      font-family: 'Lato', sans-serif;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: .1em;
      text-transform: uppercase;
      color: #dff9fd;
      margin-bottom: 14px;
    }

    .hr-hero h1 {
      font-family: 'Lato', sans-serif;
      font-size: clamp(28px, 4vw, 44px);
      font-weight: 900;
      line-height: 1.15;
      text-shadow: 0 4px 16px rgba(25, 53, 70, 0.25);
    }

    .hr-hero p {
      font-size: 14px;
      color: #e2f5fb;
      margin-top: 8px;
      max-width: 640px;
    }

    /* ================= MAIN CONTAINER & STAT CARDS ================= */
    .hr-container {
      max-width: 1240px;
      margin: 0 auto;
      padding: 0 24px 90px;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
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
      will-change: transform, opacity;
      text-decoration: none;
      color: inherit;
      cursor: pointer;
    }
    .stat-card:focus-visible { outline: 2px solid #0DB8D3; outline-offset: 3px; }
    .stat-arrow {
      margin-left: auto;
      font-size: 14px;
      color: #0DB8D3;
      transition: transform .25s ease;
    }
    .stat-card:hover .stat-arrow { transform: translateX(4px); }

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

    /* ================= SECTION HEADERS & JOB CARDS ================= */
    .section-block { margin-top: 52px; }

    .block-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 14px;
      margin-bottom: 22px;
    }
    .block-header h2 {
      font-family: 'Lato', sans-serif;
      font-size: 22px;
      font-weight: 800;
      color: var(--arctic-royal);
    }

    .hr-jobs-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
      gap: 20px;
    }

    .hr-job-card {
      background: #ffffff;
      border-radius: 20px;
      padding: 22px;
      border: 1px solid var(--border);
      box-shadow: 0 6px 20px -4px rgba(25, 53, 70, 0.06);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      will-change: transform, opacity;
      transition: border-color 0.2s;
    }

    .hr-job-card:hover {
      border-color: #0DB8D3;
    }

    .hr-job-top {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 10px;
    }

    .status-pill {
      padding: 4px 11px;
      border-radius: 999px;
      font-size: 10.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .04em;
    }
    .status-pill.aktif { background: rgba(13, 184, 211, 0.14); color: #065B98; }
    .status-pill.urgent { background: rgba(27, 127, 220, 0.14); color: #1B7FDC; }

    .hr-job-card h3 {
      font-family: 'Lato', sans-serif;
      font-size: 17px;
      font-weight: 800;
      color: var(--text-dark);
      margin-top: 10px;
      line-height: 1.3;
    }

    .hr-job-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin: 12px 0 16px;
      font-size: 11.5px;
      color: var(--muted);
    }
    .hr-job-meta span {
      background: #eef6fb;
      padding: 4px 10px;
      border-radius: 8px;
    }

    .hr-job-footer {
      padding-top: 14px;
      border-top: 1px solid #e6f0f7;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .applicants-count {
      font-size: 12.5px;
      font-weight: 600;
      color: var(--arctic-royal);
    }

    .btn-delete-job {
      background: transparent;
      border: 1px solid #cfe0ec;
      color: #557082;
      padding: 6px 12px;
      border-radius: 8px;
      font-size: 11.5px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s;
    }
    .btn-delete-job:hover {
      border-color: #065B98;
      color: #065B98;
      background: rgba(13, 184, 211, 0.1);
    }

    /* ================= MODAL PASANG LOWONGAN BARU ================= */
    .modal-overlay {
      display: none;
      position: fixed;
      inset: 0;
      z-index: 9999;
      background: rgba(25, 53, 70, 0.75);
      backdrop-filter: blur(8px);
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .modal-box {
      background: #ffffff;
      border-radius: 24px;
      max-width: 500px;
      width: 100%;
      padding: 30px;
      box-shadow: 0 24px 60px rgba(25, 53, 70, 0.35);
      position: relative;
      border: 1px solid rgba(13, 184, 211, 0.25);
    }

    .modal-close {
      position: absolute;
      top: 18px;
      right: 18px;
      width: 34px;
      height: 34px;
      border-radius: 50%;
      border: none;
      background: #eaf4fa;
      color: #065B98;
      cursor: pointer;
      font-size: 15px;
      transition: background 0.2s, color 0.2s;
    }
    .modal-close:hover {
      background: #0DB8D3;
      color: #ffffff;
    }

    .form-field { margin-bottom: 14px; }
    .form-field label {
      display: block;
      font-size: 12px;
      font-weight: 600;
      color: #065B98;
      margin-bottom: 5px;
    }
    .form-field input, .form-field select {
      width: 100%;
      padding: 11px 14px;
      border-radius: 11px;
      border: 1.5px solid #cfe0ec;
      font-family: 'Poppins', sans-serif;
      font-size: 13px;
      color: #193546;
      outline: none;
      transition: border-color 0.2s;
    }
    .form-field input:focus, .form-field select:focus { border-color: #0DB8D3; }

    @media (max-width: 992px) {
      .p2-header { padding: 12px 14px 0; }
      .p2-nav-links, .profile-name-short { display: none; }
      .hr-hero { padding: 115px 20px 75px; }
    }
  </style>
</head>
<body>

  <!-- Floating Pill Navbar -->
  <header class="p2-header">
    <div class="p2-nav-container">
      <a href="{{ route('home') }}" class="p2-brand">
        <div class="p2-logo-icon">
          <img src="{{ asset('assets/logo-growth.png') }}" alt="RIPKI" style="height: 24px; width: auto; object-fit: contain; filter: brightness(0) invert(1);">
        </div>
        <div class="p2-brand-text">
          <span class="p2-brand-name">RIPKI</span>
          <span class="p2-brand-sub">PORTAL PERUSAHAAN & HR</span>
        </div>
      </a>

      <!-- Navigasi Utama -->
      <nav class="p2-nav-links">
        <a href="{{ route('hr.dashboard') }}" class="p2-nav-link active">Dashboard HR</a>
      </nav>

      <!-- Aksi Navbar: Profil & Dropdown -->
      <div class="p2-nav-actions">
        <button type="button" class="profile-trigger" id="profileMenuBtn" aria-expanded="false">
          <div class="profile-avatar" id="avatarInitials">HR</div>
          <span class="profile-name-short" id="navCompanyName">Perusahaan</span>
          <i class="fa-solid fa-chevron-down" style="font-size: 10px; color: #557082; margin-right: 4px;"></i>
        </button>

        <div class="profile-dropdown" id="profileDropdown">
          <div class="profile-header-info">
            <strong id="dropdownCompanyName">Nama Perusahaan</strong>
            <span id="dropdownCompanyEmail">hr@perusahaan.com</span>
          </div>
          <a href="{{ route('hr.dashboard') }}" class="profile-menu-item active-item">
            <i class="fa-solid fa-gauge-high"></i> Dashboard HR
          </a>
          <a href="{{ route('hr.lowongan') }}" class="profile-menu-item">
            <i class="fa-solid fa-briefcase"></i> Lowongan Aktif
            <span class="p2-pill-badge" id="navJobBadge">3</span>
          </a>
          <a href="{{ route('hr.pelamar') }}" class="profile-menu-item">
            <i class="fa-solid fa-users"></i> Total Pelamar
            <span class="p2-pill-badge">148</span>
          </a>
          <a href="{{ route('hr.pasang') }}" class="profile-menu-item">
            <i class="fa-solid fa-circle-plus"></i> Pasang Lowongan Baru
          </a>
          <a href="{{ route('about') }}" class="profile-menu-item">
            <i class="fa-solid fa-circle-info"></i> Tentang RIPKI
          </a>
          <a href="{{ route('home') }}" class="profile-menu-item">
            <i class="fa-solid fa-house"></i> Halaman Beranda
          </a>
          <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
            @csrf
            <button type="submit" class="profile-menu-item danger" id="logoutBtn">
              <i class="fa-solid fa-right-from-bracket"></i> Keluar Akun HR
            </button>
          </form>
        </div>
      </div>
    </div>
  </header>

  <!-- Hero Section HR -->
  <section class="hr-hero" id="ringkasan">
    <div class="hr-hero-inner">
      <div>
        <div class="hr-badge">
          <i class="fa-solid fa-building-shield"></i> DASHBOARD REKRUTER TERVERIFIKASI
        </div>
        <h1 id="heroWelcomeTitle">Selamat Datang, Tim Rekrutmen</h1>
        <p>Kelola iklan lowongan pekerjaan, pantau pelamar potensial secara real-time, dan percepat proses hiring bersama ekosistem talenta RIPKI.</p>
      </div>
    </div>
  </section>

  <!-- Konten Utama Dashboard HR -->
  <main class="hr-container">
    
    <!-- Kartu Statistik -->
    <div class="stats-grid" id="statsGrid">
      <a href="{{ route('hr.lowongan') }}" class="stat-card" aria-label="Lihat lowongan aktif">
        <div class="stat-icon royal"><i class="fa-solid fa-briefcase"></i></div>
        <div class="stat-info">
          <span>Lowongan Aktif</span>
          <strong id="statActiveJobs">3</strong>
        </div>
        <i class="fa-solid fa-arrow-right stat-arrow"></i>
      </a>
      <a href="{{ route('hr.pelamar') }}" class="stat-card" aria-label="Lihat total pelamar masuk">
        <div class="stat-icon cyan"><i class="fa-solid fa-users"></i></div>
        <div class="stat-info">
          <span>Total Pelamar Masuk</span>
          <strong>148</strong>
        </div>
        <i class="fa-solid fa-arrow-right stat-arrow"></i>
      </a>
    </div>

    <!-- Daftar Lowongan Perusahaan -->
    <section class="section-block" id="lowongan-saya">
      <div class="block-header">
        <div>
          <span style="font-size: 11px; font-weight: 700; color: #0DB8D3; text-transform: uppercase; letter-spacing: .08em;">MANAJEMEN POSISI</span>
          <h2>Lowongan Pekerjaan yang Anda Tayangkan</h2>
        </div>
        <button type="button" class="btn-post-nav" onclick="openPostModal()">
          <i class="fa-solid fa-plus-circle"></i> Pasang Lowongan Baru
        </button>
      </div>

      <div class="hr-jobs-grid" id="hrJobsGrid">
        <!-- Kartu lowongan akan dirender otomatis via JavaScript -->
      </div>
    </section>

  </main>

  <!-- Modal Pasang Lowongan Baru -->
  <div class="modal-overlay" id="postJobModal">
    <div class="modal-box">
      <button type="button" class="modal-close" onclick="closePostModal()"><i class="fa-solid fa-xmark"></i></button>
      <span style="display: inline-block; padding: 5px 12px; border-radius: 999px; background: rgba(13, 184, 211, 0.14); color: #065B98; font-size: 11px; font-weight: 700; margin-bottom: 10px;">
        <i class="fa-solid fa-bullhorn" style="color: #0DB8D3;"></i> TAYANGKAN LOWONGAN RESMI
      </span>
      <h3 style="font-family: 'Lato', sans-serif; font-size: 21px; font-weight: 900; color: #193546; margin-bottom: 16px;">Pasang Iklan Lowongan Baru</h3>

      <form id="postJobForm">
        <div class="form-field">
          <label>Nama Posisi / Jabatan</label>
          <input type="text" id="newJobTitle" required placeholder="Contoh: Senior Frontend Engineer">
        </div>
        <div class="form-field">
          <label>Kategori Program</label>
          <select id="newJobCategory">
            <option value="Full-Time Profesional">Full-Time Profesional</option>
            <option value="Fresh Graduate (MT/ODP)">Fresh Graduate (MT/ODP)</option>
            <option value="Remote / WFH">Remote / WFH</option>
          </select>
        </div>
        <div class="form-field">
          <label>Lokasi Penempatan</label>
          <input type="text" id="newJobLocation" required placeholder="Contoh: Jakarta Selatan / Surabaya">
        </div>
        <div class="form-field">
          <label>Estimasi Rentang Gaji</label>
          <input type="text" id="newJobSalary" required placeholder="Contoh: Rp 12.000.000 - 18.000.000">
        </div>
        <button type="submit" class="btn-post-nav" style="width: 100%; justify-content: center; padding: 13px; font-size: 14px; margin-top: 6px;">
          Tayangkan Lowongan Sekarang &rarr;
        </button>
      </form>
    </div>
  </div>

  <!-- Animasi: Lenis + GSAP ScrollTrigger + Motion -->
  <script type="module">
    import { animate, inView, hover, stagger } from "https://cdn.jsdelivr.net/npm/motion@11.11.13/+esm";

    gsap.registerPlugin(ScrollTrigger);

    // 1. Lenis Smooth Scroll
    const lenis = new Lenis({ duration: 1.15, smoothWheel: true });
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

    // 2. GSAP Hero Animation
    gsap.from(".p2-nav-container", { y: -30, opacity: 0, duration: 0.85, ease: "power3.out" });
    gsap.from(".hr-hero .hr-badge, .hr-hero h1, .hr-hero p", {
      y: 26,
      opacity: 0,
      duration: 0.8,
      stagger: 0.12,
      ease: "power3.out"
    });

    // 3. Motion: Animasi Masuk Kartu Statistik & Hover
    inView("#statsGrid", () => {
      animate(
        ".stat-card",
        { opacity: [0, 1], y: [28, 0], scale: [0.96, 1] },
        { duration: 0.6, delay: stagger(0.09), easing: [0.22, 1, 0.36, 1] }
      );
    }, { amount: 0.2 });

    document.querySelectorAll(".stat-card").forEach(card => {
      hover(card, (el) => {
        animate(el, { y: -6, scale: 1.015 }, { duration: 0.25 });
        return () => animate(el, { y: 0, scale: 1 }, { duration: 0.25 });
      });
    });

    // Fungsi global untuk memberi animasi Motion pada kartu lowongan HR
    window.bindHrCardMotion = function() {
      const cards = document.querySelectorAll(".hr-job-card");
      animate(
        cards,
        { opacity: [0, 1], y: [24, 0], scale: [0.97, 1] },
        { duration: 0.55, delay: stagger(0.08), easing: [0.22, 1, 0.36, 1] }
      );
      cards.forEach(card => {
        hover(card, (el) => {
          animate(el, { y: -7, scale: 1.015 }, { duration: 0.25 });
          return () => animate(el, { y: 0, scale: 1 }, { duration: 0.25 });
        });
      });
    };
  </script>

  <script>
    // 1. Tampilkan Data Perusahaan yang Sedang Login
    const currentHr = @json(['name' => auth()->user()->name, 'email' => auth()->user()->email]);
    if (currentHr) {
      const compName = currentHr.name || 'Perusahaan Mitra';
      document.getElementById('avatarInitials').textContent = compName.substring(0, 2).toUpperCase();
      document.getElementById('navCompanyName').textContent = compName;
      document.getElementById('dropdownCompanyName').textContent = compName;
      document.getElementById('dropdownCompanyEmail').textContent = currentHr.email || '';
      document.getElementById('heroWelcomeTitle').textContent = 'Halo, ' + compName;
    }

    // 2. Dropdown Profil HR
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


    // 3. Data & Render Lowongan Perusahaan (Tersimpan di localStorage)
    const defaultHrJobs = [
      { id: 1, title: 'Fullstack Web Developer', category: 'Full-Time Profesional', location: 'Jakarta Selatan', salary: 'Rp 14.000.000 - 20.000.000', applicants: 64, badge: 'Aktif' },
      { id: 2, title: 'Management Trainee (MT) Business', category: 'Fresh Graduate (MT/ODP)', location: 'Surabaya & Nasional', salary: 'Rp 9.500.000 - 13.000.000', applicants: 53, badge: 'Prioritas' },
      { id: 3, title: 'UI/UX Product Designer', category: 'Remote / WFH', location: 'Remote (Indonesia)', salary: 'Rp 12.000.000 - 17.500.000', applicants: 31, badge: 'Aktif' }
    ];

    let hrJobs = JSON.parse(localStorage.getItem('ripki_hr_jobs') || 'null') || defaultHrJobs;

    function renderHrJobs() {
      const grid = document.getElementById('hrJobsGrid');
      grid.innerHTML = '';

      hrJobs.forEach(job => {
        const badgeClass = job.badge === 'Prioritas' ? 'urgent' : 'aktif';
        const card = document.createElement('div');
        card.className = 'hr-job-card';
        card.innerHTML = `
          <div>
            <div class="hr-job-top">
              <span class="status-pill ${badgeClass}">${job.badge}</span>
              <span style="font-size: 11px; color: #557082;">ID #${job.id}</span>
            </div>
            <h3>${job.title}</h3>
            <div class="hr-job-meta">
              <span><i class="fa-solid fa-location-dot" style="color: #0DB8D3;"></i> ${job.location}</span>
              <span><i class="fa-solid fa-layer-group" style="color: #1B7FDC;"></i> ${job.category}</span>
              <span><i class="fa-solid fa-wallet" style="color: #065B98;"></i> ${job.salary}</span>
            </div>
          </div>
          <div class="hr-job-footer">
            <span class="applicants-count"><i class="fa-solid fa-user-check" style="color: #0DB8D3;"></i> ${job.applicants} Pelamar</span>
            <button type="button" class="btn-delete-job" onclick="deleteHrJob(${job.id})">Tutup Loker</button>
          </div>
        `;
        grid.appendChild(card);
      });

      document.getElementById('statActiveJobs').textContent = hrJobs.length;
      document.getElementById('navJobBadge').textContent = hrJobs.length;

      if (window.bindHrCardMotion) {
        window.bindHrCardMotion();
      }
    }

    window.deleteHrJob = function(id) {
      if (confirm('Tutup dan hapus lowongan ini dari daftar aktif?')) {
        hrJobs = hrJobs.filter(j => j.id !== id);
        localStorage.setItem('ripki_hr_jobs', JSON.stringify(hrJobs));
        renderHrJobs();
      }
    };

    // Modal Pasang Lowongan Baru
    window.openPostModal = function() {
      document.getElementById('postJobModal').style.display = 'flex';
    };
    window.closePostModal = function() {
      document.getElementById('postJobModal').style.display = 'none';
    };

    document.getElementById('postJobForm').addEventListener('submit', function(e) {
      e.preventDefault();
      const newJob = {
        id: Math.floor(100 + Math.random() * 900),
        title: document.getElementById('newJobTitle').value.trim(),
        category: document.getElementById('newJobCategory').value,
        location: document.getElementById('newJobLocation').value.trim(),
        salary: document.getElementById('newJobSalary').value.trim(),
        applicants: 0,
        badge: 'Aktif'
      };

      hrJobs.unshift(newJob);
      localStorage.setItem('ripki_hr_jobs', JSON.stringify(hrJobs));
      renderHrJobs();
      this.reset();
      closePostModal();
    });

    // Render pertama kali
    renderHrJobs();
  </script>
</body>
</html>