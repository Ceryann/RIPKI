<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Pasang Lowongan Baru - RIPKI Indonesia</title>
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
      max-width: 660px;
    }

    /* ================= MAIN CONTAINER & TWO-COLUMN LAYOUT ================= */
    .hr-container {
      max-width: 1240px;
      margin: 0 auto;
      padding: 0 24px 90px;
    }

    .post-layout {
      display: grid;
      grid-template-columns: 1.45fr 1fr;
      gap: 26px;
      margin-top: -45px;
      position: relative;
      z-index: 10;
      align-items: start;
    }

    .form-card {
      background: #ffffff;
      border-radius: 24px;
      padding: 30px;
      border: 1px solid var(--border);
      box-shadow: 0 12px 32px -8px rgba(25, 53, 70, 0.1);
    }

    .form-card-header {
      border-bottom: 1px solid #e6f0f7;
      padding-bottom: 16px;
      margin-bottom: 22px;
    }

    .form-card-header h2 {
      font-family: 'Lato', sans-serif;
      font-size: 21px;
      font-weight: 900;
      color: var(--arctic-royal);
    }

    .form-card-header p {
      font-size: 12.5px;
      color: var(--muted);
      margin-top: 4px;
    }

    .form-grid-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }

    .form-field { margin-bottom: 16px; }
    .form-field label {
      display: block;
      font-size: 12.5px;
      font-weight: 600;
      color: #065B98;
      margin-bottom: 6px;
    }

    .form-field input,
    .form-field select,
    .form-field textarea {
      width: 100%;
      padding: 12px 15px;
      border-radius: 12px;
      border: 1.5px solid #cfe0ec;
      font-family: 'Poppins', sans-serif;
      font-size: 13px;
      color: #193546;
      background: #F4F9FC;
      outline: none;
      transition: border-color 0.2s, background 0.2s;
    }

    .form-field textarea {
      min-height: 105px;
      resize: vertical;
      line-height: 1.6;
    }

    .form-field input:focus,
    .form-field select:focus,
    .form-field textarea:focus {
      border-color: #0DB8D3;
      background: #ffffff;
    }

    .form-actions {
      display: flex;
      align-items: center;
      justify-content: flex-end;
      gap: 12px;
      margin-top: 10px;
      padding-top: 18px;
      border-top: 1px solid #e6f0f7;
    }

    .btn-secondary {
      padding: 12px 20px;
      border-radius: 999px;
      border: 1.5px solid #cfe0ec;
      background: #ffffff;
      color: #557082;
      font-family: 'Lato', sans-serif;
      font-size: 13px;
      font-weight: 700;
      text-decoration: none;
      cursor: pointer;
      transition: all 0.2s;
    }
    .btn-secondary:hover {
      border-color: #065B98;
      color: #065B98;
    }

    .btn-post-nav {
      padding: 12px 24px;
      border-radius: 999px;
      border: none;
      background: linear-gradient(135deg, #065B98 0%, #1B7FDC 60%, #0DB8D3 100%);
      color: #ffffff;
      font-family: 'Lato', sans-serif;
      font-size: 13.5px;
      font-weight: 700;
      text-decoration: none;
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

    /* ================= LIVE PREVIEW PANEL (KOLOM KANAN) ================= */
    .preview-sticky {
      position: sticky;
      top: 96px;
      display: flex;
      flex-direction: column;
      gap: 18px;
    }

    .preview-wrapper {
      background: #ffffff;
      border-radius: 24px;
      padding: 24px;
      border: 1px solid var(--border);
      box-shadow: 0 12px 32px -8px rgba(25, 53, 70, 0.1);
    }

    .preview-label {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .08em;
      color: #0DB8D3;
      margin-bottom: 14px;
    }

    .preview-job-card {
      background: #F4F9FC;
      border-radius: 18px;
      padding: 20px;
      border: 1.5px solid #cfe0ec;
    }

    .status-pill {
      display: inline-block;
      padding: 4px 11px;
      border-radius: 999px;
      font-size: 10.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .04em;
    }
    .status-pill.aktif { background: rgba(13, 184, 211, 0.16); color: #065B98; }
    .status-pill.urgent { background: rgba(27, 127, 220, 0.16); color: #1B7FDC; }

    .preview-job-card h3 {
      font-family: 'Lato', sans-serif;
      font-size: 18px;
      font-weight: 800;
      color: var(--text-dark);
      margin-top: 12px;
      line-height: 1.3;
    }

    .preview-company {
      font-size: 12.5px;
      font-weight: 600;
      color: #065B98;
      margin-top: 4px;
    }

    .hr-job-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin: 14px 0;
      font-size: 11.5px;
      color: var(--muted);
    }
    .hr-job-meta span {
      background: #ffffff;
      border: 1px solid #dce9f2;
      padding: 4px 10px;
      border-radius: 8px;
    }

    .preview-desc {
      font-size: 12px;
      line-height: 1.6;
      color: #557082;
      border-top: 1px solid #dce9f2;
      padding-top: 12px;
      margin-top: 12px;
    }

    .tips-box {
      background: linear-gradient(135deg, #193546 0%, #065B98 100%);
      color: #ffffff;
      border-radius: 20px;
      padding: 20px 22px;
    }

    .tips-box h4 {
      font-family: 'Lato', sans-serif;
      font-size: 15px;
      font-weight: 800;
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 10px;
    }

    .tips-box ul {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 8px;
      font-size: 12px;
      color: #dff9fd;
    }

    .tips-box li {
      display: flex;
      align-items: flex-start;
      gap: 8px;
      line-height: 1.5;
    }

    /* ================= MODAL SUKSES TAYANG ================= */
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
      max-width: 460px;
      width: 100%;
      padding: 32px 28px;
      text-align: center;
      box-shadow: 0 24px 60px rgba(25, 53, 70, 0.35);
      border: 1px solid rgba(13, 184, 211, 0.25);
    }

    .success-icon-circle {
      width: 64px;
      height: 64px;
      border-radius: 50%;
      background: rgba(13, 184, 211, 0.15);
      color: #0DB8D3;
      font-size: 28px;
      display: grid;
      place-items: center;
      margin: 0 auto 16px;
    }

    .modal-btn-group {
      display: flex;
      flex-direction: column;
      gap: 10px;
      margin-top: 22px;
    }

    @media (max-width: 992px) {
      .p2-header { padding: 12px 14px 0; }
      .p2-nav-links, .profile-name-short { display: none; }
      .hr-hero { padding: 115px 20px 75px; }
      .post-layout { grid-template-columns: 1fr; }
      .preview-sticky { position: static; }
      .form-grid-2 { grid-template-columns: 1fr; }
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
        <a href="{{ route('hr.dashboard') }}" class="p2-nav-link">Dashboard HR</a>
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
          <a href="{{ route('hr.dashboard') }}" class="profile-menu-item">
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
          <a href="{{ route('hr.pasang') }}" class="profile-menu-item active-item">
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

  <!-- Hero Section -->
  <section class="hr-hero">
    <div class="hr-hero-inner">
      <div>
        <div class="hr-badge">
          <i class="fa-solid fa-bullhorn"></i> PUBLIKASI REKRUTMEN RESMI
        </div>
        <h1>Pasang Lowongan Baru</h1>
        <p>Lengkapi detail jabatan, rentang kompensasi, dan kualifikasi talenta yang dibutuhkan agar iklan lowongan Anda langsung menjangkau kandidat terverifikasi RIPKI.</p>
      </div>
    </div>
  </section>

  <!-- Konten Utama -->
  <main class="hr-container">
    <div class="post-layout">

      <!-- Kolom Kiri: Formulir Pasang Lowongan -->
      <div class="form-card" id="postFormCard">
        <div class="form-card-header">
          <h2>Informasi Detail Lowongan</h2>
          <p>Isi seluruh kolom wajib di bawah ini sebelum menayangkan posisi ke bursa kerja.</p>
        </div>

        <form id="fullPostJobForm">
          <div class="form-field">
            <label>Nama Posisi / Jabatan *</label>
            <input type="text" id="jobTitleInput" required placeholder="Contoh: Senior Backend Laravel Developer">
          </div>

          <div class="form-grid-2">
            <div class="form-field">
              <label>Tipe Pekerjaan *</label>
              <select id="jobCategoryInput">
                <option value="Full-Time">Full-Time</option>
                <option value="Internship">Internship</option>
              </select>
            </div>

            <div class="form-field">
              <label>Lokasi Kerja *</label>
              <select id="jobBadgeInput">
                <option value="Onsite">Onsite</option>
                <option value="Hybrid">Hybrid</option>
                <option value="Remote">Remote</option>
              </select>
            </div>
          </div>

          <div class="form-grid-2">
            <div class="form-field">
              <label>Lokasi Penempatan *</label>
              <input type="text" id="jobLocationInput" required placeholder="Contoh: Surabaya / Jakarta Selatan">
            </div>

            <div class="form-field">
              <label>Estimasi Rentang Gaji *</label>
              <input type="text" id="jobSalaryInput" required placeholder="Contoh: Rp 10.000.000 - 15.000.000">
            </div>
          </div>

          <div class="form-field">
            <label>Deskripsi Pekerjaan & Tanggung Jawab *</label>
            <textarea id="jobDescInput" required placeholder="Jelaskan peran utama, lingkup proyek, dan kolaborasi tim pada posisi ini..."></textarea>
          </div>

          <div class="form-field">
            <label>Kualifikasi & Keahlian yang Dibutuhkan</label>
            <textarea id="jobReqInput" placeholder="Contoh: Minimal S1 Teknik Informatika, menguasai PHP/Laravel, PostgreSQL, serta terbiasa menggunakan Git."></textarea>
          </div>

          <div class="form-actions">
            <a href="{{ route('hr.lowongan') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-post-nav">
              <i class="fa-solid fa-paper-plane"></i> Tayangkan Lowongan Sekarang
            </button>
          </div>
        </form>
      </div>

      <!-- Kolom Kanan: Live Preview & Tips -->
      <div class="preview-sticky">
        <div class="preview-wrapper">
          <div class="preview-label">
            <i class="fa-solid"></i> PRATINJAU LANGSUNG KARTU LOKER
          </div>

          <div class="preview-job-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
              <span class="status-pill aktif" id="prevBadge">Onsite</span>
              <span style="font-size: 11px; color: #557082;">Baru saja</span>
            </div>

            <h3 id="prevTitle">Nama Posisi / Jabatan</h3>
            <div class="preview-company" id="prevCompany">Perusahaan Mitra RIPKI</div>

            <div class="hr-job-meta">
              <span><i class="fa-solid fa-location-dot" style="color: #0DB8D3;"></i> <span id="prevLocation">Lokasi Penempatan</span></span>
              <span><i class="fa-solid fa-layer-group" style="color: #1B7FDC;"></i> <span id="prevCategory">Full-Time</span></span>
              <span><i class="fa-solid fa-wallet" style="color: #065B98;"></i> <span id="prevSalary">Estimasi Gaji</span></span>
            </div>

            <div class="preview-desc" id="prevDesc">
              Ringkasan deskripsi pekerjaan akan muncul di sini sesuai dengan rincian yang Anda ketik pada formulir.
            </div>
          </div>
        </div>

        <div class="tips-box">
          <h4><i class="fa-solid fa-lightbulb" style="color: #0DB8D3;"></i> Tips Menarik Pelamar Terbaik</h4>
          <ul>
            <li><i class="fa-solid fa-check" style="color: #0DB8D3; margin-top: 3px;"></i> Gunakan judul posisi yang spesifik dan standar industri agar mudah ditemukan pencari kerja.</li>
            <li><i class="fa-solid fa-check" style="color: #0DB8D3; margin-top: 3px;"></i> Cantumkan rentang gaji yang transparan untuk meningkatkan rasio pelamar relevan hingga 2x lipat.</li>
            <li><i class="fa-solid fa-check" style="color: #0DB8D3; margin-top: 3px;"></i> Tentukan sistem kerja (<strong>Onsite</strong>, <strong>Hybrid</strong>, atau <strong>Remote</strong>) secara jelas sesuai kebijakan tim.</li>
          </ul>
        </div>
      </div>

    </div>
  </main>

  <!-- Modal Konfirmasi Sukses Tayang -->
  <div class="modal-overlay" id="successPublishModal">
    <div class="modal-box">
      <div class="success-icon-circle">
        <i class="fa-solid fa-check"></i>
      </div>
      <h3 style="font-family: 'Lato', sans-serif; font-size: 22px; font-weight: 900; color: #193546;">Lowongan Berhasil Ditayangkan!</h3>
      <p style="font-size: 13px; color: #557082; margin-top: 8px; line-height: 1.6;">
        Posisi <strong id="publishedJobTitle" style="color: #065B98;">-</strong> kini sudah masuk ke daftar lowongan aktif perusahaan Anda dan siap menerima lamaran.
      </p>
      <div class="modal-btn-group">
        <a href="{{ route('hr.lowongan') }}" class="btn-post-nav" style="justify-content: center;">
          <i class="fa-solid fa-briefcase"></i> Lihat Daftar Lowongan Aktif
        </a>
        <button type="button" class="btn-secondary" onclick="resetAndCloseSuccess()">
          Pasang Lowongan Lainnya
        </button>
      </div>
    </div>
  </div>

  <!-- Animasi: Lenis + GSAP -->
  <script type="module">
    gsap.registerPlugin(ScrollTrigger);

    // 1. Lenis Smooth Scroll
    const lenis = new Lenis({ duration: 1.15, smoothWheel: true });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => { lenis.raf(time * 1000); });
    gsap.ticker.lagSmoothing(0);

    // 2. GSAP Hero & Card Entrance
    gsap.from(".p2-nav-container", { y: -30, opacity: 0, duration: 0.85, ease: "power3.out" });
    gsap.from(".hr-hero .hr-badge, .hr-hero h1, .hr-hero p", {
      y: 26,
      opacity: 0,
      duration: 0.8,
      stagger: 0.12,
      ease: "power3.out"
    });
    gsap.from("#postFormCard, .preview-sticky", {
      y: 28,
      opacity: 0,
      duration: 0.8,
      stagger: 0.15,
      delay: 0.25,
      ease: "power3.out"
    });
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
      document.getElementById('prevCompany').textContent = compName;
    }

    // Sinkronisasi badge menu profil
    const defaultHrJobs = [
      { id: 1, title: 'Fullstack Web Developer', category: 'Full-Time', location: 'Jakarta Selatan', salary: 'Rp 14.000.000 - 20.000.000', applicants: 64, badge: 'Onsite' },
      { id: 2, title: 'Management Trainee (MT) Business', category: 'Full-Time', location: 'Surabaya & Nasional', salary: 'Rp 9.500.000 - 13.000.000', applicants: 53, badge: 'Hybrid' },
      { id: 3, title: 'UI/UX Product Designer', category: 'Internship', location: 'Remote (Indonesia)', salary: 'Rp 12.000.000 - 17.500.000', applicants: 31, badge: 'Remote' }
    ];
    let hrJobs = JSON.parse(localStorage.getItem('ripki_hr_jobs') || 'null') || defaultHrJobs;
    document.getElementById('navJobBadge').textContent = hrJobs.length;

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


    // 3. Live Preview Kartu Lowongan
    const titleInput = document.getElementById('jobTitleInput');
    const categoryInput = document.getElementById('jobCategoryInput');
    const badgeInput = document.getElementById('jobBadgeInput');
    const locationInput = document.getElementById('jobLocationInput');
    const salaryInput = document.getElementById('jobSalaryInput');
    const descInput = document.getElementById('jobDescInput');

    function updateLivePreview() {
      const workModeText = badgeInput.options[badgeInput.selectedIndex].text;

      document.getElementById('prevTitle').textContent = titleInput.value.trim() || 'Nama Posisi / Jabatan';
      document.getElementById('prevCategory').textContent = categoryInput.value;
      document.getElementById('prevLocation').textContent = locationInput.value.trim() || 'Lokasi Penempatan';
      document.getElementById('prevSalary').textContent = salaryInput.value.trim() || 'Estimasi Gaji';
      document.getElementById('prevDesc').textContent = descInput.value.trim() || 'Ringkasan deskripsi pekerjaan akan muncul di sini sesuai dengan rincian yang Anda ketik pada formulir.';

      const prevBadge = document.getElementById('prevBadge');
      prevBadge.textContent = workModeText;
      prevBadge.className = 'status-pill ' + (workModeText === 'Remote' ? 'urgent' : 'aktif');
    }

    [titleInput, categoryInput, badgeInput, locationInput, salaryInput, descInput].forEach(el => {
      el.addEventListener('input', updateLivePreview);
      el.addEventListener('change', updateLivePreview);
    });

    // 4. Simpan Lowongan Baru ke localStorage
    document.getElementById('fullPostJobForm').addEventListener('submit', function(e) {
      e.preventDefault();

      const newTitle = titleInput.value.trim();
      const workModeText = badgeInput.options[badgeInput.selectedIndex].text;

      const newJob = {
        id: Math.floor(100 + Math.random() * 900),
        title: newTitle,
        category: categoryInput.value,
        location: locationInput.value.trim(),
        salary: salaryInput.value.trim(),
        badge: workModeText,
        description: descInput.value.trim(),
        requirements: document.getElementById('jobReqInput').value.trim(),
        applicants: 0
      };

      hrJobs.unshift(newJob);
      localStorage.setItem('ripki_hr_jobs', JSON.stringify(hrJobs));
      document.getElementById('navJobBadge').textContent = hrJobs.length;

      document.getElementById('publishedJobTitle').textContent = newTitle;
      document.getElementById('successPublishModal').style.display = 'flex';
    });

    window.resetAndCloseSuccess = function() {
      document.getElementById('fullPostJobForm').reset();
      updateLivePreview();
      document.getElementById('successPublishModal').style.display = 'none';
    };
  </script>
</body>
</html>