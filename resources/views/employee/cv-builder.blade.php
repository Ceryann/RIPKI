<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Pembuat CV ATS — RIPKI Karier Indonesia</title>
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
    :root { --cyan:#0DB8D3; --ocean:#1B7FDC; --royal:#065B98; --slate:#193546; --bg:#F4F9FC; --muted:#557082; --border:#dce9f2; }
    body { font-family:'Poppins',sans-serif; background:var(--bg); color:var(--slate); -webkit-font-smoothing:antialiased; overflow-x:clip; }

    .hero { background: radial-gradient(circle at 82% 24%, rgba(13, 184, 211, 0.45) 0%, rgba(27, 127, 220, 0.22) 38%, transparent 70%), linear-gradient(180deg, #193546 0%, #065B98 38%, #1B7FDC 68%, #9CE3F0 88%, #F4F9FC 100%); color:#fff; padding:136px 24px 90px; }
    .hero-inner, .wrap { max-width:1240px; margin:0 auto; }
    .hero-top { display:flex; align-items:flex-end; justify-content:space-between; gap:16px; flex-wrap:wrap; }
    .badge { display:inline-flex; align-items:center; gap:8px; padding:6px 14px; border-radius:999px; background:rgba(13,184,211,.22); border:1px solid rgba(13,184,211,.6); font-family:'Lato',sans-serif; font-size:11px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:#dff9fd; margin-bottom:10px; }
    .hero h1 { font-family:'Lato',sans-serif; font-size:clamp(26px,3.6vw,38px); font-weight:900; line-height:1.18; }
    .hero p { font-size:14px; color:#e2f5fb; margin-top:8px; max-width:680px; }
    .saved-pill { display:inline-flex; align-items:center; gap:8px; padding:9px 16px; border-radius:999px; background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.35); font-size:12px; font-weight:600; color:#fff; }

    .wrap { padding:0 24px 0; }
    .layout { display:grid; grid-template-columns:1.45fr 1fr; gap:24px; margin-top:-45px; position:relative; z-index:10; align-items:start; }
    .card { background:#fff; border:1px solid var(--border); border-radius:22px; padding:26px; margin-bottom:20px; box-shadow:0 10px 28px -8px rgba(25,53,70,.08); }
    .card h2 { font-family:'Lato',sans-serif; font-size:18px; font-weight:800; color:var(--royal); display:flex; align-items:center; gap:10px; margin-bottom:4px; }
    .card .sub { font-size:12.5px; color:var(--muted); margin-bottom:18px; }

    .grid2 { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
    .field { margin-bottom:14px; }
    .field label { display:block; font-size:12px; font-weight:600; margin-bottom:5px; }
    .field label small { font-weight:400; color:var(--muted); }
    .field input, .field textarea, .field select { width:100%; padding:11px 14px; border-radius:12px; border:1.5px solid #cfe0ec; background:#F6FAFC; font-family:'Poppins',sans-serif; font-size:13px; color:var(--slate); outline:none; transition:border-color .2s, background .2s; }
    .field textarea { min-height:90px; resize:vertical; line-height:1.6; }
    .field input:focus, .field textarea:focus, .field select:focus { border-color:var(--cyan); background:#fff; }
    .field.has-error input, .field.has-error textarea, .field.has-error select { border-color:#dc2626; background:#fff8f8; }
    .field-error { font-size:11.5px; color:#b91c1c; margin-top:4px; }

    .repeat-item { border:1.5px dashed #bcd6e6; border-radius:16px; padding:16px; margin-bottom:14px; background:#fbfdfe; }
    .repeat-head { display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; font-size:12px; font-weight:700; color:var(--royal); }
    .btn-remove { border:none; background:transparent; color:#c92a42; font-size:12px; font-weight:600; cursor:pointer; }
    .btn-add { border:1.5px solid var(--royal); background:#fff; color:var(--royal); font-family:'Lato',sans-serif; font-weight:700; font-size:12.5px; padding:9px 18px; border-radius:999px; cursor:pointer; transition:background .15s, color .15s; }
    .btn-add:hover { background:var(--royal); color:#fff; }

    .side { position:sticky; top:96px; display:flex; flex-direction:column; gap:18px; }
    .preview-card { background:#fff; border:1px solid var(--border); border-radius:22px; padding:20px; box-shadow:0 10px 28px -8px rgba(25,53,70,.08); }
    .preview-head { display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; gap:8px; }
    .preview-label { display:inline-flex; align-items:center; gap:6px; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.08em; color:var(--cyan); }
    .preview-paper { background:#fff; border:1px solid #d7e4ee; border-radius:10px; padding:18px 20px; font-family:Helvetica, Arial, sans-serif; color:#111; font-size:11px; line-height:1.45; max-height:460px; overflow-y:auto; box-shadow:inset 0 0 0 1px rgba(25,53,70,.03); }
    .pv-name { font-size:16px; font-weight:700; color:#111; }
    .pv-headline { font-size:11.5px; color:#333; margin-top:2px; }
    .pv-contact { font-size:10px; color:#444; margin-top:3px; word-break:break-word; }
    .pv-sec-title { font-size:10.5px; font-weight:700; text-transform:uppercase; letter-spacing:.8px; border-bottom:1px solid #111; padding-bottom:2px; margin:11px 0 5px; }
    .pv-item { margin-bottom:7px; }
    .pv-role { font-weight:700; }
    .pv-meta { font-size:10px; color:#444; }
    .pv-list { margin:3px 0 0 15px; padding:0; }
    .pv-list li { margin-bottom:2px; }
    .pv-empty { color:#7a909e; font-style:italic; font-size:11px; padding:8px 0; }

    .tips { background:linear-gradient(135deg,#193546,#065B98); color:#fff; border-radius:20px; padding:22px; }
    .tips h3 { font-family:'Lato',sans-serif; font-size:15px; margin-bottom:10px; }
    .tips ul { list-style:none; display:flex; flex-direction:column; gap:9px; font-size:12px; color:#dff9fd; line-height:1.5; }
    .tips li i { color:var(--cyan); margin-right:6px; }

    .actionbar { position:sticky; bottom:0; z-index:90; margin-top:20px; background:rgba(255,255,255,.96); backdrop-filter:blur(12px); border:1px solid var(--border); border-bottom:none; border-radius:18px 18px 0 0; box-shadow:0 -8px 24px -12px rgba(25,53,70,.14); padding:12px 24px calc(12px + env(safe-area-inset-bottom)); }
    .actionbar-inner { max-width:1240px; margin:0 auto; display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; }
    .actionbar-note { font-size:12px; color:var(--muted); }
    .actionbar-btns { display:flex; gap:10px; flex-wrap:wrap; margin-left:auto; }
    .btn { padding:11px 20px; border-radius:999px; font-family:'Lato',sans-serif; font-weight:800; font-size:13px; cursor:pointer; border:1.5px solid transparent; display:inline-flex; align-items:center; gap:8px; transition:transform .15s, background .15s, color .15s; }
    .btn-ghost { background:#fff; border-color:#cfe0ec; color:var(--muted); }
    .btn-ghost:hover { border-color:var(--royal); color:var(--royal); }
    .btn-outline { background:#fff; border-color:var(--royal); color:var(--royal); }
    .btn-outline:hover { background:var(--royal); color:#fff; }
    .btn-primary { background:linear-gradient(135deg,#065B98,#1B7FDC 60%,#0DB8D3); color:#fff; box-shadow:0 8px 20px -4px rgba(27,127,220,.38); }
    .btn-primary:hover { transform:translateY(-1px); }

    .alert { padding:12px 15px; border-radius:12px; font-size:12.5px; font-weight:600; margin-bottom:16px; display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap; }
    .alert-success { background:rgba(16,135,91,.1); border:1px solid rgba(16,135,91,.35); color:#0e724d; }
    .alert-error { background:rgba(220,38,38,.08); border:1px solid rgba(220,38,38,.3); color:#b91c1c; }

    .import-banner { background:#fff; border:1px solid #cde6f5; border-radius:18px; padding:16px 20px; margin-bottom:18px; display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap; box-shadow:0 8px 20px -10px rgba(6,91,152,.12); }
    .import-banner-info { display:flex; align-items:center; gap:12px; flex:1; min-width:220px; }
    .import-banner-icon { width:40px; height:40px; border-radius:12px; background:rgba(13,184,211,.12); color:var(--royal); display:flex; align-items:center; justify-content:center; font-size:16px; flex-shrink:0; }
    .import-banner-title { font-family:'Lato',sans-serif; font-size:14px; font-weight:800; color:var(--royal); }
    .import-banner-desc { font-size:12px; color:var(--muted); margin-top:2px; line-height:1.45; }
    .btn-import { padding:10px 18px; border-radius:999px; border:1.5px solid var(--royal); background:#fff; color:var(--royal); font-family:'Lato',sans-serif; font-weight:800; font-size:12.5px; cursor:pointer; display:inline-flex; align-items:center; gap:7px; text-decoration:none; white-space:nowrap; transition:background .15s, color .15s; }
    .btn-import:hover { background:var(--royal); color:#fff; }

    @media (max-width:992px) {
      .layout { grid-template-columns:1fr; } .side { position:static; }
      .hero { padding:115px 20px 80px; } .grid2 { grid-template-columns:1fr; }
      .actionbar-note { display:none; }
    }
  </style>
</head>
<body>

  <x-navbar />

  <section class="hero">
    <div class="hero-inner">
      <div class="hero-top">
        <div>
          <div class="badge"><i class="fa-solid fa-wand-magic-sparkles"></i> Pembuat CV Otomatis</div>
          <h1>Buat CV ATS Profesional dalam Hitungan Menit</h1>
          <p>Isi data penting Anda, RIPKI menyusunnya otomatis menjadi CV satu kolom yang mudah dibaca sistem ATS dan siap dipakai langsung melamar di Bursa Lowongan.</p>
        </div>
        @if ($hasSavedCv)
          <div class="saved-pill">
            <i class="fa-solid fa-circle-check" style="color:#6ee7b7;"></i>
            CV ATS tersimpan{{ $savedAt ? ' · '.$savedAt->diffForHumans() : '' }}
          </div>
        @endif
      </div>
    </div>
  </section>

  <main class="wrap">
    <form id="cvForm" method="POST" action="{{ route('employee.cv.save') }}">
      @csrf
      <div class="layout">
        <div>
          @if (session('cv_status'))
            <div class="alert alert-success">
              <span><i class="fa-solid fa-circle-check"></i> {{ session('cv_status') }}</span>
              <a href="{{ route('loker') }}" style="color:#0e724d; font-weight:700; text-decoration:underline;">Gunakan di Bursa Lowongan &rarr;</a>
            </div>
          @endif
          @if (session('cv_import_status'))
            <div class="alert alert-success">
              <span><i class="fa-solid fa-file-import"></i> {{ session('cv_import_status') }}</span>
            </div>
          @endif
          @if (session('cv_import_error'))
            <div class="alert alert-error">
              <span><i class="fa-solid fa-circle-exclamation"></i> {{ session('cv_import_error') }}</span>
              <a href="{{ route('employee.profile.show') }}" style="color:#b91c1c; font-weight:700; text-decoration:underline;">Buka Profil &rarr;</a>
            </div>
          @endif
          @if ($errors->any())
            <div class="alert alert-error">
              <span><i class="fa-solid fa-circle-exclamation"></i> {{ $errors->first() }}</span>
            </div>
          @endif

          <div class="import-banner">
            <div class="import-banner-info">
              <div class="import-banner-icon"><i class="fa-solid fa-user-check"></i></div>
              <div>
                <div class="import-banner-title">Impor Data dari Profil Pelamar</div>
                <div class="import-banner-desc">
                  @if ($hasProfileData)
                    Salin otomatis nama, posisi, ringkasan, pengalaman, pendidikan, keahlian, dan sertifikasi dari Profil Anda ke formulir ini.
                  @else
                    Anda belum mengisi data di halaman Profil. Lengkapi Profil sekali, lalu impor kapan saja ke CV ATS.
                  @endif
                </div>
              </div>
            </div>
            @if ($hasProfileData)
              <button type="submit" class="btn-import" formaction="{{ route('employee.cv.import-profile') }}" formtarget="_self" formnovalidate>
                <i class="fa-solid fa-file-import"></i> Impor dari Profil
              </button>
            @else
              <a href="{{ route('employee.profile.show') }}" class="btn-import">
                <i class="fa-regular fa-user"></i> Lengkapi Profil
              </a>
            @endif
          </div>

          <section class="card">
            <h2><i class="fa-regular fa-id-card"></i> Data Diri</h2>
            <p class="sub">Informasi kontak yang akan tampil di bagian atas CV.</p>
            <div class="grid2">
              <div class="field @error('name') has-error @enderror"><label>Nama Lengkap *</label>
                <input type="text" name="name" required maxlength="100" value="{{ old('name', $data['name'] ?? '') }}">
                @error('name') <div class="field-error">{{ $message }}</div> @enderror
              </div>
              <div class="field @error('headline') has-error @enderror"><label>Posisi yang Dituju <small>(opsional)</small></label>
                <input type="text" name="headline" maxlength="100" placeholder="Contoh: Backend Developer" value="{{ old('headline', $data['headline'] ?? '') }}">
                @error('headline') <div class="field-error">{{ $message }}</div> @enderror
              </div>
              <div class="field @error('email') has-error @enderror"><label>Email *</label>
                <input type="email" name="email" required maxlength="150" value="{{ old('email', $data['email'] ?? '') }}">
                @error('email') <div class="field-error">{{ $message }}</div> @enderror
              </div>
              <div class="field @error('phone') has-error @enderror"><label>No. HP / WhatsApp *</label>
                <input type="tel" name="phone" required maxlength="30" placeholder="0812-XXXX-XXXX" value="{{ old('phone', $data['phone'] ?? '') }}">
                @error('phone') <div class="field-error">{{ $message }}</div> @enderror
              </div>
              <div class="field"><label>Kota Domisili</label>
                <input type="text" name="city" maxlength="100" placeholder="Surabaya, Jawa Timur" value="{{ old('city', $data['city'] ?? '') }}">
              </div>
              <div class="field"><label>LinkedIn / Portofolio <small>(opsional)</small></label>
                <input type="text" name="linkedin" maxlength="200" placeholder="linkedin.com/in/namaanda" value="{{ old('linkedin', $data['linkedin'] ?? '') }}">
              </div>
            </div>
          </section>

          <section class="card">
            <h2><i class="fa-solid fa-align-left"></i> Ringkasan Profesional</h2>
            <p class="sub">2–4 kalimat tentang keahlian utama, pengalaman, dan tujuan karier Anda.</p>
            <div class="field @error('summary') has-error @enderror">
              <textarea name="summary" maxlength="800" placeholder="Mahasiswa Teknik Informatika dengan pengalaman membangun aplikasi web memakai Laravel dan MySQL...">{{ old('summary', $data['summary'] ?? '') }}</textarea>
              @error('summary') <div class="field-error">{{ $message }}</div> @enderror
            </div>
          </section>

          <section class="card">
            <h2><i class="fa-solid fa-briefcase"></i> Pengalaman Kerja / Magang / Proyek</h2>
            <p class="sub">Tulis pencapaian satu per baris, awali dengan kata kerja dan sertakan angka bila ada.</p>
            <div id="expList"></div>
            <button type="button" class="btn-add" id="addExp"><i class="fa-solid fa-plus"></i> Tambah Pengalaman</button>
          </section>

          <section class="card">
            <h2><i class="fa-solid fa-graduation-cap"></i> Pendidikan</h2>
            <p class="sub">Urutkan dari yang terbaru.</p>
            <div id="eduList"></div>
            <button type="button" class="btn-add" id="addEdu"><i class="fa-solid fa-plus"></i> Tambah Pendidikan</button>
          </section>

          <section class="card">
            <h2><i class="fa-solid fa-screwdriver-wrench"></i> Keahlian, Sertifikasi &amp; Bahasa</h2>
            <p class="sub">Pisahkan keahlian dan bahasa dengan koma, sertifikasi satu per baris.</p>
            <div class="field"><label>Keahlian</label>
              <textarea name="skills" maxlength="600" placeholder="Laravel, PHP, MySQL, JavaScript, Git, REST API">{{ old('skills', $data['skills'] ?? '') }}</textarea></div>
            <div class="field"><label>Sertifikasi <small>(opsional)</small></label>
              <textarea name="certifications" maxlength="600" placeholder="Belajar Dasar Pemrograman Web - Dicoding (2025)">{{ old('certifications', $data['certifications'] ?? '') }}</textarea></div>
            <div class="grid2">
              <div class="field"><label>Bahasa</label>
                <input type="text" name="languages" maxlength="300" placeholder="Indonesia (Native), Inggris (Menengah)" value="{{ old('languages', $data['languages'] ?? '') }}"></div>
              <div class="field"><label>Bahasa Judul Bagian CV</label>
                <select name="lang">
                  <option value="id" @selected(old('lang', $data['lang'] ?? 'id') === 'id')>Indonesia (Pengalaman Kerja, Pendidikan)</option>
                  <option value="en" @selected(old('lang', $data['lang'] ?? 'id') === 'en')>English (Work Experience, Education)</option>
                </select></div>
            </div>
          </section>
        </div>

        <aside class="side">
          <div class="preview-card">
            <div class="preview-head">
              <span class="preview-label"><i class="fa-solid fa-file-lines"></i> Pratinjau Langsung CV ATS</span>
              <span style="font-size:11px; color:var(--muted);">Format A4 · 1 Kolom</span>
            </div>
            <div class="preview-paper" id="cvPreview" aria-live="polite"></div>
          </div>

          <div class="tips">
            <h3><i class="fa-solid fa-lightbulb" style="color:#0DB8D3;"></i> Tips Lolos ATS</h3>
            <ul>
              <li><i class="fa-solid fa-check"></i> CV dibuat satu kolom tanpa tabel, foto, atau ikon agar terbaca sempurna oleh sistem ATS.</li>
              <li><i class="fa-solid fa-check"></i> Gunakan kata kunci dari deskripsi lowongan pada ringkasan dan keahlian.</li>
              <li><i class="fa-solid fa-check"></i> Tulis pencapaian terukur, misalnya "Menurunkan waktu loading 40%".</li>
              <li><i class="fa-solid fa-check"></i> Gunakan format tanggal konsisten, misalnya "Jan 2024". Kosongkan tanggal akhir bila masih berjalan.</li>
              <li><i class="fa-solid fa-check"></i> Setelah disimpan, CV ATS bisa langsung dipakai saat melamar di Bursa Lowongan.</li>
            </ul>
          </div>
        </aside>
      </div>

      <div class="actionbar">
        <div class="actionbar-inner">
          <span class="actionbar-note"><i class="fa-solid fa-shield-halved" style="color:var(--cyan);"></i> Data otomatis tersimpan saat Pratinjau / Unduh PDF.</span>
          <div class="actionbar-btns">
            <button type="submit" class="btn btn-ghost" formtarget="_self"><i class="fa-regular fa-floppy-disk"></i> Simpan Data</button>
            <button type="submit" class="btn btn-outline" formaction="{{ route('employee.cv.pdf') }}" formtarget="_blank"><i class="fa-regular fa-eye"></i> Pratinjau PDF</button>
            <button type="submit" class="btn btn-primary" formaction="{{ route('employee.cv.pdf') }}" formtarget="_self" name="download" value="1"><i class="fa-solid fa-download"></i> Unduh CV (PDF)</button>
          </div>
        </div>
      </div>
    </form>
  </main>

  @php
    $initialExperiences = array_values((array) old('experiences', $data['experiences'] ?? []));
    $initialEducations = array_values((array) old('educations', $data['educations'] ?? []));
  @endphp

  <script>
    const initial = {
      exp: @js($initialExperiences),
      edu: @js($initialEducations),
    };

    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    let uid = 0;

    function field(label, name, value, attrs = '') {
      return `<div class="field"><label>${label}</label><input type="text" name="${name}" value="${esc(value)}" ${attrs}></div>`;
    }

    function expRow(r = {}) {
      const i = uid++, p = `experiences[${i}]`;
      return `<div class="repeat-item" data-group="exp">
        <div class="repeat-head"><span>Pengalaman</span><button type="button" class="btn-remove"><i class="fa-regular fa-trash-can"></i> Hapus</button></div>
        <div class="grid2">
          ${field('Jabatan', p + '[title]', r.title, 'data-f="title" placeholder="Web Developer Intern"')}
          ${field('Perusahaan / Organisasi', p + '[company]', r.company, 'data-f="company" placeholder="PT Contoh Teknologi"')}
          ${field('Lokasi', p + '[location]', r.location, 'data-f="location" placeholder="Surabaya"')}
          <div class="grid2">
            ${field('Mulai', p + '[start]', r.start, 'data-f="start" placeholder="Jan 2024"')}
            ${field('Selesai', p + '[end]', r.end, 'data-f="end" placeholder="Kosong = sekarang"')}
          </div>
        </div>
        <div class="field"><label>Tugas &amp; Pencapaian <small>(satu per baris)</small></label>
          <textarea name="${p}[bullets]" data-f="bullets" placeholder="Membangun fitur lamaran kerja dengan Laravel&#10;Mengoptimalkan query sehingga halaman 40% lebih cepat">${esc(r.bullets)}</textarea></div>
      </div>`;
    }

    function eduRow(r = {}) {
      const i = uid++, p = `educations[${i}]`;
      return `<div class="repeat-item" data-group="edu">
        <div class="repeat-head"><span>Pendidikan</span><button type="button" class="btn-remove"><i class="fa-regular fa-trash-can"></i> Hapus</button></div>
        <div class="grid2">
          ${field('Jenjang &amp; Jurusan', p + '[degree]', r.degree, 'data-f="degree" placeholder="S1 Teknik Informatika"')}
          ${field('Institusi', p + '[school]', r.school, 'data-f="school" placeholder="Universitas Negeri Surabaya"')}
          <div class="grid2">
            ${field('Mulai', p + '[start]', r.start, 'data-f="start" placeholder="2025"')}
            ${field('Selesai', p + '[end]', r.end, 'data-f="end" placeholder="2029"')}
          </div>
          ${field('IPK <small>(opsional)</small>', p + '[gpa]', r.gpa, 'data-f="gpa" placeholder="3.80 / 4.00"')}
        </div>
      </div>`;
    }

    const form = document.getElementById('cvForm');
    const expList = document.getElementById('expList');
    const eduList = document.getElementById('eduList');
    const previewEl = document.getElementById('cvPreview');

    const renderRows = (box, rows, fn) => (rows.length ? rows : [{}]).forEach(r => box.insertAdjacentHTML('beforeend', fn(r)));
    renderRows(expList, initial.exp, expRow);
    renderRows(eduList, initial.edu, eduRow);

    function el(tag, cls, text) {
      const node = document.createElement(tag);
      if (cls) node.className = cls;
      if (text !== undefined && text !== null) node.textContent = text;
      return node;
    }

    function val(name) {
      const input = form.querySelector(`[name="${name}"]`);
      return input ? input.value.trim() : '';
    }

    function splitLines(text) {
      return text.split(/\r?\n/).map(l => l.trim().replace(/^[-*•·]+\s*/, '')).filter(Boolean);
    }

    function splitCsv(text) {
      return text.split(/[,\n]/).map(s => s.trim()).filter(Boolean);
    }

    function updatePreview() {
      const en = val('lang') === 'en';
      const labels = en
        ? { summary: 'Professional Summary', exp: 'Work Experience', edu: 'Education', skills: 'Skills', cert: 'Certifications', lang: 'Languages', gpa: 'GPA', present: 'Present' }
        : { summary: 'Ringkasan Profesional', exp: 'Pengalaman Kerja', edu: 'Pendidikan', skills: 'Keahlian', cert: 'Sertifikasi', lang: 'Bahasa', gpa: 'IPK', present: 'Sekarang' };

      const fmtPeriod = (s, e) => s ? `${s} - ${e || labels.present}` : e;

      previewEl.textContent = '';

      previewEl.appendChild(el('div', 'pv-name', val('name') || 'Nama Lengkap Anda'));
      if (val('headline')) previewEl.appendChild(el('div', 'pv-headline', val('headline')));

      const contact = [val('city'), val('phone'), val('email'), val('linkedin')].filter(Boolean);
      if (contact.length) previewEl.appendChild(el('div', 'pv-contact', contact.join(' | ')));

      let hasBody = false;

      if (val('summary')) {
        hasBody = true;
        previewEl.appendChild(el('div', 'pv-sec-title', labels.summary));
        previewEl.appendChild(el('p', null, val('summary')));
      }

      const expItems = Array.from(expList.querySelectorAll('.repeat-item')).map(row => ({
        title: row.querySelector('[data-f="title"]')?.value.trim() || '',
        company: row.querySelector('[data-f="company"]')?.value.trim() || '',
        location: row.querySelector('[data-f="location"]')?.value.trim() || '',
        start: row.querySelector('[data-f="start"]')?.value.trim() || '',
        end: row.querySelector('[data-f="end"]')?.value.trim() || '',
        bullets: splitLines(row.querySelector('[data-f="bullets"]')?.value || ''),
      })).filter(x => x.title || x.company);

      if (expItems.length) {
        hasBody = true;
        previewEl.appendChild(el('div', 'pv-sec-title', labels.exp));
        expItems.forEach(item => {
          const box = el('div', 'pv-item');
          box.appendChild(el('div', 'pv-role', [item.title, item.company].filter(Boolean).join(' - ')));
          const meta = [fmtPeriod(item.start, item.end), item.location].filter(Boolean).join(' | ');
          if (meta) box.appendChild(el('div', 'pv-meta', meta));
          if (item.bullets.length) {
            const ul = el('ul', 'pv-list');
            item.bullets.forEach(b => ul.appendChild(el('li', null, b)));
            box.appendChild(ul);
          }
          previewEl.appendChild(box);
        });
      }

      const eduItems = Array.from(eduList.querySelectorAll('.repeat-item')).map(row => ({
        degree: row.querySelector('[data-f="degree"]')?.value.trim() || '',
        school: row.querySelector('[data-f="school"]')?.value.trim() || '',
        start: row.querySelector('[data-f="start"]')?.value.trim() || '',
        end: row.querySelector('[data-f="end"]')?.value.trim() || '',
        gpa: row.querySelector('[data-f="gpa"]')?.value.trim() || '',
      })).filter(x => x.degree || x.school);

      if (eduItems.length) {
        hasBody = true;
        previewEl.appendChild(el('div', 'pv-sec-title', labels.edu));
        eduItems.forEach(item => {
          const box = el('div', 'pv-item');
          box.appendChild(el('div', 'pv-role', [item.degree, item.school].filter(Boolean).join(' - ')));
          const meta = [fmtPeriod(item.start, item.end), item.gpa ? `${labels.gpa}: ${item.gpa}` : ''].filter(Boolean).join(' | ');
          if (meta) box.appendChild(el('div', 'pv-meta', meta));
          previewEl.appendChild(box);
        });
      }

      const skills = splitCsv(val('skills'));
      if (skills.length) {
        hasBody = true;
        previewEl.appendChild(el('div', 'pv-sec-title', labels.skills));
        previewEl.appendChild(el('p', null, skills.join(', ')));
      }

      const certs = splitLines(val('certifications'));
      if (certs.length) {
        hasBody = true;
        previewEl.appendChild(el('div', 'pv-sec-title', labels.cert));
        const ul = el('ul', 'pv-list');
        certs.forEach(c => ul.appendChild(el('li', null, c)));
        previewEl.appendChild(ul);
      }

      const langs = splitCsv(val('languages'));
      if (langs.length) {
        hasBody = true;
        previewEl.appendChild(el('div', 'pv-sec-title', labels.lang));
        previewEl.appendChild(el('p', null, langs.join(', ')));
      }

      if (!hasBody) {
        previewEl.appendChild(el('div', 'pv-empty', 'Mulai isi ringkasan, pengalaman, pendidikan, atau keahlian untuk melihat hasil CV ATS secara langsung.'));
      }
    }

    document.getElementById('addExp').addEventListener('click', () => {
      expList.insertAdjacentHTML('beforeend', expRow());
      updatePreview();
    });

    document.getElementById('addEdu').addEventListener('click', () => {
      eduList.insertAdjacentHTML('beforeend', eduRow());
      updatePreview();
    });

    form.addEventListener('click', (e) => {
      const btn = e.target.closest('.btn-remove');
      if (btn) {
        btn.closest('.repeat-item')?.remove();
        updatePreview();
      }
    });

    form.addEventListener('input', updatePreview);
    form.addEventListener('change', updatePreview);
    updatePreview();
  </script>

  <x-footer :flush="true" />
</body>
</html>
