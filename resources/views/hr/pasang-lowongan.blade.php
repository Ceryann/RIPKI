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
  <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
  <link rel="stylesheet" href="https://unpkg.com/maplibre-gl@4.7.1/dist/maplibre-gl.css">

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
      max-width: 660px;
    }

    .hr-container {
      max-width: 1240px;
      margin: 0 auto;
      padding: 0 24px 90px;
    }

    .post-layout {
      display: grid;
      grid-template-columns: minmax(0, 1.45fr) minmax(0, 1fr);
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

    .form-section-title {
      font-family: 'Lato', sans-serif;
      font-size: 14.5px;
      font-weight: 800;
      color: var(--arctic-slate);
      margin: 6px 0 4px;
    }

    .form-section-hint {
      font-size: 12px;
      color: var(--muted);
      margin-bottom: 14px;
      line-height: 1.55;
    }

    .form-grid-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }

    .form-grid-3 {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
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

    .form-field textarea.short { min-height: 78px; }

    .form-field input:focus,
    .form-field select:focus,
    .form-field textarea:focus {
      border-color: #0DB8D3;
      background: #ffffff;
    }

    .form-field select:disabled {
      background: #eaf4fa;
      color: #8aa0ad;
      cursor: not-allowed;
    }

    .form-field.has-error input,
    .form-field.has-error select,
    .form-field.has-error textarea {
      border-color: #dc2626;
      background: #fff8f8;
    }

    .picker-bar {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
      margin-bottom: 10px;
    }

    .picker-bar .btn-secondary { padding: 9px 16px; font-size: 12.5px; }

    .map-shell {
      position: relative;
      border-radius: 16px;
      overflow: hidden;
      border: 1.5px solid #cfe0ec;
      background: #dff0f7;
    }

    .form-field.has-error .map-shell { border-color: #dc2626; }

    #pickerMap {
      width: 100%;
      height: 360px;
    }

    .map-search-overlay {
      position: absolute;
      top: 12px;
      left: 12px;
      right: 54px;
      max-width: 420px;
      z-index: 12;
    }

    .map-search-box {
      display: flex;
      align-items: center;
      gap: 8px;
      background: #ffffff;
      border-radius: 999px;
      padding: 6px 12px 6px 14px;
      box-shadow: 0 4px 16px rgba(25, 53, 70, 0.18);
      border: 1px solid rgba(25, 53, 70, 0.08);
    }

    .map-search-box i {
      color: var(--arctic-royal);
      font-size: 13px;
      flex-shrink: 0;
    }

    .map-search-box input {
      border: none !important;
      outline: none !important;
      background: transparent !important;
      box-shadow: none !important;
      padding: 4px 2px !important;
      font-size: 13px !important;
      width: 100%;
      color: var(--arctic-slate);
    }

    .map-search-clear {
      border: none;
      background: #ebf3f8;
      color: var(--muted);
      width: 24px;
      height: 24px;
      border-radius: 50%;
      cursor: pointer;
      display: none;
      align-items: center;
      justify-content: center;
      font-size: 11px;
      flex-shrink: 0;
    }

    .map-search-clear.show { display: inline-flex; }

    .map-suggestions {
      margin-top: 6px;
      background: #ffffff;
      border-radius: 14px;
      box-shadow: 0 12px 28px rgba(25, 53, 70, 0.2);
      border: 1px solid #d7e6f0;
      overflow: hidden;
      display: none;
      max-height: 240px;
      overflow-y: auto;
    }

    .map-suggestions.open { display: block; }

    .map-suggestion-item {
      width: 100%;
      border: none;
      background: #ffffff;
      text-align: left;
      padding: 10px 14px;
      display: flex;
      align-items: flex-start;
      gap: 10px;
      cursor: pointer;
      border-bottom: 1px solid #eef5f9;
      font-family: inherit;
    }

    .map-suggestion-item:last-child { border-bottom: none; }
    .map-suggestion-item:hover { background: #f2f9fd; }

    .map-suggestion-item i {
      color: var(--arctic-ocean);
      margin-top: 3px;
      font-size: 13px;
      flex-shrink: 0;
    }

    .map-suggestion-main {
      font-size: 12.5px;
      font-weight: 600;
      color: var(--arctic-slate);
      line-height: 1.35;
    }

    .map-suggestion-sub {
      font-size: 11px;
      color: var(--muted);
      margin-top: 2px;
      line-height: 1.35;
    }

    .map-locate-btn {
      position: absolute;
      right: 12px;
      bottom: 34px;
      z-index: 10;
      width: 38px;
      height: 38px;
      border-radius: 50%;
      border: 1px solid rgba(25, 53, 70, 0.12);
      background: #ffffff;
      color: var(--arctic-royal);
      box-shadow: 0 3px 12px rgba(25, 53, 70, 0.2);
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 15px;
      transition: background 0.15s, color 0.15s;
    }

    .map-locate-btn:hover {
      background: var(--arctic-royal);
      color: #ffffff;
    }

    .map-meta-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      flex-wrap: wrap;
      margin-top: 8px;
    }

    #coordText {
      font-size: 11.5px;
      color: var(--muted);
      font-variant-numeric: tabular-nums;
      background: #eef6fb;
      padding: 4px 10px;
      border-radius: 999px;
      flex-shrink: 0;
    }

    #geoMsg {
      font-size: 12px;
      color: var(--muted);
      min-height: 16px;
      flex: 1;
    }

    .region-auto-note {
      font-size: 11.5px;
      color: var(--muted);
      margin: 4px 0 10px;
    }

    .field-error {
      font-size: 11.5px;
      color: #b91c1c;
      margin-top: 5px;
    }

    .alert-error {
      margin-bottom: 18px;
      padding: 12px 16px;
      border-radius: 12px;
      background: rgba(220, 38, 38, 0.08);
      border: 1px solid rgba(220, 38, 38, 0.3);
      color: #b91c1c;
      font-size: 12.5px;
      font-weight: 500;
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

    .btn-post-nav:disabled {
      opacity: .7;
      cursor: wait;
      transform: none;
    }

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

    .preview-cover {
      width: 100%;
      height: 148px;
      border-radius: 12px;
      overflow: hidden;
      background: #dff0f7;
      margin-bottom: 14px;
      border: 1px solid #d5e6f1;
    }

    .preview-cover img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .preview-link-pill {
      display: none;
      align-items: center;
      gap: 6px;
      margin-top: 12px;
      padding: 7px 12px;
      border-radius: 10px;
      background: #ffffff;
      border: 1px solid #cfe0ec;
      font-size: 11.5px;
      font-weight: 600;
      color: var(--arctic-royal);
      word-break: break-all;
    }

    .preview-link-pill.show { display: inline-flex; }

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

    .preview-address {
      font-size: 12px;
      color: #557082;
      line-height: 1.55;
      overflow-wrap: anywhere;
    }

    .preview-desc {
      font-size: 12px;
      line-height: 1.6;
      color: #557082;
      border-top: 1px solid #dce9f2;
      padding-top: 12px;
      margin-top: 12px;
      overflow-wrap: anywhere;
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
      max-width: 460px;
      width: 100%;
      max-height: calc(100vh - 40px);
      max-height: calc(100dvh - 40px);
      overflow-y: auto;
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
      .hr-hero { padding: 115px 20px 75px; }
      .post-layout { grid-template-columns: minmax(0, 1fr); }
      .preview-sticky { position: static; }
      .form-grid-2 { grid-template-columns: minmax(0, 1fr); }
      .form-grid-3 { grid-template-columns: minmax(0, 1fr); }
    }
  </style>
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

  <x-navbar />

  <section class="hr-hero">
    <div class="hr-hero-inner">
      <div>
        <div class="hr-badge">
          <i class="fa-solid fa-bullhorn"></i> PUBLIKASI REKRUTMEN RESMI
        </div>
        <h1>Pasang Lowongan Baru</h1>
        <p>Lengkapi detail jabatan, rentang kompensasi, dan alamat penempatan. Setelah tayang, lowongan Anda otomatis muncul di peta pulau pada bursa lowongan pencari kerja.</p>
      </div>
    </div>
  </section>

  <main class="hr-container">
    <div class="post-layout">

      <div class="form-card" id="postFormCard">
        <div class="form-card-header">
          <h2>Informasi Detail Lowongan</h2>
          <p>Isi seluruh kolom bertanda * sebelum menayangkan posisi ke bursa kerja.</p>
        </div>

        @if ($jobLimitReached || session('member_limit'))
          <div class="alert-error" role="alert">
            <i class="fa-solid fa-crown"></i>
            {{ session('member_limit') ?? 'Batas maksimal '.$maxFreeJobs.' lowongan aktif untuk akun HR non-member sudah tercapai. Upgrade ke Member HR (Rp '.number_format($hrMemberPrice, 0, ',', '.').') untuk pasang lowongan tanpa batas.' }}
            <a href="{{ route('member.index') }}">Upgrade Member HR</a>.
          </div>
        @elseif (! $isMember)
          <div style="margin-bottom: 18px; padding: 12px 16px; border-radius: 12px; background: #eef6fb; border: 1px solid #cfe0ec; color: #193546; font-size: 13px; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
            <span>
              <i class="fa-solid fa-circle-info" style="color: #065B98;"></i>
              Kuota HR gratis: <strong>{{ $activeJobCount }}/{{ $maxFreeJobs }} lowongan aktif</strong> &middot; maks. <strong>{{ $maxApplicantsPerJob }} pelamar</strong> per lowongan.
            </span>
            <a href="{{ route('member.index') }}" style="color: #065B98; font-weight: 700; text-decoration: underline;">Upgrade Member HR (Rp {{ number_format($hrMemberPrice, 0, ',', '.') }})</a>
          </div>
        @endif

        @if ($report['blocked'])
          <div class="alert-error" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            Anda belum bisa memasang lowongan baru: {{ $report['overdue'] }} lamaran belum dibuka lebih dari {{ config('hiring.unopened_days') }} hari.
            <a href="{{ route('hr.pelamar') }}">Buka daftar pelamar</a>.
          </div>
        @endif

        @if ($errors->any())
          <div class="alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            Lowongan belum tersimpan. Periksa {{ $errors->count() }} isian yang ditandai merah di bawah.
          </div>
        @endif

        <form id="fullPostJobForm" method="POST" action="{{ route('hr.pasang.store') }}" enctype="multipart/form-data" novalidate>
          @csrf

          <div class="form-field @error('title') has-error @enderror">
            <label for="jobTitleInput">Nama Posisi / Jabatan *</label>
            <input type="text" id="jobTitleInput" name="title" value="{{ old('title') }}" maxlength="255" placeholder="Contoh: Senior Backend Laravel Developer">
            @error('title') <div class="field-error">{{ $message }}</div> @enderror
          </div>

          <div class="form-grid-2">
            <div class="form-field @error('job_type') has-error @enderror">
              <label for="jobTypeInput">Tipe Pekerjaan *</label>
              <select id="jobTypeInput" name="job_type">
                @foreach ($jobTypes as $type)
                  <option value="{{ $type }}" @selected(old('job_type', 'Full-Time') === $type)>{{ $type }}</option>
                @endforeach
              </select>
              @error('job_type') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-field @error('work_mode') has-error @enderror">
              <label for="workModeInput">Sistem Kerja *</label>
              <select id="workModeInput" name="work_mode">
                @foreach ($workModes as $mode)
                  <option value="{{ $mode }}" @selected(old('work_mode', 'Onsite') === $mode)>{{ $mode }}</option>
                @endforeach
              </select>
              @error('work_mode') <div class="field-error">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="form-grid-2">
            <div class="form-field @error('career_level') has-error @enderror">
              <label for="careerLevelInput">Jenjang Karier *</label>
              <select id="careerLevelInput" name="career_level">
                @foreach ($careerLevels as $value => $label)
                  <option value="{{ $value }}" @selected(old('career_level', 'profesional') === $value)>{{ $label }}</option>
                @endforeach
              </select>
              @error('career_level') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-field @error('industry') has-error @enderror">
              <label for="industryInput">Kategori Industri *</label>
              <select id="industryInput" name="industry">
                @foreach ($industries as $value => $label)
                  <option value="{{ $value }}" @selected(old('industry', 'tech') === $value)>{{ $label }}</option>
                @endforeach
              </select>
              @error('industry') <div class="field-error">{{ $message }}</div> @enderror
            </div>
          </div>

          <h3 class="form-section-title">Lokasi penempatan</h3>
          <p class="form-section-hint">Cari nama gedung, jalan, atau kota langsung di peta — atau klik dan geser pin seperti di Google Maps. Wilayah &amp; alamat akan terisi otomatis.</p>

          <div class="form-field @if ($errors->has('latitude') || $errors->has('longitude')) has-error @endif">
            <label for="mapSearchInput">Pilih Lokasi di Peta *</label>
            <div class="map-shell">
              <div class="map-search-overlay">
                <div class="map-search-box">
                  <i class="fa-solid fa-magnifying-glass"></i>
                  <input type="text" id="mapSearchInput" autocomplete="off" placeholder="Cari tempat, nama jalan, gedung, atau kota...">
                  <button type="button" class="map-search-clear" id="mapSearchClear" aria-label="Hapus pencarian"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <div class="map-suggestions" id="mapSuggestions" role="listbox"></div>
              </div>
              <div id="pickerMap"></div>
              <button type="button" class="map-locate-btn" id="myLocationBtn" title="Gunakan lokasi saya saat ini" aria-label="Gunakan lokasi saya saat ini">
                <i class="fa-solid fa-location-crosshairs"></i>
              </button>
            </div>
            <div class="map-meta-row">
              <div id="geoMsg">Ketik nama tempat di kolom pencarian peta, klik peta, atau geser pin ke lokasi kantor.</div>
              <span id="coordText">Belum ada titik</span>
            </div>
            <input type="hidden" name="latitude" id="latInput" value="{{ old('latitude') }}">
            <input type="hidden" name="longitude" id="lngInput" value="{{ old('longitude') }}">
            @error('latitude') <div class="field-error">{{ $message }}</div> @enderror
            @error('longitude') <div class="field-error">{{ $message }}</div> @enderror
          </div>

          <div class="form-field @error('address') has-error @enderror">
            <label for="addressInput">Alamat Lengkap Kantor / Penempatan *</label>
            <textarea id="addressInput" name="address" class="short" maxlength="255" placeholder="Terisi otomatis dari peta — Anda bisa melengkapi nama gedung, lantai, atau patokan.">{{ old('address') }}</textarea>
            @error('address') <div class="field-error">{{ $message }}</div> @enderror
          </div>

          <p class="region-auto-note"><i class="fa-solid fa-wand-magic-sparkles" style="color: var(--arctic-cyan);"></i> Wilayah di bawah otomatis mengikuti pin peta (tetap bisa disesuaikan secara manual):</p>
          <div class="form-grid-3">
            <div class="form-field @error('island') has-error @enderror">
              <label for="islandInput">Pulau *</label>
              <select id="islandInput" name="island">
                <option value="">Otomatis dari peta</option>
                @foreach ($regions as $key => $island)
                  <option value="{{ $key }}" @selected(old('island') === $key)>{{ $island['label'] }}</option>
                @endforeach
              </select>
              @error('island') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-field @error('province') has-error @enderror">
              <label for="provinceInput">Provinsi *</label>
              <select id="provinceInput" name="province" disabled>
                <option value="">Otomatis dari peta</option>
              </select>
              @error('province') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-field @error('city') has-error @enderror">
              <label for="cityInput">Kota *</label>
              <select id="cityInput" name="city" disabled>
                <option value="">Otomatis dari peta</option>
              </select>
              @error('city') <div class="field-error">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="form-grid-2">
            <div class="form-field @error('salary') has-error @enderror">
              <label for="jobSalaryInput">Estimasi Rentang Gaji *</label>
              <input type="text" id="jobSalaryInput" name="salary" value="{{ old('salary') }}" maxlength="255" placeholder="Contoh: Rp 10.000.000 - 15.000.000">
              @error('salary') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-field @error('perk') has-error @enderror">
              <label for="jobPerkInput">Keunggulan Singkat (opsional)</label>
              <input type="text" id="jobPerkInput" name="perk" value="{{ old('perk') }}" maxlength="255" placeholder="Contoh: Asuransi kesehatan keluarga">
              @error('perk') <div class="field-error">{{ $message }}</div> @enderror
            </div>
          </div>

          <h3 class="form-section-title">Gambar &amp; tautan lowongan</h3>
          <p class="form-section-hint">Opsional. Gambar tampil di kartu Bursa Lowongan (bila kosong memakai ilustrasi bidang otomatis), dan tautan tampil sebagai tombol <strong>Buka Situs Karier Resmi</strong> di halaman detail lowongan.</p>

          <div class="form-grid-2">
            <div class="form-field @error('image') has-error @enderror">
              <label for="jobImageInput">Unggah Gambar Sampul <small style="font-weight:400; color:var(--muted);">(JPG/PNG/WEBP, maks. 2 MB)</small></label>
              <input type="file" id="jobImageInput" name="image" accept="image/jpeg,image/png,image/webp">
              @error('image') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-field @error('image_url') has-error @enderror">
              <label for="jobImageUrlInput">Atau URL Gambar <small style="font-weight:400; color:var(--muted);">(opsional)</small></label>
              <input type="url" id="jobImageUrlInput" name="image_url" value="{{ old('image_url') }}" maxlength="500" placeholder="https://contoh.com/poster-lowongan.jpg">
              @error('image_url') <div class="field-error">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="form-field @error('apply_url') has-error @enderror">
            <label for="applyUrlInput">Link Situs Karier / Pendaftaran Resmi <small style="font-weight:400; color:var(--muted);">(opsional)</small></label>
            <input type="url" id="applyUrlInput" name="apply_url" value="{{ old('apply_url') }}" maxlength="500" placeholder="https://karir.perusahaan.co.id/lowongan/posisi-ini">
            @error('apply_url') <div class="field-error">{{ $message }}</div> @enderror
          </div>

          <div class="form-field @error('description') has-error @enderror">
            <label for="jobDescInput">Deskripsi Pekerjaan & Tanggung Jawab *</label>
            <textarea id="jobDescInput" name="description" maxlength="5000" placeholder="Jelaskan peran utama, lingkup proyek, dan kolaborasi tim pada posisi ini...">{{ old('description') }}</textarea>
            @error('description') <div class="field-error">{{ $message }}</div> @enderror
          </div>

          <div class="form-field @error('requirements') has-error @enderror">
            <label for="jobReqInput">Kualifikasi & Keahlian yang Dibutuhkan</label>
            <textarea id="jobReqInput" name="requirements" maxlength="3000" placeholder="Contoh: Minimal S1 Teknik Informatika, menguasai PHP/Laravel, PostgreSQL, serta terbiasa menggunakan Git.">{{ old('requirements') }}</textarea>
            @error('requirements') <div class="field-error">{{ $message }}</div> @enderror
          </div>

          <div class="form-actions">
            <a href="{{ route('hr.dashboard') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-post-nav" id="submitPostBtn">
              <i class="fa-solid fa-paper-plane"></i> Tayangkan Lowongan Sekarang
            </button>
          </div>
        </form>
      </div>

      <div class="preview-sticky">
        <div class="preview-wrapper">
          <div class="preview-label">
            <i class="fa-solid fa-eye"></i> PRATINJAU LANGSUNG KARTU LOKER
          </div>

          <div class="preview-job-card">
            <div class="preview-cover">
              <img id="prevImg" src="{{ old('image_url') ?: asset('assets/job-defaults/default.svg') }}" alt="Pratinjau gambar lowongan">
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center;">
              <span class="status-pill aktif" id="prevBadge">Onsite</span>
              <span style="font-size: 11px; color: #557082;">Baru saja</span>
            </div>

            <h3 id="prevTitle">Nama Posisi / Jabatan</h3>
            <div class="preview-company" id="prevCompany">Perusahaan Mitra RIPKI</div>

            <div class="hr-job-meta">
              <span><i class="fa-solid fa-location-dot" style="color: #0DB8D3;"></i> <span id="prevLocation">Kota, Provinsi</span></span>
              <span><i class="fa-solid fa-layer-group" style="color: #1B7FDC;"></i> <span id="prevCategory">Full-Time</span></span>
              <span><i class="fa-solid fa-wallet" style="color: #065B98;"></i> <span id="prevSalary">Estimasi Gaji</span></span>
            </div>

            <div class="preview-address" id="prevAddress">Alamat lengkap akan tampil di sini.</div>

            <div class="preview-desc" id="prevDesc">
              Ringkasan deskripsi pekerjaan akan muncul di sini sesuai dengan rincian yang Anda ketik pada formulir.
            </div>

            <div class="preview-link-pill" id="prevApplyUrl">
              <i class="fa-solid fa-arrow-up-right-from-square"></i>
              <span id="prevApplyUrlText"></span>
            </div>
          </div>
        </div>

        <div class="tips-box">
          <h4><i class="fa-solid fa-lightbulb" style="color: #0DB8D3;"></i> Tips Menarik Pelamar Terbaik</h4>
          <ul>
            <li><i class="fa-solid fa-check" style="color: #0DB8D3; margin-top: 3px;"></i> <span>Gunakan judul posisi yang spesifik dan standar industri agar mudah ditemukan pencari kerja.</span></li>
            <li><i class="fa-solid fa-check" style="color: #0DB8D3; margin-top: 3px;"></i> <span>Cantumkan rentang gaji yang transparan untuk meningkatkan rasio pelamar relevan hingga 2x lipat.</span></li>
            <li><i class="fa-solid fa-check" style="color: #0DB8D3; margin-top: 3px;"></i> <span>Tulis alamat selengkap mungkin. Pencari kerja menemukan lowongan Anda lewat peta berdasarkan kota penempatan.</span></li>
          </ul>
        </div>
      </div>

    </div>
  </main>

  @if (session('post_success'))
    <div class="modal-overlay" id="successPublishModal" style="display: flex;">
      <div class="modal-box">
        <div class="success-icon-circle">
          <i class="fa-solid fa-check"></i>
        </div>
        <h3 style="font-family: 'Lato', sans-serif; font-size: 22px; font-weight: 900; color: #193546;">Lowongan Berhasil Ditayangkan!</h3>
        <p style="font-size: 13px; color: #557082; margin-top: 8px; line-height: 1.6;">
          Posisi <strong style="color: #065B98;">{{ session('post_success')['title'] }}</strong> sudah tersimpan dan kini tampil di peta pulau bursa lowongan, pada kota <strong style="color: #065B98;">{{ session('post_success')['place'] }}</strong>.
        </p>
        <div class="modal-btn-group">
          <a href="{{ route('hr.dashboard') }}" class="btn-post-nav" style="justify-content: center;">
            <i class="fa-solid fa-gauge-high"></i> Kembali ke Dashboard HR
          </a>
          <button type="button" class="btn-secondary" onclick="closeSuccessModal()">
            Pasang Lowongan Lainnya
          </button>
        </div>
      </div>
    </div>
  @endif

  <script type="module">
    gsap.registerPlugin(ScrollTrigger);

    const lenis = new Lenis({ duration: 1.15, smoothWheel: true });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => { lenis.raf(time * 1000); });
    gsap.ticker.lagSmoothing(0);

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

  <script src="https://unpkg.com/maplibre-gl@4.7.1/dist/maplibre-gl.js"></script>
  <script>
    // Data wilayah dari config/regions.php: pulau > provinsi > kota > [lat, lng]
    const REGIONS = @js($regions);
    const OLD = @js(['island' => old('island'), 'province' => old('province'), 'city' => old('city'), 'latitude' => old('latitude'), 'longitude' => old('longitude')]);
    const COMPANY_NAME = @js(auth()->user()->name ?: 'Perusahaan Mitra');

    const $ = (id) => document.getElementById(id);
    const titleInput = $('jobTitleInput');
    const typeInput = $('jobTypeInput');
    const modeInput = $('workModeInput');
    const islandInput = $('islandInput');
    const provinceInput = $('provinceInput');
    const cityInput = $('cityInput');
    const addressInput = $('addressInput');
    const salaryInput = $('jobSalaryInput');
    const descInput = $('jobDescInput');
    const imageFileInput = $('jobImageInput');
    const imageUrlInput = $('jobImageUrlInput');
    const applyUrlInput = $('applyUrlInput');
    const prevImg = $('prevImg');
    const DEFAULT_JOB_IMG = @js(asset('assets/job-defaults/default.svg'));
    let activeObjectUrl = null;

    if (prevImg) {
      prevImg.addEventListener('error', () => {
        if (prevImg.src !== DEFAULT_JOB_IMG) prevImg.src = DEFAULT_JOB_IMG;
      });
    }

    function syncPreviewMedia() {
      if (prevImg) {
        if (imageFileInput && imageFileInput.files && imageFileInput.files[0]) {
          if (activeObjectUrl) URL.revokeObjectURL(activeObjectUrl);
          activeObjectUrl = URL.createObjectURL(imageFileInput.files[0]);
          prevImg.src = activeObjectUrl;
        } else {
          const url = imageUrlInput ? imageUrlInput.value.trim() : '';
          prevImg.src = /^https?:\/\//i.test(url) ? url : DEFAULT_JOB_IMG;
        }
      }

      const applyUrl = applyUrlInput ? applyUrlInput.value.trim() : '';
      const pill = $('prevApplyUrl');
      const pillText = $('prevApplyUrlText');
      if (pill && pillText) {
        if (applyUrl) {
          pillText.textContent = applyUrl;
          pill.classList.add('show');
        } else {
          pill.classList.remove('show');
        }
      }
    }

    if (imageFileInput) imageFileInput.addEventListener('change', syncPreviewMedia);
    if (imageUrlInput) imageUrlInput.addEventListener('input', syncPreviewMedia);
    if (applyUrlInput) applyUrlInput.addEventListener('input', syncPreviewMedia);

    $('prevCompany').textContent = COMPANY_NAME;

    function fillSelect(select, placeholder, values, selected) {
      select.textContent = '';
      const first = document.createElement('option');
      first.value = '';
      first.textContent = placeholder;
      select.appendChild(first);

      values.forEach((value) => {
        const opt = document.createElement('option');
        opt.value = value;
        opt.textContent = value;
        if (value === selected) opt.selected = true;
        select.appendChild(opt);
      });

      select.disabled = values.length === 0;
    }

    function syncProvinces(selectedProvince) {
      const island = REGIONS[islandInput.value];
      if (!island) {
        fillSelect(provinceInput, 'Pilih pulau dulu', [], null);
        syncCities(null);
        return;
      }
      fillSelect(provinceInput, 'Pilih provinsi', Object.keys(island.provinces), selectedProvince);
      syncCities(null);
    }

    function syncCities(selectedCity) {
      const island = REGIONS[islandInput.value];
      const cities = island && island.provinces[provinceInput.value];
      if (!cities) {
        fillSelect(cityInput, 'Pilih provinsi dulu', [], null);
        return;
      }
      fillSelect(cityInput, 'Pilih kota', Object.keys(cities), selectedCity);
    }

    function updateLivePreview() {
      const mode = modeInput.value;
      const place = [cityInput.value, provinceInput.value].filter(Boolean).join(', ');

      $('prevTitle').textContent = titleInput.value.trim() || 'Nama Posisi / Jabatan';
      $('prevCategory').textContent = typeInput.value + (mode !== 'Onsite' ? ' · ' + mode : '');
      $('prevLocation').textContent = place || 'Kota, Provinsi';
      $('prevSalary').textContent = salaryInput.value.trim() || 'Estimasi Gaji';
      $('prevAddress').textContent = addressInput.value.trim() || 'Alamat lengkap akan tampil di sini.';
      $('prevDesc').textContent = descInput.value.trim() || 'Ringkasan deskripsi pekerjaan akan muncul di sini sesuai dengan rincian yang Anda ketik pada formulir.';

      const prevBadge = $('prevBadge');
      prevBadge.textContent = mode;
      prevBadge.className = 'status-pill ' + (mode === 'Remote' ? 'urgent' : 'aktif');
    }

    // Daftar datar semua kota dari config/regions.php untuk pencocokan cepat & deteksi wilayah terdekat
    const ALL_CITIES = [];
    Object.entries(REGIONS).forEach(([islandKey, islandObj]) => {
      Object.entries(islandObj.provinces || {}).forEach(([provinceName, citiesObj]) => {
        Object.entries(citiesObj || {}).forEach(([cityName, coords]) => {
          ALL_CITIES.push({
            island: islandKey,
            islandLabel: islandObj.label,
            province: provinceName,
            city: cityName,
            lat: coords[0],
            lng: coords[1],
          });
        });
      });
    });

    function haversineKm(lat1, lng1, lat2, lng2) {
      const toRad = (deg) => (deg * Math.PI) / 180;
      const dLat = toRad(lat2 - lat1);
      const dLng = toRad(lng2 - lng1);
      const a = Math.sin(dLat / 2) ** 2 + Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLng / 2) ** 2;
      return 6371 * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    }

    function findNearestRegion(lat, lng) {
      let best = null;
      let bestDist = Infinity;
      for (const item of ALL_CITIES) {
        const d = haversineKm(lat, lng, item.lat, item.lng);
        if (d < bestDist) {
          bestDist = d;
          best = item;
        }
      }
      return best ? { ...best, distanceKm: bestDist } : null;
    }

    function applyRegionSelection(islandKey, provinceName, cityName) {
      islandInput.value = islandKey;
      syncProvinces(provinceName);
      syncCities(cityName);
      updateLivePreview();
    syncPreviewMedia();
    }

    function clearPin() {
      latInput.value = '';
      lngInput.value = '';
      $('coordText').textContent = 'Belum ada titik';
      if (pickerMarker) {
        pickerMarker.remove();
        pickerMarker = null;
      }
    }

    islandInput.addEventListener('change', () => {
      syncProvinces(null);
      clearPin();
      setGeoMsg('Pilih kota atau langsung klik / cari lokasi di peta.');
      updateLivePreview();
    syncPreviewMedia();
    });

    provinceInput.addEventListener('change', () => {
      syncCities(null);
      clearPin();
      setGeoMsg('Pilih kota atau langsung klik / cari lokasi di peta.');
      updateLivePreview();
    syncPreviewMedia();
    });

    cityInput.addEventListener('change', () => {
      updateLivePreview();
    syncPreviewMedia();
      const cities = REGIONS[islandInput.value] && REGIONS[islandInput.value].provinces[provinceInput.value];
      const c = cities && cities[cityInput.value];
      if (c && pickerMap) {
        setPin(c[0], c[1], false);
        pickerMap.flyTo({ center: [c[1], c[0]], zoom: 13, duration: 850 });
        setGeoMsg('Pin diarahkan ke pusat ' + cityInput.value + '. Klik atau geser pin ke titik kantor yang tepat.');
      }
    });

    [titleInput, typeInput, modeInput, addressInput, salaryInput, descInput].forEach((el) => {
      el.addEventListener('input', updateLivePreview);
      el.addEventListener('change', updateLivePreview);
    });


    // ---- Pemilih titik lokasi bergaya Google Maps (MapLibre + OpenFreeMap + Nominatim) ----
    const latInput = $('latInput');
    const lngInput = $('lngInput');
    const mapSearchInput = $('mapSearchInput');
    const mapSearchClear = $('mapSearchClear');
    const mapSuggestions = $('mapSuggestions');
    const myLocationBtn = $('myLocationBtn');
    let pickerMap = null;
    let pickerMarker = null;
    let reverseAbort = null;
    let searchAbort = null;
    let searchTimer = null;

    function setGeoMsg(text) { $('geoMsg').textContent = text; }

    function setPin(lat, lng, fly, zoomTarget) {
      latInput.value = lat.toFixed(7);
      lngInput.value = lng.toFixed(7);
      $('coordText').textContent = lat.toFixed(5) + ', ' + lng.toFixed(5);

      if (!pickerMarker) {
        pickerMarker = new maplibregl.Marker({ draggable: true, color: '#065B98' }).setLngLat([lng, lat]).addTo(pickerMap);
        pickerMarker.on('dragend', () => {
          const p = pickerMarker.getLngLat();
          pickPointFromMap(p.lat, p.lng, false);
        });
      } else {
        pickerMarker.setLngLat([lng, lat]);
      }

      if (fly && pickerMap) {
        pickerMap.flyTo({ center: [lng, lat], zoom: zoomTarget || Math.max(pickerMap.getZoom(), 16), duration: 850 });
      }
    }

    async function reverseGeocode(lat, lng, nearest) {
      if (reverseAbort) reverseAbort.abort();
      reverseAbort = new AbortController();
      setGeoMsg('Mengambil alamat dari titik peta...');

      try {
        const res = await fetch(
          'https://nominatim.openstreetmap.org/reverse?format=jsonv2&zoom=18&addressdetails=1&accept-language=id&lat=' +
            encodeURIComponent(lat) + '&lon=' + encodeURIComponent(lng),
          { headers: { 'Accept': 'application/json' }, signal: reverseAbort.signal }
        );
        const data = await res.json();
        if (data && data.display_name) {
          const cleanAddr = data.display_name.replace(/,\s*Indonesia$/i, '').trim().slice(0, 255);
          if (cleanAddr) {
            addressInput.value = cleanAddr;
            updateLivePreview();
    syncPreviewMedia();
          }
          setGeoMsg('Lokasi dipilih di ' + (nearest ? nearest.city + ', ' + nearest.province : 'peta') + '. Anda bisa melengkapi nama gedung/lantai pada alamat.');
          return;
        }
      } catch (err) {
        if (err && err.name === 'AbortError') return;
      }

      setGeoMsg('Titik dipilih di ' + (nearest ? nearest.city + ', ' + nearest.province : 'peta') + '. Lengkapi alamat kantor pada kolom di bawah.');
    }

    function pickPointFromMap(lat, lng, fly, zoomTarget, presetAddress) {
      setPin(lat, lng, fly, zoomTarget);
      const nearest = findNearestRegion(lat, lng);
      if (nearest) {
        applyRegionSelection(nearest.island, nearest.province, nearest.city);
      }

      if (presetAddress) {
        addressInput.value = presetAddress.slice(0, 255);
        updateLivePreview();
    syncPreviewMedia();
        setGeoMsg('Lokasi dipilih di ' + (nearest ? nearest.city + ', ' + nearest.province : 'peta') + '. Geser pin bila perlu menyesuaikan titik tepat.');
      } else {
        reverseGeocode(lat, lng, nearest);
      }
    }

    function closeSuggestions() {
      mapSuggestions.classList.remove('open');
      mapSuggestions.textContent = '';
    }

    function renderSuggestions(items) {
      mapSuggestions.textContent = '';
      if (!items.length) {
        closeSuggestions();
        return;
      }

      items.forEach((item) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'map-suggestion-item';

        const icon = document.createElement('i');
        icon.className = item.isCity ? 'fa-solid fa-city' : 'fa-solid fa-location-dot';
        btn.appendChild(icon);

        const wrap = document.createElement('div');
        const main = document.createElement('div');
        main.className = 'map-suggestion-main';
        main.textContent = item.title;
        wrap.appendChild(main);

        if (item.subtitle) {
          const sub = document.createElement('div');
          sub.className = 'map-suggestion-sub';
          sub.textContent = item.subtitle;
          wrap.appendChild(sub);
        }

        btn.appendChild(wrap);
        btn.addEventListener('click', () => {
          mapSearchInput.value = item.title;
          mapSearchClear.classList.add('show');
          closeSuggestions();
          pickPointFromMap(item.lat, item.lng, true, item.isCity ? 13 : 16.5, item.address || null);
        });
        mapSuggestions.appendChild(btn);
      });

      mapSuggestions.classList.add('open');
    }

    async function runMapSearch(query, autoPickFirst) {
      const q = query.trim();
      if (q.length < 2) {
        closeSuggestions();
        return;
      }

      const lower = q.toLowerCase();
      const localMatches = ALL_CITIES
        .filter((c) => c.city.toLowerCase().includes(lower) || c.province.toLowerCase().includes(lower))
        .slice(0, 3)
        .map((c) => ({
          title: c.city,
          subtitle: c.province + ' · ' + c.islandLabel,
          lat: c.lat,
          lng: c.lng,
          isCity: true,
          address: null,
        }));

      if (localMatches.length && !autoPickFirst) {
        renderSuggestions(localMatches);
      }

      if (searchAbort) searchAbort.abort();
      searchAbort = new AbortController();

      try {
        const res = await fetch(
          'https://nominatim.openstreetmap.org/search?format=jsonv2&limit=5&countrycodes=id&addressdetails=1&accept-language=id&q=' +
            encodeURIComponent(q),
          { headers: { 'Accept': 'application/json' }, signal: searchAbort.signal }
        );
        const found = await res.json();
        const remoteMatches = (Array.isArray(found) ? found : []).map((f) => {
          const clean = String(f.display_name || '').replace(/,\s*Indonesia$/i, '').trim();
          const parts = clean.split(',').map((s) => s.trim()).filter(Boolean);
          return {
            title: parts[0] || clean,
            subtitle: parts.slice(1, 4).join(', '),
            lat: parseFloat(f.lat),
            lng: parseFloat(f.lon),
            isCity: false,
            address: clean,
          };
        });

        const combined = [...remoteMatches, ...localMatches].slice(0, 6);
        if (autoPickFirst && combined.length) {
          const top = combined[0];
          mapSearchInput.value = top.title;
          closeSuggestions();
          pickPointFromMap(top.lat, top.lng, true, top.isCity ? 13 : 16.5, top.address || null);
          return;
        }

        if (!combined.length && autoPickFirst) {
          setGeoMsg('Tempat tidak ditemukan. Coba nama jalan atau kota yang lebih umum, lalu geser pin di peta.');
        }

        renderSuggestions(combined);
      } catch (err) {
        if (err && err.name === 'AbortError') return;
        if (autoPickFirst && localMatches.length) {
          const top = localMatches[0];
          closeSuggestions();
          pickPointFromMap(top.lat, top.lng, true, 13, null);
        }
      }
    }

    mapSearchInput.addEventListener('input', () => {
      const val = mapSearchInput.value;
      mapSearchClear.classList.toggle('show', val.length > 0);
      clearTimeout(searchTimer);
      if (val.trim().length < 2) {
        closeSuggestions();
        return;
      }
      searchTimer = setTimeout(() => runMapSearch(val, false), 320);
    });

    mapSearchInput.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') {
        e.preventDefault();
        clearTimeout(searchTimer);
        runMapSearch(mapSearchInput.value, true);
      } else if (e.key === 'Escape') {
        closeSuggestions();
      }
    });

    mapSearchClear.addEventListener('click', () => {
      mapSearchInput.value = '';
      mapSearchClear.classList.remove('show');
      closeSuggestions();
      mapSearchInput.focus();
    });

    document.addEventListener('click', (e) => {
      if (!e.target.closest('.map-search-overlay')) closeSuggestions();
    });

    myLocationBtn.addEventListener('click', () => {
      if (!navigator.geolocation) {
        setGeoMsg('Browser tidak mendukung deteksi lokasi otomatis. Cari atau klik langsung di peta.');
        return;
      }
      setGeoMsg('Mendeteksi lokasi Anda saat ini...');
      navigator.geolocation.getCurrentPosition(
        (pos) => {
          pickPointFromMap(pos.coords.latitude, pos.coords.longitude, true, 16.5, null);
        },
        () => {
          setGeoMsg('Izin lokasi ditolak atau tidak tersedia. Cari tempat atau klik langsung di peta.');
        },
        { enableHighAccuracy: true, timeout: 10000 }
      );
    });

    function initPicker() {
      try {
        pickerMap = new maplibregl.Map({
          container: 'pickerMap',
          style: 'https://tiles.openfreemap.org/styles/liberty',
          center: [118, -2.5],
          zoom: 4.2,
          attributionControl: { compact: true }
        });
      } catch (err) {
        setGeoMsg('Peta tidak dapat dimuat di perangkat ini. Muat ulang halaman atau coba browser lain.');
        return;
      }

      pickerMap.addControl(new maplibregl.NavigationControl({ showCompass: false }), 'top-right');
      pickerMap.on('click', (e) => pickPointFromMap(e.lngLat.lat, e.lngLat.lng, false));

      pickerMap.on('load', () => {
        // Pulihkan titik setelah validasi server gagal
        if (OLD.latitude && OLD.longitude) {
          setPin(parseFloat(OLD.latitude), parseFloat(OLD.longitude), false);
          pickerMap.jumpTo({ center: [parseFloat(OLD.longitude), parseFloat(OLD.latitude)], zoom: 15 });
        }
      });
    }

    initPicker();

    // Pulihkan pilihan wilayah setelah validasi server gagal
    if (OLD.island && REGIONS[OLD.island]) {
      syncProvinces(OLD.province);
      if (OLD.province) syncCities(OLD.city);
    }
    updateLivePreview();
    syncPreviewMedia();

    // Cegah kirim ganda saat tombol ditekan berulang
    $('fullPostJobForm').addEventListener('submit', () => {
      const btn = $('submitPostBtn');
      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menayangkan...';
    });

    window.closeSuccessModal = function () {
      const modal = $('successPublishModal');
      if (modal) modal.style.display = 'none';
    };
  </script>

  <x-footer />
</body>
</html>
