<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>{{ $job->title }} - {{ $job->company }} | RIPKI Indonesia</title>
  <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
  <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/favicon-192.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('assets/apple-touch-icon.png') }}">
  <meta name="description" content="{{ \Illuminate\Support\Str::limit($job->description, 150) }}">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@700;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">

  <style>
    *, *::before, *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    :root {
      --arctic-cyan: #0DB8D3;
      --arctic-blue: #1B7FDC;
      --arctic-royal: #065B98;
      --arctic-dark: #193546;
      --muted: #546d7a;
      --line: #dfebf2;
    }

    html {
      overflow-x: clip;
      font-family: 'Poppins', sans-serif;
    }

    body {
      overflow-x: clip;
      -webkit-font-smoothing: antialiased;
      background-color: #F6FAFC;
      color: var(--arctic-dark);
    }

    /* ================= HERO ================= */
    .detail-hero {
      background:
        radial-gradient(circle at 82% 24%, rgba(13, 184, 211, 0.45) 0%, rgba(27, 127, 220, 0.22) 38%, transparent 70%),
        linear-gradient(180deg, #193546 0%, #065B98 38%, #1B7FDC 68%, #9CE3F0 88%, #F6FAFC 100%);
      color: #ffffff;
      padding: 130px 24px 96px;
    }

    .detail-hero-inner {
      max-width: 1180px;
      margin: 0 auto;
    }

    .back-link {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      color: #dff9fd;
      font-size: 13px;
      font-weight: 600;
      text-decoration: none;
      margin-bottom: 20px;
      padding: 7px 14px;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.12);
      border: 1px solid rgba(255, 255, 255, 0.25);
      transition: background .2s;
    }

    .back-link:hover { background: rgba(255, 255, 255, 0.22); }

    .hero-badges {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-bottom: 14px;
    }

    .d-badge {
      padding: 5px 12px;
      border-radius: 999px;
      font-family: 'Lato', sans-serif;
      font-size: 10.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .06em;
      color: #ffffff;
    }

    .d-badge.bumn { background: #065B98; border: 1px solid rgba(255, 255, 255, 0.35); }
    .d-badge.fresh { background: #0DB8D3; }
    .d-badge.pro { background: #1B7FDC; border: 1px solid rgba(255, 255, 255, 0.35); }

    .d-chip {
      padding: 5px 12px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 600;
      color: #e6f7fc;
      background: rgba(255, 255, 255, 0.12);
      border: 1px solid rgba(255, 255, 255, 0.25);
    }

    .detail-hero h1 {
      font-family: 'Lato', sans-serif;
      font-weight: 900;
      font-size: clamp(26px, 4.2vw, 42px);
      line-height: 1.15;
      max-width: 880px;
      text-shadow: 0 4px 18px rgba(25, 53, 70, 0.3);
    }

    .hero-company {
      margin-top: 12px;
      font-size: 16px;
      font-weight: 600;
      color: #e6f7fc;
      display: flex;
      align-items: center;
      gap: 9px;
    }

    .hero-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 18px;
    }

    .hero-meta span {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      font-size: 12.5px;
      color: #ffffff;
      background: rgba(255, 255, 255, 0.14);
      border: 1px solid rgba(255, 255, 255, 0.22);
      padding: 7px 13px;
      border-radius: 10px;
    }

    /* ================= LAYOUT ================= */
    .detail-wrap {
      max-width: 1180px;
      margin: -52px auto 0;
      padding: 0 24px 90px;
      display: grid;
      grid-template-columns: minmax(0, 1fr) 340px;
      gap: 26px;
      align-items: start;
      position: relative;
      z-index: 5;
    }

    .d-card {
      background: #ffffff;
      border: 1px solid var(--line);
      border-radius: 22px;
      padding: 28px;
      box-shadow: 0 10px 28px -8px rgba(25, 53, 70, 0.08);
      margin-bottom: 20px;
      animation: fadeUp .5s ease both;
    }

    .d-card h2 {
      font-family: 'Lato', sans-serif;
      font-size: 19px;
      font-weight: 900;
      color: var(--arctic-royal);
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 14px;
    }

    .d-card h2 i { color: var(--arctic-cyan); font-size: 16px; }

    .d-card p.body-text {
      font-size: 14px;
      line-height: 1.8;
      color: #3a5262;
    }

    .d-list {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 11px;
    }

    .d-list li {
      display: flex;
      gap: 12px;
      font-size: 13.5px;
      line-height: 1.65;
      color: #3a5262;
    }

    .d-list li i {
      color: var(--arctic-cyan);
      margin-top: 5px;
      font-size: 12px;
      flex-shrink: 0;
    }

    .note-box {
      margin-top: 16px;
      padding: 13px 16px;
      border-radius: 14px;
      background: #eef8fb;
      border: 1px solid #cfe9f1;
      font-size: 12.5px;
      line-height: 1.6;
      color: #1f5a73;
      display: flex;
      gap: 10px;
    }

    .note-box i { margin-top: 3px; color: var(--arctic-cyan); }

    .warn-box {
      background: #fff8ec;
      border-color: #f3dcae;
      color: #7a5412;
    }

    .warn-box i { color: #d9962b; }

    /* ================= ASIDE ================= */
    .detail-aside {
      position: sticky;
      top: 96px;
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .apply-card {
      background: #ffffff;
      border: 1px solid var(--line);
      border-radius: 22px;
      padding: 24px;
      box-shadow: 0 14px 34px -10px rgba(25, 53, 70, 0.16);
    }

    .salary-label {
      font-size: 11px;
      font-weight: 700;
      letter-spacing: .08em;
      text-transform: uppercase;
      color: #6b8492;
    }

    .salary-value {
      font-family: 'Lato', sans-serif;
      font-size: 22px;
      font-weight: 900;
      color: var(--arctic-royal);
      margin-top: 4px;
      line-height: 1.25;
    }

    .summary-list {
      list-style: none;
      margin: 18px 0 20px;
      border-top: 1px solid #e6f0f5;
    }

    .summary-list li {
      display: flex;
      justify-content: space-between;
      gap: 14px;
      padding: 11px 0;
      border-bottom: 1px solid #e6f0f5;
      font-size: 12.5px;
    }

    .summary-list li span:first-child { color: #6b8492; flex-shrink: 0; }
    .summary-list li span:last-child { color: var(--arctic-dark); font-weight: 600; text-align: right; }

    .btn-main {
      width: 100%;
      padding: 14px;
      border: none;
      border-radius: 999px;
      background: linear-gradient(135deg, #065B98 0%, #1B7FDC 55%, #0DB8D3 100%);
      color: #ffffff;
      font-family: 'Lato', sans-serif;
      font-weight: 700;
      font-size: 14px;
      cursor: pointer;
      box-shadow: 0 8px 22px -4px rgba(27, 127, 220, 0.4);
      transition: transform .15s, box-shadow .15s;
    }

    .btn-main:hover {
      transform: translateY(-1px);
      box-shadow: 0 12px 26px -4px rgba(27, 127, 220, 0.5);
    }

    .btn-main[disabled] {
      cursor: not-allowed;
      background: #eaf4f8;
      color: #546d7a;
      box-shadow: none;
      transform: none;
    }

    .btn-outline {
      display: block;
      text-align: center;
      text-decoration: none;
      width: 100%;
      margin-top: 10px;
      padding: 12px;
      border-radius: 999px;
      border: 1.5px solid var(--arctic-royal);
      color: var(--arctic-royal);
      font-family: 'Lato', sans-serif;
      font-weight: 700;
      font-size: 13px;
      transition: background .2s, color .2s;
    }

    .btn-outline:hover {
      background: var(--arctic-royal);
      color: #ffffff;
    }

    .flash {
      padding: 14px 18px;
      border-radius: 14px;
      font-size: 13px;
      font-weight: 600;
      margin-bottom: 20px;
    }

    .flash.error {
      background: rgba(220, 38, 38, 0.08);
      border: 1px solid rgba(220, 38, 38, 0.3);
      color: #b91c1c;
    }

    /* ================= LOWONGAN SERUPA ================= */
    .related-wrap {
      max-width: 1180px;
      margin: 0 auto;
      padding: 0 24px 90px;
    }

    .related-wrap h3 {
      font-family: 'Lato', sans-serif;
      font-size: 22px;
      font-weight: 900;
      color: var(--arctic-royal);
      margin-bottom: 18px;
    }

    .related-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(min(100%, 280px), 1fr));
      gap: 18px;
    }

    .related-card {
      display: block;
      text-decoration: none;
      color: inherit;
      background: #ffffff;
      border: 1px solid var(--line);
      border-radius: 18px;
      padding: 18px 20px;
      transition: border-color .2s, transform .2s, box-shadow .2s;
    }

    .related-card:hover {
      border-color: #9ed9ea;
      transform: translateY(-3px);
      box-shadow: 0 14px 28px -10px rgba(6, 91, 152, 0.18);
    }

    .related-card .rc-company { font-size: 11.5px; font-weight: 600; color: #6b8492; }
    .related-card .rc-title { font-family: 'Lato', sans-serif; font-size: 15.5px; font-weight: 700; margin-top: 4px; line-height: 1.3; }
    .related-card .rc-meta { margin-top: 10px; font-size: 11.5px; color: var(--muted); display: flex; flex-wrap: wrap; gap: 8px; }
    .related-card .rc-meta span { background: #eef6fa; padding: 3px 8px; border-radius: 6px; }

    /* ================= MODAL LAMAR ================= */
    .modal-overlay {
      display: none;
      position: fixed;
      inset: 0;
      z-index: 9999;
      background: rgba(25, 53, 70, 0.72);
      backdrop-filter: blur(8px);
      align-items: center;
      justify-content: center;
      padding: 20px;
      overflow-y: auto;
    }

    .modal-overlay.show { display: flex; }

    .modal-box {
      background: #ffffff;
      border-radius: 20px;
      max-width: 520px;
      width: 100%;
      max-height: calc(100vh - 40px);
      max-height: calc(100dvh - 40px);
      overflow-y: auto;
      padding: 32px;
      box-shadow: 0 20px 60px rgba(25, 53, 70, 0.35);
      position: relative;
    }

    .modal-close {
      position: absolute;
      top: 20px;
      right: 20px;
      border: none;
      background: #ebf4f8;
      width: 36px;
      height: 36px;
      border-radius: 50%;
      font-size: 16px;
      cursor: pointer;
      color: #065B98;
    }

    .modal-box form { display: flex; flex-direction: column; gap: 14px; }

    .modal-box label {
      font-size: 12px;
      font-weight: 600;
      color: #193546;
      display: block;
      margin-bottom: 6px;
    }

    .modal-box input:not([type="radio"]):not([type="checkbox"]) {
      width: 100%;
      padding: 12px 16px;
      border: 1.5px solid #d9e7ef;
      border-radius: 10px;
      font-family: 'Poppins', sans-serif;
      font-size: 13px;
      outline: none;
    }

    .modal-box input:not([type="radio"]):not([type="checkbox"]):focus { border-color: #0DB8D3; }

    .modal-box input[type="file"] {
      padding: 10px;
      border: 1.5px dashed #0DB8D3;
      font-size: 12px;
      background: #F6FAFC;
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(14px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 992px) {
      .detail-hero { padding: 112px 20px 84px; }
      .detail-wrap { grid-template-columns: 1fr; padding: 0 16px 60px; }
      .detail-aside { position: static; order: -1; }
      .d-card { padding: 22px 18px; }
      .related-wrap { padding: 0 16px 70px; }
    }

    @media (max-width: 480px) {
      .modal-box { padding: 26px 20px; }
    }
  </style>
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

  @php
    $badgeClass = str_contains($job->category, 'freshgrad')
      ? 'fresh'
      : (str_contains($job->category, 'profesional') ? 'pro' : 'bumn');

    $tokenLabels = [
      'freshgrad' => 'Fresh Graduate',
      'bumn' => 'BUMN & Finansial',
      'profesional' => 'Profesional',
      'remote' => 'Remote / WFH',
      'tech' => 'Teknologi & Digital',
      'fmcg' => 'FMCG & Manufaktur',
      'logistik' => 'Logistik & Supply Chain',
    ];
    $tokens = array_values(array_filter(explode(' ', (string) $job->category)));
  @endphp

  <x-navbar />

  <section class="detail-hero">
    <div class="detail-hero-inner">
      <a href="{{ route('loker') }}#portal" class="back-link">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Bursa Lowongan
      </a>

      <div class="hero-badges">
        @if ($job->badge)
          <span class="d-badge {{ $badgeClass }}">{{ $job->badge }}</span>
        @endif
        @foreach ($tokens as $token)
          @if (isset($tokenLabels[$token]))
            <span class="d-chip">{{ $tokenLabels[$token] }}</span>
          @endif
        @endforeach
      </div>

      <h1>{{ $job->title }}</h1>
      <div class="hero-company" style="display: flex; align-items: center; flex-wrap: wrap; gap: 8px;">
        <span><i class="fa-solid fa-building"></i> {{ $job->company }}</span>
        <x-verified-badge :user="$job->employer" variant="hero" />
      </div>

      <div class="hero-meta">
        <span><i class="fa-solid fa-location-dot"></i> {{ $job->location }}</span>
        <span><i class="fa-solid fa-briefcase"></i> {{ $job->job_type }}</span>
        @if ($job->perk)
          <span><i class="fa-solid fa-circle-check"></i> {{ $job->perk }}</span>
        @endif
      </div>
    </div>
  </section>

  <div class="detail-wrap">

    <main>
      @unless (auth()->user()->isMember())
        <p class="body-text" style="margin-bottom: 14px;">Sisa kuota hari ini: <strong>{{ $quotaRemaining }} perusahaan</strong>. <a href="{{ route('member.index') }}" style="color: #065B98; font-weight: 700;">Jadi Member &rarr;</a></p>
      @endunless

      @if (session('report_status'))
        <p class="body-text" role="status" style="margin-bottom: 14px; color: #0e724d; font-weight: 600;">{{ session('report_status') }}</p>
      @endif

      @if (session('apply_error'))
        <div class="flash error"><i class="fa-solid fa-circle-exclamation"></i> {{ session('apply_error') }}</div>
      @endif

      <section class="d-card">
        <h2><i class="fa-solid fa-align-left"></i> Deskripsi Pekerjaan</h2>
        <p class="body-text">{!! nl2br(e($job->description)) !!}</p>
      </section>

      @if (! empty($job->responsibilities))
        <section class="d-card">
          <h2><i class="fa-solid fa-list-check"></i> Tanggung Jawab</h2>
          <ul class="d-list">
            @foreach ($job->responsibilities as $item)
              <li><i class="fa-solid fa-circle-check"></i> <span>{{ $item }}</span></li>
            @endforeach
          </ul>
        </section>
      @endif

      @if (! empty($job->requirements))
        <section class="d-card">
          <h2><i class="fa-solid fa-user-graduate"></i> Kualifikasi</h2>
          <ul class="d-list">
            @foreach ($job->requirements as $item)
              <li><i class="fa-solid fa-circle-check"></i> <span>{{ $item }}</span></li>
            @endforeach
          </ul>
        </section>
      @endif

      @if (! empty($job->benefits))
        <section class="d-card">
          <h2><i class="fa-solid fa-gift"></i> Benefit & Fasilitas</h2>
          <ul class="d-list">
            @foreach ($job->benefits as $item)
              <li><i class="fa-solid fa-circle-check"></i> <span>{{ $item }}</span></li>
            @endforeach
          </ul>
        </section>
      @endif

      <section class="d-card">
        <h2><i class="fa-solid fa-paper-plane"></i> Informasi Rekrutmen</h2>
        <p class="body-text">
          {{ $job->apply_note ?: 'Syarat dan jadwal pendaftaran mengikuti pengumuman resmi perusahaan.' }}
        </p>

        <div class="note-box">
          <i class="fa-solid fa-circle-info"></i>
          <span>Informasi lowongan ini dirangkum dari publikasi umum dan dapat berubah. Pastikan kembali syarat dan batas pendaftaran di situs resmi perusahaan sebelum melamar.</span>
        </div>

        <div class="note-box warn-box">
          <i class="fa-solid fa-triangle-exclamation"></i>
          <span><strong>Jangan bayar apa pun untuk melamar.</strong> Rekrutmen resmi tidak memungut biaya. Waspadai pihak yang meminta uang atau data pribadi sensitif dengan mengatasnamakan perusahaan.</span>
        </div>

        <details style="margin-top: 14px; font-size: 13px;" @if ($errors->report->any()) open @endif>
          <summary style="cursor: pointer; color: #b91c1c; font-weight: 600;"><i class="fa-solid fa-flag"></i> Laporkan lowongan ini</summary>
          <form method="POST" action="{{ route('loker.report', $job) }}" style="display: flex; flex-direction: column; gap: 10px; margin-top: 12px;">
            @csrf
            <label for="reportReason">Alasan</label>
            <select id="reportReason" name="reason" required style="padding: 10px; border-radius: 10px; border: 1.5px solid #d9e7ef;">
              <option value="">Pilih alasan</option>
              @foreach (\App\Models\JobReport::REASONS as $value => $label)
                <option value="{{ $value }}" @selected(old('reason') === $value)>{{ $label }}</option>
              @endforeach
            </select>
            <label for="reportDetails">Keterangan (opsional)</label>
            <textarea id="reportDetails" name="details" rows="3" maxlength="1000" style="padding: 10px; border-radius: 10px; border: 1.5px solid #d9e7ef; font-family: inherit;">{{ old('details') }}</textarea>
            @if ($errors->report->any())
              <span style="color: #b91c1c;">{{ $errors->report->first() }}</span>
            @endif
            <button type="submit" class="btn-outline" style="cursor: pointer;">Kirim Laporan</button>
          </form>
        </details>
      </section>
    </main>

    <aside class="detail-aside">
      <div class="apply-card">
        <div class="salary-label">Estimasi Gaji Pokok</div>
        <div class="salary-value">{{ $job->salary }}</div>

        <ul class="summary-list">
          <li>
            <span>Perusahaan</span>
            <span style="display: inline-flex; align-items: center; justify-content: flex-end; flex-wrap: wrap; gap: 6px;">
              {{ $job->company }}
              <x-verified-badge :user="$job->employer" />
            </span>
          </li>
          <li><span>Lokasi</span><span>{{ $job->location }}</span></li>
          @if ($job->address)
            <li><span>Alamat</span><span>{{ $job->address }}</span></li>
          @endif
          <li><span>Tipe</span><span>{{ $job->job_type }}</span></li>
          @if ($job->education)
            <li><span>Pendidikan</span><span>{{ $job->education }}</span></li>
          @endif
          @if ($job->experience)
            <li><span>Pengalaman</span><span>{{ $job->experience }}</span></li>
          @endif
          <li><span>Ditayangkan</span><span>{{ $job->created_at?->format('d M Y') }}</span></li>
        </ul>

        @include('partials.employer-report', ['report' => $employerReport])

        @if ($alreadyApplied)
          <button type="button" class="btn-main" disabled><i class="fa-solid fa-check"></i> Sudah Dilamar</button>
          <a href="{{ route('employee.dashboard') }}" class="btn-outline">Lihat di Dashboard Pelamar</a>
        @else
          <button type="button" class="btn-main" id="openApplyBtn">Lamar Lowongan Ini</button>
        @endif

        @if ($job->apply_url)
          <a href="{{ $job->apply_url }}" target="_blank" rel="noopener noreferrer" class="btn-outline">
            Buka Situs Karier Resmi <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 11px;"></i>
          </a>
        @endif
      </div>
    </aside>
  </div>

  @if ($related->isNotEmpty())
    <section class="related-wrap">
      <h3>Lowongan Serupa</h3>
      <div class="related-grid">
        @foreach ($related as $item)
          <a href="{{ route('loker.show', $item) }}" class="related-card">
            <div class="rc-company" style="display: flex; align-items: center; flex-wrap: wrap; gap: 6px;">
              <span><i class="fa-solid fa-building"></i> {{ $item->company }}</span>
              <x-verified-badge :user="$item->employer" />
            </div>
            <div class="rc-title">{{ $item->title }}</div>
            <div class="rc-meta">
              <span><i class="fa-solid fa-location-dot"></i> {{ $item->location }}</span>
              <span><i class="fa-solid fa-briefcase"></i> {{ $item->job_type }}</span>
            </div>
          </a>
        @endforeach
      </div>
    </section>
  @endif

  <div class="modal-overlay {{ $errors->any() ? 'show' : '' }}" id="applyModal">
    <div class="modal-box">
      <button type="button" class="modal-close" id="closeApplyBtn" aria-label="Tutup"><i class="fa-solid fa-xmark"></i></button>
      <div style="display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; border-radius: 999px; background: rgba(13, 184, 211, 0.12); color: #065B98; font-size: 11px; font-weight: 700; margin-bottom: 12px;">
        <i class="fa-solid fa-file-signature" style="color: #0DB8D3;"></i> LAMAR PEKERJAAN RESMI
      </div>
      <h3 style="font-family: 'Lato', sans-serif; font-size: 22px; font-weight: 800; color: #193546; margin-bottom: 4px; padding-right: 40px;">{{ $job->title }}</h3>
      <p style="font-size: 13px; color: #546d7a; margin-bottom: 20px;">{{ $job->company }}</p>

      @if ($errors->any())
        <div style="margin-bottom: 14px; padding: 10px 14px; border-radius: 10px; background: rgba(220, 38, 38, 0.08); border: 1px solid rgba(220, 38, 38, 0.3); color: #b91c1c; font-size: 12.5px; font-weight: 500;">
          {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ route('loker.apply', $job) }}" enctype="multipart/form-data">
        @csrf
        <div>
          <label for="applicantName">Nama Lengkap</label>
          <input type="text" id="applicantName" name="name" value="{{ old('name', auth()->user()->name) }}" required placeholder="Contoh: Budi Santoso">
        </div>
        <div>
          <label for="applicantEmail">Email Aktif</label>
          <input type="email" id="applicantEmail" name="email" value="{{ old('email', auth()->user()->email) }}" required placeholder="budi.santoso@email.com">
        </div>
        <div>
          <label for="applicantPhone">Nomor WhatsApp</label>
          <input type="tel" id="applicantPhone" name="phone" value="{{ old('phone', $cvProfile?->data['phone'] ?? '') }}" required placeholder="0812-XXXX-XXXX">
        </div>
        @if ($cvProfile)
          @php $selectedCvSource = old('cv_source', 'ats'); @endphp
          <div style="display: flex; flex-direction: column; gap: 10px;">
            <label style="margin-bottom: 0;">Pilih CV untuk Lamaran</label>
            <label style="display: flex; align-items: flex-start; gap: 10px; padding: 11px 14px; border-radius: 12px; border: 1.5px solid #0DB8D3; background: #F2F9FC; cursor: pointer; margin-bottom: 0;">
              <input type="radio" name="cv_source" value="ats" @checked($selectedCvSource === 'ats') style="margin-top: 3px; accent-color: #065B98;">
              <span style="font-size: 12.5px; color: #193546; line-height: 1.45; font-weight: 400;">
                <strong>Gunakan CV ATS Tersimpan</strong> ({{ $cvProfile->data['name'] ?? auth()->user()->name }})
                <span style="display: block; font-size: 11.5px; color: #546d7a; margin-top: 2px;">PDF ATS dibuat otomatis saat lamaran dikirim. @if (auth()->user()->isMember())<a href="{{ route('employee.cv.builder') }}" style="color: #065B98; font-weight: 600;">Edit CV ATS &rarr;</a>@endif</span>
              </span>
            </label>
            <label style="display: flex; align-items: center; gap: 10px; padding: 10px 14px; border-radius: 12px; border: 1.5px solid #d9e7ef; background: #ffffff; cursor: pointer; margin-bottom: 0;">
              <input type="radio" name="cv_source" value="upload" @checked($selectedCvSource === 'upload') style="accent-color: #065B98;">
              <span style="font-size: 12.5px; color: #193546; font-weight: 600;">Upload File CV Sendiri (PDF, maks. 5 MB)</span>
            </label>
            <div id="cvUploadWrap" style="display: {{ $selectedCvSource === 'upload' ? 'block' : 'none' }};">
              <input type="file" id="applicantCv" name="cv" @required($selectedCvSource === 'upload') accept=".pdf">
            </div>
          </div>
        @else
          <div>
            <input type="hidden" name="cv_source" value="upload">
            <label for="applicantCv">Upload CV / Portofolio (PDF, maks. 5 MB)</label>
            <input type="file" id="applicantCv" name="cv" required accept=".pdf">
            @if (auth()->user()->isMember())
              <a href="{{ route('employee.cv.builder') }}" style="display: inline-block; margin-top: 8px; font-size: 12px; font-weight: 600; color: #065B98; text-decoration: none;">
                <i class="fa-solid fa-wand-magic-sparkles" style="color: #0DB8D3;"></i> Belum punya CV? Buat CV ATS otomatis &rarr;
              </a>
            @else
              <a href="{{ route('member.index') }}" style="display: inline-block; margin-top: 8px; font-size: 12px; font-weight: 600; color: #065B98; text-decoration: none;">
                <i class="fa-solid fa-wand-magic-sparkles" style="color: #0DB8D3;"></i> Belum punya CV? Jadi member untuk membuat CV ATS &rarr;
              </a>
            @endif
          </div>
        @endif
        <label style="display: flex; align-items: flex-start; gap: 10px; font-size: 12px; font-weight: 400; color: #193546; line-height: 1.5; cursor: pointer; margin-bottom: 0;">
          <input type="checkbox" name="consent" value="1" required @checked(old('consent')) style="margin-top: 3px; accent-color: #065B98;">
          <span>Saya menyetujui RIPKI memproses data saya (nama, email, nomor WhatsApp, dan CV) serta membagikannya kepada perusahaan pemilik lowongan ini untuk keperluan rekrutmen, sesuai <a href="{{ route('privacy') }}" target="_blank" rel="noopener" style="color: #065B98; font-weight: 600;">Kebijakan Privasi</a>.</span>
        </label>
        <button type="submit" class="btn-main" style="margin-top: 6px;">Kirim Lamaran Sekarang &rarr;</button>
      </form>
    </div>
  </div>

  <script>
    const applyModal = document.getElementById('applyModal');
    const openApplyBtn = document.getElementById('openApplyBtn');
    const closeApplyBtn = document.getElementById('closeApplyBtn');

    function openModal() { applyModal.classList.add('show'); }
    function closeModal() { applyModal.classList.remove('show'); }

    if (openApplyBtn) openApplyBtn.addEventListener('click', openModal);
    closeApplyBtn.addEventListener('click', closeModal);
    applyModal.addEventListener('click', (e) => {
      if (e.target === applyModal) closeModal();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeModal();
    });

    const cvSourceRadios = document.querySelectorAll('input[name="cv_source"][type="radio"]');
    const cvUploadWrap = document.getElementById('cvUploadWrap');
    const cvFileInput = document.getElementById('applicantCv');
    function syncCvSource() {
      const selected = document.querySelector('input[name="cv_source"][type="radio"]:checked');
      if (!selected || !cvUploadWrap || !cvFileInput) return;
      const isUpload = selected.value === 'upload';
      cvUploadWrap.style.display = isUpload ? 'block' : 'none';
      cvFileInput.required = isUpload;
      if (!isUpload) cvFileInput.value = '';
    }
    cvSourceRadios.forEach((radio) => radio.addEventListener('change', syncCvSource));
    syncCvSource();
  </script>

  <x-footer />
</body>
</html>
