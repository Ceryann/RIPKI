<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title') — RIPKI Karier Indonesia</title>
  <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
  <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/favicon-192.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@700;800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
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

    .aurora-backdrop {
      position: fixed; inset: 0; pointer-events: none; z-index: 0; overflow: hidden;
      background: linear-gradient(180deg, #ffffff 0%, #F4FAFD 100%);
    }
    .aurora-ribbon-1 {
      position: absolute; top: -12%; left: -15%; width: 130%; height: 55%;
      background: linear-gradient(115deg, rgba(6,91,152,.16) 0%, rgba(13,184,211,.16) 45%, rgba(27,127,220,.12) 80%, transparent 100%);
      filter: blur(65px); transform: rotate(-6deg); border-radius: 45% 55% 60% 40%;
    }
    .aurora-ribbon-2 {
      position: absolute; bottom: -15%; right: -10%; width: 120%; height: 50%;
      background: linear-gradient(295deg, rgba(13,184,211,.14) 0%, rgba(6,91,152,.13) 55%, transparent 100%);
      filter: blur(70px); transform: rotate(5deg); border-radius: 60% 40% 45% 55%;
    }

    .top-brand {
      position: fixed; top: 26px; left: 32px; display: flex; align-items: center; gap: 12px;
      text-decoration: none; z-index: 10;
    }
    .logo-box {
      width: 42px; height: 42px; border-radius: 12px;
      background: linear-gradient(135deg, var(--arctic-royal) 0%, var(--arctic-cyan) 100%);
      display: flex; align-items: center; justify-content: center;
      box-shadow: 0 4px 14px rgba(13, 184, 211, 0.35);
    }
    .logo-box img { height: 25px; width: auto; object-fit: contain; filter: brightness(0) invert(1); }
    .brand-text-wrap { display: flex; flex-direction: column; }
    .brand-title { font-family: 'Lato', sans-serif; font-weight: 900; font-size: 20px; letter-spacing: .08em; color: var(--arctic-royal); line-height: 1; }
    .brand-sub { font-weight: 700; font-size: 9px; letter-spacing: .14em; color: var(--arctic-ocean); margin-top: 3px; }

    .auth-card {
      position: relative; z-index: 2; width: 100%; max-width: 430px;
      background: linear-gradient(180deg, rgba(13,184,211,.08) 0%, var(--card-bg) 32%);
      backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px);
      border: 1px solid var(--border); border-radius: 28px; padding: 32px 28px 28px;
      box-shadow: 0 22px 50px -10px rgba(25,53,70,.14), 0 4px 16px rgba(13,184,211,.08);
      text-align: center;
    }
    .card-badge-icon {
      width: 50px; height: 50px; margin: 0 auto 14px; border-radius: 15px; background: #fff;
      border: 1px solid rgba(6,91,152,.14); box-shadow: 0 8px 20px rgba(6,91,152,.1);
      display: grid; place-items: center; color: var(--arctic-royal);
    }
    .portal-chip {
      display: inline-block; margin-bottom: 10px; padding: 4px 12px; border-radius: 999px;
      background: #E8F3FA; color: var(--arctic-royal); font-size: 11.5px; font-weight: 600;
      border: 1px solid rgba(6,91,152,.1);
    }
    .auth-card h1 { font-family: 'Lato', sans-serif; font-size: 22px; font-weight: 900; color: var(--arctic-royal); margin-bottom: 6px; letter-spacing: -.01em; }
    .auth-card p.subtitle { font-size: 12.5px; color: var(--muted); line-height: 1.6; margin-bottom: 18px; }
    .auth-card p.subtitle strong { color: var(--arctic-slate); }

    .input-group { position: relative; margin-bottom: 12px; text-align: left; }
    .input-group svg.left-icon {
      position: absolute; left: 15px; top: 50%; transform: translateY(-50%);
      color: #6b8596; width: 17px; height: 17px; pointer-events: none;
    }
    .input-group input {
      width: 100%; padding: 13px 42px 13px 44px; border-radius: 13px; border: 1.5px solid #d5e7f2;
      background: var(--input-bg); color: var(--text-dark); font-family: 'Poppins', sans-serif;
      font-size: 13.5px; outline: none; transition: border-color .2s, background .2s, box-shadow .2s;
    }
    .input-group input::placeholder { color: #7e98a8; }
    .input-group input:focus { border-color: var(--arctic-cyan); background: #fff; box-shadow: 0 0 0 3px rgba(13,184,211,.14); }
    .input-group input.otp-input {
      padding: 14px 16px; text-align: center; font-family: 'Lato', sans-serif;
      font-size: 26px; font-weight: 800; letter-spacing: .5em; text-indent: .5em;
    }
    .toggle-pass {
      position: absolute; right: 13px; top: 50%; transform: translateY(-50%);
      background: none; border: none; color: #6b8596; cursor: pointer; display: grid; place-items: center; padding: 4px;
    }
    .toggle-pass:hover { color: var(--arctic-royal); }

    .btn-submit {
      width: 100%; margin-top: 6px; padding: 13.5px; border-radius: 14px; border: none;
      background: linear-gradient(135deg, var(--arctic-royal) 0%, var(--arctic-ocean) 100%);
      color: #fff; font-family: 'Lato', sans-serif; font-size: 14.5px; font-weight: 800; letter-spacing: .02em;
      cursor: pointer; box-shadow: 0 8px 22px rgba(6,91,152,.32); transition: background .25s, box-shadow .25s;
    }
    .btn-submit:hover { background: linear-gradient(135deg, var(--arctic-ocean) 0%, var(--arctic-cyan) 100%); box-shadow: 0 10px 26px rgba(13,184,211,.4); }

    .link-btn {
      background: none; border: none; padding: 0; cursor: pointer; font-family: 'Poppins', sans-serif;
      font-size: 12.5px; font-weight: 600; color: var(--arctic-ocean); text-decoration: none;
    }
    .link-btn:hover { color: var(--arctic-royal); text-decoration: underline; }
    .sub-actions { margin-top: 14px; font-size: 12.5px; color: var(--muted); }

    .status-msg { font-size: 12.5px; margin-bottom: 14px; padding: 9px 12px; border-radius: 10px; text-align: left; line-height: 1.5; }
    .status-msg.error { background: rgba(220,38,38,.08); border: 1px solid rgba(220,38,38,.3); color: #b91c1c; }
    .status-msg.success { background: rgba(13,184,211,.14); border: 1px solid rgba(13,184,211,.4); color: var(--arctic-slate); }

    .back-home { margin-top: 16px; display: inline-block; font-size: 12px; font-weight: 500; color: var(--muted); text-decoration: none; }
    .back-home:hover { color: var(--arctic-ocean); }

    .steps { display: flex; justify-content: center; gap: 6px; margin-bottom: 16px; }
    .steps span { width: 28px; height: 5px; border-radius: 999px; background: #d5e7f2; }
    .steps span.on { background: linear-gradient(90deg, var(--arctic-royal), var(--arctic-cyan)); }

    @media (max-width: 600px) {
      .top-brand { position: static; margin-bottom: 20px; }
      body { justify-content: flex-start; padding-top: 28px; }
    }
  </style>
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>
  <div class="aurora-backdrop">
    <div class="aurora-ribbon-1"></div>
    <div class="aurora-ribbon-2"></div>
  </div>

  <a href="{{ route('home') }}" class="top-brand">
    <div class="logo-box">
      <img src="{{ asset('assets/logo-growth.png') }}" alt="Logo RIPKI">
    </div>
    <div class="brand-text-wrap">
      <span class="brand-title">RIPKI</span>
      <span class="brand-sub">KARIER INDONESIA</span>
    </div>
  </a>

  <main class="auth-card">
    @yield('content')

    @hasSection('back-link')
      @yield('back-link')
    @else
      <a href="{{ route('login', ['role' => $loginRole]) }}" class="back-home">&larr; Kembali ke halaman masuk</a>
    @endif
  </main>

  @stack('scripts')
</body>
</html>
