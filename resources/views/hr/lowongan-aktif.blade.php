<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Lowongan Aktif Perusahaan - RIPKI Indonesia</title>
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
      text-decoration: none;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      box-shadow: 0 4px 14px rgba(13, 184, 211, 0.32);
      transition: transform 0.2s, box-shadow 0.2s;
      white-space: nowrap;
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
      grid-template-columns: 1.8fr 1fr auto;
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

    .hr-jobs-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(min(100%, 350px), 1fr));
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
      align-items: center;
      gap: 10px;
    }

    .status-pill {
      padding: 4px 11px;
      border-radius: 999px;
      font-size: 10.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .04em;
      cursor: pointer;
      border: none;
    }
    .status-pill.aktif { background: rgba(13, 184, 211, 0.14); color: #065B98; }
    .status-pill.urgent { background: rgba(27, 127, 220, 0.14); color: #1B7FDC; }

    .hr-job-card h3 {
      font-family: 'Lato', sans-serif;
      font-size: 17.5px;
      font-weight: 800;
      color: var(--text-dark);
      margin-top: 12px;
      line-height: 1.3;
    }

    .hr-job-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin: 12px 0 18px;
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
      gap: 8px;
      flex-wrap: wrap;
    }

    .applicants-link {
      font-size: 12.5px;
      font-weight: 600;
      color: var(--arctic-royal);
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .applicants-link:hover { color: #0DB8D3; }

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

    .empty-state {
      grid-column: 1 / -1;
      background: #ffffff;
      border: 1px dashed #b9d4e6;
      border-radius: 20px;
      padding: 48px 24px;
      text-align: center;
      color: var(--muted);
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

  <section class="hr-hero">
    <div class="hr-hero-inner">
      <div>
        <div class="hr-badge">
          <i class="fa-solid fa-briefcase"></i> MANAJEMEN POSISI AKTIF
        </div>
        <h1>Lowongan Pekerjaan Aktif</h1>
        <p>Pantau seluruh posisi yang sedang tayang di bursa RIPKI, perbarui detail kualifikasi, atau tandai lowongan prioritas untuk menjangkau lebih banyak kandidat.</p>
      </div>
    </div>
  </section>

  <main class="hr-container">

    @if (session('status'))
      <div role="status" style="margin-top: -28px; margin-bottom: 36px; padding: 14px 18px; border-radius: 14px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 13.5px; font-weight: 500; display: flex; align-items: center; gap: 10px; position: relative; z-index: 20;">
        <i class="fa-solid fa-circle-check" style="color: #059669;"></i>
        <span>{{ session('status') }}</span>
      </div>
    @elseif ($errors->any())
      <div role="alert" style="margin-top: -28px; margin-bottom: 36px; padding: 14px 18px; border-radius: 14px; background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; font-size: 13.5px; font-weight: 500; display: flex; align-items: center; gap: 10px; position: relative; z-index: 20;">
        <i class="fa-solid fa-circle-exclamation" style="color: #dc2626;"></i>
        <span>{{ $errors->first() }}</span>
      </div>
    @endif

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

      <a href="{{ route('hr.pasang') }}" class="btn-post-nav">
        <i class="fa-solid fa-plus-circle"></i> Pasang Lowongan Baru
      </a>
    </div>

    <section class="section-block">
      <div class="block-header">
        <div>
          <span style="font-size: 11px; font-weight: 700; color: #0DB8D3; text-transform: uppercase; letter-spacing: .08em;">DIREKTORI POSISI TAYANG</span>
          <h2>Daftar Lowongan Anda</h2>
        </div>
        <div class="summary-chips">
          <span class="summary-chip"><i class="fa-solid fa-layer-group" style="color: #065B98;"></i> Total: <strong id="chipTotalCount">{{ $jobs->count() }}</strong> Posisi</span>
          <span class="summary-chip"><i class="fa-solid fa-users" style="color: #1B7FDC;"></i> Total Pelamar: <strong>{{ $jobs->sum('applications_count') }}</strong></span>
        </div>
      </div>

      <div class="hr-jobs-grid" id="hrJobsGrid">
        @forelse ($jobs as $job)
          <div class="hr-job-card"
               data-title="{{ mb_strtolower($job->title) }}"
               data-location="{{ mb_strtolower($job->location) }}"
               data-badge="{{ $job->badge ?: 'Aktif' }}">
            <div>
              <div class="hr-job-top">
                <span class="status-pill {{ $job->badge === 'Prioritas' ? 'urgent' : 'aktif' }}" style="cursor: default;">{{ $job->badge ?: 'Aktif' }}</span>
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
              <a href="{{ route('hr.pelamar', ['job' => $job->id]) }}" class="applicants-link">
                <i class="fa-solid fa-user-check" style="color: #0DB8D3;"></i> {{ $job->applications_count }} Pelamar
              </a>
              <div class="card-action-group">
                <button type="button"
                        class="btn-card-action"
                        onclick="openEditModal(this)"
                        data-action="{{ route('hr.lowongan.update', $job) }}"
                        data-title="{{ $job->title }}"
                        data-location="{{ $job->location }}"
                        data-salary="{{ $job->salary }}"
                        data-badge="{{ $job->badge ?: 'Aktif' }}">Edit</button>
                <form method="POST" action="{{ route('hr.lowongan.destroy', $job) }}" onsubmit="return confirm('Tutup dan hapus lowongan ini dari daftar aktif?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-card-action danger">Tutup</button>
                </form>
              </div>
            </div>
          </div>
        @empty
          <div class="empty-state">
            <i class="fa-solid fa-folder-open" style="font-size: 32px; color: #0DB8D3; margin-bottom: 10px;"></i>
            <h3 style="font-family: 'Lato', sans-serif; color: #193546; margin-bottom: 6px;">Belum ada lowongan aktif</h3>
            <p style="font-size: 13px; margin-bottom: 18px;">Pasang lowongan pertama Anda agar mulai tampil di bursa kerja RIPKI.</p>
            <a href="{{ route('hr.pasang') }}" class="btn-post-nav">
              <i class="fa-solid fa-plus-circle"></i> Pasang Lowongan Baru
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

  <div class="modal-overlay" id="editJobModal">
    <div class="modal-box">
      <button type="button" class="modal-close" onclick="closeEditModal()"><i class="fa-solid fa-xmark"></i></button>
      <span style="display: inline-block; padding: 5px 12px; border-radius: 999px; background: rgba(13, 184, 211, 0.14); color: #065B98; font-size: 11px; font-weight: 700; margin-bottom: 10px;">
        <i class="fa-solid fa-pen-to-square" style="color: #0DB8D3;"></i> PERBARUI DETAIL POSISI
      </span>
      <h3 style="font-family: 'Lato', sans-serif; font-size: 21px; font-weight: 900; color: #193546; margin-bottom: 16px;">Edit Lowongan Pekerjaan</h3>

      <form id="editJobForm" method="POST" action="">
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
        <button type="submit" class="btn-post-nav" style="width: 100%; justify-content: center; padding: 13px; font-size: 14px; margin-top: 6px;">
          Simpan Perubahan &rarr;
        </button>
      </form>
    </div>
  </div>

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
      document.getElementById('editJobModal').style.display = 'flex';
    };

    window.closeEditModal = function() {
      document.getElementById('editJobModal').style.display = 'none';
    };

    searchJobInput.addEventListener('input', filterHrJobs);
    filterBadge.addEventListener('change', filterHrJobs);
  </script>
</body>
</html>