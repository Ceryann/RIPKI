<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Profil Pelamar — RIPKI Karier Indonesia</title>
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

    html { overflow-x: clip; }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--bg-light);
      color: var(--text-dark);
      min-height: 100vh;
      overflow-x: clip;
      -webkit-font-smoothing: antialiased;
    }

    .prof-hero {
      background:
        radial-gradient(circle at 82% 24%, rgba(13, 184, 211, 0.45) 0%, rgba(27, 127, 220, 0.22) 38%, transparent 70%),
        linear-gradient(180deg, #193546 0%, #065B98 38%, #1B7FDC 68%, #9CE3F0 88%, #F4F9FC 100%);
      color: #ffffff;
      padding: 136px 24px 86px;
    }

    .prof-hero-inner {
      max-width: 980px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      gap: 20px;
      flex-wrap: wrap;
    }

    .prof-avatar-lg {
      width: 84px;
      height: 84px;
      border-radius: 50%;
      background: linear-gradient(135deg, #0DB8D3 0%, #1B7FDC 100%);
      color: #ffffff;
      font-family: 'Lato', sans-serif;
      font-size: 28px;
      font-weight: 900;
      display: grid;
      place-items: center;
      border: 3px solid rgba(255, 255, 255, 0.45);
      box-shadow: 0 10px 26px rgba(13, 184, 211, 0.35);
      overflow: hidden;
      flex-shrink: 0;
    }

    .prof-avatar-lg img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .prof-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 6px 14px;
      border-radius: 999px;
      background: rgba(13, 184, 211, 0.22);
      border: 1px solid rgba(13, 184, 211, 0.6);
      font-family: 'Lato', sans-serif;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: .08em;
      text-transform: uppercase;
      color: #dff9fd;
      margin-bottom: 8px;
    }

    .prof-hero h1 {
      font-family: 'Lato', sans-serif;
      font-size: clamp(24px, 3.4vw, 36px);
      font-weight: 900;
      line-height: 1.18;
      text-shadow: 0 4px 16px rgba(25, 53, 70, 0.25);
    }

    .prof-hero-sub { font-size: 13.5px; color: #e2f5fb; margin-top: 5px; max-width: 660px; }

    .prof-container {
      max-width: 980px;
      margin: -45px auto 0;
      padding: 0 24px 90px;
      position: relative;
      z-index: 10;
    }

    .card {
      background: #ffffff;
      border: 1px solid var(--border);
      border-radius: 22px;
      padding: 28px;
      margin-bottom: 24px;
      box-shadow: 0 10px 28px -8px rgba(25, 53, 70, 0.08);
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
      font-size: 20px;
      font-weight: 800;
      color: var(--arctic-royal);
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .card-sub { font-size: 13px; color: var(--muted); margin-top: 4px; line-height: 1.6; }

    .alert {
      padding: 12px 16px;
      border-radius: 12px;
      font-size: 13px;
      font-weight: 500;
      margin-bottom: 18px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .alert-success { background: rgba(16, 135, 91, 0.1); border: 1px solid rgba(16, 135, 91, 0.35); color: #0e724d; }
    .alert-error { background: rgba(185, 28, 28, 0.08); border: 1px solid rgba(185, 28, 28, 0.3); color: #991b1b; }

    .form-grid-2 {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 14px;
    }

    .form-group { margin-bottom: 15px; }
    .form-group label {
      display: block;
      font-size: 12px;
      font-weight: 600;
      color: var(--arctic-slate);
      margin-bottom: 6px;
    }
    .form-group input[type="text"],
    .form-group input[type="email"],
    .form-group input[type="url"],
    .form-group input[type="file"],
    .form-group textarea {
      width: 100%;
      padding: 11px 14px;
      border-radius: 12px;
      border: 1.5px solid #cfe0ec;
      background: #F6FAFC;
      font-family: 'Poppins', sans-serif;
      font-size: 13px;
      color: var(--text-dark);
      outline: none;
      transition: border-color .2s, background .2s;
    }
    .form-group textarea { min-height: 92px; resize: vertical; line-height: 1.6; }
    .form-group input:focus, .form-group textarea:focus { border-color: var(--arctic-cyan); background: #ffffff; }
    .form-group input[readonly] { background: #edf4f8; color: var(--muted); cursor: not-allowed; }
    .field-error { font-size: 11.5px; color: #b91c1c; margin-top: 5px; }
    .field-hint { font-size: 11.5px; color: var(--muted); margin-top: 5px; }

    .photo-upload-row {
      display: flex;
      align-items: center;
      gap: 18px;
      flex-wrap: wrap;
      padding: 16px;
      border-radius: 16px;
      background: #F6FAFC;
      border: 1px dashed #b9d4e6;
      margin-bottom: 18px;
    }

    .photo-preview {
      width: 72px;
      height: 72px;
      border-radius: 50%;
      background: linear-gradient(135deg, #065B98, #0DB8D3);
      color: #ffffff;
      font-family: 'Lato', sans-serif;
      font-size: 22px;
      font-weight: 900;
      display: grid;
      place-items: center;
      overflow: hidden;
      flex-shrink: 0;
    }
    .photo-preview img { width: 100%; height: 100%; object-fit: cover; display: block; }

    .repeater-list { display: grid; gap: 14px; margin-bottom: 14px; }
    .repeater-item {
      padding: 16px;
      border-radius: 16px;
      background: #F6FAFC;
      border: 1px solid var(--border);
      position: relative;
    }
    .repeater-item-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 12px;
    }
    .repeater-item-label {
      font-size: 12px;
      font-weight: 700;
      color: var(--arctic-royal);
      text-transform: uppercase;
      letter-spacing: .04em;
    }

    .skill-chips {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-top: 10px;
    }
    .skill-chip {
      display: inline-flex;
      align-items: center;
      padding: 5px 12px;
      border-radius: 999px;
      background: rgba(13, 184, 211, 0.14);
      color: var(--arctic-royal);
      font-size: 12px;
      font-weight: 600;
    }

    .cert-list { display: grid; gap: 12px; margin-bottom: 22px; }
    .cert-item {
      padding: 16px 18px;
      border-radius: 16px;
      background: #F6FAFC;
      border: 1px solid var(--border);
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 14px;
      flex-wrap: wrap;
    }
    .cert-title { font-family: 'Lato', sans-serif; font-size: 16px; font-weight: 800; color: var(--text-dark); }
    .cert-meta { font-size: 12.5px; color: var(--muted); margin-top: 3px; }
    .cert-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

    .btn-primary, .btn-secondary, .btn-danger-sm {
      padding: 11px 20px;
      border: none;
      border-radius: 999px;
      font-family: 'Lato', sans-serif;
      font-size: 13px;
      font-weight: 800;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 7px;
      text-decoration: none;
      transition: transform .15s, box-shadow .15s, background .15s;
    }
    .btn-primary {
      background: linear-gradient(135deg, #065B98 0%, #1B7FDC 60%, #0DB8D3 100%);
      color: #ffffff;
      box-shadow: 0 8px 20px -4px rgba(27, 127, 220, 0.38);
    }
    .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 10px 24px -4px rgba(27, 127, 220, 0.45); }
    .btn-secondary { background: #eaf4fa; color: var(--arctic-royal); }
    .btn-secondary:hover { background: #dcecf7; }
    .btn-danger-sm {
      padding: 7px 13px;
      font-size: 11.5px;
      background: #fee2e2;
      color: #991b1b;
    }
    .btn-danger-sm:hover { background: #fecaca; }

    .divider { height: 1px; background: #e6f0f7; margin: 22px 0; }

    @media (max-width: 768px) {
      .prof-hero { padding: 115px 20px 75px; }
      .form-grid-2 { grid-template-columns: 1fr; }
    }
    @media (max-width: 480px) {
      .prof-container { padding: 0 14px 64px; }
      .card { padding: 20px 18px; }
    }
  </style>
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

  <x-navbar />

  @php
    $experiences = old('experiences', $profile->experiences ?? []);
    if (empty($experiences)) {
        $experiences = [['role' => '', 'company' => '', 'period' => '', 'description' => '']];
    }

    $educations = old('educations', $profile->educations ?? []);
    if (empty($educations)) {
        $educations = [['school' => '', 'degree' => '', 'period' => '', 'description' => '']];
    }

    $skillsList = $profile->skills ?? [];
    $skillsText = old('skills_text', implode(', ', $skillsList));
    $certifications = $profile->certifications ?? [];
    $initials = strtoupper(mb_substr($user->name, 0, 2));
  @endphp

  <section class="prof-hero">
    <div class="prof-hero-inner">
      <div class="prof-avatar-lg">
        @if ($profile->photo_path)
          <img src="{{ route('employee.profile.photo') }}" alt="{{ $user->name }}">
        @else
          {{ $initials }}
        @endif
      </div>
      <div>
        <div class="prof-badge"><i class="fa-regular fa-id-card"></i> Profil Pelamar</div>
        <h1>{{ $user->name }}</h1>
        <p class="prof-hero-sub">
          {{ $profile->bio ?: 'Tambahkan bio singkat agar profil Anda makin menonjol di hadapan rekruter.' }}
        </p>
      </div>
    </div>
  </section>

  <main class="prof-container">
    @if (session('profile_status'))
      <div class="alert alert-success" role="status">
        <i class="fa-solid fa-circle-check"></i> {{ session('profile_status') }}
      </div>
    @endif

    @if ($errors->any())
      <div class="alert alert-error" role="alert">
        <i class="fa-solid fa-circle-exclamation"></i> {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('employee.profile.update') }}" enctype="multipart/form-data">
      @csrf
      @method('PATCH')
      <input type="hidden" name="has_profile_sections" value="1">

      {{-- 1. Foto Profil, Nama, Bio, About --}}
      <section class="card">
        <div class="card-header">
          <div>
            <h2 class="card-title"><i class="fa-regular fa-user"></i> Informasi Dasar &amp; Foto Profil</h2>
            <p class="card-sub">Lengkapi nama, bio singkat, ringkasan tentang diri Anda, dan unggah foto profil.</p>
          </div>
        </div>

        <div class="photo-upload-row">
          <div class="photo-preview" id="photoPreviewBox">
            @if ($profile->photo_path)
              <img src="{{ route('employee.profile.photo') }}" alt="{{ $user->name }}" id="photoPreviewImg">
            @else
              <span id="photoInitialsText">{{ $initials }}</span>
            @endif
          </div>
          <div style="flex: 1; min-width: 220px;">
            <label for="photoInput" style="display: block; font-size: 12.5px; font-weight: 700; color: var(--arctic-royal); margin-bottom: 6px;">
              Unggah Foto Profil (JPG, PNG, WEBP · maks. 2 MB)
            </label>
            <input type="file" id="photoInput" name="photo" accept="image/jpeg,image/png,image/webp">
            @error('photo')
              <div class="field-error">{{ $message }}</div>
            @enderror
          </div>
          @if ($profile->photo_path)
            <button type="submit" form="deletePhotoForm" class="btn-danger-sm" onclick="return confirm('Hapus foto profil saat ini?');">
              <i class="fa-regular fa-trash-can"></i> Hapus Foto
            </button>
          @endif
        </div>

        <div class="form-grid-2">
          <div class="form-group">
            <label for="profileName">Nama Lengkap *</label>
            <input type="text" id="profileName" name="name" value="{{ old('name', $user->name) }}" required maxlength="255">
            @error('name') <div class="field-error">{{ $message }}</div> @enderror
          </div>
          <div class="form-group">
            <label for="profileEmail">Alamat Email</label>
            <input type="email" id="profileEmail" value="{{ $user->email }}" readonly>
          </div>
        </div>

        <div class="form-group">
          <label for="profileBio">Bio</label>
          <input type="text" id="profileBio" name="bio" value="{{ old('bio', $profile->bio) }}" maxlength="255" placeholder="Contoh: Full-Stack Web Developer · Laravel &amp; React">
          @error('bio') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group" style="margin-bottom: 0;">
          <label for="profileAbout">About</label>
          <textarea id="profileAbout" name="about" maxlength="3000" placeholder="Ceritakan secara singkat latar belakang, minat karier, dan pencapaian utama Anda...">{{ old('about', $profile->about) }}</textarea>
          @error('about') <div class="field-error">{{ $message }}</div> @enderror
        </div>
      </section>

      {{-- 2. Experience --}}
      <section class="card">
        <div class="card-header">
          <div>
            <h2 class="card-title"><i class="fa-solid fa-briefcase"></i> Experience</h2>
            <p class="card-sub">Riwayat pengalaman kerja, magang, atau proyek relevan.</p>
          </div>
          <button type="button" class="btn-secondary" id="addExperienceBtn">
            <i class="fa-solid fa-plus"></i> Tambah Experience
          </button>
        </div>

        <div class="repeater-list" id="experienceList">
          @foreach ($experiences as $idx => $exp)
            <div class="repeater-item">
              <div class="repeater-item-head">
                <span class="repeater-item-label">Pengalaman #{{ $idx + 1 }}</span>
                <button type="button" class="btn-danger-sm remove-row-btn"><i class="fa-solid fa-xmark"></i> Hapus</button>
              </div>
              <div class="form-grid-2">
                <div class="form-group">
                  <label>Posisi / Jabatan</label>
                  <input type="text" name="experiences[{{ $idx }}][role]" value="{{ $exp['role'] ?? '' }}" placeholder="Contoh: Backend Developer">
                </div>
                <div class="form-group">
                  <label>Perusahaan / Organisasi</label>
                  <input type="text" name="experiences[{{ $idx }}][company]" value="{{ $exp['company'] ?? '' }}" placeholder="Contoh: PT Teknologi Nusantara">
                </div>
              </div>
              <div class="form-group">
                <label>Periode</label>
                <input type="text" name="experiences[{{ $idx }}][period]" value="{{ $exp['period'] ?? '' }}" placeholder="Contoh: Jan 2024 - Sekarang">
              </div>
              <div class="form-group" style="margin-bottom: 0;">
                <label>Deskripsi</label>
                <textarea name="experiences[{{ $idx }}][description]" placeholder="Tanggung jawab utama dan pencapaian...">{{ $exp['description'] ?? '' }}</textarea>
              </div>
            </div>
          @endforeach
        </div>
      </section>

      {{-- 3. Education --}}
      <section class="card">
        <div class="card-header">
          <div>
            <h2 class="card-title"><i class="fa-solid fa-graduation-cap"></i> Education</h2>
            <p class="card-sub">Riwayat pendidikan formal maupun bootcamp.</p>
          </div>
          <button type="button" class="btn-secondary" id="addEducationBtn">
            <i class="fa-solid fa-plus"></i> Tambah Education
          </button>
        </div>

        <div class="repeater-list" id="educationList">
          @foreach ($educations as $idx => $edu)
            <div class="repeater-item">
              <div class="repeater-item-head">
                <span class="repeater-item-label">Pendidikan #{{ $idx + 1 }}</span>
                <button type="button" class="btn-danger-sm remove-row-btn"><i class="fa-solid fa-xmark"></i> Hapus</button>
              </div>
              <div class="form-grid-2">
                <div class="form-group">
                  <label>Sekolah / Universitas</label>
                  <input type="text" name="educations[{{ $idx }}][school]" value="{{ $edu['school'] ?? '' }}" placeholder="Contoh: Universitas Indonesia">
                </div>
                <div class="form-group">
                  <label>Gelar / Jurusan</label>
                  <input type="text" name="educations[{{ $idx }}][degree]" value="{{ $edu['degree'] ?? '' }}" placeholder="Contoh: S1 Teknik Informatika">
                </div>
              </div>
              <div class="form-group">
                <label>Periode</label>
                <input type="text" name="educations[{{ $idx }}][period]" value="{{ $edu['period'] ?? '' }}" placeholder="Contoh: 2020 - 2024">
              </div>
              <div class="form-group" style="margin-bottom: 0;">
                <label>Catatan / Prestasi</label>
                <textarea name="educations[{{ $idx }}][description]" placeholder="IPK, organisasi, atau tugas akhir...">{{ $edu['description'] ?? '' }}</textarea>
              </div>
            </div>
          @endforeach
        </div>
      </section>

      {{-- 4. Skill --}}
      <section class="card">
        <div class="card-header">
          <div>
            <h2 class="card-title"><i class="fa-solid fa-screwdriver-wrench"></i> Skill</h2>
            <p class="card-sub">Tuliskan keahlian Anda dipisahkan dengan tanda koma.</p>
          </div>
        </div>

        <div class="form-group" style="margin-bottom: 0;">
          <label for="skillsTextInput">Daftar Keahlian</label>
          <input type="text" id="skillsTextInput" name="skills_text" value="{{ $skillsText }}" placeholder="Contoh: Laravel, PHP, MySQL, JavaScript, UI/UX, Komunikasi">
          <div class="field-hint">Pisahkan setiap skill dengan koma (maksimal 40 skill).</div>
          <div class="skill-chips" id="skillChipsPreview"></div>
        </div>

        <div class="divider"></div>
        <button type="submit" class="btn-primary">
          <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan Profil
        </button>
      </section>
    </form>

    @if ($profile->photo_path)
      <form id="deletePhotoForm" method="POST" action="{{ route('employee.profile.photo.destroy') }}" style="display: none;">
        @csrf
        @method('DELETE')
      </form>
    @endif

    {{-- 5. Licenses & Certifications (Portofolio Sertifikat) --}}
    <section class="card" id="sertifikat">
      <div class="card-header">
        <div>
          <h2 class="card-title"><i class="fa-solid fa-award"></i> Licenses &amp; Certifications (Portofolio)</h2>
          <p class="card-sub">Tambahkan lisensi atau unggah file sertifikat Anda (PDF / gambar) sebagai portofolio.</p>
        </div>
      </div>

      @if (session('cert_status'))
        <div class="alert alert-success" role="status">
          <i class="fa-solid fa-circle-check"></i> {{ session('cert_status') }}
        </div>
      @endif

      @if ($errors->certification->any())
        <div class="alert alert-error" role="alert">
          <i class="fa-solid fa-circle-exclamation"></i> {{ $errors->certification->first() }}
        </div>
      @endif

      @if (! empty($certifications))
        <div class="cert-list">
          @foreach ($certifications as $cert)
            <div class="cert-item">
              <div>
                <div class="cert-title">{{ $cert['name'] }}</div>
                <div class="cert-meta">
                  {{ $cert['issuer'] }}
                  @if (! empty($cert['issue_date']))
                    &bull; {{ $cert['issue_date'] }}
                  @endif
                </div>
                @if (! empty($cert['credential_url']))
                  <div class="cert-meta">
                    <a href="{{ $cert['credential_url'] }}" target="_blank" rel="noopener noreferrer" style="color: var(--arctic-ocean); font-weight: 600;">
                      <i class="fa-solid fa-arrow-up-right-from-square"></i> Tautan Kredensial
                    </a>
                  </div>
                @endif
              </div>
              <div class="cert-actions">
                @if (! empty($cert['file_path']))
                  <a href="{{ route('employee.profile.certifications.file', $cert['id']) }}" target="_blank" class="btn-secondary" style="padding: 7px 14px; font-size: 12px;">
                    <i class="fa-regular fa-file-lines"></i> Lihat Sertifikat
                  </a>
                @endif
                <form method="POST" action="{{ route('employee.profile.certifications.destroy', $cert['id']) }}" onsubmit="return confirm('Hapus sertifikat ini dari portofolio Anda?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-danger-sm"><i class="fa-regular fa-trash-can"></i> Hapus</button>
                </form>
              </div>
            </div>
          @endforeach
        </div>
      @endif

      <form method="POST" action="{{ route('employee.profile.certifications.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-grid-2">
          <div class="form-group">
            <label for="certName">Nama Lisensi / Sertifikat *</label>
            <input type="text" id="certName" name="cert_name" value="{{ old('cert_name') }}" required maxlength="255" placeholder="Contoh: AWS Certified Cloud Practitioner">
          </div>
          <div class="form-group">
            <label for="certIssuer">Lembaga Penerbit *</label>
            <input type="text" id="certIssuer" name="cert_issuer" value="{{ old('cert_issuer') }}" required maxlength="255" placeholder="Contoh: Amazon Web Services / Dicoding">
          </div>
        </div>

        <div class="form-grid-2">
          <div class="form-group">
            <label for="certIssueDate">Tanggal / Tahun Terbit</label>
            <input type="text" id="certIssueDate" name="cert_issue_date" value="{{ old('cert_issue_date') }}" maxlength="60" placeholder="Contoh: Mei 2025">
          </div>
          <div class="form-group">
            <label for="certUrl">URL Kredensial (Opsional)</label>
            <input type="url" id="certUrl" name="cert_url" value="{{ old('cert_url') }}" maxlength="500" placeholder="https://...">
          </div>
        </div>

        <div class="form-group">
          <label for="certFile">Unggah File Sertifikat (PDF, JPG, PNG, WEBP · maks. 5 MB)</label>
          <input type="file" id="certFile" name="cert_file" accept=".pdf,image/jpeg,image/png,image/webp">
        </div>

        <button type="submit" class="btn-primary">
          <i class="fa-solid fa-cloud-arrow-up"></i> Tambah Sertifikat ke Portofolio
        </button>
      </form>
    </section>
  </main>

  <script>
    (function () {
      // Preview foto profil sebelum disimpan
      var photoInput = document.getElementById('photoInput');
      var previewBox = document.getElementById('photoPreviewBox');
      if (photoInput && previewBox) {
        photoInput.addEventListener('change', function () {
          var file = photoInput.files && photoInput.files[0];
          if (!file) return;
          var reader = new FileReader();
          reader.onload = function (e) {
            previewBox.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
          };
          reader.readAsDataURL(file);
        });
      }

      // Preview chip skill secara langsung
      var skillsInput = document.getElementById('skillsTextInput');
      var chipsBox = document.getElementById('skillChipsPreview');
      function renderSkillChips() {
        if (!skillsInput || !chipsBox) return;
        chipsBox.innerHTML = '';
        skillsInput.value.split(',').forEach(function (raw) {
          var text = raw.trim();
          if (!text) return;
          var chip = document.createElement('span');
          chip.className = 'skill-chip';
          chip.textContent = text;
          chipsBox.appendChild(chip);
        });
      }
      if (skillsInput) {
        skillsInput.addEventListener('input', renderSkillChips);
        renderSkillChips();
      }

      // Dynamic repeater untuk Experience & Education
      function wireRemoveButtons(container) {
        container.querySelectorAll('.remove-row-btn').forEach(function (btn) {
          btn.onclick = function () {
            if (container.children.length > 1) {
              btn.closest('.repeater-item').remove();
            } else {
              btn.closest('.repeater-item').querySelectorAll('input, textarea').forEach(function (el) { el.value = ''; });
            }
          };
        });
      }

      var expList = document.getElementById('experienceList');
      var addExpBtn = document.getElementById('addExperienceBtn');
      var expIdx = expList ? expList.children.length : 0;
      if (expList) wireRemoveButtons(expList);

      if (addExpBtn && expList) {
        addExpBtn.addEventListener('click', function () {
          var i = expIdx++;
          var el = document.createElement('div');
          el.className = 'repeater-item';
          el.innerHTML =
            '<div class="repeater-item-head">' +
              '<span class="repeater-item-label">Pengalaman Baru</span>' +
              '<button type="button" class="btn-danger-sm remove-row-btn"><i class="fa-solid fa-xmark"></i> Hapus</button>' +
            '</div>' +
            '<div class="form-grid-2">' +
              '<div class="form-group"><label>Posisi / Jabatan</label><input type="text" name="experiences[' + i + '][role]" placeholder="Contoh: Backend Developer"></div>' +
              '<div class="form-group"><label>Perusahaan / Organisasi</label><input type="text" name="experiences[' + i + '][company]" placeholder="Contoh: PT Teknologi Nusantara"></div>' +
            '</div>' +
            '<div class="form-group"><label>Periode</label><input type="text" name="experiences[' + i + '][period]" placeholder="Contoh: Jan 2024 - Sekarang"></div>' +
            '<div class="form-group" style="margin-bottom: 0;"><label>Deskripsi</label><textarea name="experiences[' + i + '][description]" placeholder="Tanggung jawab utama dan pencapaian..."></textarea></div>';
          expList.appendChild(el);
          wireRemoveButtons(expList);
        });
      }

      var eduList = document.getElementById('educationList');
      var addEduBtn = document.getElementById('addEducationBtn');
      var eduIdx = eduList ? eduList.children.length : 0;
      if (eduList) wireRemoveButtons(eduList);

      if (addEduBtn && eduList) {
        addEduBtn.addEventListener('click', function () {
          var i = eduIdx++;
          var el = document.createElement('div');
          el.className = 'repeater-item';
          el.innerHTML =
            '<div class="repeater-item-head">' +
              '<span class="repeater-item-label">Pendidikan Baru</span>' +
              '<button type="button" class="btn-danger-sm remove-row-btn"><i class="fa-solid fa-xmark"></i> Hapus</button>' +
            '</div>' +
            '<div class="form-grid-2">' +
              '<div class="form-group"><label>Sekolah / Universitas</label><input type="text" name="educations[' + i + '][school]" placeholder="Contoh: Universitas Indonesia"></div>' +
              '<div class="form-group"><label>Gelar / Jurusan</label><input type="text" name="educations[' + i + '][degree]" placeholder="Contoh: S1 Teknik Informatika"></div>' +
            '</div>' +
            '<div class="form-group"><label>Periode</label><input type="text" name="educations[' + i + '][period]" placeholder="Contoh: 2020 - 2024"></div>' +
            '<div class="form-group" style="margin-bottom: 0;"><label>Catatan / Prestasi</label><textarea name="educations[' + i + '][description]" placeholder="IPK, organisasi, atau tugas akhir..."></textarea></div>';
          eduList.appendChild(el);
          wireRemoveButtons(eduList);
        });
      }
    })();
  </script>

  <x-footer />
</body>
</html>
