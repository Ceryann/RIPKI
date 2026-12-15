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
  <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">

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
      display: flex;
      flex-direction: column;
      overflow-x: clip;
      -webkit-font-smoothing: antialiased;
    }

    /* ================= HERO / PROFILE HEADER ================= */
    .emp-hero {
      background:
        radial-gradient(circle at 82% 24%, rgba(13, 184, 211, 0.45) 0%, rgba(27, 127, 220, 0.22) 38%, transparent 70%),
        linear-gradient(180deg, #193546 0%, #065B98 38%, #1B7FDC 68%, #9CE3F0 88%, #F4F9FC 100%);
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
      gap: 18px;
      min-width: 0;
    }

    .avatar-lg {
      width: 64px;
      height: 64px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.14);
      border: 2px solid rgba(255, 255, 255, 0.32);
      display: grid;
      place-items: center;
      font-family: 'Lato', sans-serif;
      font-size: 22px;
      font-weight: 800;
      letter-spacing: 0.02em;
      flex-shrink: 0;
      overflow: hidden;
    }

    .emp-profile-info {
      min-width: 0;
    }

    .emp-name-row {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }

    .emp-role-pill {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 3px 10px;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.12);
      border: 1px solid rgba(255, 255, 255, 0.22);
      font-size: 11px;
      font-weight: 600;
      letter-spacing: 0.02em;
      color: #e6f7fc;
    }

    .emp-role-pill.is-member {
      background: rgba(13, 184, 211, 0.2);
      border-color: rgba(156, 227, 240, 0.48);
      color: #dff9fd;
    }

    .emp-hero h1 {
      font-family: 'Lato', sans-serif;
      font-size: clamp(21px, 2.5vw, 27px);
      font-weight: 800;
      line-height: 1.25;
      letter-spacing: -0.015em;
    }

    .emp-hero-bio {
      font-size: 13.5px;
      color: rgba(255, 255, 255, 0.92);
      margin-top: 4px;
      max-width: 560px;
      line-height: 1.45;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .emp-hero-meta {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 6px 16px;
      margin-top: 8px;
      font-size: 12.5px;
      color: rgba(226, 245, 251, 0.82);
    }

    .emp-meta-item {
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .emp-meta-item i {
      font-size: 11.5px;
      opacity: 0.8;
    }

    .emp-profile-link {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      color: #ffffff;
      text-decoration: none;
      font-weight: 600;
      padding: 2px 10px;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.12);
      transition: background 0.18s;
    }

    .emp-profile-link:hover {
      background: rgba(255, 255, 255, 0.22);
    }

    .hero-cta-group {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }

    .hero-cta {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: #ffffff;
      color: #065B98;
      text-decoration: none;
      font-family: 'Lato', sans-serif;
      font-weight: 800;
      font-size: 13px;
      padding: 10px 20px;
      border-radius: 999px;
      box-shadow: 0 6px 18px rgba(16, 43, 61, 0.18);
      transition: transform .18s, box-shadow .18s, background .18s;
    }

    .hero-cta:hover {
      transform: translateY(-1px);
      box-shadow: 0 10px 22px rgba(16, 43, 61, 0.24);
    }

    .hero-cta.secondary {
      background: rgba(255, 255, 255, 0.1);
      color: #ffffff;
      border: 1px solid rgba(255, 255, 255, 0.34);
      box-shadow: none;
    }

    .hero-cta.secondary:hover {
      background: rgba(255, 255, 255, 0.2);
      box-shadow: none;
    }

    /* ================= MAIN CONTAINER & STATS ================= */
    .emp-container {
      width: 100%;
      max-width: 1240px;
      margin: 0 auto;
      padding: 0 24px 72px;
      flex: 1 0 auto;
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
      .emp-hero { padding: 115px 20px 75px; }
    }

    @media (max-width: 480px) {
      .emp-container { padding: 0 14px 64px; }
      .card { padding: 20px 18px; }
    }
  </style>
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

  <x-navbar />

  <section class="emp-hero">
    <div class="emp-hero-inner">
      <div class="emp-hero-user">
        <div class="avatar-lg">
          @if ($user->employeeProfile?->photo_path)
            <img src="{{ route('employee.profile.photo') }}" alt="{{ $user->name }}" style="width: 100%; height: 100%; object-fit: cover; display: block;">
          @else
            {{ strtoupper(mb_substr($user->name, 0, 2)) }}
          @endif
        </div>
        <div class="emp-profile-info">
          <div class="emp-name-row">
            <h1>{{ $user->name }}</h1>
            @if ($user->isMember())
              <span class="emp-role-pill is-member"><i class="fa-solid fa-crown"></i> Member</span>
            @endif
          </div>
          @if (filled($user->employeeProfile?->bio))
            <p class="emp-hero-bio">{{ \Illuminate\Support\Str::limit(trim($user->employeeProfile->bio), 120) }}</p>
          @endif
          <div class="emp-hero-meta">
            <span class="emp-meta-item"><i class="fa-regular fa-envelope"></i> {{ $user->email }}</span>
            <span class="emp-meta-item"><i class="fa-regular fa-calendar"></i> Bergabung {{ $user->created_at?->format('d M Y') }}</span>
            <a href="{{ route('employee.profile.show') }}" class="emp-profile-link">
              <i class="fa-regular fa-pen-to-square"></i> Edit Profil
            </a>
          </div>
        </div>
      </div>
      <div class="hero-cta-group">
        @if ($user->isMember())
          <a href="{{ route('employee.cv.builder') }}" class="hero-cta secondary">
            <i class="fa-solid fa-wand-magic-sparkles"></i> {{ ! empty($hasSavedCv) ? 'Kelola CV ATS' : 'Buat CV ATS' }}
          </a>
        @else
          <a href="{{ route('member.index') }}" class="hero-cta secondary">
            <i class="fa-solid fa-crown"></i> Jadi Member
          </a>
        @endif
        <a href="{{ route('loker') }}" class="hero-cta">
          <i class="fa-solid fa-magnifying-glass"></i> Cari Lowongan
        </a>
      </div>
    </div>
  </section>

  <main class="emp-container">
    @if (session('password_status'))
      <div class="alert alert-success" style="margin-bottom: 18px;">
        <i class="fa-solid fa-circle-check"></i> {{ session('password_status') }}
      </div>
    @endif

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
                  if ($statusKey === 'baru' && $application->viewed_at) {
                    $statusClass = 'status-diproses';
                  }
                @endphp
                <tr>
                  <td>
                    <div class="job-title-cell">{{ $application->jobPost?->title ?? 'Lowongan tidak tersedia' }}</div>
                    <div class="job-company-cell" style="display: flex; align-items: center; flex-wrap: wrap; gap: 6px;">
                      <span>{{ $application->jobPost?->company ?? '-' }}</span>
                      <x-verified-badge :user="$application->jobPost?->employer" />
                    </div>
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
                    <span class="status-badge {{ $statusClass }}">{{ $application->statusLabel() }}</span>
                    @if ($application->viewed_at)
                      <div style="font-size: 11px; color: var(--muted); margin-top: 4px;">CV dibuka {{ $application->viewed_at->timezone('Asia/Jakarta')->format('d M Y') }}</div>
                    @elseif ($application->isOverdue())
                      <div style="font-size: 11px; color: #b91c1c; margin-top: 4px;">Belum dibuka lebih dari {{ config('hiring.unopened_days') }} hari</div>
                    @endif
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </section>
  </main>

  <x-footer />
</body>
</html>
