<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Dashboard Perusahaan - RIPKI Indonesia</title>
  <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
  <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/favicon-192.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('assets/apple-touch-icon.png') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@700;800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">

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

    .hr-hero {
      background:
        radial-gradient(circle at 82% 24%, rgba(13, 184, 211, 0.45) 0%, rgba(27, 127, 220, 0.22) 38%, transparent 70%),
        linear-gradient(180deg, #193546 0%, #065B98 38%, #1B7FDC 68%, #9CE3F0 88%, #F4F9FC 100%);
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

    .hr-container {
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

    .section-block { margin-top: 52px; }

    .filter-panel {
      background: #ffffff;
      border-radius: 20px;
      padding: 18px 20px;
      border: 1px solid var(--border);
      box-shadow: 0 8px 24px -8px rgba(25, 53, 70, 0.08);
      margin-bottom: 22px;
      display: grid;
      grid-template-columns: 1.8fr 1fr;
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

    .empty-state {
      grid-column: 1 / -1;
      background: #ffffff;
      border: 1px dashed #b9d4e6;
      border-radius: 20px;
      padding: 48px 24px;
      text-align: center;
      color: var(--muted);
    }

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
      grid-template-columns: repeat(auto-fill, minmax(min(100%, 340px), 1fr));
      gap: 20px;
    }

    .hr-job-card {
      background: #ffffff;
      border-radius: 20px;
      overflow: hidden;
      border: 1px solid var(--border);
      box-shadow: 0 6px 20px -4px rgba(25, 53, 70, 0.06);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      will-change: transform, opacity;
      transition: border-color 0.2s;
    }

    .hr-job-cover {
      position: relative;
      height: 152px;
      background: #dff0f7;
      overflow: hidden;
    }

    .hr-job-cover img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .hr-job-cover .status-pill {
      position: absolute;
      top: 12px;
      left: 12px;
      background: #065B98;
      color: #ffffff;
      box-shadow: 0 4px 12px rgba(25, 53, 70, 0.28);
    }

    .hr-job-cover .status-pill.aktif {
      background: #065B98;
      color: #ffffff;
    }

    .hr-job-cover .status-pill.urgent {
      background: #1B7FDC;
      color: #ffffff;
    }

    .hr-job-body {
      padding: 18px 20px 20px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      flex: 1;
    }

    .hr-job-excerpt {
      font-size: 12px;
      color: var(--muted);
      line-height: 1.55;
      margin-top: 6px;
    }

    .hr-job-link {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      margin-bottom: 14px;
      font-size: 11.5px;
      font-weight: 600;
      color: var(--arctic-royal);
      text-decoration: none;
      background: #eef6fb;
      border: 1px solid #d5e6f1;
      padding: 5px 10px;
      border-radius: 8px;
      max-width: 100%;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .hr-job-link:hover {
      border-color: #0DB8D3;
      background: #e4f4fc;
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

    .card-action-group {
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .btn-card-action {
      background: #F4F9FC;
      border: 1px solid #cfe0ec;
      color: #065B98;
      padding: 6px 11px;
      border-radius: 8px;
      font-size: 11.5px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s;
    }
    .btn-card-action:hover {
      border-color: #0DB8D3;
      background: #eaf4fa;
    }
    .btn-card-action.danger { color: #557082; }
    .btn-card-action.danger:hover {
      border-color: #c92a42;
      color: #c92a42;
      background: rgba(201, 42, 66, 0.06);
    }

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
      overflow-y: auto;
    }

    .modal-box {
      background: #ffffff;
      border-radius: 24px;
      max-width: 500px;
      width: 100%;
      max-height: calc(100vh - 40px);
      max-height: calc(100dvh - 40px);
      overflow-y: auto;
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
      .hr-hero { padding: 115px 20px 75px; }
      .filter-panel { grid-template-columns: 1fr; }
    }
  </style>
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

  <x-navbar />

  <section class="hr-hero" id="ringkasan">
    <div class="hr-hero-inner">
      <div>
        @php
          $hrUser = auth()->user();
        @endphp
        <div class="hr-badge">
          <i class="fa-solid fa-building-shield"></i> DASHBOARD PERUSAHAAN &amp; HRD
        </div>
        <h1 id="heroWelcomeTitle" style="display: flex; align-items: center; flex-wrap: wrap; gap: 10px;">
          <span>Halo, {{ $hrUser->name ?: 'Perusahaan Mitra' }}</span>
          <x-verified-badge :user="$hrUser" variant="hero" />
        </h1>
        <p>Kelola iklan lowongan pekerjaan, pantau pelamar potensial secara real-time, dan percepat proses hiring bersama ekosistem talenta RIPKI.</p>
      </div>
    </div>
  </section>

  <main class="hr-container">

    <div class="stats-grid" id="statsGrid">
      <a href="#lowongan-saya" class="stat-card" aria-label="Lihat lowongan aktif">
        <div class="stat-icon royal"><i class="fa-solid fa-briefcase"></i></div>
        <div class="stat-info">
          <span>Lowongan Aktif</span>
          <strong id="statActiveJobs">{{ $jobs->count() }}</strong>
        </div>
        <i class="fa-solid fa-arrow-right stat-arrow"></i>
      </a>
      <a href="{{ route('hr.pelamar') }}" class="stat-card" aria-label="Lihat total pelamar masuk">
        <div class="stat-icon cyan"><i class="fa-solid fa-users"></i></div>
        <div class="stat-info">
          <span>Total Pelamar Masuk</span>
          <strong>{{ $totalApplicants }}</strong>
        </div>
        <i class="fa-solid fa-arrow-right stat-arrow"></i>
      </a>
    </div>

    @if (session('password_status') || session('status'))
      <div role="status" style="margin-top: 20px; padding: 14px 18px; border-radius: 14px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 13.5px; font-weight: 500; display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-circle-check" style="color: #059669;"></i>
        <span>{{ session('password_status') ?? session('status') }}</span>
      </div>
    @elseif ($errors->any())
      <div role="alert" style="margin-top: 20px; padding: 14px 18px; border-radius: 14px; background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; font-size: 13.5px; font-weight: 500; display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-circle-exclamation" style="color: #dc2626;"></i>
        <span>{{ $errors->first() }}</span>
      </div>
    @endif

    @if ($errors->verification->any())
      <div role="alert" style="margin-top: 20px; padding: 14px 18px; border-radius: 14px; background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; font-size: 13.5px; font-weight: 500; display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-circle-exclamation" style="color: #dc2626;"></i>
        <span>{{ $errors->verification->first() }}</span>
      </div>
    @endif

    @unless ($hrUser->hasVerifiedCompany())
      <div style="margin-top: 22px; padding: 16px 20px; border-radius: 18px; background: #ffffff; border: 1.5px solid {{ $hrUser->hasPendingCompanyVerification() ? '#93c5fd' : ($hrUser->hasRejectedCompanyVerification() ? '#fca5a5' : '#9ed9ea') }}; box-shadow: 0 8px 22px -8px rgba(25, 53, 70, 0.08); display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
        <div style="display: flex; align-items: flex-start; gap: 12px; flex: 1; min-width: 240px;">
          <div style="width: 42px; height: 42px; border-radius: 12px; background: {{ $hrUser->hasPendingCompanyVerification() ? '#eff6ff' : ($hrUser->hasRejectedCompanyVerification() ? '#fef2f2' : '#ecfdf5') }}; color: {{ $hrUser->hasPendingCompanyVerification() ? '#1d4ed8' : ($hrUser->hasRejectedCompanyVerification() ? '#b91c1c' : '#059669') }}; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
            <i class="fa-solid {{ $hrUser->hasPendingCompanyVerification() ? 'fa-hourglass-half' : ($hrUser->hasRejectedCompanyVerification() ? 'fa-circle-exclamation' : 'fa-shield-halved') }}"></i>
          </div>
          <div>
            @if ($hrUser->hasPendingCompanyVerification())
              <div style="font-family: 'Lato', sans-serif; font-size: 14.5px; font-weight: 800; color: #193546;">Pengajuan Verifikasi HRD Sedang Ditinjau Admin</div>
              <p style="font-size: 12.5px; color: #557082; margin-top: 3px; line-height: 1.5;">
                Diajukan {{ $hrUser->company_verification_requested_at?->diffForHumans() ?? 'baru saja' }}
                @if ($hrUser->company_website) &middot; {{ $hrUser->company_website }} @endif
                @if ($hrUser->company_phone) &middot; {{ $hrUser->company_phone }} @endif.
                Anda tetap dapat memperbarui data pengajuan bila diperlukan.
              </p>
            @elseif ($hrUser->hasRejectedCompanyVerification())
              <div style="font-family: 'Lato', sans-serif; font-size: 14.5px; font-weight: 800; color: #991b1b;">Pengajuan Verifikasi HRD Perlu Diperbaiki</div>
              <p style="font-size: 12.5px; color: #557082; margin-top: 3px; line-height: 1.5;">
                Catatan Admin: <strong>{{ $hrUser->company_verification_note ?: 'Silakan lengkapi data perusahaan yang valid.' }}</strong>
              </p>
            @else
              <div style="font-family: 'Lato', sans-serif; font-size: 14.5px; font-weight: 800; color: #193546;">Dapatkan Lencana HRD Terverifikasi Admin</div>
              <p style="font-size: 12.5px; color: #557082; margin-top: 3px; line-height: 1.5;">
                Tingkatkan kepercayaan pencari kerja. Ajukan verifikasi perusahaan agar seluruh lowongan Anda menampilkan lencana hijau <strong>HRD Terverifikasi</strong> di Bursa Lowongan.
              </p>
            @endif
          </div>
        </div>
        <button type="button" class="btn-post-nav" onclick="openVerifyModal()" style="white-space: nowrap;">
          <i class="fa-solid fa-shield-halved"></i>
          {{ $hrUser->hasPendingCompanyVerification() ? 'Perbarui Pengajuan' : ($hrUser->hasRejectedCompanyVerification() ? 'Ajukan Ulang Verifikasi' : 'Ajukan Verifikasi HRD') }}
        </button>
      </div>
    @endunless

    <section class="section-block" id="lowongan-saya">
      <div class="block-header">
        <div>
          <span style="font-size: 11px; font-weight: 700; color: #0DB8D3; text-transform: uppercase; letter-spacing: .08em;">MANAJEMEN POSISI</span>
          <h2>Lowongan Pekerjaan yang Anda Tayangkan</h2>
        </div>
        <a href="{{ route('hr.pasang') }}" class="btn-post-nav" style="text-decoration: none;">
          <i class="fa-solid fa-plus-circle"></i> Pasang Lowongan Baru
        </a>
      </div>

      <div class="filter-panel" id="filterPanel">
        <div class="search-input-wrap">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" id="searchJobInput" class="filter-input" placeholder="Cari posisi jabatan atau kota penempatan...">
        </div>

        <select id="filterBadge" class="filter-select">
          <option value="all">Semua Label / Jenjang</option>
          @foreach ($badges as $badgeOption)
            <option value="{{ $badgeOption }}">{{ $badgeOption }}</option>
          @endforeach
        </select>
      </div>

      <div class="hr-jobs-grid" id="hrJobsGrid">
        @forelse ($jobs as $job)
          <div class="hr-job-card"
               data-title="{{ mb_strtolower($job->title) }}"
               data-location="{{ mb_strtolower($job->location) }}"
               data-badge="{{ $job->badge ?: 'Aktif' }}">
            <div class="hr-job-cover">
              <img
                src="{{ $job->image_url }}"
                alt="{{ $job->title }}"
                loading="lazy"
                referrerpolicy="no-referrer"
                onerror="this.onerror=null;this.src='{{ $job->defaultImageUrl() }}';"
              >
              <span class="status-pill {{ $job->badge === 'Prioritas' ? 'urgent' : 'aktif' }}">{{ $job->badge ?: 'Aktif' }}</span>
            </div>
            <div class="hr-job-body">
              <div>
                <div class="hr-job-top">
                  <span style="font-size: 11px; color: #557082; font-weight: 600; display: inline-flex; align-items: center; gap: 5px;">
                    <i class="fa-solid fa-building" style="color: #0DB8D3;"></i>
                    <span>{{ $job->company }}</span>
                    <x-verified-badge :user="$hrUser" />
                  </span>
                  <span style="font-size: 11px; color: #557082;">ID #{{ $job->id }}</span>
                </div>
                <h3>{{ $job->title }}</h3>
                @if ($job->description)
                  <p class="hr-job-excerpt">{{ \Illuminate\Support\Str::limit($job->description, 95) }}</p>
                @endif
                <div class="hr-job-meta">
                  <span><i class="fa-solid fa-location-dot" style="color: #0DB8D3;"></i> {{ $job->location }}</span>
                  @if ($job->job_type)
                    <span><i class="fa-solid fa-layer-group" style="color: #1B7FDC;"></i> {{ $job->job_type }}</span>
                  @endif
                  <span><i class="fa-solid fa-wallet" style="color: #065B98;"></i> {{ $job->salary }}</span>
                  @if ($job->perk)
                    <span><i class="fa-solid fa-circle-check" style="color: #0DB8D3;"></i> {{ $job->perk }}</span>
                  @endif
                </div>
                @if ($job->apply_url)
                  <a href="{{ $job->apply_url }}" target="_blank" rel="noopener noreferrer" class="hr-job-link">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    <span>Situs Karier Resmi</span>
                  </a>
                @endif
              </div>
              <div class="hr-job-footer">
                <div>
                  <a href="{{ route('hr.pelamar', ['job' => $job->id]) }}" class="applicants-count" style="text-decoration: none;">
                    <i class="fa-solid fa-user-check" style="color: #0DB8D3;"></i> {{ $job->applications_count }} Pelamar
                  </a>
                  @if (! auth()->user()->isMember() && $job->applications_count >= config('membership.hr_max_applicants_per_job'))
                    <div style="font-size: 11px; color: #b91c1c; font-weight: 600; margin-top: 4px;">
                      Kuota penuh ({{ config('membership.hr_max_applicants_per_job') }}/{{ config('membership.hr_max_applicants_per_job') }}) &middot; Disembunyikan dari bursa.
                      <a href="{{ route('member.index') }}" style="color: #065B98; text-decoration: underline;">Upgrade</a>
                    </div>
                  @endif
                </div>
                <div class="card-action-group">
                  @php
                    $rawImageUrl = $job->getRawOriginal('image_url');
                    $externalImageUrl = is_string($rawImageUrl) && str_starts_with($rawImageUrl, 'http') ? $rawImageUrl : '';
                  @endphp
                  <button type="button"
                          class="btn-card-action"
                          onclick="openEditModal(this)"
                          data-action="{{ route('hr.lowongan.update', $job) }}"
                          data-title="{{ $job->title }}"
                          data-location="{{ $job->location }}"
                          data-salary="{{ $job->salary }}"
                          data-badge="{{ $job->badge ?: 'Aktif' }}"
                          data-apply-url="{{ $job->apply_url ?? '' }}"
                          data-image-url="{{ $externalImageUrl }}">Edit</button>
                  <form method="POST" action="{{ route('hr.lowongan.destroy', $job) }}" onsubmit="return confirm('Tutup dan hapus lowongan ini beserta lamaran terkait?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-card-action danger">Tutup Loker</button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        @empty
          <div class="empty-state">
            <i class="fa-solid fa-briefcase" style="font-size: 32px; color: #0DB8D3; margin-bottom: 10px;"></i>
            <h3 style="font-family: 'Lato', sans-serif; color: #193546; margin-bottom: 6px;">Belum ada lowongan aktif</h3>
            <p style="font-size: 13px; margin-bottom: 18px;">Mulai tayangkan lowongan pertama Anda agar dapat ditemukan oleh pencari kerja di RIPKI.</p>
            <a href="{{ route('hr.pasang') }}" class="btn-post-nav" style="text-decoration: none;">
              <i class="fa-solid fa-plus-circle"></i> Pasang Lowongan Pertama
            </a>
          </div>
        @endforelse
        <div class="empty-state" id="filterEmptyState" style="display: none;">
          <i class="fa-solid fa-magnifying-glass" style="font-size: 32px; color: #0DB8D3; margin-bottom: 10px;"></i>
          <h3 style="font-family: 'Lato', sans-serif; color: #193546; margin-bottom: 6px;">Tidak ada lowongan yang sesuai</h3>
          <p style="font-size: 13px;">Ubah kata kunci pencarian atau filter label untuk melihat posisi lainnya.</p>
        </div>
      </div>
    </section>

  </main>

  <div class="modal-overlay" id="verifyCompanyModal" @if ($errors->verification->any()) style="display: flex;" @endif>
    <div class="modal-box" style="max-width: 520px; max-height: calc(100vh - 40px); overflow-y: auto;">
      <button type="button" class="modal-close" onclick="closeVerifyModal()"><i class="fa-solid fa-xmark"></i></button>
      <span style="display: inline-block; padding: 5px 12px; border-radius: 999px; background: #ecfdf5; color: #047857; font-size: 11px; font-weight: 700; margin-bottom: 10px;">
        <i class="fa-solid fa-shield-halved" style="color: #059669;"></i> PENGAJUAN VERIFIKASI HRD
      </span>
      <h3 style="font-family: 'Lato', sans-serif; font-size: 21px; font-weight: 900; color: #193546; margin-bottom: 6px;">Ajukan Verifikasi Perusahaan</h3>
      <p style="font-size: 12.5px; color: #557082; margin-bottom: 16px; line-height: 1.55;">
        Admin RIPKI akan meninjau keaslian perusahaan Anda melalui situs resmi, nomor kantor, atau dokumen legalitas yang Anda lampirkan.
      </p>

      <form method="POST" action="{{ route('hr.verification.submit') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-field">
          <label for="verifyWebsite">Situs Web Resmi Perusahaan *</label>
          <input type="url" id="verifyWebsite" name="company_website" required maxlength="255"
                 value="{{ old('company_website', $hrUser->company_website) }}"
                 placeholder="https://perusahaananda.co.id">
        </div>
        <div class="form-field">
          <label for="verifyPhone">Nomor Telepon Kantor / PIC HRD *</label>
          <input type="tel" id="verifyPhone" name="company_phone" required maxlength="40"
                 value="{{ old('company_phone', $hrUser->company_phone) }}"
                 placeholder="Contoh: (021) 555-1234 atau 0812-XXXX-XXXX">
        </div>
        <div class="form-field">
          <label for="verifyLegal">Nomor NIB / NPWP Perusahaan (opsional)</label>
          <input type="text" id="verifyLegal" name="company_legal_number" maxlength="100"
                 value="{{ old('company_legal_number', $hrUser->company_legal_number) }}"
                 placeholder="Contoh: NIB 1234567890123">
        </div>
        <div class="form-field">
          <label for="verifyDoc">Dokumen Pendukung — NIB / SIUP / Surat Tugas HRD (opsional, PDF/JPG/PNG maks. 5 MB)</label>
          <input type="file" id="verifyDoc" name="company_verification_document" accept=".pdf,image/jpeg,image/png,image/webp">
          @if ($hrUser->company_verification_document_name)
            <div style="font-size: 11.5px; color: #047857; margin-top: 4px;">
              Dokumen terunggah sebelumnya: <strong>{{ $hrUser->company_verification_document_name }}</strong>
            </div>
          @endif
        </div>
        <div class="form-field">
          <label for="verifyNote">Catatan Tambahan untuk Admin (opsional)</label>
          <input type="text" id="verifyNote" name="company_verification_submitted_note" maxlength="500"
                 value="{{ old('company_verification_submitted_note', $hrUser->company_verification_submitted_note) }}"
                 placeholder="Contoh: Email resmi HRD atau akun LinkedIn perusahaan">
        </div>
        <button type="submit" class="btn-post-nav" style="width: 100%; justify-content: center; padding: 13px; font-size: 14px; margin-top: 6px;">
          Kirim Pengajuan Verifikasi &rarr;
        </button>
      </form>
    </div>
  </div>

  <div class="modal-overlay" id="editJobModal">
    <div class="modal-box">
      <button type="button" class="modal-close" onclick="closeEditModal()"><i class="fa-solid fa-xmark"></i></button>
      <span style="display: inline-block; padding: 5px 12px; border-radius: 999px; background: rgba(13, 184, 211, 0.14); color: #065B98; font-size: 11px; font-weight: 700; margin-bottom: 10px;">
        <i class="fa-solid fa-pen-to-square" style="color: #0DB8D3;"></i> PERBARUI DETAIL POSISI
      </span>
      <h3 style="font-family: 'Lato', sans-serif; font-size: 21px; font-weight: 900; color: #193546; margin-bottom: 16px;">Edit Lowongan Pekerjaan</h3>

      <form id="editJobForm" method="POST" action="" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <div class="form-field">
          <label for="editJobTitle">Nama Posisi / Jabatan</label>
          <input type="text" id="editJobTitle" name="title" required>
        </div>
        <div class="form-field">
          <label for="editJobLocation">Lokasi Penempatan</label>
          <input type="text" id="editJobLocation" name="location" required>
        </div>
        <div class="form-field">
          <label for="editJobSalary">Estimasi Rentang Gaji</label>
          <input type="text" id="editJobSalary" name="salary" required>
        </div>
        <div class="form-field">
          <label for="editJobBadge">Label / Jenjang</label>
          <input type="text" id="editJobBadge" name="badge" placeholder="Contoh: Profesional, Fresh Graduate, Prioritas">
        </div>
        <div class="form-field">
          <label for="editJobApplyUrl">Link Situs Karier Resmi (opsional)</label>
          <input type="url" id="editJobApplyUrl" name="apply_url" placeholder="https://karir.perusahaan.co.id/posisi-ini">
        </div>
        <div class="form-field">
          <label for="editJobImage">Ganti Gambar Sampul (opsional, JPG/PNG/WEBP maks. 2 MB)</label>
          <input type="file" id="editJobImage" name="image" accept="image/jpeg,image/png,image/webp">
        </div>
        <div class="form-field">
          <label for="editJobImageUrl">Atau URL Gambar Baru (opsional)</label>
          <input type="url" id="editJobImageUrl" name="image_url" placeholder="https://contoh.com/poster-lowongan.jpg">
        </div>
        <button type="submit" class="btn-post-nav" style="width: 100%; justify-content: center; padding: 13px; font-size: 14px; margin-top: 6px;">
          Simpan Perubahan &rarr;
        </button>
      </form>
    </div>
  </div>

  <script type="module">
    import { animate, inView, hover, stagger } from "https://cdn.jsdelivr.net/npm/motion@11.11.13/+esm";

    gsap.registerPlugin(ScrollTrigger);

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

    gsap.from(".p2-nav-container", { y: -30, opacity: 0, duration: 0.85, ease: "power3.out" });
    gsap.from(".hr-hero .hr-badge, .hr-hero h1, .hr-hero p", {
      y: 26,
      opacity: 0,
      duration: 0.8,
      stagger: 0.12,
      ease: "power3.out"
    });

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

    const cards = document.querySelectorAll(".hr-job-card");
    if (cards.length) {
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
    }
  </script>

  <script>
    const jobCards = Array.from(document.querySelectorAll('.hr-job-card'));
    const filterEmptyState = document.getElementById('filterEmptyState');
    const searchJobInput = document.getElementById('searchJobInput');
    const filterBadge = document.getElementById('filterBadge');

    function filterHrJobs() {
      if (!jobCards.length) return;

      const keyword = searchJobInput.value.toLowerCase().trim();
      const badgeFilter = filterBadge.value;
      let visibleCount = 0;

      jobCards.forEach(card => {
        const matchText = card.dataset.title.includes(keyword) || card.dataset.location.includes(keyword);
        const matchBadge = badgeFilter === 'all' || card.dataset.badge === badgeFilter;
        const visible = matchText && matchBadge;
        card.style.display = visible ? '' : 'none';
        if (visible) visibleCount++;
      });

      if (filterEmptyState) {
        filterEmptyState.style.display = visibleCount === 0 ? '' : 'none';
      }
    }

    window.openEditModal = function(btn) {
      document.getElementById('editJobForm').action = btn.dataset.action;
      document.getElementById('editJobTitle').value = btn.dataset.title || '';
      document.getElementById('editJobLocation').value = btn.dataset.location || '';
      document.getElementById('editJobSalary').value = btn.dataset.salary || '';
      document.getElementById('editJobBadge').value = btn.dataset.badge || '';
      document.getElementById('editJobApplyUrl').value = btn.dataset.applyUrl || '';
      document.getElementById('editJobImageUrl').value = btn.dataset.imageUrl || '';
      document.getElementById('editJobImage').value = '';
      document.getElementById('editJobModal').style.display = 'flex';
    };

    window.closeEditModal = function() {
      document.getElementById('editJobModal').style.display = 'none';
    };

    window.openVerifyModal = function() {
      const modal = document.getElementById('verifyCompanyModal');
      if (modal) modal.style.display = 'flex';
    };

    window.closeVerifyModal = function() {
      const modal = document.getElementById('verifyCompanyModal');
      if (modal) modal.style.display = 'none';
    };

    if (searchJobInput) searchJobInput.addEventListener('input', filterHrJobs);
    if (filterBadge) filterBadge.addEventListener('change', filterHrJobs);
  </script>

  <x-footer />
</body>
</html>
