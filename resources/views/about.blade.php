<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Mengenal Lebih Dekat RIPKI - Dari Langkah Pertama Hingga Puncak Karier</title>
  <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
  <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/favicon-192.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('assets/apple-touch-icon.png') }}">
  <meta name="description" content="Platform terpadu Recruitment, Internship & Professional Karier Indonesia yang hadir untuk menjembatani talenta terbaik bangsa dengan peluang karier dan magang berkualitas.">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@700;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
  
  <style>
    :root {
      --arctic-dark: #193546;     /* Dark Navy / Slate Blue */
      --arctic-deep: #065B98;     /* Deep Ocean Blue */
      --arctic-vibrant: #1B7FDC;  /* Dodger / Glacier Blue */
      --arctic-cyan: #0DB8D3;     /* Cyan / Bright Teal */
      --arctic-light-cyan: #E6F8FB;
      --arctic-light-blue: #EEF6FC;
      --arctic-gray-bg: #F5F8FA;
      --white: #FFFFFF;
      --text-dark: #12212C;
      --text-muted: #536A7A;
      --border-subtle: #D8E5ED;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Poppins', sans-serif;
      color: var(--arctic-dark);
      background: #F4F9FC;
      line-height: 1.6;
      overflow-x: hidden;
    }

    h1, h2, h3, h4 {
      font-family: 'Lato', sans-serif;
      color: var(--arctic-dark);
    }

/* ================= SECTION 1: HERO SECTION (DISAMAKAN DENGAN LOKER) ================= */
    .hero-about {
      position: relative;
      background:
        radial-gradient(circle at 82% 24%, rgba(13, 184, 211, 0.45) 0%, rgba(27, 127, 220, 0.22) 38%, transparent 70%),
        linear-gradient(180deg, #193546 0%, #065B98 38%, #1B7FDC 68%, #9CE3F0 88%, #F4F9FC 100%);
      color: #ffffff;
      padding: 155px 24px 120px;
      overflow: hidden;
      text-align: center;
    }

    .hero-about::before {
      content: "";
      position: absolute;
      inset: 0;
      background-image: 
        linear-gradient(rgba(255, 255, 255, 0.06) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, 0.06) 1px, transparent 1px);
      background-size: 40px 40px;
      mask-image: linear-gradient(180deg, rgba(0,0,0,0.8) 0%, transparent 85%);
      -webkit-mask-image: linear-gradient(180deg, rgba(0,0,0,0.8) 0%, transparent 85%);
      pointer-events: none;
    }

    .hero-about::after {
      display: none;
    }

    .hero-content {
      position: relative;
      z-index: 2;
      max-width: 900px;
      margin: 0 auto;
    }

    .hero-about h1 {
      font-family: 'Lato', sans-serif;
      font-weight: 900;
      font-size: clamp(36px, 5.5vw, 54px);
      color: #ffffff;
      line-height: 1.15;
      margin-bottom: 16px;
      letter-spacing: -0.01em;
      text-shadow: 0 4px 18px rgba(25, 53, 70, 0.25);
    }

    .hero-about .sub-headline {
      display: inline-block;
      padding: 7px 18px;
      border-radius: 999px;
      background: rgba(13, 184, 211, 0.22);
      border: 1px solid rgba(255, 255, 255, 0.45);
      font-family: 'Poppins', sans-serif;
      font-weight: 600;
      font-size: clamp(13px, 1.8vw, 15px);
      color: #ffffff;
      margin-bottom: 20px;
      backdrop-filter: blur(8px);
    }

    .hero-about .desc {
      font-size: 15.5px;
      line-height: 1.75;
      color: #193546;
      font-weight: 500;
      background: rgba(255, 255, 255, 0.88);
      backdrop-filter: blur(12px);
      padding: 20px 28px;
      border-radius: 20px;
      border: 1px solid rgba(6, 91, 152, 0.14);
      box-shadow: 0 12px 30px -6px rgba(25, 53, 70, 0.12);
      max-width: 780px;
      margin: 10px auto 0;
    }

    /* ================= SECTION 2: LATAR BELAKANG & OUR STORY ================= */
    .story-section {
    padding: 70px 24px 100px;
    background: #F4F9FC;
    position: relative;
    }

    .story-container {
      max-width: 780px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr;
      align-items: center;
    }

    .story-left {
      text-align: center;
    }

    .story-left .overline {
      font-size: 13px;
      font-weight: 700;
      letter-spacing: .08em;
      text-transform: uppercase;
      color: var(--arctic-vibrant);
      margin-bottom: 10px;
      display: block;
    }

    .story-left h2 {
      font-size: clamp(28px, 3.5vw, 40px);
      font-weight: 900;
      line-height: 1.2;
      color: var(--arctic-dark);
      margin-bottom: 18px;
    }

    .story-left .story-p {
      font-size: 14.5px;
      line-height: 1.75;
      color: var(--text-muted);
      margin-bottom: 36px;
    }

    .stats-2x2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 32px;
      max-width: 560px;
      margin: 0 auto;
    }

    .stat-item-box {
    border-top: 3px solid var(--arctic-cyan);
    padding: 20px 14px;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 8px 24px -6px rgba(25, 53, 70, 0.08);
    text-align: center;
    }

    .stat-item-box .val {
      font-family: 'Lato', sans-serif;
      font-weight: 900;
      font-size: 28px;
      color: var(--arctic-deep);
      line-height: 1;
      margin-bottom: 6px;
    }

    .stat-item-box .label {
      font-size: 12.5px;
      font-weight: 600;
      color: var(--text-muted);
      line-height: 1.35;
    }

    /* ================= SECTION 3: VISI & MISI ================= */
    .vision-mission-section {
      padding: 90px 24px;
      background: var(--arctic-gray-bg);
    }

    .section-header-center {
      text-align: center;
      max-width: 720px;
      margin: 0 auto 54px;
    }

    .section-header-center .section-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: .12em;
      text-transform: uppercase;
      color: var(--arctic-vibrant);
      margin-bottom: 10px;
    }

    .section-header-center h2 {
      font-size: clamp(28px, 3.5vw, 38px);
      font-weight: 900;
      color: var(--arctic-dark);
      margin-bottom: 12px;
    }

    .section-header-center p {
      font-size: 14.5px;
      color: var(--text-muted);
    }

    .vm-cards-grid {
      max-width: 1140px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 32px;
    }

    .vm-card {
      background: var(--white);
      border-radius: 20px;
      padding: 44px 38px;
      box-shadow: 0 10px 30px rgba(25, 53, 70, 0.06);
      position: relative;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      border: 1px solid var(--border-subtle);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .vm-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 16px 40px rgba(25, 53, 70, 0.12);
    }

    .vm-card.card-visi {
      border-top: 6px solid var(--arctic-cyan);
    }

    .vm-card.card-misi {
      border-top: 6px solid var(--arctic-vibrant);
    }

    .vm-card .icon-bubble {
      width: 58px;
      height: 58px;
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      margin-bottom: 24px;
    }

    .card-visi .icon-bubble {
      background: var(--arctic-light-cyan);
      color: var(--arctic-deep);
    }

    .card-misi .icon-bubble {
      background: var(--arctic-light-blue);
      color: var(--arctic-vibrant);
    }

    .vm-card h3 {
      font-size: 24px;
      font-weight: 800;
      margin-bottom: 16px;
      color: var(--arctic-dark);
    }

    .vm-card .vm-body-p {
      font-size: 15px;
      color: var(--text-muted);
      line-height: 1.7;
    }

    .misi-list {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .misi-list li {
      display: flex;
      gap: 14px;
      font-size: 14px;
      color: var(--text-muted);
      line-height: 1.6;
    }

    .misi-num {
      width: 28px;
      height: 28px;
      border-radius: 50%;
      background: var(--arctic-vibrant);
      color: var(--white);
      font-size: 12px;
      font-weight: 700;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      margin-top: 2px;
    }

    /* ================= SECTION 5: MAKNA IDENTITAS & FILOSOFI BRAND ================= */
    .philosophy-section {
    padding: 90px 24px;
    background: linear-gradient(180deg, #E8F4FB 0%, #F4F9FC 100%);
    }

    .tabs-wrapper {
      max-width: 960px;
      margin: 0 auto;
      background: var(--white);
      border-radius: 24px;
      box-shadow: 0 12px 40px rgba(25, 53, 70, 0.08);
      border: 1px solid var(--border-subtle);
      overflow: hidden;
    }

    .tabs-nav {
      display: flex;
      border-bottom: 1px solid var(--border-subtle);
      background: #FAFBFD;
    }

    .tab-btn {
      flex: 1;
      padding: 20px 24px;
      border: none;
      background: transparent;
      font-family: 'Lato', sans-serif;
      font-size: 16px;
      font-weight: 800;
      color: var(--text-muted);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      transition: all 0.25s;
      border-bottom: 3px solid transparent;
    }

    .tab-btn.active {
      color: var(--arctic-vibrant);
      background: var(--white);
      border-bottom-color: var(--arctic-vibrant);
    }

    .tab-content {
      padding: 44px;
      display: none;
    }

    .tab-content.active {
      display: block;
      animation: fadeIn 0.4s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(6px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .logo-philo-grid {
      display: grid;
      grid-template-columns: 280px 1fr;
      gap: 36px;
      align-items: center;
    }

.logo-visual-box {
      background: linear-gradient(135deg, #065B98 0%, #1B7FDC 55%, #0DB8D3 100%);
      border-radius: 20px;
      padding: 40px 24px;
      text-align: center;
      display: flex;
      flex-direction: column;
      align-items: center;
      box-shadow: 0 12px 28px rgba(13, 184, 211, 0.28);
    }

    .logo-visual-box img {
      width: 140px;
      height: auto;
      object-fit: contain;
      filter: brightness(0) invert(1);
      margin-bottom: 14px;
    }

    .logo-visual-box .logo-caption {
      font-size: 12px;
      color: #ffffff;
      font-weight: 700;
      letter-spacing: .08em;
    }

    .logo-philo-text h4 {
      font-size: 22px;
      margin-bottom: 14px;
      color: var(--arctic-dark);
    }

    .logo-philo-text p {
      font-size: 14px;
      line-height: 1.7;
      color: var(--text-muted);
      margin-bottom: 20px;
    }

    .stair-points {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .stair-points li {
      display: flex;
      gap: 12px;
      font-size: 13.5px;
      color: var(--text-dark);
    }

    .stair-badge {
      padding: 2px 10px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 700;
      background: var(--arctic-light-blue);
      color: var(--arctic-vibrant);
      height: fit-content;
      white-space: nowrap;
    }

    .palette-philo-intro {
      font-size: 14.5px;
      color: var(--text-muted);
      line-height: 1.7;
      margin-bottom: 28px;
    }

    .palette-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 18px;
    }

    .color-swatch-card {
      border-radius: 16px;
      overflow: hidden;
      border: 1px solid var(--border-subtle);
      box-shadow: 0 4px 14px rgba(25, 53, 70, 0.05);
      background: var(--white);
    }

    .swatch-color {
      height: 80px;
      width: 100%;
    }

    .swatch-info {
      padding: 14px;
    }

    .swatch-hex {
      font-family: 'Lato', sans-serif;
      font-size: 14px;
      font-weight: 900;
      color: var(--arctic-dark);
      margin-bottom: 4px;
    }

    .swatch-name {
      font-size: 11px;
      font-weight: 700;
      color: var(--arctic-vibrant);
      margin-bottom: 8px;
      text-transform: uppercase;
      letter-spacing: .05em;
    }

    .swatch-desc {
      font-size: 11.5px;
      color: var(--text-muted);
      line-height: 1.5;
    }

    /* ================= SECTION 6: KEPERCAYAAN & KEBIJAKAN PRIVASI ================= */
    .trust-section {
      padding: 96px 24px;
      background: var(--white);
      border-top: 1px solid var(--border-subtle);
    }

    .trust-container {
      max-width: 1140px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: minmax(0, 5fr) minmax(0, 7fr);
      gap: 64px;
      align-items: start;
    }

    .trust-lead .section-badge {
      display: inline-block;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: .12em;
      text-transform: uppercase;
      color: var(--arctic-vibrant);
      margin-bottom: 12px;
    }

    .trust-lead h2 {
      font-size: clamp(26px, 3vw, 34px);
      font-weight: 900;
      line-height: 1.22;
      color: var(--arctic-dark);
      margin-bottom: 16px;
      letter-spacing: -0.01em;
    }

    .trust-lead p {
      font-size: 14.5px;
      line-height: 1.75;
      color: var(--text-muted);
      margin-bottom: 28px;
    }

    .trust-link {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      font-size: 14.5px;
      font-weight: 600;
      color: var(--arctic-deep);
      text-decoration: none;
      padding-bottom: 4px;
      border-bottom: 1.5px solid rgba(6, 91, 152, 0.35);
      transition: color 0.2s ease, border-color 0.2s ease;
    }

    .trust-link i {
      font-size: 13px;
      transition: transform 0.2s ease;
    }

    .trust-link:hover {
      color: var(--arctic-vibrant);
      border-bottom-color: var(--arctic-vibrant);
    }

    .trust-link:hover i {
      transform: translateX(4px);
    }

    .trust-pillars {
      border-top: 1px solid var(--border-subtle);
    }

    .trust-pillar-item {
      display: grid;
      grid-template-columns: 36px 1fr;
      gap: 18px;
      padding: 24px 0;
      border-bottom: 1px solid var(--border-subtle);
      align-items: start;
    }

    .trust-pillar-icon {
      width: 36px;
      height: 36px;
      border-radius: 10px;
      background: var(--arctic-light-blue);
      color: var(--arctic-deep);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 15px;
      margin-top: 2px;
    }

    .trust-pillar-item h3 {
      font-size: 16px;
      font-weight: 800;
      color: var(--arctic-dark);
      margin-bottom: 4px;
    }

    .trust-pillar-item p {
      font-size: 13.5px;
      line-height: 1.65;
      color: var(--text-muted);
    }

    @media (max-width: 1024px) {
      .vm-cards-grid {
        grid-template-columns: 1fr;
      }
      .palette-grid {
        grid-template-columns: 1fr 1fr;
      }
      .logo-philo-grid {
        grid-template-columns: 1fr;
      }
      .trust-container {
        grid-template-columns: 1fr;
        gap: 40px;
      }
    }

    @media (max-width: 640px) {
      .palette-grid {
        grid-template-columns: 1fr;
      }
      .stats-2x2 {
        grid-template-columns: 1fr;
      }
      .trust-section {
        padding: 64px 20px;
      }
      .trust-pillar-item {
        padding: 18px 0;
        gap: 14px;
      }
    }
  </style>
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

  <x-navbar />

  <!-- ================= 1. HERO SECTION ================= -->
  <section class="hero-about">
    <div class="hero-content">
      <h1>Mengenal Lebih Dekat RIPKI</h1>
      <div class="sub-headline">Dari Langkah Pertama Hingga Puncak Karier Impianmu</div>
      <p class="desc">
        Platform terpadu <strong>Recruitment, Internship & Professional Karier Indonesia</strong> yang hadir untuk menjembatani talenta terbaik bangsa dengan peluang karier dan magang berkualitas di berbagai industri.
      </p>
    </div>
  </section>

  <!-- ================= 2. LATAR BELAKANG & OUR STORY ================= -->
  <section class="story-section">
    <div class="story-container">
      <div class="story-left">
        <span class="overline">About RIPKI</span>
        <h2>Mengapa RIPKI Hadir?</h2>
        <p class="story-p">
          Dunia kerja terus berkembang, namun sering kali terdapat celah antara kesiapan talenta muda dengan kebutuhan industri. Mahasiswa kesulitan menemukan tempat magang (internship) yang relevan, sementara para profesional membutuhkan akses cepat ke jenjang karier yang lebih tinggi. RIPKI dibangun sebagai ekosistem digital yang mendampingi perjalanan karier secara utuh—mulai dari langkah pertama memasuki dunia profesional hingga mencapai puncak karier impian.
        </p>

        <div class="stats-2x2">
          <div class="stat-item-box">
            <div class="val">45.000+</div>
            <div class="label">Lowongan Kerja & Magang Aktif</div>
          </div>
          <div class="stat-item-box">
            <div class="val">98%</div>
            <div class="label">Tingkat Kepuasan & Penyerapan</div>
          </div>
          <div class="stat-item-box">
            <div class="val">Top 100</div>
            <div class="label">Perusahaan BUMN & Swasta</div>
          </div>
          <div class="stat-item-box">
            <div class="val">8.200+</div>
            <div class="label">Mitra Korporat Terpercaya</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= 3. VISI & MISI ================= -->
  <section class="vision-mission-section" id="visi-misi">
    <div class="section-header-center">
      <div class="section-badge">ARAH & PONDASI STRATEGIS</div>
      <h2>Visi & Misi RIPKI</h2>
      <p>Pedoman kami dalam merevolusi ekosistem rekrutmen dan pengembangan karier berkelanjutan di Indonesia.</p>
    </div>

    <div class="vm-cards-grid">
      <!-- Card Visi -->
      <div class="vm-card card-visi">
        <div class="icon-bubble">
          <i class="fa-solid fa-eye"></i>
        </div>
        <h3>Visi Kami</h3>
        <p class="vm-body-p">
          Menjadi ekosistem digital pengembangan karier dan rekrutmen terpercaya di Indonesia yang mencetak talenta unggul dan berdaya saing global.
        </p>
        <div style="margin-top: 24px; padding-top: 18px; border-top: 1px solid var(--border-subtle); display: flex; align-items: center; gap: 10px; font-size: 13px; color: var(--arctic-deep); font-weight: 600;">
          <i class="fa-solid fa-shield-halved" style="color: var(--arctic-cyan);"></i> Kolaboratif • Terpercaya • Berkelanjutan
        </div>
      </div>

      <!-- Card Misi -->
      <div class="vm-card card-misi">
        <div class="icon-bubble">
          <i class="fa-solid fa-bullseye"></i>
        </div>
        <h3>Misi Kami</h3>
        <ul class="misi-list">
          <li>
            <div class="misi-num">1</div>
            <div>Menyediakan akses informasi lowongan magang (internship) dan kerja penuh waktu yang terverifikasi serta transparan.</div>
          </li>
          <li>
            <div class="misi-num">2</div>
            <div>Mendukung pertumbuhan keterampilan profesional melalui wadah karier yang terstruktur.</div>
          </li>
          <li>
            <div class="misi-num">3</div>
            <div>Mempermudah perusahaan dalam menemukan kandidat terbaik secara cepat, tepat, dan efisien.</div>
          </li>
        </ul>
      </div>
    </div>
  </section>

  <!-- ================= 5. MAKNA IDENTITAS & FILOSOFI BRAND ================= -->
  <section class="philosophy-section">
    <div class="section-header-center">
      <div class="section-badge">BRAND PHILOSOPHY</div>
      <h2>Makna Identitas & Filosofi Brand</h2>
      <p>Filosofi di balik bentuk logo tiga anak tangga dan palet warna samudra Arctic Depths.</p>
    </div>

    <div class="tabs-wrapper">
      <div class="tabs-nav">
        <button class="tab-btn active" onclick="switchPhiloTab('tab-logo')">
          <i class="fa-solid fa-shapes"></i> Filosofi Logo
        </button>
        <button class="tab-btn" onclick="switchPhiloTab('tab-warna')">
          <i class="fa-solid fa-droplet"></i> Filosofi Warna (Arctic Depths)
        </button>
      </div>

      <!-- Tab Content 1: Filosofi Logo -->
      <div class="tab-content active" id="tab-logo">
        <div class="logo-philo-grid">
          <div class="logo-visual-box">
            <img src="{{ asset('assets/logo-growth.png') }}" alt="Logo RIPKI Staircase Mountain">
            <span class="logo-caption">SIMBOL TUMBUH & PUNCAK</span>
          </div>
          
          <div class="logo-philo-text">
            <h4>Tiga Anak Tangga Menanjak & Siluet Gunung Panah</h4>
            <p>
              Menampilkan tiga anak tangga menanjak yang melambangkan tahapan karier (Internship, Recruitment, Professional) serta siluet gunung dengan panah ke atas sebagai simbol pencapaian puncak karier.
            </p>
            <ul class="stair-points">
              <li>
                <span class="stair-badge">Tangga 1</span>
                <div><strong>Internship:</strong> Fondasi awal melangkah memasuki dunia kerja dengan keberanian dan eksplorasi ilmu praktis.</div>
              </li>
              <li>
                <span class="stair-badge">Tangga 2</span>
                <div><strong>Recruitment:</strong> Lompatan akselerasi karier di mana talenta membuktikan kapasitas dan kompetensi profesionalnya.</div>
              </li>
              <li>
                <span class="stair-badge">Tangga 3 & Puncak</span>
                <div><strong>Professional Karier:</strong> Pencapaian kematangan kepemimpinan di puncak karier yang kokoh bagaikan gunung.</div>
              </li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Tab Content 2: Filosofi Warna -->
      <div class="tab-content" id="tab-warna">
        <p class="palette-philo-intro">
          Menggunakan palet biru samudra (<strong>Arctic Depths</strong>) yang memadukan ketenangan, profesionalisme tinggi (<span style="color: var(--arctic-deep); font-weight: 700;">#065B98</span>, <span style="color: var(--arctic-dark); font-weight: 700;">#193546</span>), serta energi inovasi generasi muda (<span style="color: var(--arctic-cyan); font-weight: 700;">#0DB8D3</span>, <span style="color: var(--arctic-vibrant); font-weight: 700;">#1B7FDC</span>).
        </p>

        <div class="palette-grid">
          <div class="color-swatch-card">
            <div class="swatch-color" style="background: #193546;"></div>
            <div class="swatch-info">
              <div class="swatch-hex">#193546</div>
              <div class="swatch-name">Abyssal Navy</div>
              <div class="swatch-desc">Fondasi kokoh, ketegasan tata kelola, dan integritas perlindungan hukum.</div>
            </div>
          </div>

          <div class="color-swatch-card">
            <div class="swatch-color" style="background: #065B98;"></div>
            <div class="swatch-info">
              <div class="swatch-hex">#065B98</div>
              <div class="swatch-name">Deep Ocean</div>
              <div class="swatch-desc">Profesionalisme matang, ketenangan, dan kepercayaan industri tingkat tinggi.</div>
            </div>
          </div>

          <div class="color-swatch-card">
            <div class="swatch-color" style="background: #1B7FDC;"></div>
            <div class="swatch-info">
              <div class="swatch-hex">#1B7FDC</div>
              <div class="swatch-name">Glacier Blue</div>
              <div class="swatch-desc">Dinamika akselerasi, kejelasan arah visi, dan kecepatan eksekusi karier.</div>
            </div>
          </div>

          <div class="color-swatch-card">
            <div class="swatch-color" style="background: #0DB8D3;"></div>
            <div class="swatch-info">
              <div class="swatch-hex">#0DB8D3</div>
              <div class="swatch-name">Arctic Cyan</div>
              <div class="swatch-desc">Energi inovasi generasi muda, kesegaran ide kreatif, dan optimisme masa depan.</div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- ================= 6. KEPERCAYAAN & KEBIJAKAN PRIVASI ================= -->
  <section class="trust-section" aria-labelledby="trust-heading">
    <div class="trust-container">
      <div class="trust-lead">
        <span class="section-badge">Kepercayaan &amp; Tata Kelola</span>
        <h2 id="trust-heading">Privasi Anda adalah Fondasi Kepercayaan Kami</h2>
        <p>
          RIPKI mengelola data pencari kerja dan perusahaan secara transparan, terukur, dan hanya sebatas kebutuhan rekrutmen yang sah.
        </p>
        <a href="{{ route('privacy') }}" class="trust-link">
          Baca Kebijakan Privasi lengkap <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </a>
      </div>

      <div class="trust-pillars">
        <div class="trust-pillar-item">
          <div class="trust-pillar-icon" aria-hidden="true">
            <i class="fa-solid fa-file-shield"></i>
          </div>
          <div>
            <h3>Perlindungan Data Pelamar</h3>
            <p>Nama, kontak, dan dokumen CV hanya dibagikan kepada perusahaan tujuan yang Anda lamar—tidak pernah diperjualbelikan kepada pihak ketiga.</p>
          </div>
        </div>

        <div class="trust-pillar-item">
          <div class="trust-pillar-icon" aria-hidden="true">
            <i class="fa-solid fa-lock"></i>
          </div>
          <div>
            <h3>Keamanan Akun Berlapis</h3>
            <p>Dilengkapi enkripsi kata sandi, verifikasi OTP untuk perubahan sandi, pemantauan sesi aktif, serta dukungan autentikasi dua langkah (2FA).</p>
          </div>
        </div>

        <div class="trust-pillar-item">
          <div class="trust-pillar-icon" aria-hidden="true">
            <i class="fa-solid fa-sliders"></i>
          </div>
          <div>
            <h3>Transparansi &amp; Kendali Penuh</h3>
            <p>Anda memegang kendali atas informasi profil dan akun Anda, termasuk hak untuk memperbarui data atau menghapus akun kapan saja.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <x-footer :flush="true" />

  <script>
    // Tab Switcher for Section 5 (Brand Philosophy)
    function switchPhiloTab(tabId) {
      document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
      document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));

      if (tabId === 'tab-logo') {
        document.querySelectorAll('.tab-btn')[0].classList.add('active');
        document.getElementById('tab-logo').classList.add('active');
      } else {
        document.querySelectorAll('.tab-btn')[1].classList.add('active');
        document.getElementById('tab-warna').classList.add('active');
      }
    }
  </script>
</body>
</html>
