<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Total Pelamar Masuk - RIPKI Indonesia</title>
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

    /* ================= MAIN CONTAINER & FILTER BAR ================= */
    .hr-container {
      max-width: 1240px;
      margin: 0 auto;
      padding: 0 24px 90px;
    }

    .filter-panel {
      background: #ffffff;
      border-radius: 22px;
      padding: 20px 22px;
      border: 1px solid var(--border);
      box-shadow: 0 12px 32px -8px rgba(25, 53, 70, 0.1);
      margin-top: -45px;
      position: relative;
      z-index: 10;
      display: grid;
      grid-template-columns: 1.6fr 1.1fr 0.9fr;
      gap: 14px;
      align-items: center;
    }

    .search-input-wrap {
      position: relative;
      display: flex;
      align-items: center;
    }

    .search-input-wrap i {
      position: absolute;
      left: 15px;
      color: #0DB8D3;
      font-size: 14px;
    }

    .filter-input, .filter-select {
      width: 100%;
      padding: 11px 14px;
      border-radius: 12px;
      border: 1.5px solid #cfe0ec;
      font-family: 'Poppins', sans-serif;
      font-size: 13px;
      color: #193546;
      background: #F4F9FC;
      outline: none;
      transition: border-color 0.2s, background 0.2s;
    }

    .filter-input { padding-left: 40px; }

    .filter-input:focus, .filter-select:focus {
      border-color: #0DB8D3;
      background: #ffffff;
    }

    /* ================= SECTION HEADERS & SUMMARY CHIPS ================= */
    .section-block { margin-top: 40px; }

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

    .summary-chips {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }

    .summary-chip {
      background: #ffffff;
      border: 1px solid var(--border);
      padding: 7px 14px;
      border-radius: 999px;
      font-size: 12px;
      font-weight: 600;
      color: var(--arctic-slate);
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    /* ================= TABEL KANDIDAT PELAMAR ================= */
    .table-card {
      background: #ffffff;
      border-radius: 22px;
      border: 1px solid var(--border);
      box-shadow: 0 8px 25px -6px rgba(25, 53, 70, 0.07);
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
      min-width: 780px;
    }

    th {
      background: #eaf4fa;
      padding: 15px 20px;
      font-family: 'Lato', sans-serif;
      font-size: 11.5px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: .06em;
      color: var(--arctic-royal);
    }

    td {
      padding: 16px 20px;
      border-top: 1px solid #e6f0f7;
      font-size: 13px;
      color: var(--text-dark);
      vertical-align: middle;
    }

    tr:hover td {
      background-color: #fafdff;
    }

    .cand-profile-cell {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .cand-avatar {
      width: 38px;
      height: 38px;
      border-radius: 12px;
      background: linear-gradient(135deg, rgba(6, 91, 152, 0.12) 0%, rgba(13, 184, 211, 0.18) 100%);
      color: #065B98;
      font-family: 'Lato', sans-serif;
      font-weight: 900;
      font-size: 13px;
      display: grid;
      place-items: center;
      flex-shrink: 0;
    }

    .cand-name strong { display: block; font-weight: 700; color: #193546; }
    .cand-name span { font-size: 11.5px; color: var(--muted); }

    .pos-badge {
      display: inline-block;
      background: #eef6fb;
      color: #065B98;
      font-size: 12px;
      font-weight: 600;
      padding: 5px 11px;
      border-radius: 8px;
    }

    .status-select {
      padding: 6px 12px;
      border-radius: 999px;
      border: 1.5px solid #cfe0ec;
      font-family: 'Poppins', sans-serif;
      font-size: 12px;
      font-weight: 600;
      color: #065B98;
      background: #F4F9FC;
      cursor: pointer;
      outline: none;
      transition: border-color 0.2s;
    }
    .status-select:focus { border-color: #0DB8D3; }

    .btn-detail-cv {
      background: #F4F9FC;
      border: 1px solid #cfe0ec;
      color: #065B98;
      padding: 7px 13px;
      border-radius: 10px;
      font-family: 'Poppins', sans-serif;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: all 0.2s;
    }
    .btn-detail-cv:hover {
      background: #065B98;
      border-color: #065B98;
      color: #ffffff;
    }

    /* ================= MODAL DETAIL PROFIL & CV KANDIDAT ================= */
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
      max-width: 540px;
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

    .cv-info-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
      margin: 18px 0;
    }

    .cv-info-item {
      background: #F4F9FC;
      border: 1px solid #e1eef6;
      padding: 12px 14px;
      border-radius: 14px;
    }
    .cv-info-item span {
      display: block;
      font-size: 11px;
      color: var(--muted);
    }
    .cv-info-item strong {
      display: block;
      font-size: 13px;
      color: #193546;
      margin-top: 2px;
    }

    .skill-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 7px;
      margin-top: 8px;
    }

    .skill-tag {
      background: rgba(13, 184, 211, 0.13);
      color: #065B98;
      font-size: 11.5px;
      font-weight: 600;
      padding: 4px 11px;
      border-radius: 999px;
    }

    .modal-footer-actions {
      display: flex;
      gap: 10px;
      margin-top: 22px;
    }

    .btn-primary-action {
      flex: 1;
      padding: 12px 18px;
      border-radius: 999px;
      border: none;
      background: linear-gradient(135deg, #065B98 0%, #1B7FDC 60%, #0DB8D3 100%);
      color: #ffffff;
      font-family: 'Lato', sans-serif;
      font-size: 13px;
      font-weight: 700;
      text-decoration: none;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      box-shadow: 0 4px 14px rgba(13, 184, 211, 0.32);
    }

    @media (max-width: 992px) {
      .p2-header { padding: 12px 14px 0; }
      .p2-nav-links, .profile-name-short { display: none; }
      .hr-hero { padding: 115px 20px 75px; }
      .filter-panel { grid-template-columns: 1fr; }
      .cv-info-grid { grid-template-columns: 1fr; }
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
          <a href="{{ route('hr.pelamar') }}" class="profile-menu-item active-item">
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

  <!-- Hero Section -->
  <section class="hr-hero">
    <div class="hr-hero-inner">
      <div>
        <div class="hr-badge">
          <i class="fa-solid fa-users"></i> DATABASE & SELEKSI KANDIDAT
        </div>
        <h1>Total Pelamar Masuk</h1>
        <p>Tinjau profil pelamar, saring kandidat terbaik berdasarkan posisi yang dilamar, serta kelola tahapan seleksi dan undangan interview secara terpusat.</p>
      </div>
    </div>
  </section>

  <!-- Konten Utama -->
  <main class="hr-container">
    
    <!-- Panel Filter & Pencarian -->
    <div class="filter-panel">
      <div class="search-input-wrap">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="searchCandInput" class="filter-input" placeholder="Cari nama kandidat, email, pendidikan, atau keahlian...">
      </div>

      <select id="filterPosition" class="filter-select">
        <option value="all">Semua Posisi Dilamar</option>
        <option value="Fullstack Web Developer">Fullstack Web Developer</option>
        <option value="Management Trainee (MT) Business">Management Trainee (MT) Business</option>
        <option value="UI/UX Product Designer">UI/UX Product Designer</option>
      </select>

      <select id="filterStage" class="filter-select">
        <option value="all">Semua Tahap Seleksi</option>
        <option value="Review CV">Review CV</option>
        <option value="Undang Interview">Undang Interview</option>
        <option value="Diterima / Offering">Diterima / Offering</option>
        <option value="Tidak Lolos">Tidak Lolos</option>
      </select>
    </div>

    <!-- Daftar Kandidat Pelamar -->
    <section class="section-block">
      <div class="block-header">
        <div>
          <span style="font-size: 11px; font-weight: 700; color: #0DB8D3; text-transform: uppercase; letter-spacing: .08em;">DIREKTORI TALENTA</span>
          <h2>Daftar Kandidat Pelamar</h2>
        </div>
        <div class="summary-chips">
          <span class="summary-chip"><i class="fa-solid fa-file-lines" style="color: #065B98;"></i> Review CV: <strong id="chipReviewCount">0</strong></span>
          <span class="summary-chip"><i class="fa-solid fa-award" style="color: #0DB8D3;"></i> Offering: <strong id="chipOfferingCount">0</strong></span>
        </div>
      </div>

      <div class="table-card" id="applicantsTableCard">
        <table>
          <thead>
            <tr>
              <th>Nama & Latar Belakang</th>
              <th>Posisi Dilamar</th>
              <th>Domisili & Pengalaman</th>
              <th>Tanggal Melamar</th>
              <th>Tahap Seleksi</th>
              <th>Profil</th>
            </tr>
          </thead>
          <tbody id="applicantsTableBody">
            <!-- Baris kandidat dirender via JavaScript -->
          </tbody>
        </table>
      </div>
    </section>

  </main>

  <!-- Modal Detail Profil & CV Kandidat -->
  <div class="modal-overlay" id="candidateModal">
    <div class="modal-box">
      <button type="button" class="modal-close" onclick="closeCandidateModal()"><i class="fa-solid fa-xmark"></i></button>
      <span style="display: inline-block; padding: 5px 12px; border-radius: 999px; background: rgba(13, 184, 211, 0.14); color: #065B98; font-size: 11px; font-weight: 700; margin-bottom: 10px;">
        <i class="fa-solid fa-id-card" style="color: #0DB8D3;"></i> RINGKASAN PROFIL KANDIDAT
      </span>
      <h3 id="modalCandName" style="font-family: 'Lato', sans-serif; font-size: 22px; font-weight: 900; color: #193546;">Nama Kandidat</h3>
      <p id="modalCandSubtitle" style="font-size: 13px; color: #557082; margin-top: 3px;">Email • Pendidikan</p>

      <div class="cv-info-grid">
        <div class="cv-info-item">
          <span>Posisi Dilamar</span>
          <strong id="modalCandPosition">-</strong>
        </div>
        <div class="cv-info-item">
          <span>Pengalaman Kerja</span>
          <strong id="modalCandExp">-</strong>
        </div>
        <div class="cv-info-item">
          <span>Domisili Saat Ini</span>
          <strong id="modalCandCity">-</strong>
        </div>
        <div class="cv-info-item">
          <span>Status Seleksi</span>
          <strong id="modalCandStatus" style="color: #065B98;">-</strong>
        </div>
      </div>

      <div>
        <span style="font-size: 12px; font-weight: 700; color: #065B98;">Keahlian Utama:</span>
        <div class="skill-tags" id="modalCandSkills"></div>
      </div>

      <p id="modalCandSummary" style="font-size: 12.5px; line-height: 1.65; color: #557082; margin-top: 14px; background: #F4F9FC; padding: 12px 14px; border-radius: 12px;"></p>

      <div class="modal-footer-actions">
        <a href="#" class="btn-primary-action" title="Segera hadir">
          <i class="fa-solid fa-calendar-plus"></i> Atur Jadwal Interview
        </a>
      </div>
    </div>
  </div>

  <!-- Animasi: Lenis + GSAP -->
  <script type="module">
    import { animate, hover, stagger } from "https://cdn.jsdelivr.net/npm/motion@11.11.13/+esm";

    gsap.registerPlugin(ScrollTrigger);

    // 1. Lenis Smooth Scroll
    const lenis = new Lenis({ duration: 1.15, smoothWheel: true });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => { lenis.raf(time * 1000); });
    gsap.ticker.lagSmoothing(0);

    // 2. GSAP Hero & Table Entrance
    gsap.from(".p2-nav-container", { y: -30, opacity: 0, duration: 0.85, ease: "power3.out" });
    gsap.from(".hr-hero .hr-badge, .hr-hero h1, .hr-hero p", {
      y: 26,
      opacity: 0,
      duration: 0.8,
      stagger: 0.12,
      ease: "power3.out"
    });
    gsap.from(".filter-panel", { y: 24, opacity: 0, duration: 0.75, delay: 0.25, ease: "power3.out" });
    gsap.from("#applicantsTableCard", { y: 28, opacity: 0, duration: 0.8, delay: 0.35, ease: "power3.out" });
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
    }

    // Sinkronisasi badge jumlah loker aktif dari localStorage
    const savedJobs = JSON.parse(localStorage.getItem('ripki_hr_jobs') || 'null');
    if (savedJobs) {
      document.getElementById('navJobBadge').textContent = savedJobs.length;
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


    // 3. Data & Render Kandidat Pelamar
    const defaultApplicants = [
      {
        id: 101,
        name: 'Raka Pratama Wijaya',
        email: 'raka.wijaya@email.com',
        education: 'S1 Teknik Informatika',
        position: 'Fullstack Web Developer',
        city: 'Jakarta Selatan',
        experience: '3 Tahun Pengalaman',
        appliedAt: 'Hari ini, 14:20',
        status: 'Undang Interview',
        skills: ['Laravel', 'Vue.js', 'PostgreSQL', 'REST API'],
        summary: 'Berpengalaman membangun sistem informasi berskala enterprise dengan arsitektur Laravel dan optimasi kueri basis data relasional.'
      },
      {
        id: 102,
        name: 'Nadia Putri Maharani',
        email: 'nadia.maharani@email.com',
        education: 'S1 Manajemen Keuangan',
        position: 'Management Trainee (MT) Business',
        city: 'Surabaya',
        experience: 'Fresh Graduate (IPK 3.84)',
        appliedAt: 'Kemarin, 16:45',
        status: 'Review CV',
        skills: ['Business Analysis', 'Financial Modeling', 'Project Management', 'Public Speaking'],
        summary: 'Lulusan cumlaude dengan pengalaman memimpin proyek inkubasi bisnis kampus dan magang analisis operasional.'
      },
      {
        id: 103,
        name: 'Dimas Arya Nugroho',
        email: 'dimas.arya@email.com',
        education: 'S1 Desain Komunikasi Visual',
        position: 'UI/UX Product Designer',
        city: 'Bandung (Remote)',
        experience: '3 Tahun Pengalaman',
        appliedAt: '23 Nov 2026',
        status: 'Diterima / Offering',
        skills: ['Figma', 'Design System', 'User Research', 'Prototyping'],
        summary: 'Spesialis perancangan antarmuka web dan aplikasi mobile yang berfokus pada kemudahan akses serta konsistensi komponen.'
      },
      {
        id: 104,
        name: 'Salsabila Khairunnisa',
        email: 'salsa.khairunnisa@email.com',
        education: 'S1 Sistem Informasi',
        position: 'Fullstack Web Developer',
        city: 'Yogyakarta',
        experience: '2 Tahun Pengalaman',
        appliedAt: '22 Nov 2026',
        status: 'Review CV',
        skills: ['PHP', 'MySQL', 'JavaScript', 'Tailwind CSS'],
        summary: 'Terbiasa mengembangkan portal layanan publik responsif dan integrasi pembayaran digital.'
      },
      {
        id: 105,
        name: 'Fajar Ramadhan Putra',
        email: 'fajar.ramadhan@email.com',
        education: 'S1 Teknik Industri',
        position: 'Management Trainee (MT) Business',
        city: 'Malang',
        experience: '1 Tahun Pengalaman',
        appliedAt: '21 Nov 2026',
        status: 'Undang Interview',
        skills: ['Supply Chain', 'Data Analytics', 'Lean Operations', 'Excel'],
        summary: 'Memiliki rekam jejak efisiensi rantai pasok dan pemetaan KPI operasional di perusahaan manufaktur.'
      }
    ];

    let applicants = JSON.parse(localStorage.getItem('ripki_hr_applicants') || 'null') || defaultApplicants;

    function updateStageCounts() {
      document.getElementById('chipReviewCount').textContent = applicants.filter(a => a.status === 'Review CV').length;
      document.getElementById('chipOfferingCount').textContent = applicants.filter(a => a.status === 'Diterima / Offering').length;
    }

    function renderApplicants() {
      const tbody = document.getElementById('applicantsTableBody');
      const keyword = document.getElementById('searchCandInput').value.toLowerCase().trim();
      const posFilter = document.getElementById('filterPosition').value;
      const stageFilter = document.getElementById('filterStage').value;

      const filtered = applicants.filter(cand => {
        const matchText =
          cand.name.toLowerCase().includes(keyword) ||
          cand.email.toLowerCase().includes(keyword) ||
          cand.education.toLowerCase().includes(keyword) ||
          cand.skills.some(s => s.toLowerCase().includes(keyword));
        const matchPos = posFilter === 'all' || cand.position === posFilter;
        const matchStage = stageFilter === 'all' || cand.status === stageFilter;
        return matchText && matchPos && matchStage;
      });

      tbody.innerHTML = '';
      updateStageCounts();

      if (filtered.length === 0) {
        tbody.innerHTML = `
          <tr>
            <td colspan="6" style="text-align: center; padding: 40px 20px; color: #557082;">
              <i class="fa-solid fa-user-slash" style="font-size: 26px; color: #0DB8D3; display: block; margin-bottom: 8px;"></i>
              Tidak ditemukan kandidat pelamar yang sesuai dengan filter saat ini.
            </td>
          </tr>
        `;
        return;
      }

      filtered.forEach(cand => {
        const initials = cand.name.split(' ').slice(0, 2).map(w => w[0]).join('').toUpperCase();
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td>
            <div class="cand-profile-cell">
              <div class="cand-avatar">${initials}</div>
              <div class="cand-name">
                <strong>${cand.name}</strong>
                <span>${cand.email} &bull; ${cand.education}</span>
              </div>
            </div>
          </td>
          <td><span class="pos-badge">${cand.position}</span></td>
          <td>
            <div style="font-weight: 600; color: #193546;">${cand.city}</div>
            <div style="font-size: 11.5px; color: #557082;">${cand.experience}</div>
          </td>
          <td style="color: #557082; font-size: 12.5px;">${cand.appliedAt}</td>
          <td>
            <select class="status-select" onchange="updateApplicantStatus(${cand.id}, this.value)">
              <option value="Review CV" ${cand.status === 'Review CV' ? 'selected' : ''}>Review CV</option>
              <option value="Undang Interview" ${cand.status === 'Undang Interview' ? 'selected' : ''}>Undang Interview</option>
              <option value="Diterima / Offering" ${cand.status === 'Diterima / Offering' ? 'selected' : ''}>Diterima / Offering</option>
              <option value="Tidak Lolos" ${cand.status === 'Tidak Lolos' ? 'selected' : ''}>Tidak Lolos</option>
            </select>
          </td>
          <td>
            <button type="button" class="btn-detail-cv" onclick="openCandidateModal(${cand.id})">
              <i class="fa-solid fa-eye"></i> Detail CV
            </button>
          </td>
        `;
        tbody.appendChild(tr);
      });
    }

    window.updateApplicantStatus = function(id, newStatus) {
      applicants = applicants.map(a => a.id === id ? { ...a, status: newStatus } : a);
      localStorage.setItem('ripki_hr_applicants', JSON.stringify(applicants));
      updateStageCounts();
    };

    window.openCandidateModal = function(id) {
      const cand = applicants.find(a => a.id === id);
      if (!cand) return;

      document.getElementById('modalCandName').textContent = cand.name;
      document.getElementById('modalCandSubtitle').textContent = `${cand.email} • ${cand.education}`;
      document.getElementById('modalCandPosition').textContent = cand.position;
      document.getElementById('modalCandExp').textContent = cand.experience;
      document.getElementById('modalCandCity').textContent = cand.city;
      document.getElementById('modalCandStatus').textContent = cand.status;
      document.getElementById('modalCandSummary').textContent = cand.summary;

      const skillsBox = document.getElementById('modalCandSkills');
      skillsBox.innerHTML = cand.skills.map(skill => `<span class="skill-tag">${skill}</span>`).join('');

      document.getElementById('candidateModal').style.display = 'flex';
    };

    window.closeCandidateModal = function() {
      document.getElementById('candidateModal').style.display = 'none';
    };

    // Event Listeners Filter
    document.getElementById('searchCandInput').addEventListener('input', renderApplicants);
    document.getElementById('filterPosition').addEventListener('change', renderApplicants);
    document.getElementById('filterStage').addEventListener('change', renderApplicants);

    // Render awal
    renderApplicants();
  </script>
</body>
</html>