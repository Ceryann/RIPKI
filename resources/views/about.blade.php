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

    /* ================= FLOATING PILL NAVBAR ================= */
    .p2-header {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 100;
      padding: 18px 24px 0;
      pointer-events: none;
    }

    .p2-nav-container {
      pointer-events: auto;
      position: relative;
      max-width: 1240px;
      margin: 0 auto;
      padding: 10px 14px 10px 18px;
      background: rgba(255, 255, 255, 0.96);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border-radius: 999px;
      border: 1px solid rgba(6, 91, 152, 0.14);
      box-shadow: 0 12px 35px -6px rgba(25, 53, 70, 0.2), 0 4px 12px rgba(6, 91, 152, 0.08);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
    }

    /* Bagian Kiri: Logo RIPKI */
    .p2-brand {
      display: flex;
      align-items: center;
      gap: 11px;
      text-decoration: none;
      flex-shrink: 0;
    }

    .p2-logo-icon {
      width: 40px;
      height: 40px;
      border-radius: 12px;
      background: linear-gradient(135deg, #065B98 0%, #1B7FDC 55%, #0DB8D3 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 12px rgba(13, 184, 211, 0.34);
    }

    .p2-brand-text {
      display: flex;
      flex-direction: column;
    }

    .p2-brand-name {
      font-family: 'Lato', sans-serif;
      font-weight: 900;
      font-size: 18px;
      letter-spacing: .06em;
      color: #065B98;
      line-height: 1;
    }

    .p2-brand-sub {
      font-family: 'Poppins', sans-serif;
      font-weight: 700;
      font-size: 8.5px;
      letter-spacing: .12em;
      color: #0DB8D3;
      margin-top: 3px;
    }

    /* Bagian Tengah: Khusus Tulisan "Tentang RIPKI" */
    .p2-nav-links {
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
      display: flex;
      align-items: center;
    }

    .p2-nav-link {
      font-family: 'Poppins', sans-serif;
      font-size: 13.5px;
      font-weight: 500;
      color: #5b707d;
      text-decoration: none;
      transition: all .2s;
      padding: 6px 14px;
      border-radius: 999px;
      white-space: nowrap;
    }

    .p2-nav-link:hover {
      color: #065B98;
      background: #edf6fa;
    }

    .p2-nav-link.active {
      color: #193546;
      font-weight: 700;
    }

    /* Bagian Kanan: Tombol Masuk / Bursa Lowongan */
    .p2-nav-actions {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .btn-login-pill {
      padding: 9px 20px;
      border-radius: 999px;
      background: linear-gradient(135deg, #065B98 0%, #1B7FDC 55%, #0DB8D3 100%);
      color: #ffffff;
      font-family: 'Poppins', sans-serif;
      font-size: 13px;
      font-weight: 600;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 7px;
      box-shadow: 0 4px 12px rgba(27, 127, 220, 0.32);
      transition: transform 0.2s, box-shadow 0.2s;
    }

    .btn-login-pill:hover {
      transform: translateY(-1px);
      box-shadow: 0 6px 16px rgba(27, 127, 220, 0.45);
    }

    /* ================= PROFILE PILL & DROPDOWN ================= */
 .p2-nav-actions {
   display: flex;
   align-items: center;
   gap: 8px;
   position: relative;
 }

 .profile-trigger {
   display: flex;
   align-items: center;
   gap: 9px;
   padding: 4px 12px 4px 4px;
   border-radius: 999px;
   background: #eaf4fa;
   border: 1.5px solid rgba(6, 91, 152, 0.16);
   cursor: pointer;
   transition: all 0.2s;
   font-family: 'Poppins', sans-serif;
 }

 .profile-trigger:hover {
   border-color: #0DB8D3;
   background: #ffffff;
 }

 .profile-avatar {
   width: 34px;
   height: 34px;
   border-radius: 50%;
   background: linear-gradient(135deg, #065B98 0%, #0DB8D3 100%);
   color: #ffffff;
   font-family: 'Lato', sans-serif;
   font-weight: 900;
   font-size: 13px;
   display: grid;
   place-items: center;
   text-transform: uppercase;
 }

 .profile-name-short {
   font-size: 13px;
   font-weight: 600;
   color: #065B98;
   max-width: 120px;
   white-space: nowrap;
   overflow: hidden;
   text-overflow: ellipsis;
 }

 .profile-dropdown {
   position: absolute;
   top: calc(100% + 12px);
   right: 0;
   width: 265px;
   background: #ffffff;
   border-radius: 20px;
   border: 1px solid rgba(6, 91, 152, 0.14);
   box-shadow: 0 20px 45px -8px rgba(25, 53, 70, 0.24);
   padding: 8px;
   display: none;
   flex-direction: column;
   z-index: 200;
 }

 .profile-dropdown.show {
   display: flex;
 }

 .profile-header-info {
   padding: 12px 14px;
   border-bottom: 1px solid #e6f0f7;
   margin-bottom: 6px;
 }

 .profile-header-info strong {
   display: block;
   font-size: 13.5px;
   color: #193546;
   font-weight: 700;
 }

 .profile-header-info span {
   display: block;
   font-size: 11.5px;
   color: #557082;
   margin-top: 2px;
 }

 .profile-menu-item {
   display: flex;
   align-items: center;
   gap: 10px;
   padding: 10px 14px;
   border-radius: 12px;
   font-size: 13px;
   font-weight: 500;
   color: #065B98;
   text-decoration: none;
   background: transparent;
   border: none;
   width: 100%;
   text-align: left;
   cursor: pointer;
   font-family: 'Poppins', sans-serif;
   transition: background 0.15s, color 0.15s;
 }

 .profile-menu-item i {
   width: 16px;
   text-align: center;
 }

 .profile-menu-item:hover {
   background: #eaf4fa;
   color: #1B7FDC;
 }

 .profile-menu-item.active-item {
   background: #eaf4fa;
   color: #193546;
   font-weight: 700;
 }

 .profile-menu-item.danger {
   color: #065B98;
   font-weight: 600;
   margin-top: 4px;
   border-top: 1px solid #e6f0f7;
   border-radius: 0 0 12px 12px;
   padding-top: 12px;
 }

 .profile-menu-item.danger:hover {
   background: rgba(13, 184, 211, 0.12);
   color: #193546;
 }


    @media (max-width: 768px) {
      .p2-header { padding: 12px 14px 0; }
      .p2-nav-links { display: none; }
    }

/* ================= SECTION 1: HERO SECTION (DISAMAKAN DENGAN LOKER) ================= */
    .hero-about {
      position: relative;
      background: linear-gradient(180deg, #193546 0%, #065B98 48%, #1B7FDC 76%, #F4F9FC 100%);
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

/* ================= FOOTER ================= */
    .site-footer {
      margin-top: 0;
      background: linear-gradient(
        180deg,
        #F4F9FC 30%,
        #F4F9FC 40%,   
        #1B7FDC 50%,   
        #065B98 80%,   
        #193546 100%   
      );
      color: #E2F5FB;
      padding: 245px 24px 60px; /* Atas 195px mendorong teks turun ke kotak merah, bawah 60px memberi napas di bawah */
      border-top: none;
    }

    .footer-container {
      max-width: 1140px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 40px;
    }

    .footer-col h4 {
      font-size: 14px;
      font-weight: 800;
      color: #ffffff;
      text-transform: uppercase;
      letter-spacing: .08em;
      margin-bottom: 16px;
      text-shadow: 0 2px 10px rgba(25, 53, 70, 0.2);
    }

    .footer-links {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .footer-links a {
      font-size: 13.5px;
      color: #E2F5FB;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      transition: color 0.2s, transform 0.2s;
    }

    .footer-links a:hover {
      color: #ffffff;
      transform: translateX(3px);
    }

    .footer-copyright {
      font-size: 13px;
      color: #D2ECF7;
      line-height: 1.6;
      text-align: right;
      max-width: 460px;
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
    }

    @media (max-width: 768px) {
      .footer-container {
        flex-direction: column;
        align-items: flex-start;
        gap: 28px;
      }
      .footer-copyright {
        text-align: left;
        max-width: 100%;
      }
    }

    @media (max-width: 640px) {
      .palette-grid {
        grid-template-columns: 1fr;
      }
      .stats-2x2 {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

  @php
    $isEmployer = auth()->check() && auth()->user()->role === 'employer';
  @endphp

  <!-- Floating Pill Top Navigation Bar -->
  <header class="p2-header">
    <div class="p2-nav-container">
      <!-- 1. Sisi Kiri: Logo tetap di kiri -->
      <a href="{{ route('home') }}" class="p2-brand">
        <div class="p2-logo-icon">
          <img src="{{ asset('assets/logo-growth.png') }}" alt="RIPKI" style="height: 24px; width: auto; object-fit: contain; filter: brightness(0) invert(1);">
        </div>
        <div class="p2-brand-text">
          <span class="p2-brand-name">RIPKI</span>
          <span class="p2-brand-sub">{{ $isEmployer ? 'PORTAL PERUSAHAAN & HR' : 'KARIER INDONESIA' }}</span>
        </div>
      </a>

      <!-- 2. Sisi Tengah: Navigasi sesuai peran -->
      <nav class="p2-nav-links">
        @if ($isEmployer)
          <a href="{{ route('hr.dashboard') }}" class="p2-nav-link">Dashboard HR</a>
          <a href="{{ route('about') }}" class="p2-nav-link active">Tentang RIPKI</a>
        @else
          <a href="{{ route('about') }}" class="p2-nav-link active">Tentang RIPKI</a>
        @endif
      </nav>

      <!-- 3. Sisi Kanan: Tombol Masuk (atau menu profil jika sudah login) -->
     <div class="p2-nav-actions">
     @auth
       @php
         $userName = auth()->user()->name;
         $userEmail = auth()->user()->email;
         $userInitials = strtoupper(mb_substr($userName, 0, 2));
       @endphp

       <button type="button" class="profile-trigger" id="profileMenuBtn" aria-expanded="false">
         <div class="profile-avatar">{{ $userInitials }}</div>
         <span class="profile-name-short">{{ $userName }}</span>
         <i class="fa-solid fa-chevron-down" style="font-size: 10px; color: #557082; margin-right: 4px;"></i>
       </button>

       <div class="profile-dropdown" id="profileDropdown">
         <div class="profile-header-info">
           <strong>{{ $userName }}</strong>
           <span>{{ $userEmail }}</span>
         </div>

         @if ($isEmployer)
           {{-- Menu khusus HR / Penyedia Kerja --}}
           <a href="{{ route('hr.dashboard') }}" class="profile-menu-item">
             <i class="fa-solid fa-gauge-high"></i> Dashboard HR
           </a>
           <a href="{{ route('hr.lowongan') }}" class="profile-menu-item">
             <i class="fa-solid fa-briefcase"></i> Lowongan Aktif
           </a>
           <a href="{{ route('hr.pelamar') }}" class="profile-menu-item">
             <i class="fa-solid fa-users"></i> Total Pelamar
           </a>
           <a href="{{ route('hr.pasang') }}" class="profile-menu-item">
             <i class="fa-solid fa-circle-plus"></i> Pasang Lowongan Baru
           </a>
           <a href="{{ route('about') }}" class="profile-menu-item active-item">
             <i class="fa-solid fa-circle-info"></i> Tentang RIPKI
           </a>
         @else
           {{-- Menu khusus Pencari Kerja --}}
           <a href="{{ route('employee.dashboard') }}" class="profile-menu-item">
             <i class="fa-regular fa-id-badge"></i> Dashboard Pelamar
           </a>
           <a href="{{ route('loker') }}" class="profile-menu-item">
             <i class="fa-solid fa-briefcase"></i> Bursa Lowongan
           </a>
         @endif

         <a href="{{ route('home') }}" class="profile-menu-item">
           <i class="fa-solid fa-house"></i> Halaman Beranda
         </a>

         <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
           @csrf
           <button type="submit" class="profile-menu-item danger">
             <i class="fa-solid fa-right-from-bracket"></i> {{ $isEmployer ? 'Keluar Akun HR' : 'Keluar Akun' }}
           </button>
         </form>
       </div>
     @else
       <a href="{{ route('login') }}" class="btn-login-pill">
         <i class="fa-solid fa-arrow-right-to-bracket"></i> Masuk
       </a>
     @endauth
   </div>
    </div>
  </header>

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

  <!-- ================= FOOTER ================= -->
  <footer class="site-footer">
    <div class="footer-container">
      <div class="footer-col">
        <h4>Kontak & Bantuan</h4>
        <ul class="footer-links">
          <li><a href="mailto:halo@ripki.id"><i class="fa-solid fa-envelope"></i> halo@ripki.id</a></li>
          <li><a href="tel:+622180897475"><i class="fa-solid fa-phone"></i> +62 (021) 8089-RIPKI</a></li>
          <li><a href="#"><i class="fa-solid fa-location-dot"></i> Gedung Bursa Karier Indonesia, Jakarta</a></li>
        </ul>
      </div>

      <div class="footer-copyright">
        &copy; 2026 RIPKI (Recruitment, Internship & Professional Karier Indonesia). Hak Cipta Dilindungi Undang-Undang.
      </div>
    </div>
  </footer>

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

    // Toggle Dropdown Profil di Navbar
    const profileMenuBtn = document.getElementById('profileMenuBtn');
    const profileDropdown = document.getElementById('profileDropdown');

    if (profileMenuBtn && profileDropdown) {
      profileMenuBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        const isOpen = profileDropdown.classList.toggle('show');
        profileMenuBtn.setAttribute('aria-expanded', isOpen);
      });

      document.addEventListener('click', function (e) {
        if (!profileDropdown.contains(e.target) && !profileMenuBtn.contains(e.target)) {
          profileDropdown.classList.remove('show');
          profileMenuBtn.setAttribute('aria-expanded', 'false');
        }
      });
    }
  </script>
</body>
</html>
