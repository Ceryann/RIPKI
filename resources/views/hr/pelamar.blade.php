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
      max-width: 540px;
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
      .hr-hero { padding: 115px 20px 75px; }
      .filter-panel { grid-template-columns: 1fr; }
      .cv-info-grid { grid-template-columns: 1fr; }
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
          <i class="fa-solid fa-users"></i> DATABASE & SELEKSI KANDIDAT
        </div>
        <h1>Total Pelamar Masuk</h1>
        <p>Buka CV pelamar, lalu perbarui tahap seleksinya. Pelamar bisa melihat apakah CV-nya sudah dibuka.</p>
      </div>
    </div>
  </section>

  <main class="hr-container">

    <form class="filter-panel" method="GET" action="{{ route('hr.pelamar') }}">
      <div class="search-input-wrap">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" name="q" value="{{ $q }}" class="filter-input" placeholder="Cari nama atau email, lalu tekan Enter" aria-label="Cari pelamar">
      </div>

      <select name="job" class="filter-select" aria-label="Posisi" onchange="this.form.submit()">
        <option value="">Semua Posisi Dilamar</option>
        @foreach ($jobs as $job)
          <option value="{{ $job->id }}" @selected($jobId === $job->id)>{{ $job->title }}</option>
        @endforeach
      </select>

      <select name="stage" class="filter-select" aria-label="Tahap seleksi" onchange="this.form.submit()">
        <option value="">Semua Tahap Seleksi</option>
        @foreach (\App\Models\Application::STATUSES as $value => $label)
          <option value="{{ $value }}" @selected($stage === $value)>{{ $label }}</option>
        @endforeach
      </select>
    </form>

    <section class="section-block">
      <div class="block-header">
        <div>
          <span style="font-size: 11px; font-weight: 700; color: #0DB8D3; text-transform: uppercase; letter-spacing: .08em;">DIREKTORI TALENTA</span>
          <h2>Daftar Kandidat Pelamar</h2>
        </div>
        <div class="summary-chips">
          @if ($report['rated'])
            <span class="summary-chip">Rapor Anda: membuka <strong>{{ $report['open_rate'] }}%</strong> lamaran</span>
          @endif
          <span class="summary-chip">Terbengkalai: <strong>{{ $report['overdue'] }}</strong></span>
        </div>
      </div>

      @if (session('status'))
        <p role="status" style="color: #0e724d; font-weight: 600; margin-bottom: 12px;">{{ session('status') }}</p>
      @endif
      @if ($errors->any())
        <p role="alert" style="color: #b91c1c; font-weight: 600; margin-bottom: 12px;">{{ $errors->first() }}</p>
      @endif
      @if ($report['blocked'])
        <p role="alert" style="color: #b91c1c; margin-bottom: 12px;">Anda tidak bisa memasang lowongan baru sampai lamaran terbengkalai kurang dari {{ config('hiring.block_posting_overdue') }}. Buka CV yang ditandai merah.</p>
      @endif
      @foreach ($jobs as $job)
        @if ($job->open_reports_count >= config('hiring.report_hide_threshold'))
          <p role="alert" style="color: #b91c1c; margin-bottom: 12px;">Lowongan "{{ $job->title }}" disembunyikan sementara karena dilaporkan dan sedang ditinjau.</p>
        @endif
      @endforeach

      <div class="table-card" id="applicantsTableCard">
        <table>
          <thead>
            <tr>
              <th>Nama & Kontak</th>
              <th>Posisi Dilamar</th>
              <th>Tanggal Melamar</th>
              <th>CV</th>
              <th>Tahap Seleksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($applications as $application)
              <tr>
                <td>
                  <div class="cand-name">
                    <strong>{{ $application->name }}</strong>
                    <span>{{ $application->email }} &bull; {{ $application->phone }}</span>
                  </div>
                </td>
                <td><span class="pos-badge">{{ $application->jobPost->title }}</span></td>
                <td style="color: #557082; font-size: 12.5px;">
                  {{ $application->created_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') }}
                  @if ($application->isOverdue())
                    <div style="color: #b91c1c; font-weight: 600;">Terbengkalai</div>
                  @endif
                </td>
                <td>
                  <a href="{{ route('hr.pelamar.cv', $application) }}" target="_blank" rel="noopener" class="btn-detail-cv js-open-cv" style="text-decoration: none;">
                    <i class="fa-solid fa-eye"></i> Buka CV
                  </a>
                </td>
                <td>
                  <form method="POST" action="{{ route('hr.pelamar.status', $application) }}">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="status-select" aria-label="Tahap seleksi {{ $application->name }}" onchange="this.form.submit()" @disabled($application->viewed_at === null)>
                      @unless (array_key_exists($application->status, \App\Models\Application::STATUSES))
                        <option value="" selected disabled>{{ $application->statusLabel() }}</option>
                      @endunless
                      @foreach (\App\Models\Application::STATUSES as $value => $label)
                        <option value="{{ $value }}" @selected($application->status === $value)>{{ $label }}</option>
                      @endforeach
                    </select>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" style="text-align: center; padding: 40px 20px; color: #557082;">Belum ada pelamar yang sesuai.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($applications->hasPages())
        <nav style="display: flex; justify-content: space-between; margin-top: 16px;" aria-label="Halaman">
          <span>@if ($applications->previousPageUrl())<a href="{{ $applications->previousPageUrl() }}">&larr; Sebelumnya</a>@endif</span>
          <span>Halaman {{ $applications->currentPage() }} dari {{ $applications->lastPage() }}</span>
          <span>@if ($applications->nextPageUrl())<a href="{{ $applications->nextPageUrl() }}">Berikutnya &rarr;</a>@endif</span>
        </nav>
      @endif
    </section>

  </main>

  <script type="module">
    import { animate, hover, stagger } from "https://cdn.jsdelivr.net/npm/motion@11.11.13/+esm";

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
    gsap.from(".filter-panel", { y: 24, opacity: 0, duration: 0.75, delay: 0.25, ease: "power3.out" });
    gsap.from("#applicantsTableCard", { y: 28, opacity: 0, duration: 0.8, delay: 0.35, ease: "power3.out" });
  </script>
  <script>
    // Setelah HR kembali dari tab CV, muat ulang supaya pilihan status aktif.
    let cvOpened = false;
    document.querySelectorAll('.js-open-cv').forEach((link) => link.addEventListener('click', () => { cvOpened = true; }));
    window.addEventListener('focus', () => { if (cvOpened) { location.reload(); } });
  </script>

  <x-footer />
</body>
</html>
