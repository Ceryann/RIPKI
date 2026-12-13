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
    }
  </style>
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

  <x-navbar />

  <section class="hr-hero" id="ringkasan">
    <div class="hr-hero-inner">
      <div>
        <div class="hr-badge">
          <i class="fa-solid fa-building-shield"></i> DASHBOARD REKRUTER TERVERIFIKASI
        </div>
        <h1 id="heroWelcomeTitle">Halo, {{ auth()->user()->name ?: 'Perusahaan Mitra' }}</h1>
        <p>Kelola iklan lowongan pekerjaan, pantau pelamar potensial secara real-time, dan percepat proses hiring bersama ekosistem talenta RIPKI.</p>
        <div style="margin-top: 16px;">
          <a href="{{ route('hr.ganti-sandi.show') }}"
             style="display: inline-flex; align-items: center; gap: 8px; padding: 9px 16px; border-radius: 999px; background: rgba(255, 255, 255, 0.14); border: 1px solid rgba(255, 255, 255, 0.35); color: #ffffff; font-size: 13px; font-weight: 600; text-decoration: none;">
            <i class="fa-solid fa-key"></i> Ganti Kata Sandi
          </a>
        </div>
      </div>
    </div>
  </section>

  <main class="hr-container">

    @if (session('password_status') || session('status'))
      <div role="status" style="margin-bottom: 20px; padding: 14px 18px; border-radius: 14px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 13.5px; font-weight: 500; display: flex; align-items: center; gap: 10px; position: relative; z-index: 20;">
        <i class="fa-solid fa-circle-check" style="color: #059669;"></i>
        <span>{{ session('password_status') ?? session('status') }}</span>
      </div>
    @endif

    <div class="stats-grid" id="statsGrid">
      <a href="{{ route('hr.lowongan') }}" class="stat-card" aria-label="Lihat lowongan aktif">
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

      <div class="hr-jobs-grid" id="hrJobsGrid">
        @forelse ($jobs as $job)
          <div class="hr-job-card">
            <div>
              <div class="hr-job-top">
                <span class="status-pill {{ $job->badge === 'Prioritas' ? 'urgent' : 'aktif' }}">{{ $job->badge ?: 'Aktif' }}</span>
                <span style="font-size: 11px; color: #557082;">ID #{{ $job->id }}</span>
              </div>
              <h3>{{ $job->title }}</h3>
              <div class="hr-job-meta">
                <span><i class="fa-solid fa-location-dot" style="color: #0DB8D3;"></i> {{ $job->location }}</span>
                @if ($job->job_type)
                  <span><i class="fa-solid fa-layer-group" style="color: #1B7FDC;"></i> {{ $job->job_type }}</span>
                @endif
                <span><i class="fa-solid fa-wallet" style="color: #065B98;"></i> {{ $job->salary }}</span>
              </div>
            </div>
            <div class="hr-job-footer">
              <a href="{{ route('hr.pelamar', ['job' => $job->id]) }}" class="applicants-count" style="text-decoration: none;">
                <i class="fa-solid fa-user-check" style="color: #0DB8D3;"></i> {{ $job->applications_count }} Pelamar
              </a>
              <form method="POST" action="{{ route('hr.lowongan.destroy', $job) }}" onsubmit="return confirm('Tutup dan hapus lowongan ini beserta lamaran terkait?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-delete-job">Tutup Loker</button>
              </form>
            </div>
          </div>
        @empty
          <div style="grid-column: 1 / -1; background: #ffffff; border: 1px dashed #b9d4e6; border-radius: 20px; padding: 48px 24px; text-align: center; color: var(--muted);">
            <i class="fa-solid fa-briefcase" style="font-size: 32px; color: #0DB8D3; margin-bottom: 10px;"></i>
            <h3 style="font-family: 'Lato', sans-serif; color: #193546; margin-bottom: 6px;">Belum ada lowongan aktif</h3>
            <p style="font-size: 13px; margin-bottom: 18px;">Mulai tayangkan lowongan pertama Anda agar dapat ditemukan oleh pencari kerja di RIPKI.</p>
            <a href="{{ route('hr.pasang') }}" class="btn-post-nav" style="text-decoration: none;">
              <i class="fa-solid fa-plus-circle"></i> Pasang Lowongan Pertama
            </a>
          </div>
        @endforelse
      </div>
    </section>

  </main>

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
</body>
</html>
