<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Masuk & Daftar — RIPKI Karier Indonesia</title>
  <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
  <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/favicon-192.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('assets/apple-touch-icon.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@700;800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- CDN GSAP + ScrollTrigger & Lenis -->
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
  <script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>

  <style>
    :root {
      /* Arctic Depths Palette */
      --arctic-cyan: #0DB8D3;
      --arctic-ocean: #1B7FDC;
      --arctic-royal: #065B98;
      --arctic-slate: #193546;

      --bg-canvas: #F4FAFD;
      --card-bg: rgba(255, 255, 255, 0.95);
      --input-bg: #F0F7FB;
      --border: rgba(6, 91, 152, 0.14);
      --text-dark: #193546;
      --muted: #546e7f;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--bg-canvas);
      color: var(--text-dark);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 24px;
      position: relative;
      overflow-x: hidden;
    }

    /* Pola Aurora Kutub Arctic Depths di Latar Belakang */
    .aurora-backdrop {
      position: fixed;
      inset: 0;
      pointer-events: none;
      z-index: 0;
      overflow: hidden;
      background: linear-gradient(180deg, #ffffff 0%, #F4FAFD 100%);
    }

    .aurora-ribbon-1 {
      position: absolute;
      top: -12%;
      left: -15%;
      width: 130%;
      height: 55%;
      background: linear-gradient(
        115deg,
        rgba(6, 91, 152, 0.16) 0%,
        rgba(13, 184, 211, 0.16) 45%,
        rgba(27, 127, 220, 0.12) 80%,
        transparent 100%
      );
      filter: blur(65px);
      transform: rotate(-6deg);
      border-radius: 45% 55% 60% 40%;
      animation: auroraWave 12s ease-in-out infinite alternate;
    }

    .aurora-ribbon-2 {
      position: absolute;
      bottom: -15%;
      right: -10%;
      width: 120%;
      height: 50%;
      background: linear-gradient(
        295deg,
        rgba(13, 184, 211, 0.14) 0%,
        rgba(6, 91, 152, 0.13) 55%,
        transparent 100%
      );
      filter: blur(70px);
      transform: rotate(5deg);
      border-radius: 60% 40% 45% 55%;
      animation: auroraWave 15s ease-in-out infinite alternate-reverse;
    }

    @keyframes auroraWave {
      0% { transform: translateY(0px) rotate(-5deg) scale(1); }
      100% { transform: translateY(18px) rotate(-2deg) scale(1.04); }
    }

    .aura-ring {
      position: fixed;
      border-radius: 50%;
      border: 1px solid rgba(6, 91, 152, 0.08);
      pointer-events: none;
      z-index: 0;
    }
    .ring-1 { width: 680px; height: 680px; bottom: -270px; }
    .ring-2 { width: 980px; height: 980px; bottom: -420px; }

    /* Branding Logo Asli Pojok Kiri Atas */
    .top-brand {
      position: fixed;
      top: 26px;
      left: 32px;
      display: flex;
      align-items: center;
      gap: 12px;
      text-decoration: none;
      z-index: 10;
    }
    .logo-box {
      width: 42px;
      height: 42px;
      border-radius: 12px;
      background: linear-gradient(135deg, var(--arctic-royal) 0%, var(--arctic-cyan) 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 14px rgba(13, 184, 211, 0.35);
    }
    .logo-box img {
      height: 25px;
      width: auto;
      object-fit: contain;
      filter: brightness(0) invert(1);
    }
    .brand-text-wrap {
      display: flex;
      flex-direction: column;
    }
    .brand-title {
      font-family: 'Lato', sans-serif;
      font-weight: 900;
      font-size: 20px;
      letter-spacing: 0.08em;
      color: var(--arctic-royal);
      line-height: 1;
    }
    .brand-sub {
      font-family: 'Poppins', sans-serif;
      font-weight: 700;
      font-size: 9px;
      letter-spacing: 0.14em;
      color: var(--arctic-ocean);
      margin-top: 3px;
    }

    /* Kartu Tengah Putih Bersih */
    .auth-card {
      position: relative;
      z-index: 2;
      width: 100%;
      max-width: 430px;
      background: linear-gradient(180deg, rgba(13, 184, 211, 0.08) 0%, var(--card-bg) 32%);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      border: 1px solid var(--border);
      border-radius: 28px;
      padding: 32px 28px 28px;
      box-shadow: 0 22px 50px -10px rgba(25, 53, 70, 0.14), 0 4px 16px rgba(13, 184, 211, 0.08);
      text-align: center;
      will-change: transform, opacity;
    }

    .card-badge-icon {
      width: 50px;
      height: 50px;
      margin: 0 auto 14px;
      border-radius: 15px;
      background: #ffffff;
      border: 1px solid rgba(6, 91, 152, 0.14);
      box-shadow: 0 8px 20px rgba(6, 91, 152, 0.1);
      display: grid;
      place-items: center;
      color: var(--arctic-royal);
    }

    .auth-card h1 {
      font-family: 'Lato', sans-serif;
      font-size: 22px;
      font-weight: 900;
      color: var(--arctic-royal);
      margin-bottom: 6px;
      letter-spacing: -0.01em;
    }

    .auth-card p.subtitle {
      font-family: 'Poppins', sans-serif;
      font-size: 12.5px;
      color: var(--muted);
      line-height: 1.5;
      margin-bottom: 18px;
    }

    /* Pilihan Role: Pencari Kerja vs Penyedia Kerja */
    .role-switcher {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 6px;
      background: #E8F3FA;
      padding: 5px;
      border-radius: 14px;
      margin-bottom: 18px;
      border: 1px solid rgba(6, 91, 152, 0.1);
    }

    .role-btn {
      padding: 9px 10px;
      border: none;
      border-radius: 10px;
      background: transparent;
      font-family: 'Lato', sans-serif;
      font-size: 12.5px;
      font-weight: 700;
      color: var(--muted);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      transition: all 0.22s ease;
    }

    .role-btn.active {
      background: linear-gradient(135deg, var(--arctic-royal) 0%, var(--arctic-ocean) 100%);
      color: #ffffff;
      box-shadow: 0 4px 12px rgba(6, 91, 152, 0.28);
    }

    .role-btn:not(.active):hover {
      color: var(--arctic-royal);
      background: rgba(255, 255, 255, 0.7);
    }

    .input-group {
      position: relative;
      margin-bottom: 12px;
      text-align: left;
    }
    .input-group svg.left-icon {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #6b8596;
      width: 17px;
      height: 17px;
      pointer-events: none;
    }
    .input-group input {
      width: 100%;
      padding: 13px 42px 13px 44px;
      border-radius: 13px;
      border: 1.5px solid #d5e7f2;
      background: var(--input-bg);
      color: var(--text-dark);
      font-family: 'Poppins', sans-serif;
      font-size: 13.5px;
      outline: none;
      transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
    }
    .input-group input::placeholder { color: #7e98a8; }
    .input-group input:focus {
      border-color: var(--arctic-cyan);
      background: #ffffff;
      box-shadow: 0 0 0 3px rgba(13, 184, 211, 0.14);
    }

    .toggle-pass {
      position: absolute;
      right: 13px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: #6b8596;
      cursor: pointer;
      display: grid;
      place-items: center;
      padding: 4px;
    }
    .toggle-pass:hover { color: var(--arctic-royal); }

    .forgot-row {
      text-align: right;
      margin-top: 2px;
      margin-bottom: 18px;
    }
    .forgot-row a {
      font-size: 12px;
      font-weight: 500;
      color: var(--muted);
      text-decoration: none;
    }
    .forgot-row a:hover { color: var(--arctic-ocean); }

    .btn-submit {
      width: 100%;
      padding: 13.5px;
      border-radius: 14px;
      border: none;
      background: linear-gradient(135deg, var(--arctic-royal) 0%, var(--arctic-ocean) 100%);
      color: #ffffff;
      font-family: 'Lato', sans-serif;
      font-size: 14.5px;
      font-weight: 800;
      letter-spacing: 0.02em;
      cursor: pointer;
      box-shadow: 0 8px 22px rgba(6, 91, 152, 0.32);
      transition: background 0.25s ease, box-shadow 0.25s ease;
    }
    .btn-submit:hover {
      background: linear-gradient(135deg, var(--arctic-ocean) 0%, var(--arctic-cyan) 100%);
      box-shadow: 0 10px 26px rgba(13, 184, 211, 0.4);
    }

    .divider {
      display: flex;
      align-items: center;
      gap: 12px;
      margin: 20px 0 14px;
      font-size: 11.5px;
      color: #6b8596;
    }
    .divider::before, .divider::after {
      content: '';
      flex: 1;
      border-bottom: 1px dashed #c8dfec;
    }

    .switch-btn {
      width: 100%;
      padding: 11px;
      border-radius: 12px;
      background: #ffffff;
      border: 1.5px solid var(--arctic-royal);
      color: var(--arctic-royal);
      font-family: 'Lato', sans-serif;
      font-size: 13px;
      font-weight: 700;
      cursor: pointer;
      transition: background 0.2s, color 0.2s;
    }
    .switch-btn:hover {
      background: var(--arctic-royal);
      color: #ffffff;
    }

    /* Tombol Login dengan Google */
    .btn-google {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      width: 100%;
      padding: 12px;
      border-radius: 14px;
      border: 1.5px solid #d5e7f2;
      background: #ffffff;
      color: var(--text-dark);
      font-family: 'Lato', sans-serif;
      font-size: 13.5px;
      font-weight: 700;
      text-decoration: none;
      transition: border-color 0.2s, box-shadow 0.2s;
    }
    .btn-google:hover {
      border-color: var(--arctic-cyan);
      box-shadow: 0 6px 16px rgba(13, 184, 211, 0.18);
    }

    .status-msg {
      font-size: 12.5px;
      margin-bottom: 14px;
      padding: 9px 12px;
      border-radius: 10px;
      display: none;
    }
    .status-msg.error {
      display: block;
      background: rgba(220, 38, 38, 0.08);
      border: 1px solid rgba(220, 38, 38, 0.3);
      color: #b91c1c;
    }
    .status-msg.success {
      display: block;
      background: rgba(13, 184, 211, 0.14);
      border: 1px solid rgba(13, 184, 211, 0.4);
      color: var(--arctic-slate);
    }

    .back-home {
      margin-top: 16px;
      display: inline-block;
      font-size: 12px;
      font-weight: 500;
      color: var(--muted);
      text-decoration: none;
    }
    .back-home:hover { color: var(--arctic-ocean); }

    /* Checkbox persetujuan Kebijakan Privasi (mode Daftar) */
    .consent-row {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      margin-bottom: 14px;
      text-align: left;
      font-size: 12px;
      line-height: 1.5;
      color: var(--muted);
      cursor: pointer;
    }
    .consent-row input {
      width: 16px;
      height: 16px;
      margin-top: 2px;
      flex-shrink: 0;
      accent-color: var(--arctic-royal);
      cursor: pointer;
    }
    .consent-row a {
      color: var(--arctic-royal);
      font-weight: 600;
    }

    .hidden { display: none !important; }

    @media (max-width: 600px) {
      .top-brand { position: static; margin-bottom: 20px; }
      body { justify-content: flex-start; padding-top: 28px; }
    }
  </style>
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

  <!-- Latar Belakang Putih dengan Pola Aurora Kutub Tipis -->
  <div class="aurora-backdrop">
    <div class="aurora-ribbon-1"></div>
    <div class="aurora-ribbon-2"></div>
  </div>
  <div class="aura-ring ring-1"></div>
  <div class="aura-ring ring-2"></div>

  <!-- Logo Web Asli RIPKI -->
  <a href="{{ route('home') }}" class="top-brand">
    <div class="logo-box">
      <img src="{{ asset('assets/logo-growth.png') }}" alt="Logo RIPKI">
    </div>
    <div class="brand-text-wrap">
      <span class="brand-title">RIPKI</span>
      <span class="brand-sub">KARIER INDONESIA</span>
    </div>
  </a>

  <!-- Kartu Utama di Tengah -->
  <main class="auth-card" id="loginCard">
    <div class="card-badge-icon">
      <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
        <polyline points="10 17 15 12 10 7"/>
        <line x1="15" y1="12" x2="3" y2="12"/>
      </svg>
    </div>

    <h1 id="formTitle">Masuk sebagai Pencari Kerja</h1>
    <p class="subtitle" id="formSubtitle">Jelajahi ribuan lowongan kerja terverifikasi dan wujudkan karier impianmu bersama RIPKI.</p>

    <!-- Switcher Peran: Pencari Kerja vs Penyedia Kerja -->
    <div class="role-switcher" role="tablist">
      <button type="button" class="role-btn active" data-role="seeker" id="roleSeekerBtn">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        Pencari Kerja
      </button>
      <button type="button" class="role-btn" data-role="employer" id="roleEmployerBtn">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
        Penyedia Kerja (HR)
      </button>
    </div>

    @if ($errors->any())
      <div id="statusBox" class="status-msg error">{{ $errors->first() }}</div>
    @elseif (session('status'))
      <div id="statusBox" class="status-msg success">{{ session('status') }}</div>
    @else
      <div id="statusBox" class="status-msg"></div>
    @endif

    @php
      $requestedRole = request('role');
      $defaultRole = in_array($requestedRole, ['employer', 'seeker', 'employee'], true)
          ? ($requestedRole === 'employee' ? 'seeker' : $requestedRole)
          : 'seeker';
      $initialRole = old('role', $defaultRole);
      if ($initialRole === 'employee') {
          $initialRole = 'seeker';
      }
    @endphp

    <form id="authForm" method="POST" action="{{ route('login.attempt') }}">
      @csrf
      <input type="hidden" name="role" id="roleInput" value="{{ $initialRole }}" />
      <input type="hidden" name="mode" id="modeInput" value="{{ old('mode', 'login') }}" />
      <!-- Input Nama Lengkap / Nama Perusahaan (Muncul saat Daftar) -->
      <div class="input-group hidden" id="nameGroup">
        <svg class="left-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
        </svg>
        <input type="text" id="fullName" name="name" value="{{ old('name') }}" placeholder="Nama Lengkap" />
      </div>

      <div class="input-group">
        <svg class="left-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
        </svg>
        <input type="email" id="emailInput" name="email" value="{{ old('email') }}" placeholder="Email" required />
      </div>

      <div class="input-group">
        <svg class="left-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
        </svg>
        <input type="password" id="passwordInput" name="password" placeholder="Kata Sandi" required />
        <button type="button" class="toggle-pass" id="togglePassBtn" title="Tampilkan/Sembunyikan Sandi">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
            <line x1="1" y1="1" x2="23" y2="23"/>
          </svg>
        </button>
      </div>

      <div class="forgot-row" id="forgotRow">
        <a href="{{ route($initialRole === 'employer' ? 'hr.password.request' : 'password.request') }}" id="forgotLink">Lupa kata sandi?</a>
      </div>

      <label class="consent-row hidden" id="registerConsentRow" for="privacyConsent">
        <input type="checkbox" id="privacyConsent" name="privacy_consent" value="1" @checked(old('privacy_consent'))>
        <span>Saya telah membaca dan menyetujui <a href="{{ route('privacy') }}" target="_blank" rel="noopener">Kebijakan Privasi</a> RIPKI, termasuk pemrosesan data akun saya.</span>
      </label>

      <button type="submit" class="btn-submit" id="submitBtn">Masuk ke Dashboard Pelamar</button>
    </form>

    <!-- Login / Daftar dengan Google (peran mengikuti tab yang aktif) -->
    <div class="divider"><span>atau</span></div>

    <a href="{{ route('google.redirect', ['role' => $initialRole]) }}" class="btn-google" id="googleBtn">
      <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
        <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
        <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
        <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
        <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
      </svg>
      <span id="googleBtnText">Masuk dengan Google</span>
    </a>

    <div class="divider">
      <span id="dividerText">Belum punya akun?</span>
    </div>

    <button type="button" class="switch-btn" id="toggleModeBtn">Daftar Akun Baru Gratis</button>

    <a href="{{ route('home') }}" class="back-home">&larr; Kembali ke Beranda</a>
  </main>

  <!-- Animasi: Lenis + GSAP + Motion -->
  <script type="module">
    import { animate, hover } from "https://cdn.jsdelivr.net/npm/motion@11.11.13/+esm";

    const lenis = new Lenis({ duration: 1.1, smoothWheel: true });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => { lenis.raf(time * 1000); });
    gsap.ticker.lagSmoothing(0);

    gsap.from(".top-brand", { y: -20, opacity: 0, duration: 0.8, ease: "power3.out" });
    gsap.from(".aura-ring", { scale: 0.85, opacity: 0, duration: 1.2, stagger: 0.15, ease: "power2.out" });

    const authCard = document.getElementById("loginCard");
    animate(
      authCard,
      { opacity: [0, 1], y: [32, 0], scale: [0.96, 1] },
      { duration: 0.75, easing: [0.22, 1, 0.36, 1] }
    );

    hover(authCard, (element) => {
      animate(element, { y: -4 }, { duration: 0.3 });
      return () => animate(element, { y: 0 }, { duration: 0.3 });
    });

    const submitBtn = document.getElementById("submitBtn");
    hover(submitBtn, (element) => {
      animate(element, { scale: 1.02 }, { duration: 0.2 });
      return () => animate(element, { scale: 1 }, { duration: 0.2 });
    });
  </script>

  <script>
    const LOGIN_URL = "{{ route('login.attempt') }}";
    const REGISTER_URL = "{{ route('register') }}";
    const FORGOT_URLS = {
      seeker: "{{ route('password.request') }}",
      employer: "{{ route('hr.password.request') }}",
    };
    const GOOGLE_URL = "{{ route('google.redirect') }}";

    // State awal dari server (supaya pilihan tetap ada setelah error validasi)
    let isRegisterMode = @json(old('mode') === 'register');
    let selectedRole = @json($initialRole); // 'seeker' = Pencari Kerja, 'employer' = Penyedia Kerja (HR)

    const roleSeekerBtn = document.getElementById('roleSeekerBtn');
    const roleEmployerBtn = document.getElementById('roleEmployerBtn');
    const nameGroup = document.getElementById('nameGroup');
    const fullNameInput = document.getElementById('fullName');
    const emailInput = document.getElementById('emailInput');
    const passwordInput = document.getElementById('passwordInput');
    const formTitle = document.getElementById('formTitle');
    const formSubtitle = document.getElementById('formSubtitle');
    const submitBtn = document.getElementById('submitBtn');
    const forgotRow = document.getElementById('forgotRow');
    const forgotLink = document.getElementById('forgotLink');
    const dividerText = document.getElementById('dividerText');
    const toggleModeBtn = document.getElementById('toggleModeBtn');
    const statusBox = document.getElementById('statusBox');
    const authForm = document.getElementById('authForm');
    const roleInput = document.getElementById('roleInput');
    const modeInput = document.getElementById('modeInput');
    const googleBtn = document.getElementById('googleBtn');
    const googleBtnText = document.getElementById('googleBtnText');
    const consentRow = document.getElementById('registerConsentRow');
    const consentInput = document.getElementById('privacyConsent');

    function updateFormLabels() {
      // Sinkronkan form dengan pilihan peran dan mode
      roleInput.value = selectedRole;
      modeInput.value = isRegisterMode ? 'register' : 'login';
      authForm.action = isRegisterMode ? REGISTER_URL : LOGIN_URL;
      forgotLink.href = FORGOT_URLS[selectedRole];

      if (selectedRole === 'seeker') {
        roleSeekerBtn.classList.add('active');
        roleEmployerBtn.classList.remove('active');
        fullNameInput.placeholder = 'Nama Lengkap Pelamar';
        emailInput.placeholder = 'Email Pribadi';

        if (isRegisterMode) {
          formTitle.textContent = 'Daftar Pencari Kerja';
          formSubtitle.textContent = 'Buat akun pencari kerja gratis dan lamar ribuan lowongan resmi RIPKI.';
          submitBtn.textContent = 'Daftar & Buka Dashboard Pelamar';
        } else {
          formTitle.textContent = 'Masuk sebagai Pencari Kerja';
          formSubtitle.textContent = 'Jelajahi ribuan lowongan kerja terverifikasi dan wujudkan karier impianmu bersama RIPKI.';
          submitBtn.textContent = 'Masuk ke Dashboard Pelamar';
        }
      } else {
        roleEmployerBtn.classList.add('active');
        roleSeekerBtn.classList.remove('active');
        fullNameInput.placeholder = 'Nama Perusahaan / Instansi';
        emailInput.placeholder = 'Email Resmi Perusahaan / HRD';

        if (isRegisterMode) {
          formTitle.textContent = 'Daftar Penyedia Kerja (HR)';
          formSubtitle.textContent = 'Daftarkan perusahaan Anda untuk memasang iklan lowongan dan menyaring kandidat terbaik.';
          submitBtn.textContent = 'Daftar & Buka Dashboard HR';
        } else {
          formTitle.textContent = 'Masuk sebagai Penyedia Kerja';
          formSubtitle.textContent = 'Kelola lowongan pekerjaan perusahaan Anda dan pantau kandidat pelamar secara real-time.';
          submitBtn.textContent = 'Masuk ke Dashboard HR';
        }
      }

      if (isRegisterMode) {
        nameGroup.classList.remove('hidden');
        fullNameInput.required = true;
        forgotRow.classList.add('hidden');
        consentRow.classList.remove('hidden');
        consentInput.required = true;
        dividerText.textContent = 'Sudah memiliki akun?';
        toggleModeBtn.textContent = 'Masuk dengan Email';
      } else {
        nameGroup.classList.add('hidden');
        fullNameInput.required = false;
        forgotRow.classList.remove('hidden');
        consentRow.classList.add('hidden');
        consentInput.required = false;
        consentInput.checked = false;
        dividerText.textContent = 'Belum punya akun?';
        toggleModeBtn.textContent = 'Daftar Akun Baru Gratis';
      }

      // Tombol Google mengikuti peran yang dipilih
      googleBtn.href = GOOGLE_URL + '?role=' + encodeURIComponent(selectedRole);
      googleBtnText.textContent = isRegisterMode ? 'Daftar dengan Google' : 'Masuk dengan Google';
    }

    function clearStatus() {
      statusBox.className = 'status-msg';
      statusBox.textContent = '';
    }

    roleSeekerBtn.addEventListener('click', () => {
      selectedRole = 'seeker';
      clearStatus();
      updateFormLabels();
    });

    roleEmployerBtn.addEventListener('click', () => {
      selectedRole = 'employer';
      clearStatus();
      updateFormLabels();
    });

    toggleModeBtn.addEventListener('click', () => {
      isRegisterMode = !isRegisterMode;
      clearStatus();
      updateFormLabels();
    });

    document.getElementById('togglePassBtn').addEventListener('click', () => {
      passwordInput.type = passwordInput.type === 'password' ? 'text' : 'password';
    });

    // Daftar lewat Google juga harus menyetujui Kebijakan Privasi dulu
    googleBtn.addEventListener('click', (e) => {
      if (isRegisterMode && !consentInput.checked) {
        e.preventDefault();
        statusBox.className = 'status-msg error';
        statusBox.textContent = 'Centang persetujuan Kebijakan Privasi dulu untuk mendaftar dengan Google.';
        consentInput.focus();
      }
    });

    // Tampilkan label sesuai state awal
    updateFormLabels();
  </script>
</body>
</html>
