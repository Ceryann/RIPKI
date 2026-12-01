<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Dashboard Pelamar — RIPKI Karier Indonesia</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@700;800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --aurora-purple: #382054;
      --aurora-berry: #A92648;
      --aurora-deep: #1e0e2e;
      --bg-canvas: #FAF9FC;
      --text-dark: #231336;
      --muted: #665b77;
      --border: rgba(56, 32, 84, 0.12);
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--bg-canvas);
      color: var(--text-dark);
      min-height: 100vh;
      padding-bottom: 64px;
    }

    /* Floating Pill Navbar */
    .emp-header {
      position: sticky;
      top: 0;
      z-index: 50;
      padding: 16px 24px 0;
    }

    .emp-nav {
      max-width: 1200px;
      margin: 0 auto;
      padding: 10px 16px;
      background: rgba(255, 255, 255, 0.96);
      backdrop-filter: blur(16px);
      border-radius: 999px;
      border: 1px solid var(--border);
      box-shadow: 0 12px 32px -8px rgba(24, 10, 38, 0.16);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      flex-wrap: wrap;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
    }

    .logo-box {
      width: 38px;
      height: 38px;
      border-radius: 11px;
      background: linear-gradient(135deg, var(--aurora-purple) 0%, var(--aurora-berry) 100%);
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .logo-box img {
      height: 22px;
      width: auto;
      filter: brightness(0) invert(1);
    }

    .brand-name {
      font-family: 'Lato', sans-serif;
      font-weight: 900;
      font-size: 17px;
      letter-spacing: .06em;
      color: var(--aurora-purple);
      line-height: 1;
      display: block;
    }

    .brand-sub {
      font-size: 8.5px;
      font-weight: 700;
      letter-spacing: .12em;
      color: var(--aurora-berry);
      display: block;
      margin-top: 2px;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }

    .nav-link {
      text-decoration: none;
      font-size: 13px;
      font-weight: 600;
      color: var(--muted);
      padding: 8px 14px;
      border-radius: 999px;
      display: inline-flex;
      align-items: center;
      gap: 7px;
      transition: background .2s, color .2s;
    }

    .nav-link:hover, .nav-link.active {
      background: #f3eff8;
      color: var(--aurora-purple);
    }

    .btn-logout {
      border: 1px solid rgba(169, 38, 72, 0.3);
      background: rgba(169, 38, 72, 0.08);
      color: var(--aurora-berry);
      font-family: 'Poppins', sans-serif;
      font-size: 12.5px;
      font-weight: 600;
      padding: 8px 15px;
      border-radius: 999px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: background .2s, color .2s;
    }

    .btn-logout:hover {
      background: var(--aurora-berry);
      color: #ffffff;
    }

    /* Main Container */
    .container {
      max-width: 1200px;
      margin: 28px auto 0;
      padding: 0 24px;
    }

    /* Hero Banner */
    .hero-card {
      background: linear-gradient(135deg, #241139 0%, #382054 55%, #8a1f42 100%);
      color: #ffffff;
      border-radius: 26px;
      padding: 32px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 24px;
      flex-wrap: wrap;
      box-shadow: 0 18px 40px -10px rgba(56, 32, 84, 0.28);
    }

    .hero-user {
      display: flex;
      align-items: center;
      gap: 18px;
    }

    .avatar-lg {
      width: 66px;
      height: 66px;
      border-radius: 20px;
      background: rgba(255, 255, 255, 0.16);
      border: 1px solid rgba(255, 255, 255, 0.28);
      display: grid;
      place-items: center;
      font-family: 'Lato', sans-serif;
      font-size: 24px;
      font-weight: 900;
      flex-shrink: 0;
    }

    .role-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: rgba(255, 255, 255, 0.14);
      border: 1px solid rgba(255, 255, 255, 0.24);
      padding: 4px 12px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 600;
      letter-spacing: .04em;
      margin-bottom: 8px;
    }

    .hero-user h1 {
      font-family: 'Lato', sans-serif;
      font-size: 26px;
      font-weight: 900;
      line-height: 1.2;
    }

    .hero-user p {
      font-size: 13px;
      color: #e6d7f2;
      margin-top: 4px;
    }

    .hero-cta {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: #ffffff;
      color: var(--aurora-purple);
      text-decoration: none;
      font-family: 'Lato', sans-serif;
      font-weight: 800;
      font-size: 13.5px;
      padding: 13px 22px;
      border-radius: 999px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
      transition: transform .18s;
    }

    .hero-cta:hover { transform: translateY(-2px); }

    /* Stats Row */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 18px;
      margin-top: 22px;
    }

    .stat-box {
      background: #ffffff;
      border: 1px solid #ebe6f2;
      border-radius: 20px;
      padding: 20px 22px;
      box-shadow: 0 6px 20px -6px rgba(56, 32, 84, 0.06);
    }

    .stat-label {
      font-size: 12px;
      font-weight: 600;
      color: var(--muted);
    }

    .stat-value {
      font-family: 'Lato', sans-serif;
      font-size: 28px;
      font-weight: 900;
      color: var(--aurora-purple);
      margin-top: 4px;
    }

    /* Section Card */
    .card {
      background: #ffffff;
      border: 1px solid #ebe6f2;
      border-radius: 24px;
      padding: 26px;
      margin-top: 24px;
      box-shadow: 0 8px 24px -8px rgba(56, 32, 84, 0.06);
    }

    .card-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
      margin-bottom: 18px;
    }

    .card-title {
      font-family: 'Lato', sans-serif;
      font-size: 19px;
      font-weight: 800;
      color: var(--aurora-purple);
      display: flex;
      align-items: center;
      gap: 9px;
    }

    .card-sub {
      font-size: 12.5px;
      color: var(--muted);
      margin-top: 3px;
    }

    /* Table */
    .table-wrap {
      overflow-x: auto;
    }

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
      color: #887d99;
      padding: 12px 14px;
      border-bottom: 1px solid #ede8f5;
    }

    td {
      padding: 15px 14px;
      border-bottom: 1px solid #f4f0fa;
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

    .status-baru { background: #ede9fe; color: #5b21b6; }
    .status-diproses { background: #fef3c7; color: #92400e; }
    .status-wawancara { background: #dbeafe; color: #1e40af; }
    .status-diterima { background: #d1fae5; color: #065f46; }
    .status-ditolak { background: #fee2e2; color: #991b1b; }
    .status-default { background: #f3eff8; color: var(--aurora-purple); }

    .cv-link {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 12px;
      font-weight: 600;
      color: var(--aurora-berry);
      text-decoration: none;
      padding: 6px 12px;
      border-radius: 8px;
      background: rgba(169, 38, 72, 0.08);
    }

    .cv-link:hover {
      background: var(--aurora-berry);
      color: #ffffff;
    }

    .empty-state {
      text-align: center;
      padding: 40px 20px;
      color: var(--muted);
    }

    .empty-state i {
      font-size: 34px;
      color: #c2b6d6;
      margin-bottom: 12px;
    }

    /* Account Settings Grid */
    .settings-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 24px;
      margin-top: 24px;
    }

    .settings-grid .card { margin-top: 0; }

    .form-group {
      margin-bottom: 15px;
    }

    .form-group label {
      display: block;
      font-size: 12px;
      font-weight: 600;
      color: var(--aurora-purple);
      margin-bottom: 6px;
    }

    .form-group input {
      width: 100%;
      padding: 12px 14px;
      border-radius: 12px;
      border: 1.5px solid #e5dfed;
      background: #FAF9FC;
      font-family: 'Poppins', sans-serif;
      font-size: 13.5px;
      color: var(--text-dark);
      outline: none;
      transition: border-color .2s, background .2s;
    }

    .form-group input:focus {
      border-color: var(--aurora-berry);
      background: #ffffff;
    }

    .form-group input[readonly] {
      background: #f1edf7;
      color: #6f6480;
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
      background: rgba(169, 38, 72, 0.1);
      border: 1px solid rgba(169, 38, 72, 0.35);
      color: var(--aurora-berry);
    }

    .btn-primary {
      padding: 12px 20px;
      border: none;
      border-radius: 12px;
      background: linear-gradient(135deg, var(--aurora-purple) 0%, var(--aurora-berry) 100%);
      color: #ffffff;
      font-family: 'Lato', sans-serif;
      font-size: 13.5px;
      font-weight: 800;
      cursor: pointer;
      box-shadow: 0 8px 20px -4px rgba(169, 38, 72, 0.35);
      transition: transform .15s;
    }

    .btn-primary:hover { transform: translateY(-1px); }

    @media (max-width: 640px) {
      .emp-header { padding: 12px 14px 0; }
      .container { padding: 0 14px; }
      .hero-card { padding: 24px 20px; }
      .hero-user h1 { font-size: 21px; }
      .card { padding: 20px 18px; }
    }
  </style>
</head>
<body>

  <header class="emp-header">
    <div class="emp-nav">
      <a href="{{ route('home') }}" class="brand">
        <div class="logo-box">
          <img src="{{ asset('assets/logo-growth.png') }}" alt="Logo RIPKI">
        </div>
        <div>
          <span class="brand-name">RIPKI</span>
          <span class="brand-sub">KARIER INDONESIA</span>
        </div>
      </a>

      <nav class="nav-links">
        <a href="{{ route('employee.dashboard') }}" class="nav-link active">
          <i class="fa-regular fa-id-badge"></i> Dashboard Pelamar
        </a>
        <a href="{{ route('loker') }}" class="nav-link">
          <i class="fa-solid fa-briefcase"></i> Bursa Lowongan
        </a>
        <a href="{{ route('home') }}" class="nav-link">
          <i class="fa-solid fa-house"></i> Beranda
        </a>
        <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
          @csrf
          <button type="submit" class="btn-logout">
            <i class="fa-solid fa-right-from-bracket"></i> Keluar
          </button>
        </form>
      </nav>
    </div>
  </header>

  <main class="container">
    <!-- Hero Profil Pelamar -->
    <section class="hero-card">
      <div class="hero-user">
        <div class="avatar-lg">{{ strtoupper(mb_substr($user->name, 0, 2)) }}</div>
        <div>
          <div class="role-pill">
            <i class="fa-solid fa-user-check"></i> Akun Pelamar ({{ $user->role }})
          </div>
          <h1>Halo, {{ $user->name }}</h1>
          <p>{{ $user->email }} &bull; Bergabung sejak {{ $user->created_at?->format('d M Y') }}</p>
        </div>
      </div>
      <a href="{{ route('loker') }}" class="hero-cta">
        <i class="fa-solid fa-magnifying-glass"></i> Cari & Lamar Lowongan
      </a>
    </section>

    <!-- Ringkasan Statistik -->
    @php
      $totalApplications = $applications->count();
      $newApplications = $applications->where('status', 'baru')->count();
      $processedApplications = $applications->whereNotIn('status', ['baru', 'ditolak'])->count();
    @endphp
    <section class="stats-grid">
      <div class="stat-box">
        <div class="stat-label">Total Lamaran Terkirim</div>
        <div class="stat-value">{{ $totalApplications }}</div>
      </div>
      <div class="stat-box">
        <div class="stat-label">Status Baru (Menunggu HRD)</div>
        <div class="stat-value">{{ $newApplications }}</div>
      </div>
      <div class="stat-box">
        <div class="stat-label">Dalam Tahap Lanjut / Diterima</div>
        <div class="stat-value">{{ $processedApplications }}</div>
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
          <p style="font-size: 13px; margin-bottom: 16px;">Jelajahi Bursa Lowongan RIPKI dan kirim lamaran pertama Anda hari ini.</p>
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

</body>
</html>
