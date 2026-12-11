<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>RIPKI - Portal Resmi Lowongan Kerja & Rekrutmen Profesional Indonesia</title>
  <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
  <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/favicon-192.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('assets/apple-touch-icon.png') }}">
  <meta name="description" content="RIPKI (Rekrutmen & Informasi Profesional Karier Indonesia) - Dari Langkah Pertama Hingga Puncak Karier Impianmu. Menghubungkan talenta Indonesia dengan 8.200+ perusahaan terverifikasi.">

  <!-- Fonts: Anton, Archivo, JetBrains Mono, Montserrat, Poppins -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,300;0,400;0,700;0,900;1,400;1,700&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">
  
  <!-- FontAwesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <script>
    document.documentElement.classList.add('js-anim');
  </script>
  <!-- CDN GSAP + ScrollTrigger & Lenis -->
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
  <script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>

  <script type="module">
    import { animate, inView, hover, stagger } from "https://cdn.jsdelivr.net/npm/motion@11.11.13/+esm";

    gsap.registerPlugin(ScrollTrigger);

    // 1. Lenis Smooth Scroll + Sinkronisasi GSAP ScrollTrigger
    const lenis = new Lenis({
      duration: 1.15,
      smoothWheel: true
    });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => { lenis.raf(time * 1000); });
    gsap.ticker.lagSmoothing(0);

    // Smooth scroll untuk semua link internal (#...)
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        const targetId = this.getAttribute('href');
        if (targetId.length > 1 && document.querySelector(targetId)) {
          e.preventDefault();
          lenis.scrollTo(targetId);
        }
      });
    });

    // 2. GSAP + ScrollTrigger: Animasi Judul & Tiap Section saat di-scroll
    gsap.utils.toArray("section").forEach((sec) => {
      gsap.from(sec, {
        scrollTrigger: {
          trigger: sec,
          start: "top 85%",
          once: true
        },
        y: 30,
        opacity: 0,
        duration: 0.8,
        ease: "power3.out"
      });
    });

    // 3. MOTION: Animasi Masuk Card & Hover untuk Semua Kartu di index.html
    const indexCards = document.querySelectorAll(".card, [class*='card']");
    indexCards.forEach((card, idx) => {
      inView(card, () => {
        animate(
          card,
          { opacity: [0, 1], y: [28, 0], scale: [0.97, 1] },
          { duration: 0.6, delay: (idx % 4) * 0.08, easing: [0.22, 1, 0.36, 1] }
        );
      }, { amount: 0.15 });

      hover(card, (el) => {
        animate(el, { y: -7, scale: 1.015 }, { duration: 0.25 });
        return () => animate(el, { y: 0, scale: 1 }, { duration: 0.25 });
      });
    });
  </script>

  <style>
    /* Reset & Aurora Theme Tokens */
    *, *::before, *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

:root {
      --ink: #193546;
      --white: #ffffff;
      
      /* Arctic Depths Palette */
      --aurora-purple: #065B98;
      --aurora-berry: #1B7FDC;
      --aurora-deep: #193546;
      --aurora-light-purple: #1B7FDC;
      --aurora-light-berry: #0DB8D3;
      --aurora-glow-soft: rgba(13, 184, 211, 0.18);

      --muted: #4b6475;
      --muted-2: #587285;
      --wash: #F2F9FC;
      --giant: #e2eff5;
      --hairline: #d4e6f0;
      --hl: 1;
    }

    html {
      overflow-x: clip;
      scroll-behavior: smooth;
      background-color: var(--white);
      color: var(--ink);
      font-family: 'Poppins', sans-serif;
    }

    body {
      overflow-x: clip;
      margin: 0;
      padding: 0;
      -webkit-font-smoothing: antialiased;
      background-color: #FAF9FC;
    }

    /* Entrance animations */
    .js-anim .ent {
      opacity: 0;
    }

    .anim-done .ent {
      opacity: 1 !important;
      transform: none !important;
      clip-path: none !important;
      text-shadow: none !important;
    }

    /* Typography helpers */
    .font-anton {
      font-family: 'Lato', sans-serif;
      text-transform: uppercase;
      font-weight: 400;
    }

    .font-mono {
      font-family: 'JetBrains Mono', ui-monospace, monospace;
    }

    .font-poppins {
      font-family: 'Poppins', sans-serif;
    }

    .font-montserrat {
      font-family: 'Lato', sans-serif;
    }

    /* ================= SECTION 1: GLOBE HERO ================= */
    .hwrap {
      position: relative;
      width: 100%;
      height: 100vh;
      height: 100svh;
      z-index: 1;
    }

    html.sticky .hwrap {
      height: 165vh;
    }

    section.hero {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 100vh;
      height: 100svh;
      background: var(--white);
      overflow: hidden;
      z-index: 1;
    }

    html.sticky section.hero {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
    }

    .gwrap {
      position: absolute;
      inset: 0;
      pointer-events: none;
      z-index: 1;
    }

    #globe {
      width: 100%;
      height: 100%;
      display: block;
    }

    .hf {
      position: absolute;
      left: 0;
      top: 0;
      width: calc(1440 * var(--uc, 1px));
      height: calc(900 * var(--uc, 1px));
      pointer-events: auto;
      z-index: 2;
    }

    /* Logo RIPKI */
    .hero-logo {
      position: absolute;
      left: calc(64 * var(--uc, 1px));
      top: calc(40 * var(--uc, 1px));
      display: flex;
      align-items: center;
      gap: calc(10 * var(--uc, 1px));
      text-decoration: none;
      color: var(--aurora-purple);
    }

    .logo-badge {
      width: calc(44 * var(--uc, 1px));
      height: calc(44 * var(--uc, 1px));
      border-radius: calc(12 * var(--uc, 1px));
      background: linear-gradient(135deg, #065B98 0%, #193546 100%);
      color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Lato', sans-serif;
      font-weight: 800;
      font-size: calc(23 * var(--uc, 1px));
      box-shadow: 0 4px 15px rgba(13, 184, 211, 0.35);
    }

    .logo-text {
      font-family: 'Lato', sans-serif;
      font-weight: 800;
      font-size: calc(22 * var(--uc, 1px));
      letter-spacing: -.02em;
      color: var(--aurora-purple);
      line-height: 1;
    }

    .logo-sub {
      font-family: 'Lato', sans-serif;
      font-size: calc(9 * var(--uc, 1px));
      font-weight: 600;
      color: var(--aurora-berry);
      text-transform: uppercase;
      letter-spacing: .08em;
      margin-top: 3px;
    }

    /* Vertical Mono Nav */
    ul.vnav {
      position: absolute;
      left: calc(64 * var(--uc, 1px));
      top: calc(115 * var(--uc, 1px));
      list-style: none;
      display: flex;
      flex-direction: column;
    }

    ul.vnav li a {
      display: inline-block;
      font-family: 'JetBrains Mono', monospace;
      font-weight: 500;
      font-size: max(calc(13 * var(--uc, 1px)), 11px);
      line-height: 1;
      letter-spacing: .09em;
      text-transform: uppercase;
      color: var(--ink);
      text-decoration: none;
      padding: calc(6.1 * var(--uc, 1px)) 0;
      transition: color .25s ease;
    }

    ul.vnav li a:hover {
      color: var(--aurora-berry);
    }

    .nav-tag {
      display: inline-block;
      font-size: 9px;
      font-weight: 700;
      background: var(--aurora-berry);
      color: #fff;
      padding: 2px 7px;
      border-radius: 999px;
      margin-left: 6px;
      vertical-align: middle;
    }

    /* Copy Block */
    .copy {
      position: absolute;
      left: calc(64 * var(--uc, 1px));
      top: calc(260 * var(--uc, 1px));
      width: calc(640 * var(--uc, 1px));
    }

    .overline {
      font-family: 'Lato', sans-serif;
      font-weight: 700;
      font-size: max(calc(14.5 * var(--uc, 1px)), 12px);
      line-height: 1;
      text-transform: uppercase;
      letter-spacing: .06em;
      color: var(--aurora-berry);
      margin-bottom: calc(10 * var(--uc, 1px));
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .overline .dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: var(--aurora-berry);
      display: inline-block;
      animation: pulseDot 2s infinite;
    }

    @keyframes pulseDot {
      0%, 100% { transform: scale(1); opacity: 1; }
      50% { transform: scale(1.4); opacity: 0.6; }
    }

    h1.hl {
      font-family: 'Lato', sans-serif;
      font-weight: 900;
      text-transform: uppercase;
      font-size: calc(112 * var(--uc, 1px));
      line-height: .95;
      letter-spacing: -.004em;
      color: var(--aurora-purple);
      margin: 0;
    }

    h1.hl span.ln {
      display: block;
      white-space: nowrap;
    }

    h1.hl span.ln.accent {
      color: var(--aurora-berry);
    }

    p.lede {
      font-family: 'Poppins', sans-serif;
      font-weight: 400;
      font-size: max(calc(17 * var(--uc, 1px)), 13px);
      line-height: 1.55;
      color: var(--muted);
      max-width: max(calc(440 * var(--uc, 1px)), 260px);
      margin-top: calc(18 * var(--uc, 1px));
    }

    .btns {
      display: flex;
      flex-direction: row;
      flex-wrap: wrap;
      gap: calc(14 * var(--uc, 1px));
      margin-top: calc(22 * var(--uc, 1px));
    }

    .pill-btn {
      height: max(calc(42 * var(--uc, 1px)), 35px);
      padding: 0 max(calc(24 * var(--uc, 1px)), 16px);
      border-radius: 999px;
      font-family: 'Lato', sans-serif;
      font-weight: 600;
      font-size: max(calc(12 * var(--uc, 1px)), 11px);
      letter-spacing: .04em;
      text-transform: uppercase;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      transition: all .25s ease;
      cursor: pointer;
    }

    .pill-btn.aurora-fill {
      background: linear-gradient(135deg, #065B98 0%, #193546 100%);
      color: var(--white);
      border: none;
      box-shadow: 0 4px 15px rgba(13, 184, 211, 0.3);
    }

    .pill-btn.aurora-fill:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 22px rgba(13, 184, 211, 0.45);
    }

    .pill-btn.aurora-outline {
      background: transparent;
      color: var(--aurora-purple);
      border: 1.5px solid var(--aurora-purple);
    }

    .pill-btn.aurora-outline:hover {
      background: var(--aurora-purple);
      color: var(--white);
    }

    .pill-btn.portal-btn {
      background: #ffffff;
      color: var(--aurora-berry);
      border: 1.5px solid var(--aurora-berry);
    }

    .pill-btn.portal-btn:hover {
      background: var(--aurora-berry);
      color: #ffffff;
    }

    /* ================= SECTION 2: HORIZON GLOW & STATS ================= */
    div.hz {
      position: fixed;
      inset: 0;
      z-index: 2;
      pointer-events: none;
      display: none;
    }

    section.stats {
      position: relative;
      z-index: 3;
      background: #ffffff;
      width: 100%;
      box-shadow: 0 -20px 40px rgba(0,0,0,0.03);
    }

    .stats .pin {
      position: sticky;
      top: min(0px, calc(100vh - (900 * var(--us, 1px))));
      height: calc(900 * var(--us, 1px));
      z-index: 1;
      pointer-events: none;
    }

    .stats .col {
      position: relative;
      margin-top: calc(-900 * var(--us, 1px));
      height: calc((320 + 5 * 175 + 160) * var(--us, 1px));
      z-index: 2;
    }

    .ph {
      position: absolute;
      left: calc(64 * var(--us, 1px));
      top: calc(75 * var(--us, 1px));
      width: calc(440 * var(--us, 1px));
      height: calc(230 * var(--us, 1px));
      overflow: hidden;
      border-radius: calc(16 * var(--us, 1px));
      background: var(--aurora-deep);
      box-shadow: 0 15px 35px rgba(6, 91, 152, 0.15);
      pointer-events: auto;
    }

    .ph i {
      position: absolute;
      inset: 0;
      background-image: url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=1200&auto=format&fit=crop');
      background-size: cover;
      background-position: 50% 50%;
      display: block;
      transition: transform 1.6s cubic-bezier(.2,.7,.2,1);
    }

    h2.big {
      position: absolute;
      left: calc(64 * var(--us, 1px));
      top: calc(335 * var(--us, 1px));
      width: calc(460 * var(--us, 1px));
      font-family: 'Lato', sans-serif;
      text-transform: uppercase;
      font-weight: 900;
      font-size: calc(74 * var(--us, 1px));
      line-height: .98;
      letter-spacing: .01em;
      color: var(--aurora-purple);
      pointer-events: auto;
    }

    h2.big span.ln {
      display: block;
      white-space: nowrap;
    }

    h2.big span.ln.accent {
      color: var(--aurora-berry);
    }

    .intro {
      position: absolute;
      left: calc(560 * var(--us, 1px));
      top: calc(75 * var(--us, 1px));
      width: calc(385 * var(--us, 1px));
      font-family: 'Poppins', sans-serif;
      font-weight: 400;
      font-size: max(calc(14.5 * var(--us, 1px)), 12.5px);
      line-height: 1.65;
      color: var(--muted-2);
      background: rgba(250, 249, 252, 0.7);
      border: 1px solid rgba(6, 91, 152, 0.08);
      border-radius: calc(16 * var(--us, 1px));
      padding: calc(22 * var(--us, 1px));
    }

    .intro strong {
      color: var(--aurora-purple);
    }

    .intro p + p {
      margin-top: calc(16 * var(--us, 1px));
    }

    .intro .links-row {
      margin-top: calc(22 * var(--us, 1px));
      display: flex;
      flex-direction: column;
      gap: calc(10 * var(--us, 1px));
    }

    .intro .links-row a {
      color: var(--aurora-purple);
      font-family: 'Lato', sans-serif;
      font-weight: 600;
      font-size: max(calc(13 * var(--us, 1px)), 11.5px);
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: color .2s;
    }

    .intro .links-row a:hover {
      color: var(--aurora-berry);
    }

    ul.nums {
      position: absolute;
      left: calc(990 * var(--us, 1px));
      top: calc(75 * var(--us, 1px));
      width: calc(390 * var(--us, 1px));
      list-style: none;
    }

    ul.nums li {
      height: calc(165 * var(--us, 1px));
      position: relative;
      padding-top: calc(12 * var(--us, 1px));
    }

    ul.nums li + li::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 1px;
      background: var(--hairline);
      transform-origin: left;
      transform: scaleX(var(--hl, 1));
    }

    .stat-number {
      font-family: 'Lato', sans-serif;
      font-weight: 900;
      font-size: calc(74 * var(--us, 1px));
      line-height: 1;
      color: var(--aurora-berry);
      font-variant-numeric: tabular-nums;
      white-space: nowrap;
    }

    .stat-caption {
      font-family: 'Poppins', sans-serif;
      font-weight: 600;
      font-size: max(calc(15 * var(--us, 1px)), 12px);
      color: var(--aurora-purple);
      margin-top: calc(6 * var(--us, 1px));
    }

    .stat-sub {
      font-size: max(calc(12 * var(--us, 1px)), 10.5px);
      color: #887d99;
      margin-top: 3px;
    }

    /* ================= SECTION 3: RUNNER SCENE ================= */
    section.track {
      position: relative;
      background: var(--white);
      z-index: 4;
      width: 100%;
    }

    .scene {
      position: sticky;
      top: 0;
      left: 0;
      width: 100%;
      height: 100vh;
      height: 100lvh;
      overflow: hidden;
      background: linear-gradient(180deg, #FFFFFF 0%, #F0F9FC 65%, #E0F3FA 100%);
    }

    #runnerCanvas {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      display: block;
      z-index: 3;
      pointer-events: none;
    }

    .runner-phase-badge {
      position: absolute;
      top: calc(36 * var(--u, 1px));
      left: 50%;
      transform: translateX(-50%);
      font-family: 'Lato', sans-serif;
      font-weight: 700;
      font-size: calc(11.5 * var(--u, 1px));
      letter-spacing: .1em;
      text-transform: uppercase;
      color: var(--aurora-purple);
      background: rgba(255, 255, 255, 0.95);
      border: 1.5px solid rgba(13, 184, 211, 0.35);
      padding: calc(8 * var(--u, 1px)) calc(22 * var(--u, 1px));
      border-radius: 999px;
      box-shadow: 0 4px 20px rgba(6, 91, 152, 0.1);
      z-index: 4;
      white-space: nowrap;
      transition: all .3s;
    }

    .giant-letters {
      position: absolute;
      left: 0;
      top: calc(var(--edge-px, 500px) - calc(230 * var(--u, 1px)));
      font-family: 'Lato', sans-serif;
      font-weight: 900;
      font-size: calc(260 * var(--u, 1px));
      line-height: .8;
      color: rgba(6, 91, 152, 0.09);
      letter-spacing: .02em;
      white-space: nowrap;
      text-transform: uppercase;
      pointer-events: none;
      z-index: 2;
      will-change: transform;
    }

    .speed-readout {
      position: absolute;
      left: calc(32 * var(--u, 1px));
      top: calc(36 * var(--u, 1px));
      font-family: 'Lato', sans-serif;
      font-weight: 700;
      font-size: calc(12 * var(--u, 1px));
      letter-spacing: .06em;
      color: var(--aurora-berry);
      background: rgba(255, 255, 255, 0.95);
      padding: 8px 18px;
      border-radius: 999px;
      border: 1.5px solid rgba(13, 184, 211, 0.25);
      box-shadow: 0 4px 15px rgba(13, 184, 211, 0.12);
      z-index: 4;
      opacity: var(--ph, 1);
    }

    .ground-band {
      position: absolute;
      left: 0;
      top: var(--edge-px, 500px);
      right: 0;
      bottom: 0;
      background: linear-gradient(180deg, #180a26 0%, #0f2433 100%);
      color: var(--white);
      z-index: 3;
      overflow: hidden;
      border-top: 2px solid rgba(13, 184, 211, 0.4);
    }

    .services-strip {
      position: absolute;
      top: calc(55 * var(--u, 1px));
      left: 0;
      display: flex;
      flex-direction: row;
      gap: calc(100 * var(--u, 1px));
      will-change: transform;
    }

    .lead-block {
      display: flex;
      flex-direction: row;
      gap: calc(50 * var(--u, 1px));
      align-items: flex-start;
      flex-shrink: 0;
      padding-left: calc(30 * var(--u, 1px));
    }

    .lead-headline {
      font-family: 'Lato', sans-serif;
      font-weight: 900;
      font-size: calc(58 * var(--u, 1px));
      line-height: .98;
      white-space: nowrap;
      text-transform: uppercase;
      color: var(--white);
    }

    .lead-headline .aurora-color {
      color: var(--aurora-berry);
    }

    .lead-copy {
      width: calc(260 * var(--u, 1px));
      font-family: 'Poppins', sans-serif;
      font-size: calc(12 * var(--u, 1px));
      line-height: 1.6;
      color: rgba(255, 255, 255, 0.72);
    }

    .lead-copy p + p {
      margin-top: 1em;
    }

    .service-card {
      width: calc(275 * var(--u, 1px));
      padding: 0 calc(28 * var(--u, 1px));
      border-left: 1px solid rgba(255, 255, 255, 0.12);
      flex-shrink: 0;
    }

    .service-card:first-child {
      border-left: none;
    }

    .service-badge {
      display: inline-block;
      font-family: 'Lato', sans-serif;
      font-size: calc(9 * var(--u, 1px));
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .08em;
      color: #0DB8D3;
      background: rgba(13, 184, 211, 0.4);
      padding: 3px 8px;
      border-radius: 6px;
      margin-bottom: calc(12 * var(--u, 1px));
    }

    .service-icon {
      width: calc(36 * var(--u, 1px));
      height: calc(36 * var(--u, 1px));
      stroke: #0DB8D3;
      stroke-width: 1.5;
      stroke-linecap: round;
      stroke-linejoin: round;
      fill: none;
      display: block;
    }

    .service-title {
      font-family: 'Lato', sans-serif;
      font-weight: 900;
      font-size: calc(24 * var(--u, 1px));
      line-height: 1.05;
      margin-top: calc(16 * var(--u, 1px));
      text-transform: uppercase;
      color: #ffffff;
    }

    .service-body {
      font-family: 'Poppins', sans-serif;
      font-size: calc(12 * var(--u, 1px));
      line-height: 1.55;
      margin-top: calc(12 * var(--u, 1px));
      color: rgba(255, 255, 255, 0.7);
    }

.services-pill {
      position: absolute;
      bottom: calc(28 * var(--u, 1px));
      left: 50%;
      transform: translateX(-50%);
      border: 1.5px solid #0DB8D3;
      background: linear-gradient(135deg, #065B98 0%, #1B7FDC 100%);
      backdrop-filter: blur(8px);
      border-radius: 999px;
      padding: calc(10 * var(--u, 1px)) calc(24 * var(--u, 1px));
      font-family: 'Lato', sans-serif;
      font-weight: 700;
      font-size: calc(11 * var(--u, 1px));
      letter-spacing: .08em;
      text-transform: uppercase;
      color: var(--white);
      text-decoration: none;
      z-index: 4;
      opacity: 1;
      box-shadow: 0 4px 20px rgba(13, 184, 211, 0.35);
      transition: all .3s;
    }

    .services-pill:hover {
      background: #0DB8D3;
      color: #193546;
      transform: translateX(-50%) translateY(-2px);
      box-shadow: 0 8px 25px rgba(13, 184, 211, 0.6);
    }

    /* ================= SECTION 4: TRANSITION GATEWAY ================= */
    .portal-gateway {
      position: relative;
      z-index: 5;
      background: linear-gradient(180deg, #180a26 0%, #2f1747 45%, #FAF9FC 100%);
      color: var(--white);
      padding: 110px 24px 60px;
      text-align: center;
    }

    .portal-banner-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 8px 20px;
      border-radius: 999px;
      background: rgba(13, 184, 211, 0.28);
      border: 1px solid rgba(13, 184, 211, 0.55);
      font-family: 'Lato', sans-serif;
      font-weight: 700;
      font-size: 11px;
      letter-spacing: .12em;
      text-transform: uppercase;
      color: #ffd6e0;
      margin-bottom: 24px;
    }

    .portal-gateway h2 {
      font-family: 'Lato', sans-serif;
      font-weight: 800;
      font-size: clamp(32px, 5vw, 62px);
      line-height: 1.1;
      letter-spacing: -.02em;
      max-width: 950px;
      margin: 0 auto 16px;
    }

    .portal-gateway p {
      font-family: 'Poppins', sans-serif;
      font-size: clamp(14px, 1.8vw, 17px);
      color: #decfe9;
      max-width: 680px;
      margin: 0 auto 36px;
      line-height: 1.6;
    }

    /* ================= SECTION 5: BURSA INFO LOWONGAN KERJA LENGKAP ================= */
    #portal {
      position: relative;
      z-index: 5;
      background: #FAF9FC;
      color: #2D2738;
      font-family: 'Poppins', sans-serif;
      padding: 0 0 90px;
    }

    .portal-container {
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 24px;
    }

    .portal-search-box {
      background: #ffffff;
      border-radius: 24px;
      box-shadow: 0 15px 40px -10px rgba(6, 91, 152, 0.12);
      border: 1px solid rgba(6, 91, 152, 0.1);
      padding: 26px 30px;
      margin-top: -45px;
      position: relative;
      z-index: 10;
    }

    .portal-tabs {
      display: flex;
      gap: 10px;
      overflow-x: auto;
      padding-bottom: 16px;
      border-bottom: 1px solid #ede8f5;
    }

    .p-tab {
      padding: 10px 18px;
      border-radius: 12px;
      font-family: 'Lato', sans-serif;
      font-weight: 600;
      font-size: 13px;
      border: none;
      background: transparent;
      color: #665b77;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      white-space: nowrap;
      transition: all .2s;
    }

    .p-tab.active {
      background: #f1eaf7;
      color: var(--aurora-purple);
      font-weight: 700;
    }

    .p-tab:hover:not(.active) {
      background: #FAF9FC;
      color: var(--aurora-berry);
    }

    .portal-inputs {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)) 160px;
      gap: 16px;
      margin-top: 20px;
      align-items: center;
    }

    .p-field {
      background: #FAF9FC;
      border: 1px solid #e5dfed;
      border-radius: 14px;
      padding: 10px 14px;
      transition: all .2s;
    }

    .p-field:focus-within {
      border-color: var(--aurora-berry);
      background: #ffffff;
      box-shadow: 0 0 0 3px rgba(13, 184, 211, 0.1);
    }

    .p-field label {
      display: block;
      font-size: 10px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .06em;
      color: #887d99;
    }

    .p-field input, .p-field select {
      width: 100%;
      border: none;
      background: transparent;
      font-family: 'Poppins', sans-serif;
      font-size: 13px;
      color: #231336;
      outline: none;
      margin-top: 4px;
    }

    .p-search-btn {
      height: 54px;
      background: linear-gradient(135deg, #065B98 0%, #193546 100%);
      color: #ffffff;
      border: none;
      border-radius: 14px;
      font-family: 'Lato', sans-serif;
      font-weight: 700;
      font-size: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      cursor: pointer;
      box-shadow: 0 8px 25px -4px rgba(13, 184, 211, 0.35);
      transition: all .3s;
    }

    .p-search-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 28px -4px rgba(13, 184, 211, 0.5);
    }

    /* Lowongan Kerja Cards Grid */
    .cards-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(285px, 1fr));
      gap: 24px;
      margin-top: 36px;
    }

    .j-card {
      background: #ffffff;
      border-radius: 20px;
      overflow: hidden;
      border: 1px solid #ebe6f2;
      box-shadow: 0 6px 20px -4px rgba(6, 91, 152, 0.05);
      display: flex;
      flex-direction: column;
      transition: all .3s ease;
    }

    .j-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 18px 35px -8px rgba(6, 91, 152, 0.12);
      border-color: #d1b8e8;
    }

    .j-card-img {
      height: 160px;
      position: relative;
      overflow: hidden;
    }

    .j-card-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform .6s ease;
    }

    .j-card:hover .j-card-img img {
      transform: scale(1.08);
    }

    .j-badge {
      position: absolute;
      top: 12px;
      left: 12px;
      padding: 4px 10px;
      border-radius: 999px;
      font-family: 'Lato', sans-serif;
      font-size: 10px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .05em;
    }

    .j-badge.bumn {
      background: #065B98;
      color: #fff;
    }

    .j-badge.fresh {
      background: #10875b;
      color: #fff;
    }

    .j-badge.pro {
      background: #193546;
      color: #fff;
    }

    .j-card-body {
      padding: 18px 20px;
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .j-company {
      font-size: 11.5px;
      font-weight: 600;
      color: #887d99;
      display: flex;
      align-items: center;
      gap: 6px;
      margin-bottom: 4px;
    }

    .j-title {
      font-family: 'Lato', sans-serif;
      font-size: 16px;
      font-weight: 700;
      color: #231336;
      line-height: 1.3;
    }

    .j-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin: 12px 0;
      font-size: 11px;
      color: #6a6177;
    }

    .j-meta span {
      background: #f5f2fa;
      padding: 4px 8px;
      border-radius: 6px;
    }

    .j-footer {
      padding-top: 14px;
      border-top: 1px solid #f0ecf6;
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: auto;
    }

    .j-stipend {
      font-size: 11px;
      color: #777;
    }

    .j-stipend strong {
      display: block;
      font-size: 13.5px;
      color: var(--aurora-purple);
      font-weight: 700;
    }

    .j-apply-btn {
      padding: 8px 16px;
      border-radius: 10px;
      font-family: 'Lato', sans-serif;
      font-size: 12px;
      font-weight: 700;
      border: 1.5px solid var(--aurora-purple);
      background: transparent;
      color: var(--aurora-purple);
      cursor: pointer;
      transition: all .2s;
    }

    .j-apply-btn:hover {
      background: var(--aurora-purple);
      color: #ffffff;
    }

    .employer-banner {
      margin-top: 80px;
      background: linear-gradient(135deg, #2a1542 0%, #065B98 50%, #701c34 100%);
      border-radius: 28px;
      padding: 45px 40px;
      color: #ffffff;
      display: grid;
      grid-template-columns: 1fr auto;
      gap: 30px;
      align-items: center;
      box-shadow: 0 15px 40px rgba(6, 91, 152, 0.2);
    }

    
    /* ================= COMPREHENSIVE RESPONSIVE MOBILE & TABLET STYLES ================= */
    
    /* Hamburger Menu Button */
    .mobile-burger-btn {
      display: none;
      background: #FAF9FC;
      border: 1px solid rgba(6, 91, 152, 0.15);
      border-radius: 10px;
      width: 40px;
      height: 40px;
      color: var(--aurora-purple);
      font-size: 18px;
      cursor: pointer;
      align-items: center;
      justify-content: center;
      transition: all 0.2s;
    }

    .mobile-nav-drawer {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(25, 12, 38, 0.95);
      backdrop-filter: blur(15px);
      z-index: 1000;
      padding: 30px 24px;
      flex-direction: column;
      justify-content: space-between;
      color: #ffffff;
      animation: fadeIn 0.3s ease;
    }

    .mobile-nav-drawer.active {
      display: flex;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Screen <= 992px (Tablet & Mobile) */
    @media (max-width: 992px) {
      .mobile-burger-btn {
        display: flex;
      }

      /* Hero Mobile */
      .hwrap {
        height: auto !important;
        min-height: 100vh;
      }

      section.hero {
        position: relative !important;
        height: auto !important;
        min-height: 100vh;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        padding-bottom: 60px;
      }

      .gwrap {
        position: absolute !important;
        inset: auto 0 0 0 !important;
        width: 100% !important;
        height: 50% !important;
        opacity: 0.55;
        z-index: 1;
        pointer-events: none;
      }

      .hf {
        position: relative !important;
        width: 100% !important;
        height: auto !important;
        padding: 24px 20px 40px !important;
        z-index: 2;
      }

      .hero-logo {
        position: static !important;
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 35px;
      }

      ul.vnav {
        display: none !important;
      }

      .copy {
        position: static !important;
        width: 100% !important;
        margin-top: 10px;
      }

      .overline {
        font-size: 11px !important;
        letter-spacing: .08em;
      }

      h1.hl {
        font-size: clamp(38px, 10vw, 56px) !important;
        line-height: 1.02 !important;
        letter-spacing: -.02em !important;
      }

      h1.hl span.ln {
        white-space: normal !important;
      }

      p.lede {
        font-size: 14.5px !important;
        line-height: 1.6 !important;
        max-width: 100% !important;
        margin-top: 16px !important;
      }

      .btns {
        flex-direction: column !important;
        width: 100% !important;
        gap: 12px !important;
        margin-top: 24px !important;
      }

      .pill-btn {
        width: 100% !important;
        height: 48px !important;
        font-size: 13px !important;
      }

      /* Stats Section Mobile (No Overlaps, Clean Stack) */
      section.stats {
        position: relative !important;
        padding: 50px 0 60px !important;
        background: #ffffff !important;
      }

      .stats .pin {
        position: static !important;
        height: auto !important;
        padding: 0 20px !important;
      }

      .stats .col {
        position: static !important;
        margin-top: 0 !important;
        height: auto !important;
        padding: 0 20px !important;
      }

      .ph {
        position: static !important;
        width: 100% !important;
        height: 220px !important;
        margin-bottom: 24px !important;
        border-radius: 18px !important;
      }

      h2.big {
        position: static !important;
        font-size: clamp(34px, 8.5vw, 48px) !important;
        line-height: 1.05 !important;
        margin-bottom: 20px !important;
      }

      h2.big span.ln {
        white-space: normal !important;
      }

      .intro {
        position: static !important;
        width: 100% !important;
        font-size: 14px !important;
        line-height: 1.65 !important;
        margin-bottom: 35px !important;
      }

      .intro .links-row {
        flex-direction: column !important;
        gap: 12px !important;
        margin-top: 18px !important;
      }

      ul.nums {
        position: static !important;
        width: 100% !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 14px !important;
      }

      ul.nums li {
        height: auto !important;
        padding: 20px !important;
        background: #FAF9FC !important;
        border-radius: 18px !important;
        border: 1px solid #ebe4f2 !important;
      }

      ul.nums li + li::before {
        display: none !important;
      }

      .stat-number {
        font-size: clamp(42px, 11vw, 56px) !important;
      }

      .stat-caption {
        font-size: 14px !important;
      }

      .stat-sub {
        font-size: 11.5px !important;
      }

      /* Runner Scene Mobile */
      .runner-phase-badge {
        font-size: 10px !important;
        padding: 6px 14px !important;
        top: 14px !important;
        max-width: 90% !important;
        overflow: hidden;
        text-overflow: ellipsis;
      }

      .speed-readout {
        font-size: 10px !important;
        padding: 6px 12px !important;
        top: 52px !important;
        left: 16px !important;
      }

      .giant-letters {
        font-size: clamp(44px, 13vw, 80px) !important;
        top: calc(var(--edge-px, 350px) - 75px) !important;
      }

      .ground-band {
        top: 45vh !important;
      }

      .services-strip {
        gap: 18px !important;
        padding: 0 16px !important;
        top: 20px !important;
      }

      .lead-block {
        flex-direction: column !important;
        gap: 10px !important;
        padding-left: 0 !important;
      }

      .lead-headline {
        font-size: 26px !important;
        white-space: normal !important;
      }

      .lead-copy {
        width: 100% !important;
        font-size: 11.5px !important;
      }

      .service-card {
        width: 235px !important;
        padding: 0 14px !important;
      }

      .service-title {
        font-size: 20px !important;
      }

      .service-body {
        font-size: 11px !important;
      }

      .services-pill {
        bottom: 14px !important;
        font-size: 10px !important;
        padding: 8px 18px !important;
      }

      /* Portal & Search Mobile */
      .portal-gateway {
        padding: 60px 20px 40px !important;
      }

      .portal-gateway h2 {
        font-size: 26px !important;
      }

      .portal-gateway p {
        font-size: 13.5px !important;
      }

      .portal-search-box {
        margin-top: -25px !important;
        padding: 18px !important;
        border-radius: 20px !important;
      }

      .portal-inputs {
        grid-template-columns: 1fr !important;
        gap: 10px !important;
      }

      .p-tab {
        padding: 8px 14px !important;
        font-size: 12px !important;
      }

      .cards-grid {
        grid-template-columns: 1fr !important;
        gap: 18px !important;
      }

      .employer-banner {
        grid-template-columns: 1fr !important;
        padding: 28px 20px !important;
        border-radius: 20px !important;
      }

      .employer-banner h3 {
        font-size: 22px !important;
      }
    }

  </style>
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

  <!-- ================= MOBILE DRAWER MENU ================= -->
  <div class="mobile-nav-drawer" id="mobileDrawer">
    <div>
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
        <div style="display: flex; align-items: center; gap: 10px;">
          <div style="width: 40px; height: 40px; border-radius: 10px; background: #ffffff; display: flex; align-items: center; justify-content: center; padding: 5px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);"><img src="{{ asset('assets/logo-growth.png') }}" alt="RIPKI" style="width: 100%; height: 100%; object-fit: contain;"></div>
          <span style="font-family: 'Lato', sans-serif; font-weight: 800; font-size: 18px; color: #fff;">RIPKI</span>
        </div>
        <button id="closeDrawerBtn" style="background: rgba(255,255,255,0.1); border: none; width: 36px; height: 36px; border-radius: 50%; color: #fff; font-size: 16px; cursor: pointer;">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <nav style="display: flex; flex-direction: column; gap: 20px;">
        <a href="#top" class="drawer-link" style="font-family: 'Lato', sans-serif; font-size: 18px; font-weight: 700; color: #fff; text-decoration: none; padding-bottom: 12px; border-bottom: 1px solid rgba(255,255,255,0.1);">
          <i class="fa-solid fa-house" style="color: var(--aurora-berry); width: 26px;"></i> Beranda
        </a>
        <a href="#about" class="drawer-link" style="font-family: 'Lato', sans-serif; font-size: 18px; font-weight: 700; color: #fff; text-decoration: none; padding-bottom: 12px; border-bottom: 1px solid rgba(255,255,255,0.1);">
          <i class="fa-solid fa-chart-simple" style="color: var(--aurora-berry); width: 26px;"></i> Statistik & Data Loker
        </a>
        <a href="#services" class="drawer-link" style="font-family: 'Lato', sans-serif; font-size: 18px; font-weight: 700; color: #fff; text-decoration: none; padding-bottom: 12px; border-bottom: 1px solid rgba(255,255,255,0.1);">
          <i class="fa-solid fa-person-running" style="color: var(--aurora-berry); width: 26px;"></i> Ekosistem & Kategori
        </a>
        <a href="{{ route('loker') }}" class="drawer-link" style="font-family: 'Lato', sans-serif; font-size: 18px; font-weight: 700; color: #0DB8D3; text-decoration: none; padding-bottom: 12px; border-bottom: 1px solid rgba(255,255,255,0.1);">
          <i class="fa-solid fa-briefcase" style="color: var(--aurora-berry); width: 26px;"></i> Cari Lowongan (45K+)
        </a>
        <a href="{{ route('hr.entry') }}" class="drawer-link" style="font-family: 'Lato', sans-serif; font-size: 18px; font-weight: 700; color: #fff; text-decoration: none;">
          <i class="fa-solid fa-building" style="color: var(--aurora-berry); width: 26px;"></i> Untuk Perusahaan / HR
        </a>
      </nav>
    </div>

    <div style="display: flex; flex-direction: column; gap: 10px; margin-top: 30px;">
      <a href="{{ route('loker') }}" class="drawer-link" style="text-align: center; background: linear-gradient(135deg, #065B98, #193546); color: #fff; padding: 14px; border-radius: 14px; font-family: 'Lato', sans-serif; font-weight: 700; font-size: 14px; text-decoration: none;">
        Cari Lowongan Kerja Sekarang
      </a>
      <p style="text-align: center; font-size: 11px; color: rgba(255,255,255,0.5);">© 2026 RIPKI Indonesia. 100% Bebas Biaya.</p>
    </div>
  </div>

  <!-- ================= SECTION 1: GLOBE HERO ================= -->
  <div class="hwrap">
    <section class="hero" id="top">
      <div class="gwrap">
        <canvas id="globe"></canvas>
      </div>

      <div class="hf">
        <!-- Logo RIPKI (New Growth Arrow Logo) + Mobile Hamburger Button -->
        <div class="hero-logo ent">
          <a href="#top" style="display: flex; align-items: center; gap: 12px; text-decoration: none; color: inherit;">
            <div class="logo-img-wrapper" style="width: calc(44 * var(--uc, 1px)); height: calc(44 * var(--uc, 1px)); display: flex; align-items: center; justify-content: center; background: #ffffff; border-radius: calc(12 * var(--uc, 1px)); box-shadow: 0 4px 15px rgba(6, 91, 152, 0.12); border: 1px solid rgba(6, 91, 152, 0.08); padding: 5px;">
              <img src="{{ asset('assets/logo-growth.png') }}" alt="RIPKI Logo" style="width: 100%; height: 100%; object-fit: contain;">
            </div>
            <div>
              <div class="logo-text">RIPKI</div>
              <div class="logo-sub">Recruitment, Internship & Professional Karier Indonesia</div>
            </div>
          </a>

          <!-- Hamburger Button for Mobile -->
          <button class="mobile-burger-btn" id="openDrawerBtn" aria-label="Buka Menu">
            <i class="fa-solid fa-bars-staggered"></i>
          </button>
        </div>

        <!-- Vertical Mono Nav (Desktop) -->
        <ul class="vnav">
          <li class="ent"><a href="#about">TENTANG KAMI</a></li>
          <li class="ent"><a href="#services">PILIHAN KARIER</a></li>
          <li class="ent"><a href="{{ route('loker') }}">BURSA LOKER <span class="nav-tag">45K+ AKTIF</span></a></li>
        </ul>

        <!-- Copy Block -->
        <div class="copy">
          <div class="overline ent">
            <span class="dot"></span>
            PORTAL RESMI LOWONGAN KERJA NASIONAL
          </div>
          <h1 class="hl">
            <span class="ln ent">DARI LANGKAH</span>
            <span class="ln ent accent">PERTAMA HINGGA</span>
            <span class="ln ent">PUNCAK KARIER</span>
          </h1>
          <p class="lede ent">
            Menghubungkan fresh graduate bertalenta hingga tenaga profesional dengan 8.200+ perusahaan kredibel di seluruh Indonesia.
          </p>
          <div class="btns">
            <a href="{{ route('loker') }}" class="pill-btn aurora-fill ent">CARI LOWONGAN KERJA</a>
            <a href="#services" class="pill-btn aurora-outline ent">EKSPLOR BIDANG KARIER</a>
            <a href="{{ route('hr.entry') }}" class="pill-btn portal-btn ent">PASANG LOKER (HR)</a>
          </div>
        </div>
      </div>
    </section>
  </div>

  <!-- ================= SECTION 2: HORIZON GLOW & STATS ================= -->
  <div class="hz" id="glowEdge"></div>

  <section class="stats" id="about">
    <div class="pin">
      <div class="ph" id="portPhoto">
        <i></i>
      </div>
      <h2 class="big" id="statsHeadline">
        <span class="ln">MENGHUBUNGKAN</span>
        <span class="ln accent">TALENTA.</span>
        <span class="ln">MEMBANGUN</span>
        <span class="ln">KARIER BANGSA.</span>
      </h2>
    </div>

    <div class="col">
      <div class="intro" id="statsIntro">
        <p>
          <strong>RIPKI</strong> (Rekrutmen & Informasi Profesional Karier Indonesia) adalah bursa kerja digital terpercaya yang menyatukan kebutuhan rekrutmen BUMN, multinasional, dan korporat swasta terkemuka di tanah air.
        </p>
        <p>
          Melalui kurasi ketat dan verifikasi legalitas izin usaha resmi, kami menjamin seluruh lowongan kerja 100% transparan, aman, dan bebas dari pungutan biaya apapun.
        </p>
        <div class="links-row">
          <a href="{{ route('loker') }}"><i class="fa-solid fa-arrow-right text-xs" style="color: var(--aurora-berry);"></i> Eksplor 45.000+ Loker Aktif</a>
          <a href="#services"><i class="fa-solid fa-arrow-right text-xs" style="color: var(--aurora-berry);"></i> Kategori Profesi Unggulan</a>
          <a href="{{ route('hr.entry') }}" style="color: var(--aurora-berry);"><i class="fa-solid fa-building text-xs"></i> Portal Khusus Perusahaan & HR</a>
        </div>
      </div>

      <ul class="nums" id="statsList">
        <li data-val="45000" data-suffix="+" data-fmt="int">
          <div class="stat-number">0+</div>
          <div class="stat-caption">Lowongan Kerja Aktif Terverifikasi</div>
          <div class="stat-sub">Posisi resmi siap dilamar bulan ini</div>
        </li>
        <li data-val="8200" data-suffix="+" data-fmt="int">
          <div class="stat-number">0+</div>
          <div class="stat-caption">Perusahaan Membutuhkan Tenaga Kerja</div>
          <div class="stat-sub">BUMN, Multinasional, dan Tech Unicorn</div>
        </li>
        <li data-val="120000" data-suffix="+" data-fmt="int">
          <div class="stat-number">0+</div>
          <div class="stat-caption">Tenaga Kerja Dibutuhkan Nasional</div>
          <div class="stat-sub">Kebutuhan rekrutmen kuartal ini</div>
        </li>
        <li data-val="96.8" data-suffix="%" data-fmt="dec">
          <div class="stat-number">0.0%</div>
          <div class="stat-caption">Tingkat Penyerapan Talenta Cepat</div>
          <div class="stat-sub">Kandidat terserap dalam kurun 30 hari kerja</div>
        </li>
        <li data-val="24/7" data-suffix="" data-fmt="glitch">
          <div class="stat-number">24/7</div>
          <div class="stat-caption">AI Resume Screening & Auto Matching</div>
          <div class="stat-sub">Pencocokan kualifikasi langsung ke meja HR</div>
        </li>
      </ul>
    </div>
  </section>

  <!-- ================= SECTION 3: RUNNER SCENE ================= -->
  <section class="track" id="services">
    <div class="scene" id="servicesScene">
      <canvas id="runnerCanvas"></canvas>

      <div class="runner-phase-badge" id="runnerPhaseBadge">
        <i class="fa-solid fa-person-falling text-xs" style="color: var(--aurora-berry);"></i> FASE 1: MELANGKAH & TERJUN KE TANTANGAN BARU
      </div>

      <div class="giant-letters" id="giantLetters">RAIH KARIER IMPIAN</div>
      <div class="speed-readout" id="speedReadout">00 KM/H • PACE SPRINT</div>

      <div class="ground-band" id="groundBand">
        <div class="services-strip" id="servicesStrip">
          <div class="lead-block">
            <div class="lead-headline">
              DARI LANGKAH AWAL.<br>
              HINGGA SPRINT TERTINGGI.<br>
              <span class="aurora-color">MENEMBUS PUNCAK KARIER.</span>
            </div>
            <div class="lead-copy">
              <p>Setiap profesional hebat bermula dari keberanian untuk melompat dan melangkah maju. RIPKI mendampingi akselerasi karier Anda dengan ribuan peluang resmi terpercaya.</p>
              <p>Jelajahi spesialisasi profesi Anda dan jadilah bagian dari revolusi talenta terbaik Indonesia.</p>
            </div>
          </div>

          <div class="service-card">
            <div class="service-badge">12.400+ POSISI AKTIF</div>
       <img src="{{ asset('assets/iconIT.png') }}" alt="Teknologi & IT" class="service-icon" style="object-fit: contain;">
            <div class="service-title">TEKNOLOGI /<br>& IT DIGITAL</div>
            <div class="service-body">Software Engineer, Cloud Architect, Cybersecurity, Data Analyst, dan AI Product Specialist.</div>
          </div>

          <div class="service-card">
            <div class="service-badge">8.600+ POSISI AKTIF</div>
            <img src="{{ asset('assets/iconbank.png') }}" alt="BUMN & Perbankan" class="service-icon" style="object-fit: contain;">
            <div class="service-title">BUMN /<br>& PERBANKAN</div>
            <div class="service-body">Officer Development Program (ODP), Risk Analyst, Corporate Finance, dan Branch Management.</div>
          </div>

          <div class="service-card">
            <div class="service-badge">9.100+ POSISI AKTIF</div>
            <img src="{{ asset('assets/iconsupply.png') }}" alt="Supply Chain & Logistik" class="service-icon" style="object-fit: contain;">
            <div class="service-title">SUPPLY CHAIN /<br>& LOGISTIK</div>
            <div class="service-body">Fleet Operation Lead, Export-Import Specialist, Procurement Manager, dan Warehouse Superintendent.</div>
          </div>

          <div class="service-card">
            <div class="service-badge">11.200+ POSISI AKTIF</div>
            <img src="{{ asset('assets/iconmarket.png') }}" alt="Sales & Marketing" class="service-icon" style="object-fit: contain;">
            <div class="service-title">SALES, BRAND /<br>& MARKETING</div>
            <div class="service-body">Growth Marketing Lead, Key Account Executive, Brand Strategist, dan Commercial Business Development.</div>
          </div>

          <div class="service-card">
            <div class="service-badge">4.200+ POSISI AKTIF</div>
            <img src="{{ asset('assets/iconstar.png') }}" alt="Manajerial & Eksekutif" class="service-icon" style="object-fit: contain;">
            <div class="service-title">MANAJERIAL /<br>& EKSEKUTIF</div>
            <div class="service-body">General Manager, C-Level, HR Director, Head of Legal, dan VP Corporate Governance.</div>
          </div>
        </div>

        <a href="{{ route('loker') }}" class="services-pill">KUNJUNGI WEBSITE &rarr;</a>
      </div>
    </div>
  </section>

  
    <script type="application/json" id="landdots">
[-688, -546, -717, -529, -689, -529, -717, -512, -690, -512, -717, -495, -691, -495, -665, -495, -735, -478, -710, -478, -685, -478, -659, -478, -735, -461, -710, -461, -686, -461, -661, -461, -727, -444, -703, -444, -679, -444, -656, -444, -727, -427, -704, -427, -681, -427, -658, -427, -635, -427, -742, -410, -720, -410, -698, -410, -675, -410, -652, -410, -630, -410, -735, -393, -713, -393, -691, -393, -670, -393, -648, -393, -626, -393, -604, -393, -729, -376, -707, -376, -686, -376, -664, -376, -643, -376, -621, -376, -600, -376, -579, -376, 1414, -376, 1436, -376, -722, -359, -701, -359, -680, -359, -659, -359, -638, -359, -617, -359, -597, -359, -576, -359, 1371, -359, 1392, -359, 1413, -359, 1434, -359, 1455, -359, 1476, -359, 1497, -359, -730, -342, -710, -342, -689, -342, -669, -342, -648, -342, -627, -342, -607, -342, -586, -342, -566, -342, -545, -342, 1162, -342, 1183, -342, 1203, -342, 1224, -342, 1245, -342, 1265, -342, 1286, -342, 1306, -342, 1327, -342, 1347, -342, 1368, -342, 1389, -342, 1409, -342, 1430, -342, 1450, -342, 1471, -342, 1491, -342, -724, -325, -704, -325, -684, -325, -664, -325, -644, -325, -623, -325, -603, -325, -583, -325, -563, -325, -543, -325, 181, -325, 201, -325, 221, -325, 241, -325, 261, -325, 282, -325, 1146, -325, 1166, -325, 1187, -325, 1207, -325, 1227, -325, 1247, -325, 1267, -325, 1287, -325, 1307, -325, 1327, -325, 1347, -325, 1368, -325, 1388, -325, 1408, -325, 1428, -325, 1448, -325, 1468, -325, 1488, -325, 1508, -325, -712, -308, -692, -308, -673, -308, -653, -308, -633, -308, -613, -308, -593, -308, -574, -308, -554, -308, -534, -308, -514, -308, 178, -308, 198, -308, 218, -308, 237, -308, 257, -308, 277, -308, 297, -308, 1147, -308, 1167, -308, 1187, -308, 1207, -308, 1226, -308, 1246, -308, 1266, -308, 1286, -308, 1305, -308, 1325, -308, 1345, -308, 1365, -308, 1385, -308, 1404, -308, 1424, -308, 1444, -308, 1464, -308, 1484, -308, 1503, -308, -720, -291, -701, -291, -681, -291, -662, -291, -642, -291, -623, -291, -603, -291, -584, -291, -564, -291, -545, -291, -525, -291, -506, -291, 175, -291, 195, -291, 214, -291, 234, -291, 253, -291, 272, -291, 292, -291, 311, -291, 1148, -291, 1168, -291, 1187, -291, 1206, -291, 1226, -291, 1245, -291, 1265, -291, 1284, -291, 1304, -291, 1323, -291, 1343, -291, 1362, -291, 1382, -291, 1401, -291, 1421, -291, 1440, -291, 1459, -291, 1479, -291, 1498, -291, 1518, -291, -709, -274, -689, -274, -670, -274, -651, -274, -632, -274, -613, -274, -594, -274, -574, -274, -555, -274, -536, -274, -517, -274, -498, -274, -479, -274, 172, -274, 191, -274, 211, -274, 230, -274, 249, -274, 268, -274, 287, -274, 306, -274, 1149, -274, 1168, -274, 1187, -274, 1206, -274, 1226, -274, 1245, -274, 1264, -274, 1283, -274, 1302, -274, 1321, -274, 1340, -274, 1360, -274, 1379, -274, 1398, -274, 1417, -274, 1436, -274, 1455, -274, 1474, -274, 1494, -274, 1513, -274, -697, -257, -679, -257, -660, -257, -641, -257, -622, -257, -603, -257, -584, -257, -565, -257, -547, -257, -528, -257, -509, -257, -490, -257, -471, -257, -452, -257, 151, -257, 170, -257, 188, -257, 207, -257, 226, -257, 245, -257, 264, -257, 283, -257, 302, -257, 320, -257, 1150, -257, 1169, -257, 1187, -257, 1206, -257, 1225, -257, 1244, -257, 1263, -257, 1282, -257, 1301, -257, 1319, -257, 1338, -257, 1357, -257, 1376, -257, 1395, -257, 1414, -257, 1432, -257, 1451, -257, 1470, -257, 1489, -257, 1508, -257, -699, -240, -681, -240, -662, -240, -644, -240, -625, -240, -606, -240, -588, -240, -569, -240, -550, -240, -532, -240, -513, -240, -494, -240, -476, -240, -457, -240, -438, -240, 159, -240, 177, -240, 196, -240, 215, -240, 233, -240, 252, -240, 270, -240, 289, -240, 308, -240, 326, -240, 345, -240, 457, -240, 476, -240, 494, -240, 1147, -240, 1166, -240, 1184, -240, 1203, -240, 1222, -240, 1240, -240, 1259, -240, 1278, -240, 1296, -240, 1315, -240, 1334, -240, 1352, -240, 1371, -240, 1390, -240, 1408, -240, 1427, -240, 1446, -240, 1464, -240, 1483, -240, 1502, -240, -689, -223, -670, -223, -652, -223, -634, -223, -615, -223, -597, -223, -579, -223, -560, -223, -542, -223, -523, -223, -505, -223, -487, -223, -468, -223, -450, -223, -432, -223, -413, -223, 156, -223, 174, -223, 193, -223, 211, -223, 230, -223, 248, -223, 266, -223, 285, -223, 303, -223, 321, -223, 340, -223, 450, -223, 468, -223, 487, -223, 1148, -223, 1166, -223, 1185, -223, 1203, -223, 1221, -223, 1240, -223, 1258, -223, 1277, -223, 1295, -223, 1313, -223, 1332, -223, 1350, -223, 1368, -223, 1387, -223, 1405, -223, 1423, -223, 1442, -223, 1460, -223, 1479, -223, -691, -206, -673, -206, -655, -206, -636, -206, -618, -206, -600, -206, -582, -206, -564, -206, -545, -206, -527, -206, -509, -206, -491, -206, -473, -206, -455, -206, -436, -206, -418, -206, -400, -206, 145, -206, 164, -206, 182, -206, 200, -206, 218, -206, 236, -206, 255, -206, 273, -206, 291, -206, 309, -206, 327, -206, 345, -206, 455, -206, 473, -206, 491, -206, 1164, -206, 1182, -206, 1200, -206, 1218, -206, 1236, -206, 1255, -206, 1273, -206, 1291, -206, 1309, -206, 1327, -206, 1345, -206, 1364, -206, 1382, -206, 1400, -206, 1418, -206, 1436, -206, 1455, -206, 1473, -206, -693, -189, -675, -189, -657, -189, -639, -189, -621, -189, -603, -189, -585, -189, -567, -189, -549, -189, -531, -189, -513, -189, -495, -189, -477, -189, -459, -189, -441, -189, -423, -189, -405, -189, 135, -189, 153, -189, 171, -189, 189, -189, 207, -189, 225, -189, 243, -189, 261, -189, 279, -189, 297, -189, 315, -189, 333, -189, 351, -189, 369, -189, 441, -189, 459, -189, 477, -189, 495, -189, 1197, -189, 1215, -189, 1233, -189, 1251, -189, 1269, -189, 1287, -189, 1305, -189, 1323, -189, 1341, -189, 1359, -189, 1377, -189, 1395, -189, 1413, -189, 1431, -189, 1449, -189, 1467, -189, -713, -172, -695, -172, -677, -172, -659, -172, -642, -172, -624, -172, -606, -172, -588, -172, -570, -172, -552, -172, -535, -172, -517, -172, -499, -172, -481, -172, -463, -172, -446, -172, -428, -172, -410, -172, -392, -172, 125, -172, 143, -172, 160, -172, 178, -172, 196, -172, 214, -172, 232, -172, 250, -172, 267, -172, 285, -172, 303, -172, 321, -172, 339, -172, 356, -172, 374, -172, 446, -172, 463, -172, 481, -172, 499, -172, 1230, -172, 1248, -172, 1265, -172, 1283, -172, 1301, -172, 1319, -172, 1337, -172, 1354, -172, 1372, -172, 1390, -172, 1408, -172, 1426, -172, 1444, -172, -715, -155, -697, -155, -679, -155, -662, -155, -644, -155, -626, -155, -609, -155, -591, -155, -574, -155, -556, -155, -538, -155, -521, -155, -503, -155, -485, -155, -468, -155, -450, -155, -432, -155, -415, -155, -397, -155, -379, -155, 132, -155, 150, -155, 168, -155, 185, -155, 203, -155, 221, -155, 238, -155, 256, -155, 274, -155, 291, -155, 309, -155, 326, -155, 344, -155, 362, -155, 379, -155, 450, -155, 468, -155, 485, -155, 1244, -155, 1262, -155, 1279, -155, 1297, -155, 1315, -155, 1332, -155, 1350, -155, 1368, -155, 1385, -155, 1403, -155, 1421, -155, 1438, -155, -734, -138, -717, -138, -699, -138, -682, -138, -664, -138, -647, -138, -629, -138, -612, -138, -594, -138, -577, -138, -559, -138, -542, -138, -524, -138, -507, -138, -489, -138, -472, -138, -454, -138, -437, -138, -419, -138, -402, -138, -384, -138, 122, -138, 140, -138, 157, -138, 175, -138, 192, -138, 210, -138, 227, -138, 245, -138, 262, -138, 280, -138, 297, -138, 315, -138, 332, -138, 350, -138, 367, -138, 384, -138, 437, -138, 454, -138, 472, -138, 489, -138, 1276, -138, 1293, -138, 1311, -138, 1328, -138, 1346, -138, 1363, -138, 1381, -138, 1398, -138, 1416, -138, 1433, -138, -748, -121, -730, -121, -713, -121, -696, -121, -678, -121, -661, -121, -643, -121, -626, -121, -609, -121, -591, -121, -574, -121, -557, -121, -539, -121, -522, -121, -504, -121, -487, -121, -470, -121, -452, -121, -435, -121, -417, -121, -400, -121, -383, -121, -365, -121, 122, -121, 139, -121, 157, -121, 174, -121, 191, -121, 209, -121, 226, -121, 243, -121, 261, -121, 278, -121, 296, -121, 313, -121, 330, -121, 348, -121, 365, -121, 383, -121, 435, -121, 1304, -121, 1322, -121, 1339, -121, 1357, -121, 1374, -121, 1391, -121, 1409, -121, 1426, -121, -762, -104, -744, -104, -727, -104, -710, -104, -692, -104, -675, -104, -658, -104, -640, -104, -623, -104, -606, -104, -588, -104, -571, -104, -554, -104, -537, -104, -519, -104, -502, -104, -485, -104, -467, -104, -450, -104, -433, -104, -415, -104, -398, -104, -381, -104, -363, -104, 121, -104, 138, -104, 156, -104, 173, -104, 190, -104, 208, -104, 225, -104, 242, -104, 260, -104, 277, -104, 294, -104, 312, -104, 329, -104, 346, -104, 363, -104, 381, -104, 398, -104, -775, -87, -758, -87, -741, -87, -723, -87, -706, -87, -689, -87, -672, -87, -655, -87, -637, -87, -620, -87, -603, -87, -586, -87, -568, -87, -551, -87, -534, -87, -517, -87, -500, -87, -482, -87, -465, -87, -448, -87, -431, -87, -413, -87, -396, -87, -379, -87, -362, -87, 121, -87, 138, -87, 155, -87, 172, -87, 189, -87, 207, -87, 224, -87, 241, -87, 258, -87, 276, -87, 293, -87, 310, -87, 327, -87, 344, -87, 362, -87, 379, -87, 396, -87, 1223, -87, 1240, -87, 1257, -87, -771, -70, -754, -70, -737, -70, -720, -70, -703, -70, -686, -70, -669, -70, -651, -70, -634, -70, -617, -70, -600, -70, -583, -70, -566, -70, -549, -70, -531, -70, -514, -70, -497, -70, -480, -70, -463, -70, -446, -70, -429, -70, -411, -70, -394, -70, -377, -70, -360, -70, 120, -70, 137, -70, 154, -70, 171, -70, 189, -70, 206, -70, 223, -70, 240, -70, 257, -70, 274, -70, 291, -70, 309, -70, 326, -70, 343, -70, 360, -70, 377, -70, 394, -70, 1114, -70, 1131, -70, 1149, -70, 1166, -70, 1183, -70, 1200, -70, 1217, -70, 1234, -70, 1251, -70, 1269, -70, 1286, -70, 1303, -70, 1389, -70, 1406, -70, -785, -53, -768, -53, -751, -53, -734, -53, -717, -53, -700, -53, -682, -53, -665, -53, -648, -53, -631, -53, -614, -53, -597, -53, -580, -53, -563, -53, -546, -53, -529, -53, -512, -53, -495, -53, -478, -53, -461, -53, -444, -53, -427, -53, -409, -53, -392, -53, -375, -53, -358, -53, 119, -53, 136, -53, 154, -53, 171, -53, 188, -53, 205, -53, 222, -53, 239, -53, 256, -53, 273, -53, 290, -53, 307, -53, 324, -53, 341, -53, 358, -53, 375, -53, 392, -53, 1058, -53, 1075, -53, 1092, -53, 1109, -53, 1126, -53, 1143, -53, 1160, -53, 1177, -53, 1194, -53, 1211, -53, 1228, -53, 1245, -53, 1263, -53, 1280, -53, 1297, -53, 1314, -53, 1331, -53, 1365, -53, 1382, -53, 1399, -53, -793, -36, -776, -36, -759, -36, -742, -36, -725, -36, -708, -36, -691, -36, -674, -36, -657, -36, -640, -36, -623, -36, -606, -36, -589, -36, -572, -36, -555, -36, -537, -36, -520, -36, -503, -36, -486, -36, -469, -36, -452, -36, -435, -36, -418, -36, -401, -36, 111, -36, 128, -36, 145, -36, 162, -36, 179, -36, 196, -36, 213, -36, 230, -36, 247, -36, 264, -36, 282, -36, 299, -36, 316, -36, 333, -36, 350, -36, 367, -36, 384, -36, 401, -36, 1049, -36, 1066, -36, 1083, -36, 1100, -36, 1118, -36, 1135, -36, 1152, -36, 1169, -36, 1186, -36, 1203, -36, 1220, -36, 1237, -36, 1254, -36, 1271, -36, 1288, -36, 1391, -36, 1408, -36, -790, -19, -773, -19, -756, -19, -739, -19, -722, -19, -705, -19, -688, -19, -671, -19, -654, -19, -637, -19, -620, -19, -603, -19, -586, -19, -569, -19, -552, -19, -535, -19, -518, -19, -501, -19, -484, -19, -467, -19, -450, -19, 110, -19, 127, -19, 144, -19, 161, -19, 178, -19, 195, -19, 212, -19, 229, -19, 246, -19, 263, -19, 280, -19, 297, -19, 314, -19, 331, -19, 348, -19, 365, -19, 382, -19, 399, -19, 1027, -19, 1112, -19, 1129, -19, 1146, -19, 1163, -19, 1180, -19, 1197, -19, 1214, -19, 1231, -19, 1248, -19, -798, -2, -781, -2, -764, -2, -747, -2, -730, -2, -713, -2, -696, -2, -679, -2, -662, -2, -645, -2, -628, -2, -611, -2, -594, -2, -577, -2, -560, -2, -543, -2, -526, -2, -509, -2, 102, -2, 119, -2, 136, -2, 153, -2, 170, -2, 187, -2, 204, -2, 221, -2, 238, -2, 255, -2, 272, -2, 289, -2, 306, -2, 323, -2, 340, -2, 357, -2, 374, -2, 391, -2, 408, -2, 1138, -2, 1155, -2, 1172, -2, 1189, -2, 1206, -2, 1223, -2, -790, 15, -773, 15, -756, 15, -739, 15, -722, 15, -705, 15, -688, 15, -671, 15, -654, 15, -637, 15, -620, 15, -603, 15, -586, 15, -569, 15, -552, 15, -535, 15, -518, 15, 110, 15, 127, 15, 144, 15, 161, 15, 178, 15, 195, 15, 212, 15, 229, 15, 246, 15, 263, 15, 280, 15, 297, 15, 314, 15, 331, 15, 348, 15, 365, 15, 382, 15, 399, 15, 416, 15, 433, 15, 993, 15, 1146, 15, 1163, 15, 1180, 15, 1197, 15, -793, 32, -776, 32, -759, 32, -742, 32, -725, 32, -708, 32, -691, 32, -674, 32, -657, 32, -640, 32, -623, 32, -606, 32, -589, 32, -572, 32, -555, 32, -537, 32, 94, 32, 111, 32, 128, 32, 145, 32, 162, 32, 179, 32, 196, 32, 213, 32, 230, 32, 247, 32, 264, 32, 282, 32, 299, 32, 316, 32, 333, 32, 350, 32, 367, 32, 384, 32, 401, 32, 418, 32, 435, 32, 1169, 32, 1186, 32, -785, 49, -768, 49, -751, 49, -734, 49, -717, 49, -700, 49, -682, 49, -665, 49, -648, 49, -631, 49, -614, 49, -597, 49, -580, 49, -563, 49, 51, 49, 68, 49, 85, 49, 102, 49, 119, 49, 136, 49, 154, 49, 171, 49, 188, 49, 205, 49, 222, 49, 239, 49, 256, 49, 273, 49, 290, 49, 307, 49, 324, 49, 341, 49, 358, 49, 375, 49, 392, 49, 409, 49, 427, 49, 444, 49, 1007, 49, -771, 66, -754, 66, -737, 66, -720, 66, -703, 66, -686, 66, -669, 66, -651, 66, -634, 66, -617, 66, -600, 66, -583, 66, -17, 66, 0, 66, 17, 66, 34, 66, 51, 66, 69, 66, 86, 66, 103, 66, 120, 66, 137, 66, 154, 66, 171, 66, 189, 66, 206, 66, 223, 66, 240, 66, 257, 66, 274, 66, 291, 66, 309, 66, 326, 66, 343, 66, 360, 66, 377, 66, 394, 66, 411, 66, 429, 66, 446, 66, 463, 66, 994, 66, 1011, 66, -780, 83, -763, 83, -746, 83, -729, 83, -711, 83, -694, 83, -677, 83, -660, 83, -643, 83, -626, 83, -609, 83, -591, 83, -60, 83, -43, 83, -26, 83, -9, 83, 9, 83, 26, 83, 43, 83, 60, 83, 77, 83, 94, 83, 111, 83, 129, 83, 146, 83, 163, 83, 180, 83, 197, 83, 214, 83, 231, 83, 249, 83, 266, 83, 283, 83, 300, 83, 317, 83, 334, 83, 351, 83, 369, 83, 386, 83, 403, 83, 420, 83, 437, 83, 454, 83, 471, 83, 986, 83, 1003, 83, 1020, 83, -835, 100, -818, 100, -801, 100, -784, 100, -732, 100, -715, 100, -698, 100, -680, 100, -663, 100, -646, 100, -629, 100, -611, 100, -112, 100, -95, 100, -78, 100, -60, 100, -43, 100, -26, 100, -9, 100, 9, 100, 26, 100, 43, 100, 60, 100, 78, 100, 95, 100, 112, 100, 129, 100, 146, 100, 164, 100, 181, 100, 198, 100, 215, 100, 233, 100, 250, 100, 267, 100, 284, 100, 301, 100, 319, 100, 336, 100, 353, 100, 370, 100, 388, 100, 405, 100, 422, 100, 439, 100, 456, 100, 474, 100, 767, 100, 990, 100, 1008, 100, 1025, 100, 1042, 100, -852, 117, -835, 117, -817, 117, -800, 117, -783, 117, -139, 117, -122, 117, -104, 117, -87, 117, -70, 117, -52, 117, -35, 117, -17, 117, 0, 117, 17, 117, 35, 117, 52, 117, 70, 117, 87, 117, 104, 117, 122, 117, 139, 117, 157, 117, 174, 117, 191, 117, 209, 117, 226, 117, 243, 117, 261, 117, 278, 117, 296, 117, 313, 117, 330, 117, 348, 117, 365, 117, 383, 117, 400, 117, 417, 117, 435, 117, 452, 117, 765, 117, 783, 117, 974, 117, 991, 117, 1009, 117, 1026, 117, 1043, 117, -874, 134, -856, 134, -839, 134, -821, 134, -804, 134, -786, 134, -157, 134, -140, 134, -122, 134, -105, 134, -87, 134, -70, 134, -52, 134, -35, 134, -17, 134, 0, 134, 17, 134, 35, 134, 52, 134, 70, 134, 87, 134, 105, 134, 122, 134, 140, 134, 157, 134, 175, 134, 192, 134, 210, 134, 227, 134, 245, 134, 262, 134, 280, 134, 297, 134, 315, 134, 332, 134, 350, 134, 367, 134, 384, 134, 402, 134, 419, 134, 751, 134, 769, 134, 786, 134, 961, 134, 979, 134, 996, 134, 1014, 134, 1031, 134, 1049, 134, -874, 151, -856, 151, -838, 151, -821, 151, -803, 151, -785, 151, -168, 151, -150, 151, -132, 151, -115, 151, -97, 151, -79, 151, -62, 151, -44, 151, -26, 151, -9, 151, 9, 151, 26, 151, 44, 151, 62, 151, 79, 151, 97, 151, 115, 151, 132, 151, 150, 151, 168, 151, 185, 151, 203, 151, 221, 151, 238, 151, 256, 151, 274, 151, 291, 151, 309, 151, 326, 151, 344, 151, 362, 151, 379, 151, 397, 151, 750, 151, 768, 151, 785, 151, 944, 151, 962, 151, 979, 151, 997, 151, 1015, 151, 1032, 151, 1050, 151, -913, 168, -896, 168, -878, 168, -860, 168, -842, 168, -825, 168, -807, 168, -789, 168, -168, 168, -151, 168, -133, 168, -115, 168, -98, 168, -80, 168, -62, 168, -44, 168, -27, 168, -9, 168, 9, 168, 27, 168, 44, 168, 62, 168, 80, 168, 98, 168, 115, 168, 133, 168, 151, 168, 168, 168, 186, 168, 204, 168, 222, 168, 239, 168, 257, 168, 275, 168, 293, 168, 310, 168, 328, 168, 346, 168, 364, 168, 381, 168, 399, 168, 736, 168, 754, 168, 771, 168, 789, 168, 807, 168, 931, 168, 949, 168, 967, 168, 984, 168, 1002, 168, 1020, 168, 1037, 168, 1055, 168, -985, 185, -967, 185, -949, 185, -931, 185, -913, 185, -896, 185, -878, 185, -860, 185, -842, 185, -824, 185, -806, 185, -161, 185, -143, 185, -125, 185, -107, 185, -90, 185, -72, 185, -54, 185, -36, 185, -18, 185, 0, 185, 18, 185, 36, 185, 54, 185, 72, 185, 90, 185, 107, 185, 125, 185, 143, 185, 161, 185, 179, 185, 197, 185, 215, 185, 233, 185, 251, 185, 269, 185, 287, 185, 304, 185, 322, 185, 340, 185, 358, 185, 376, 185, 394, 185, 734, 185, 752, 185, 770, 185, 788, 185, 806, 185, 824, 185, 913, 185, 931, 185, 949, 185, 967, 185, 985, 185, 1003, 185, 1021, 185, 1039, 185, 1057, 185, -1040, 202, -1022, 202, -1004, 202, -986, 202, -968, 202, -950, 202, -932, 202, -914, 202, -895, 202, -877, 202, -859, 202, -841, 202, -823, 202, -805, 202, -154, 202, -136, 202, -118, 202, -99, 202, -81, 202, -63, 202, -45, 202, -27, 202, -9, 202, 9, 202, 27, 202, 45, 202, 63, 202, 81, 202, 99, 202, 118, 202, 136, 202, 154, 202, 172, 202, 190, 202, 208, 202, 226, 202, 244, 202, 262, 202, 280, 202, 298, 202, 317, 202, 335, 202, 353, 202, 371, 202, 733, 202, 751, 202, 769, 202, 787, 202, 805, 202, 823, 202, 841, 202, 895, 202, 914, 202, 932, 202, 950, 202, 968, 202, 986, 202, 1004, 202, 1022, 202, 1040, 202, 1058, 202, -1074, 219, -1056, 219, -1038, 219, -1019, 219, -1001, 219, -983, 219, -964, 219, -946, 219, -928, 219, -909, 219, -891, 219, -872, 219, -854, 219, -836, 219, -817, 219, -156, 219, -138, 219, -119, 219, -101, 219, -83, 219, -64, 219, -46, 219, -28, 219, -9, 219, 9, 219, 28, 219, 46, 219, 64, 219, 83, 219, 101, 219, 119, 219, 138, 219, 156, 219, 174, 219, 193, 219, 211, 219, 230, 219, 248, 219, 266, 219, 285, 219, 303, 219, 321, 219, 340, 219, 358, 219, 377, 219, 707, 219, 726, 219, 744, 219, 762, 219, 781, 219, 799, 219, 817, 219, 836, 219, 854, 219, 872, 219, 891, 219, 909, 219, 928, 219, 946, 219, 964, 219, 983, 219, 1001, 219, 1019, 219, 1038, 219, 1056, 219, 1074, 219, -1095, 236, -1076, 236, -1058, 236, -1039, 236, -1021, 236, -1002, 236, -984, 236, -965, 236, -946, 236, -928, 236, -909, 236, -891, 236, -872, 236, -854, 236, -835, 236, -816, 236, -148, 236, -130, 236, -111, 236, -93, 236, -74, 236, -56, 236, -37, 236, -19, 236, 0, 236, 19, 236, 37, 236, 56, 236, 74, 236, 93, 236, 111, 236, 130, 236, 148, 236, 167, 236, 186, 236, 204, 236, 223, 236, 241, 236, 260, 236, 278, 236, 297, 236, 315, 236, 334, 236, 353, 236, 705, 236, 724, 236, 742, 236, 761, 236, 779, 236, 798, 236, 816, 236, 835, 236, 854, 236, 872, 236, 891, 236, 909, 236, 928, 236, 946, 236, 965, 236, 984, 236, 1002, 236, 1021, 236, 1039, 236, 1058, 236, 1076, 236, 1095, 236, -1112, 253, -1093, 253, -1074, 253, -1055, 253, -1037, 253, -1018, 253, -999, 253, -980, 253, -961, 253, -942, 253, -924, 253, -905, 253, -886, 253, -867, 253, -848, 253, -829, 253, -810, 253, -132, 253, -113, 253, -94, 253, -75, 253, -57, 253, -38, 253, -19, 253, 0, 253, 19, 253, 38, 253, 57, 253, 75, 253, 94, 253, 113, 253, 132, 253, 151, 253, 170, 253, 188, 253, 207, 253, 226, 253, 245, 253, 264, 253, 283, 253, 302, 253, 320, 253, 339, 253, 358, 253, 603, 253, 622, 253, 641, 253, 660, 253, 679, 253, 697, 253, 716, 253, 735, 253, 754, 253, 773, 253, 792, 253, 810, 253, 829, 253, 848, 253, 867, 253, 886, 253, 905, 253, 924, 253, 942, 253, 961, 253, 980, 253, 999, 253, 1018, 253, 1037, 253, 1055, 253, 1074, 253, 1093, 253, 1112, 253, 1131, 253, -1133, 270, -1114, 270, -1095, 270, -1076, 270, -1057, 270, -1038, 270, -1019, 270, -1000, 270, -981, 270, -962, 270, -943, 270, -924, 270, -905, 270, -886, 270, -867, 270, -848, 270, -829, 270, -810, 270, -124, 270, -105, 270, -86, 270, -67, 270, -48, 270, -29, 270, -10, 270, 10, 270, 29, 270, 48, 270, 67, 270, 86, 270, 105, 270, 124, 270, 143, 270, 162, 270, 181, 270, 200, 270, 219, 270, 238, 270, 257, 270, 276, 270, 295, 270, 314, 270, 333, 270, 562, 270, 581, 270, 600, 270, 619, 270, 638, 270, 657, 270, 676, 270, 695, 270, 714, 270, 733, 270, 752, 270, 771, 270, 790, 270, 810, 270, 829, 270, 848, 270, 867, 270, 886, 270, 905, 270, 924, 270, 943, 270, 962, 270, 981, 270, 1000, 270, 1019, 270, 1038, 270, 1057, 270, 1076, 270, 1095, 270, 1114, 270, 1133, 270, 1152, 270, -1152, 287, -1132, 287, -1113, 287, -1094, 287, -1074, 287, -1055, 287, -1035, 287, -1016, 287, -997, 287, -977, 287, -958, 287, -939, 287, -919, 287, -900, 287, -881, 287, -861, 287, -842, 287, -823, 287, -803, 287, -106, 287, -87, 287, -68, 287, -48, 287, -29, 287, -10, 287, 10, 287, 29, 287, 48, 287, 68, 287, 87, 287, 106, 287, 126, 287, 145, 287, 165, 287, 184, 287, 203, 287, 223, 287, 242, 287, 261, 287, 281, 287, 300, 287, 319, 287, 532, 287, 552, 287, 571, 287, 590, 287, 610, 287, 629, 287, 648, 287, 668, 287, 687, 287, 706, 287, 726, 287, 745, 287, 765, 287, 784, 287, 803, 287, 823, 287, 842, 287, 861, 287, 881, 287, 900, 287, 919, 287, 939, 287, 958, 287, 977, 287, 997, 287, 1016, 287, 1035, 287, 1055, 287, 1074, 287, 1094, 287, 1113, 287, 1132, 287, 1152, 287, 1171, 287, 1190, 287, -1151, 304, -1131, 304, -1111, 304, -1092, 304, -1072, 304, -1052, 304, -1033, 304, -1013, 304, -993, 304, -974, 304, -954, 304, -934, 304, -915, 304, -895, 304, -875, 304, -856, 304, -836, 304, -816, 304, -797, 304, -89, 304, -69, 304, -49, 304, -30, 304, -10, 304, 10, 304, 30, 304, 49, 304, 69, 304, 89, 304, 108, 304, 128, 304, 148, 304, 167, 304, 187, 304, 207, 304, 226, 304, 246, 304, 266, 304, 285, 304, 305, 304, 502, 304, 521, 304, 541, 304, 561, 304, 580, 304, 600, 304, 620, 304, 639, 304, 659, 304, 679, 304, 698, 304, 718, 304, 738, 304, 757, 304, 777, 304, 797, 304, 816, 304, 836, 304, 856, 304, 875, 304, 895, 304, 915, 304, 934, 304, 954, 304, 974, 304, 993, 304, 1013, 304, 1033, 304, 1052, 304, 1072, 304, 1092, 304, 1111, 304, 1131, 304, 1151, 304, 1170, 304, 1190, 304, 1210, 304, -1166, 321, -1146, 321, -1126, 321, -1106, 321, -1086, 321, -1066, 321, -1046, 321, -1026, 321, -1006, 321, -985, 321, -965, 321, -945, 321, -925, 321, -905, 321, -885, 321, -865, 321, -845, 321, -825, 321, -804, 321, -784, 321, -80, 321, -60, 321, -40, 321, -20, 321, 0, 321, 20, 321, 40, 321, 60, 321, 80, 321, 101, 321, 121, 321, 141, 321, 161, 321, 181, 321, 201, 321, 221, 321, 241, 321, 503, 321, 523, 321, 543, 321, 563, 321, 583, 321, 603, 321, 623, 321, 644, 321, 664, 321, 684, 321, 704, 321, 724, 321, 744, 321, 764, 321, 784, 321, 804, 321, 825, 321, 845, 321, 865, 321, 885, 321, 905, 321, 925, 321, 945, 321, 965, 321, 985, 321, 1006, 321, 1026, 321, 1046, 321, 1066, 321, 1086, 321, 1106, 321, 1126, 321, 1146, 321, 1166, 321, 1187, 321, 1207, 321, 1227, 321, -1186, 338, -1166, 338, -1145, 338, -1125, 338, -1105, 338, -1084, 338, -1064, 338, -1043, 338, -1023, 338, -1002, 338, -982, 338, -961, 338, -941, 338, -920, 338, -900, 338, -880, 338, -859, 338, -839, 338, -818, 338, -798, 338, -777, 338, -61, 338, -41, 338, -20, 338, 0, 338, 20, 338, 41, 338, 61, 338, 82, 338, 102, 338, 123, 338, 143, 338, 164, 338, 184, 338, 348, 338, 368, 338, 491, 338, 511, 338, 532, 338, 552, 338, 573, 338, 593, 338, 614, 338, 634, 338, 655, 338, 675, 338, 695, 338, 716, 338, 736, 338, 757, 338, 777, 338, 798, 338, 818, 338, 839, 338, 859, 338, 880, 338, 900, 338, 920, 338, 941, 338, 961, 338, 982, 338, 1002, 338, 1023, 338, 1043, 338, 1064, 338, 1084, 338, 1105, 338, 1125, 338, 1145, 338, 1166, 338, 1186, 338, 1207, 338, 1227, 338, 1330, 338, -1203, 355, -1183, 355, -1162, 355, -1141, 355, -1120, 355, -1099, 355, -1078, 355, -1057, 355, -1036, 355, -1015, 355, -994, 355, -973, 355, -952, 355, -931, 355, -910, 355, -890, 355, -869, 355, -848, 355, -827, 355, -806, 355, -785, 355, -764, 355, -52, 355, -31, 355, -10, 355, 10, 355, 31, 355, 52, 355, 73, 355, 94, 355, 115, 355, 136, 355, 324, 355, 345, 355, 366, 355, 387, 355, 471, 355, 492, 355, 513, 355, 534, 355, 555, 355, 576, 355, 597, 355, 617, 355, 638, 355, 659, 355, 680, 355, 701, 355, 722, 355, 743, 355, 764, 355, 785, 355, 806, 355, 827, 355, 848, 355, 869, 355, 890, 355, 910, 355, 931, 355, 952, 355, 973, 355, 994, 355, 1015, 355, 1036, 355, 1057, 355, 1078, 355, 1099, 355, 1120, 355, 1141, 355, 1162, 355, 1183, 355, 1203, 355, 1224, 355, 1245, 355, 1350, 355, 1371, 355, -1204, 372, -1182, 372, -1161, 372, -1140, 372, -1118, 372, -1097, 372, -1076, 372, -1054, 372, -1033, 372, -1012, 372, -991, 372, -969, 372, -948, 372, -927, 372, -905, 372, -884, 372, -863, 372, -841, 372, -820, 372, -799, 372, -778, 372, -756, 372, -735, 372, -75, 372, -53, 372, -32, 372, -11, 372, 309, 372, 330, 372, 351, 372, 373, 372, 394, 372, 415, 372, 458, 372, 479, 372, 501, 372, 522, 372, 543, 372, 564, 372, 586, 372, 607, 372, 628, 372, 650, 372, 671, 372, 692, 372, 714, 372, 735, 372, 756, 372, 778, 372, 799, 372, 820, 372, 841, 372, 863, 372, 884, 372, 905, 372, 927, 372, 948, 372, 969, 372, 991, 372, 1012, 372, 1033, 372, 1054, 372, 1076, 372, 1097, 372, 1118, 372, 1140, 372, 1161, 372, 1182, 372, 1204, 372, 1225, 372, 1246, 372, 1267, 372, 1353, 372, 1374, 372, 1395, 372, -1200, 389, -1178, 389, -1156, 389, -1135, 389, -1113, 389, -1091, 389, -1069, 389, -1047, 389, -1025, 389, -1004, 389, -982, 389, -960, 389, -938, 389, -916, 389, -895, 389, -873, 389, -851, 389, -829, 389, -807, 389, -785, 389, -764, 389, -742, 389, -87, 389, -65, 389, -44, 389, -22, 389, 0, 389, 284, 389, 305, 389, 327, 389, 349, 389, 371, 389, 393, 389, 415, 389, 436, 389, 458, 389, 480, 389, 502, 389, 524, 389, 545, 389, 567, 389, 589, 389, 611, 389, 633, 389, 655, 389, 676, 389, 698, 389, 720, 389, 742, 389, 764, 389, 785, 389, 807, 389, 829, 389, 851, 389, 873, 389, 895, 389, 916, 389, 938, 389, 960, 389, 982, 389, 1004, 389, 1025, 389, 1047, 389, 1069, 389, 1091, 389, 1113, 389, 1135, 389, 1156, 389, 1178, 389, 1200, 389, 1222, 389, 1244, 389, 1265, 389, 1375, 389, 1396, 389, -1219, 406, -1196, 406, -1174, 406, -1152, 406, -1129, 406, -1107, 406, -1084, 406, -1062, 406, -1040, 406, -1017, 406, -995, 406, -973, 406, -950, 406, -928, 406, -906, 406, -883, 406, -861, 406, -839, 406, -816, 406, -794, 406, -771, 406, -749, 406, -727, 406, -78, 406, -56, 406, -34, 406, -11, 406, 11, 406, 34, 406, 212, 406, 235, 406, 257, 406, 280, 406, 302, 406, 324, 406, 347, 406, 369, 406, 391, 406, 414, 406, 436, 406, 458, 406, 481, 406, 503, 406, 525, 406, 548, 406, 570, 406, 593, 406, 615, 406, 637, 406, 660, 406, 682, 406, 704, 406, 727, 406, 749, 406, 771, 406, 794, 406, 816, 406, 839, 406, 861, 406, 883, 406, 906, 406, 928, 406, 950, 406, 973, 406, 995, 406, 1017, 406, 1040, 406, 1062, 406, 1084, 406, 1107, 406, 1129, 406, 1152, 406, 1174, 406, 1196, 406, 1219, 406, 1241, 406, 1263, 406, 1286, 406, 1398, 406, 1420, 406, -1215, 423, -1192, 423, -1169, 423, -1146, 423, -1124, 423, -1101, 423, -1078, 423, -1055, 423, -1032, 423, -1009, 423, -986, 423, -963, 423, -940, 423, -917, 423, -894, 423, -871, 423, -848, 423, -825, 423, -803, 423, -780, 423, -757, 423, -734, 423, -711, 423, -69, 423, -46, 423, -23, 423, 0, 423, 23, 423, 46, 423, 69, 423, 183, 423, 206, 423, 229, 423, 252, 423, 275, 423, 298, 423, 321, 423, 344, 423, 367, 423, 390, 423, 413, 423, 436, 423, 459, 423, 482, 423, 504, 423, 527, 423, 550, 423, 573, 423, 596, 423, 619, 423, 642, 423, 665, 423, 688, 423, 711, 423, 734, 423, 757, 423, 780, 423, 803, 423, 825, 423, 848, 423, 871, 423, 894, 423, 917, 423, 940, 423, 963, 423, 986, 423, 1009, 423, 1032, 423, 1055, 423, 1078, 423, 1101, 423, 1124, 423, 1146, 423, 1169, 423, 1192, 423, 1215, 423, 1238, 423, 1261, 423, 1284, 423, 1399, 423, 1422, 423, -1208, 440, -1184, 440, -1161, 440, -1137, 440, -1113, 440, -1089, 440, -1066, 440, -1042, 440, -1018, 440, -995, 440, -971, 440, -947, 440, -924, 440, -900, 440, -876, 440, -853, 440, -829, 440, -805, 440, -782, 440, -758, 440, -734, 440, -711, 440, -687, 440, -663, 440, 0, 440, 24, 440, 47, 440, 71, 440, 95, 440, 166, 440, 189, 440, 213, 440, 237, 440, 261, 440, 284, 440, 308, 440, 332, 440, 355, 440, 379, 440, 403, 440, 426, 440, 450, 440, 474, 440, 497, 440, 521, 440, 545, 440, 568, 440, 592, 440, 616, 440, 639, 440, 663, 440, 687, 440, 711, 440, 734, 440, 758, 440, 782, 440, 805, 440, 829, 440, 853, 440, 876, 440, 900, 440, 924, 440, 947, 440, 971, 440, 995, 440, 1018, 440, 1042, 440, 1066, 440, 1089, 440, 1113, 440, 1137, 440, 1161, 440, 1184, 440, 1208, 440, 1232, 440, 1255, 440, 1279, 440, 1303, 440, 1421, 440, 1445, 440, -1228, 457, -1204, 457, -1180, 457, -1155, 457, -1131, 457, -1107, 457, -1082, 457, -1058, 457, -1034, 457, -1009, 457, -985, 457, -961, 457, -936, 457, -912, 457, -888, 457, -864, 457, -839, 457, -815, 457, -791, 457, -766, 457, -742, 457, -718, 457, -693, 457, -669, 457, -645, 457, -620, 457, 12, 457, 36, 457, 61, 457, 85, 457, 109, 457, 134, 457, 158, 457, 182, 457, 207, 457, 231, 457, 255, 457, 280, 457, 304, 457, 328, 457, 353, 457, 377, 457, 401, 457, 426, 457, 450, 457, 474, 457, 499, 457, 523, 457, 547, 457, 572, 457, 596, 457, 620, 457, 645, 457, 669, 457, 693, 457, 718, 457, 742, 457, 766, 457, 791, 457, 815, 457, 839, 457, 864, 457, 888, 457, 912, 457, 936, 457, 961, 457, 985, 457, 1009, 457, 1034, 457, 1058, 457, 1082, 457, 1107, 457, 1131, 457, 1155, 457, 1180, 457, 1204, 457, 1228, 457, 1253, 457, 1277, 457, 1301, 457, 1326, 457, -1221, 474, -1196, 474, -1171, 474, -1145, 474, -1120, 474, -1095, 474, -1070, 474, -1045, 474, -1020, 474, -994, 474, -969, 474, -944, 474, -919, 474, -894, 474, -869, 474, -843, 474, -818, 474, -793, 474, -768, 474, -743, 474, -717, 474, -692, 474, -667, 474, -642, 474, -617, 474, -592, 474, 13, 474, 38, 474, 63, 474, 88, 474, 113, 474, 138, 474, 164, 474, 189, 474, 214, 474, 239, 474, 264, 474, 290, 474, 315, 474, 340, 474, 365, 474, 390, 474, 415, 474, 441, 474, 466, 474, 491, 474, 516, 474, 541, 474, 566, 474, 592, 474, 617, 474, 642, 474, 667, 474, 692, 474, 717, 474, 743, 474, 768, 474, 793, 474, 818, 474, 843, 474, 869, 474, 894, 474, 919, 474, 944, 474, 969, 474, 994, 474, 1020, 474, 1045, 474, 1070, 474, 1095, 474, 1120, 474, 1145, 474, 1171, 474, 1196, 474, 1221, 474, 1246, 474, 1271, 474, 1297, 474, 1322, 474, 1347, 474, -1243, 491, -1217, 491, -1191, 491, -1165, 491, -1140, 491, -1114, 491, -1088, 491, -1062, 491, -1036, 491, -1010, 491, -984, 491, -958, 491, -932, 491, -906, 491, -881, 491, -855, 491, -829, 491, -803, 491, -777, 491, -751, 491, -725, 491, -699, 491, -673, 491, -647, 491, -622, 491, -596, 491, 26, 491, 52, 491, 78, 491, 104, 491, 129, 491, 155, 491, 181, 491, 207, 491, 233, 491, 259, 491, 285, 491, 311, 491, 337, 491, 363, 491, 388, 491, 414, 491, 440, 491, 466, 491, 492, 491, 518, 491, 544, 491, 570, 491, 596, 491, 622, 491, 647, 491, 673, 491, 699, 491, 725, 491, 751, 491, 777, 491, 803, 491, 829, 491, 855, 491, 881, 491, 906, 491, 932, 491, 958, 491, 984, 491, 1010, 491, 1036, 491, 1062, 491, 1088, 491, 1114, 491, 1140, 491, 1165, 491, 1191, 491, 1217, 491, 1243, 491, 1269, 491, 1295, 491, 1321, 491, 1347, 491, -1263, 508, -1236, 508, -1209, 508, -1182, 508, -1155, 508, -1128, 508, -1101, 508, -1075, 508, -1048, 508, -1021, 508, -994, 508, -967, 508, -940, 508, -913, 508, -887, 508, -860, 508, -833, 508, -806, 508, -779, 508, -752, 508, -725, 508, -699, 508, -672, 508, -645, 508, -618, 508, -591, 508, -564, 508, -81, 508, -54, 508, -27, 508, 27, 508, 54, 508, 81, 508, 107, 508, 134, 508, 161, 508, 188, 508, 215, 508, 242, 508, 269, 508, 296, 508, 322, 508, 349, 508, 376, 508, 403, 508, 430, 508, 457, 508, 484, 508, 510, 508, 537, 508, 564, 508, 591, 508, 618, 508, 645, 508, 672, 508, 699, 508, 725, 508, 752, 508, 779, 508, 806, 508, 833, 508, 860, 508, 887, 508, 913, 508, 940, 508, 967, 508, 994, 508, 1021, 508, 1048, 508, 1075, 508, 1101, 508, 1128, 508, 1155, 508, 1182, 508, 1209, 508, 1236, 508, 1263, 508, 1290, 508, 1316, 508, 1343, 508, 1370, 508, -1284, 525, -1256, 525, -1228, 525, -1200, 525, -1172, 525, -1144, 525, -1116, 525, -1088, 525, -1060, 525, -1033, 525, -1005, 525, -977, 525, -949, 525, -921, 525, -893, 525, -865, 525, -837, 525, -809, 525, -781, 525, -753, 525, -726, 525, -698, 525, -670, 525, -642, 525, -614, 525, -586, 525, -558, 525, -84, 525, -56, 525, -28, 525, 0, 525, 56, 525, 84, 525, 112, 525, 140, 525, 167, 525, 195, 525, 223, 525, 251, 525, 279, 525, 307, 525, 335, 525, 363, 525, 391, 525, 419, 525, 447, 525, 474, 525, 502, 525, 530, 525, 558, 525, 586, 525, 614, 525, 642, 525, 670, 525, 698, 525, 726, 525, 753, 525, 781, 525, 809, 525, 837, 525, 865, 525, 893, 525, 921, 525, 949, 525, 977, 525, 1005, 525, 1033, 525, 1060, 525, 1088, 525, 1116, 525, 1144, 525, 1172, 525, 1200, 525, 1228, 525, 1256, 525, 1284, 525, 1312, 525, 1340, 525, 1367, 525, 1395, 525, 1423, 525, 1451, 525, 1479, 525, -1306, 542, -1277, 542, -1248, 542, -1219, 542, -1190, 542, -1161, 542, -1132, 542, -1103, 542, -1074, 542, -1045, 542, -1016, 542, -987, 542, -958, 542, -929, 542, -900, 542, -871, 542, -842, 542, -813, 542, -784, 542, -755, 542, -726, 542, -697, 542, -668, 542, -639, 542, -610, 542, -581, 542, -87, 542, -58, 542, -29, 542, 0, 542, 87, 542, 116, 542, 145, 542, 174, 542, 203, 542, 232, 542, 261, 542, 290, 542, 319, 542, 348, 542, 377, 542, 406, 542, 435, 542, 465, 542, 494, 542, 523, 542, 552, 542, 581, 542, 610, 542, 639, 542, 668, 542, 697, 542, 726, 542, 755, 542, 784, 542, 813, 542, 842, 542, 871, 542, 900, 542, 929, 542, 958, 542, 987, 542, 1016, 542, 1045, 542, 1074, 542, 1103, 542, 1132, 542, 1161, 542, 1190, 542, 1219, 542, 1248, 542, 1277, 542, 1306, 542, 1335, 542, 1365, 542, 1394, 542, 1423, 542, 1452, 542, 1481, 542, 1510, 542, 1539, 542, 1568, 542, 1597, 542, -1361, 559, -1331, 559, -1301, 559, -1271, 559, -1240, 559, -1210, 559, -1180, 559, -1150, 559, -1119, 559, -1089, 559, -1059, 559, -1029, 559, -998, 559, -968, 559, -938, 559, -908, 559, -877, 559, -847, 559, -817, 559, -787, 559, -756, 559, -726, 559, -696, 559, -666, 559, -635, 559, -605, 559, -30, 559, 0, 559, 91, 559, 121, 559, 151, 559, 182, 559, 212, 559, 242, 559, 272, 559, 303, 559, 333, 559, 363, 559, 393, 559, 424, 559, 454, 559, 484, 559, 514, 559, 545, 559, 575, 559, 605, 559, 635, 559, 666, 559, 696, 559, 726, 559, 756, 559, 787, 559, 817, 559, 847, 559, 877, 559, 908, 559, 938, 559, 968, 559, 998, 559, 1029, 559, 1059, 559, 1089, 559, 1119, 559, 1150, 559, 1180, 559, 1210, 559, 1240, 559, 1271, 559, 1301, 559, 1331, 559, 1361, 559, 1392, 559, 1422, 559, 1452, 559, 1482, 559, 1513, 559, 1543, 559, 1573, 559, 1603, 559, 1634, 559, -1418, 576, -1386, 576, -1354, 576, -1322, 576, -1290, 576, -1258, 576, -1227, 576, -1195, 576, -1163, 576, -1131, 576, -1099, 576, -1067, 576, -1035, 576, -1004, 576, -972, 576, -940, 576, -908, 576, -876, 576, -844, 576, -812, 576, -781, 576, -749, 576, -717, 576, -685, 576, -653, 576, -621, 576, -16, 576, 80, 576, 112, 576, 143, 576, 175, 576, 207, 576, 239, 576, 271, 576, 303, 576, 335, 576, 366, 576, 398, 576, 430, 576, 462, 576, 494, 576, 526, 576, 558, 576, 589, 576, 621, 576, 653, 576, 685, 576, 717, 576, 749, 576, 781, 576, 812, 576, 844, 576, 876, 576, 908, 576, 940, 576, 972, 576, 1004, 576, 1035, 576, 1067, 576, 1099, 576, 1131, 576, 1163, 576, 1195, 576, 1227, 576, 1258, 576, 1290, 576, 1322, 576, 1354, 576, 1386, 576, 1418, 576, 1450, 576, 1481, 576, 1513, 576, 1545, 576, 1577, 576, 1609, 576, 1641, 576, -1517, 593, -1483, 593, -1450, 593, -1417, 593, -1383, 593, -1350, 593, -1317, 593, -1283, 593, -1250, 593, -1217, 593, -1183, 593, -1150, 593, -1117, 593, -1083, 593, -1050, 593, -1017, 593, -983, 593, -950, 593, -917, 593, -883, 593, -850, 593, -817, 593, -783, 593, -750, 593, -717, 593, -683, 593, -650, 593, 83, 593, 117, 593, 150, 593, 183, 593, 217, 593, 250, 593, 283, 593, 317, 593, 350, 593, 383, 593, 417, 593, 450, 593, 483, 593, 517, 593, 550, 593, 583, 593, 617, 593, 650, 593, 683, 593, 717, 593, 750, 593, 783, 593, 817, 593, 850, 593, 883, 593, 917, 593, 950, 593, 983, 593, 1017, 593, 1050, 593, 1083, 593, 1117, 593, 1150, 593, 1183, 593, 1217, 593, 1250, 593, 1283, 593, 1317, 593, 1350, 593, 1383, 593, 1417, 593, 1450, 593, 1483, 593, 1517, 593, 1550, 593, 1583, 593, 1617, 593, 1650, 593, 1683, 593, -1625, 610, -1590, 610, -1555, 610, -1520, 610, -1485, 610, -1450, 610, -1416, 610, -1381, 610, -1346, 610, -1311, 610, -1276, 610, -1241, 610, -1206, 610, -1171, 610, -1136, 610, -1101, 610, -1066, 610, -1031, 610, -996, 610, -961, 610, -926, 610, -891, 610, -856, 610, -821, 610, -786, 610, -751, 610, -717, 610, -542, 610, -507, 610, -472, 610, -437, 610, -402, 610, 52, 610, 87, 610, 122, 610, 157, 610, 192, 610, 227, 610, 262, 610, 297, 610, 332, 610, 367, 610, 402, 610, 437, 610, 472, 610, 507, 610, 542, 610, 577, 610, 612, 610, 647, 610, 682, 610, 717, 610, 751, 610, 786, 610, 821, 610, 856, 610, 891, 610, 926, 610, 961, 610, 996, 610, 1031, 610, 1066, 610, 1101, 610, 1136, 610, 1171, 610, 1206, 610, 1241, 610, 1276, 610, 1311, 610, 1346, 610, 1381, 610, 1416, 610, 1450, 610, 1485, 610, 1520, 610, 1555, 610, 1590, 610, 1625, 610, 1660, 610, 1695, 610, -1633, 627, -1596, 627, -1559, 627, -1522, 627, -1485, 627, -1447, 627, -1410, 627, -1373, 627, -1336, 627, -1299, 627, -1262, 627, -1225, 627, -1188, 627, -1151, 627, -1113, 627, -1076, 627, -1039, 627, -1002, 627, -965, 627, -928, 627, -891, 627, -854, 627, -816, 627, -779, 627, -557, 627, -520, 627, -482, 627, -445, 627, -408, 627, -371, 627, 74, 627, 111, 627, 148, 627, 186, 627, 223, 627, 260, 627, 297, 627, 334, 627, 371, 627, 408, 627, 445, 627, 482, 627, 520, 627, 557, 627, 594, 627, 631, 627, 668, 627, 705, 627, 742, 627, 779, 627, 816, 627, 854, 627, 891, 627, 928, 627, 965, 627, 1002, 627, 1039, 627, 1076, 627, 1113, 627, 1151, 627, 1188, 627, 1225, 627, 1262, 627, 1299, 627, 1336, 627, 1373, 627, 1410, 627, 1447, 627, 1485, 627, 1522, 627, 1559, 627, 1596, 627, 1633, 627, 1670, 627, 1707, 627, 1744, 627, -1643, 644, -1604, 644, -1565, 644, -1526, 644, -1487, 644, -1448, 644, -1409, 644, -1370, 644, -1330, 644, -1291, 644, -1252, 644, -1213, 644, -1174, 644, -1135, 644, -1096, 644, -1057, 644, -1017, 644, -978, 644, -939, 644, -900, 644, -861, 644, -822, 644, -548, 644, -509, 644, -470, 644, -430, 644, -391, 644, -352, 644, -313, 644, 117, 644, 157, 644, 196, 644, 235, 644, 274, 644, 313, 644, 352, 644, 391, 644, 430, 644, 470, 644, 509, 644, 548, 644, 587, 644, 626, 644, 665, 644, 704, 644, 743, 644, 783, 644, 822, 644, 861, 644, 900, 644, 939, 644, 978, 644, 1017, 644, 1057, 644, 1096, 644, 1135, 644, 1174, 644, 1213, 644, 1252, 644, 1291, 644, 1330, 644, 1370, 644, 1409, 644, 1448, 644, 1487, 644, 1526, 644, 1565, 644, 1604, 644, 1643, 644, 1683, 644, 1722, 644, 1761, 644, -1653, 661, -1612, 661, -1570, 661, -1528, 661, -1486, 661, -1444, 661, -1402, 661, -1360, 661, -1319, 661, -1277, 661, -1235, 661, -1193, 661, -1151, 661, -1109, 661, -1067, 661, -1026, 661, -984, 661, -942, 661, -900, 661, -858, 661, -565, 661, -523, 661, -481, 661, -440, 661, -398, 661, -356, 661, -314, 661, 147, 661, 188, 661, 230, 661, 272, 661, 314, 661, 356, 661, 398, 661, 440, 661, 481, 661, 523, 661, 565, 661, 607, 661, 649, 661, 691, 661, 733, 661, 774, 661, 816, 661, 858, 661, 900, 661, 942, 661, 984, 661, 1026, 661, 1067, 661, 1109, 661, 1151, 661, 1193, 661, 1235, 661, 1277, 661, 1319, 661, 1360, 661, 1402, 661, 1444, 661, 1486, 661, 1528, 661, 1570, 661, 1612, 661, 1653, 661, 1695, 661, -1665, 678, -1620, 678, -1575, 678, -1530, 678, -1485, 678, -1440, 678, -1395, 678, -1350, 678, -1305, 678, -1260, 678, -1215, 678, -1170, 678, -1125, 678, -1080, 678, -1035, 678, -990, 678, -945, 678, -900, 678, -855, 678, -540, 678, -495, 678, -450, 678, -405, 678, -360, 678, -315, 678, -270, 678, 135, 678, 180, 678, 225, 678, 270, 678, 315, 678, 360, 678, 405, 678, 450, 678, 495, 678, 540, 678, 585, 678, 630, 678, 675, 678, 720, 678, 765, 678, 810, 678, 855, 678, 900, 678, 945, 678, 990, 678, 1035, 678, 1080, 678, 1125, 678, 1170, 678, 1215, 678, 1260, 678, 1305, 678, 1350, 678, 1395, 678, 1440, 678, 1485, 678, 1530, 678, 1575, 678, 1620, 678, -1630, 695, -1581, 695, -1532, 695, -1484, 695, -1435, 695, -1386, 695, -1338, 695, -1289, 695, -1241, 695, -1192, 695, -1143, 695, -1095, 695, -1046, 695, -997, 695, -949, 695, -559, 695, -511, 695, -462, 695, -414, 695, -365, 695, -316, 695, -268, 695, -219, 695, 170, 695, 219, 695, 268, 695, 316, 695, 559, 695, 608, 695, 657, 695, 705, 695, 754, 695, 803, 695, 851, 695, 900, 695, 949, 695, 997, 695, 1046, 695, 1095, 695, 1143, 695, 1192, 695, 1241, 695, 1289, 695, 1338, 695, 1386, 695, 1435, 695, 1484, 695, 1532, 695, -582, 712, -529, 712, -476, 712, -424, 712, -371, 712, -318, 712, -265, 712, -212, 712, 688, 712, 741, 712, 794, 712, 847, 712, 900, 712, 953, 712, 1006, 712, 1059, 712, 1112, 712, 1165, 712, 1218, 712, 1271, 712, 1324, 712, 1376, 712, 1429, 712, -552, 729, -494, 729, -435, 729, -377, 729, -319, 729, -261, 729, -203, 729, 784, 729, 842, 729, 900, 729, 958, 729, 1016, 729, 1074, 729, 1132, 729, 1190, 729, 1248, 729, 1306, 729, 1365, 729, -579, 746, -514, 746, -450, 746, -386, 746, -321, 746, -257, 746, 900, 746, 964, 746, 1029, 746, 1093, 746, 1157, 746, 1221, 746, 1286, 746, -540, 763, -468, 763, -396, 763, -324, 763, -252, 763, 972, 763, 1044, 763, 1116, 763, -573, 780, -491, 780, -409, 780, -327, 780, -245, 780, -521, 797, -426, 797, -332, 797, -237, 797]
  </script>
<script>

    (function() {
      const html = document.documentElement;
      const isReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      // Mobile Drawer Toggle
      const openDrawerBtn = document.getElementById('openDrawerBtn');
      const closeDrawerBtn = document.getElementById('closeDrawerBtn');
      const mobileDrawer = document.getElementById('mobileDrawer');
      const drawerLinks = document.querySelectorAll('.drawer-link');

      if (openDrawerBtn && mobileDrawer) {
        openDrawerBtn.addEventListener('click', () => {
          mobileDrawer.classList.add('active');
          document.body.style.overflow = 'hidden';
        });
      }

      function closeDrawer() {
        if (mobileDrawer) {
          mobileDrawer.classList.remove('active');
          document.body.style.overflow = '';
        }
      }

      if (closeDrawerBtn) closeDrawerBtn.addEventListener('click', closeDrawer);
      drawerLinks.forEach(link => link.addEventListener('click', closeDrawer));

      // 1. Set CSS Units on load and resize
      function updateUnits() {
        const vw = html.clientWidth;
        const vh = html.clientHeight;
        const isMobile = vw <= 992;

        let uc;
        if (vh < 520 && vw > vh) {
          uc = Math.min(vw / 1440, Math.max(vh / 900, 0.6));
        } else {
          uc = Math.min(vw / 1440, vh / 900);
        }

        const uv = Math.max(vw / 1440, vh / 900);
        const us = vw / 1440;

        let u;
        const isPort = vw <= vh;
        const isLandShort = !isPort && vh < 500;
        const isHp = isPort || isLandShort || vw < 768;

        if (isHp) {
          u = isLandShort ? (vh / 430) : Math.min(vw / 430, 1.4);
        } else {
          u = Math.min(vw / 1440, vh / 960);
        }

        html.style.setProperty('--uc', uc + 'px');
        html.style.setProperty('--uv', uv + 'px');
        html.style.setProperty('--us', us + 'px');
        html.style.setProperty('--u', u + 'px');

        html.classList.toggle('m-port', isPort);
        html.classList.toggle('m-land', isLandShort);
        html.classList.toggle('m-hp', isHp);
        html.classList.toggle('sticky', !isMobile && !isPort && vh >= 500);

        // Ground band line placement for runner scene
        const groundEdge = Math.round(isMobile ? vh * 0.44 : vh * 0.48);
        html.style.setProperty('--edge-px', groundEdge + 'px');

        // Adjust services track height for runner scene
        const track = document.getElementById('services');
        const strip = document.getElementById('servicesStrip');
        if (track && strip) {
          const stripW = strip.scrollWidth;
          const A = isMobile ? 1.6 : 2.4;
          const B = isMobile ? 1.4 : ((stripW + 0.45 * vw) / vw) * 1.1;
          track.style.height = ((1 + A + B) * vh) + 'px';
          window._trackA = A;
          window._trackB = B;
          window._stripW = stripW;
        }
      }

      window.addEventListener('resize', updateUnits);
      window.addEventListener('DOMContentLoaded', updateUnits);
      updateUnits();

      // 2. Glitch reveal using Aurora palette shadows (#193546 & #065B98)
      function glitchReveal(el, delay = 0) {
        if (isReduced) {
          el.classList.remove('ent');
          return;
        }
        const keyframes = [
          { offset: 0, opacity: 0, clipPath: 'inset(0 100% 0 0)', transform: 'translateX(-0.05em)', textShadow: '-0.12em 0 0 rgba(169,38,72,0.8), 0.07em 0 0 rgba(56,32,84,0.3)' },
          { offset: 0.30, opacity: 1, clipPath: 'inset(0 38% 0 0)', transform: 'translateX(0.035em)', textShadow: '0.09em 0 0 rgba(169,38,72,0.65), -0.05em 0 0 rgba(56,32,84,0.3)' },
          { offset: 0.55, opacity: 0.8, clipPath: 'inset(0)', transform: 'translateX(-0.018em)', textShadow: '-0.045em 0 0 rgba(169,38,72,0.55), 0.025em 0 0 rgba(56,32,84,0.2)' },
          { offset: 0.78, opacity: 1, clipPath: 'inset(0)', transform: 'translateX(0.008em)', textShadow: '0.015em 0 0 rgba(169,38,72,0.35), none' },
          { offset: 1, opacity: 1, clipPath: 'inset(0)', transform: 'none', textShadow: 'none' }
        ];
        el.animate(keyframes, {
          duration: 900,
          delay: delay,
          easing: 'steps(14, end)',
          fill: 'backwards'
        }).onfinish = () => el.classList.remove('ent');
      }

      function fadeUp(el, delay = 0, y = 14) {
        if (isReduced) {
          el.classList.remove('ent');
          return;
        }
        el.animate([
          { opacity: 0, transform: `translateY(${y}px)` },
          { opacity: 1, transform: 'none' }
        ], {
          duration: 800,
          delay: delay,
          easing: 'cubic-bezier(.2,.7,.2,1)',
          fill: 'backwards'
        }).onfinish = () => el.classList.remove('ent');
      }

      // Hero entrance choreography
      setTimeout(() => {
        fadeUp(document.querySelector('.hero-logo'), 0, 8);
        const navs = document.querySelectorAll('ul.vnav li');
        navs.forEach((n, i) => fadeUp(n, 70 * (i + 1), 8));

        fadeUp(document.querySelector('.overline'), 150, 10);

        const hlLines = document.querySelectorAll('h1.hl span.ln');
        hlLines.forEach((ln, i) => glitchReveal(ln, 260 + i * 130));

        fadeUp(document.querySelector('p.lede'), 900, 14);

        const btns = document.querySelectorAll('.btns .pill-btn');
        btns.forEach((b, i) => fadeUp(b, 1040 + i * 80, 14));
      }, 50);

      // Failsafe 4s
      setTimeout(() => html.classList.add('anim-done'), 4000);

      // 3. Globe 3D Canvas
      const canvas = document.getElementById('globe');
      const ctx = canvas.getContext('2d');
      const dotsRaw = JSON.parse(document.getElementById('landdots').textContent);
      const dotVectors = [];
      for (let i = 0; i < dotsRaw.length; i += 2) {
        const lon = (dotsRaw[i] / 10) * (Math.PI / 180);
        const lat = (dotsRaw[i + 1] / 10) * (Math.PI / 180);
        dotVectors.push({
          x: Math.cos(lat) * Math.sin(lon),
          y: Math.sin(lat),
          z: Math.cos(lat) * Math.cos(lon)
        });
      }

      const CORPORATES = [
        { city: 'JAKARTA', company: 'Telkom & Mandiri Hub', lat: -6.20, lon: 106.84, alignX: 'right', offsetX: -22, offsetY: -18 },
        { city: 'SURABAYA', company: 'Pelindo Terminal', lat: -7.25, lon: 112.75, alignX: 'left', offsetX: 24, offsetY: 22 },
        { city: 'MEDAN', company: 'PTPN Nusantara', lat: 3.59, lon: 98.67, alignX: 'right', offsetX: -20, offsetY: -20 },
        { city: 'BALIKPAPAN', company: 'Pertamina Energi', lat: -1.26, lon: 116.83, alignX: 'left', offsetX: 22, offsetY: -18 },
        { city: 'MAKASSAR', company: 'Gateway KTI', lat: -5.14, lon: 119.43, alignX: 'left', offsetX: 22, offsetY: 20 },
        { city: 'TOKYO', company: 'Global Partner', lat: 35.68, lon: 139.69, alignX: 'center', offsetX: 0, offsetY: -26 }
      ];

      function toVec(latDeg, lonDeg) {
        const lat = latDeg * (Math.PI / 180);
        const lon = lonDeg * (Math.PI / 180);
        return {
          x: Math.cos(lat) * Math.sin(lon),
          y: Math.sin(lat),
          z: Math.cos(lat) * Math.cos(lon)
        };
      }

      const corpVecs = CORPORATES.map(c => toVec(c.lat, c.lon));
      const ROUTES = [
        { from: 0, to: 1 },
        { from: 0, to: 2 },
        { from: 0, to: 3 },
        { from: 1, to: 4 },
        { from: 3, to: 5 }
      ];

      let startTime = performance.now();
      const tilt = 9 * (Math.PI / 180);
      const cosTilt = Math.cos(tilt);
      const sinTilt = Math.sin(tilt);

      function drawGlobe(now) {
        if (!canvas) return;
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        const w = canvas.clientWidth;
        const h = canvas.clientHeight;
        if (canvas.width !== w * dpr || canvas.height !== h * dpr) {
          canvas.width = w * dpr;
          canvas.height = h * dpr;
        }
        ctx.save();
        ctx.scale(dpr, dpr);
        ctx.clearRect(0, 0, w, h);

        const t = (now - startTime) / 1000;
        const introAlpha = isReduced ? 1 : Math.max(0, Math.min(1, 1 - Math.pow(1 - Math.min(1, t / 1.1), 3)));
        ctx.globalAlpha = introAlpha;

        const isMobile = window.innerWidth <= 992;
        const uv = parseFloat(getComputedStyle(html).getPropertyValue('--uv')) || 1;
        let cx, cy, R;

        if (isMobile) {
          R = Math.min(w * 0.45, 180);
          cx = w * 0.75;
          cy = h * 0.55;
        } else {
          const isPort = html.classList.contains('m-port');
          if (isPort) {
            const up = (1.25 * w) / 800;
            cx = w - 1440 * up + 1166 * up;
            cy = 16 - 130 * up + 530 * up;
            R = 400 * up;
          } else {
            const ox = w - 1440 * uv;
            const oy = Math.min(0, (h - 900 * uv) / 2);
            cx = ox + 1166 * uv;
            cy = oy + 530 * uv;
            R = 400 * uv;
          }
        }

        // 1. Aurora Haze
        const haze = ctx.createRadialGradient(cx - 0.05 * R, cy + 0.08 * R, 0.9 * R, cx - 0.05 * R, cy + 0.08 * R, 1.5 * R);
        haze.addColorStop(0, 'rgba(13, 184, 211, 0.45)');
        haze.addColorStop(0.2, 'rgba(6, 91, 152, 0.28)');
        haze.addColorStop(0.5, 'rgba(13, 184, 211, 0.12)');
        haze.addColorStop(1, 'rgba(240, 249, 252, 0)');
        ctx.fillStyle = haze;
        ctx.fillRect(0, 0, w, h);

        // 2. Sphere Body
        ctx.save();
        ctx.beginPath();
        ctx.arc(cx, cy, R, 0, Math.PI * 2);
        ctx.clip();

        const sphereGrad = ctx.createRadialGradient(cx + 0.3 * R, cy - 0.42 * R, 0.05 * R, cx + 0.1 * R, cy - 0.15 * R, 1.25 * R);
        sphereGrad.addColorStop(0, '#ffffff');
        sphereGrad.addColorStop(0.55, '#fbf8fd');
        sphereGrad.addColorStop(0.85, '#f4edf8');
        sphereGrad.addColorStop(1, '#e5d7ee');
        ctx.fillStyle = sphereGrad;
        ctx.fill();

        // 3. Inner shading
        const innerShade = ctx.createRadialGradient(cx, cy, 0.8 * R, cx, cy, R);
        innerShade.addColorStop(0, 'rgba(13, 184, 211, 0)');
        innerShade.addColorStop(0.75, 'rgba(6, 91, 152, 0.12)');
        innerShade.addColorStop(1, 'rgba(13, 184, 211, 0.38)');
        ctx.fillStyle = innerShade;
        ctx.fill();

        // 4. Land dots
        const viewLon = isReduced ? 100 * (Math.PI / 180) : (100 - t * 2.4) * (Math.PI / 180);
        const cosLon = Math.cos(viewLon);
        const sinLon = Math.sin(viewLon);

        const buckets = [[], [], [], [], []];
        for (let i = 0; i < dotVectors.length; i++) {
          const v = dotVectors[i];
          const rx = v.x * cosLon + v.z * sinLon;
          const rz1 = -v.x * sinLon + v.z * cosLon;
          const ry = v.y * cosTilt - rz1 * sinTilt;
          const rz = v.y * sinTilt + rz1 * cosTilt;

          if (rz > 0.02) {
            const b = Math.min(4, Math.floor(rz * 5.5));
            buckets[b].push({
              px: cx + R * rx,
              py: cy - R * ry,
              rad: Math.max(0.9, 1.75 * (isMobile ? 0.7 : uv)) * (0.5 + 0.5 * Math.sqrt(rz))
            });
          }
        }

        for (let b = 0; b < 5; b++) {
          const list = buckets[b];
          if (list.length === 0) continue;
          ctx.beginPath();
          ctx.fillStyle = '#2b1b3d';
          ctx.globalAlpha = introAlpha * (0.24 + b * 0.19);
          for (let k = 0; k < list.length; k++) {
            const d = list[k];
            ctx.moveTo(d.px + d.rad, d.py);
            ctx.arc(d.px, d.py, d.rad, 0, Math.PI * 2);
          }
          ctx.fill();
        }
        ctx.globalAlpha = introAlpha;

        // 5. Route Arcs
        ROUTES.forEach((rt, idx) => {
          const p1 = corpVecs[rt.from];
          const p2 = corpVecs[rt.to];
          const arcProgress = isReduced ? 1 : Math.max(0, Math.min(1, (t - (1.0 + idx * 0.18)) / 1.1));
          if (arcProgress <= 0) return;

          ctx.beginPath();
          ctx.strokeStyle = 'rgba(13, 184, 211, 0.85)';
          ctx.lineWidth = Math.max(1, 1.25 * (isMobile ? 0.8 : uv));

          let started = false;
          const maxSteps = Math.floor(57 * arcProgress);
          for (let s = 0; s <= maxSteps; s++) {
            const frac = s / 57;
            const mx = p1.x + (p2.x - p1.x) * frac;
            const my = p1.y + (p2.y - p1.y) * frac;
            const mz = p1.z + (p2.z - p1.z) * frac;
            const mag = Math.sqrt(mx * mx + my * my + mz * mz);
            const lift = 1 + (0.07 + 0.42 * 0.8) * Math.sin(Math.PI * frac);

            const vx = (mx / mag) * lift;
            const vy = (my / mag) * lift;
            const vz = (mz / mag) * lift;

            const rx = vx * cosLon + vz * sinLon;
            const rz1 = -vx * sinLon + vz * cosLon;
            const ry = vy * cosTilt - rz1 * sinTilt;
            const rz = vy * sinTilt + rz1 * cosTilt;

            if (rz > 0 || (rx * rx + ry * ry > 1)) {
              const px = cx + R * rx;
              const py = cy - R * ry;
              if (!started) {
                ctx.moveTo(px, py);
                started = true;
              } else {
                ctx.lineTo(px, py);
              }
            }
          }
          ctx.stroke();
        });

        ctx.restore(); // end clipped sphere

        // 6. Rim
        ctx.save();
        ctx.beginPath();
        ctx.arc(cx, cy, R, 0, Math.PI * 2);
        ctx.strokeStyle = 'rgba(13, 184, 211, 0.4)';
        ctx.lineWidth = Math.max(1, 1.4 * (isMobile ? 0.8 : uv));
        ctx.stroke();

        ctx.beginPath();
        ctx.arc(cx, cy, R - 0.8, -2.4, -0.3);
        ctx.strokeStyle = 'rgba(255,255,255,0.95)';
        ctx.stroke();
        ctx.restore();

        // 7. Corporate Location Pins & Crystal-Clear Glass Pill Badges
        CORPORATES.forEach((c, idx) => {
          const v = corpVecs[idx];
          const rx = v.x * cosLon + v.z * sinLon;
          const rz1 = -v.x * sinLon + v.z * cosLon;
          const ry = v.y * cosTilt - rz1 * sinTilt;
          const rz = v.y * sinTilt + rz1 * cosTilt;

          const pinAlpha = isReduced ? 1 : Math.max(0, Math.min(1, (t - (0.8 + idx * 0.16)) / 0.6));
          const visAlpha = Math.max(0, Math.min(1, rz * 5)) * pinAlpha * introAlpha;

          if (visAlpha > 0.01) {
            const px = cx + R * rx;
            const py = cy - R * ry;
            const pinR = isMobile ? 3.5 : Math.max(3.2, 4.5 * uv);

            ctx.save();
            ctx.globalAlpha = visAlpha;

            ctx.beginPath();
            ctx.arc(px, py, pinR, 0, Math.PI * 2);
            ctx.fillStyle = '#193546';
            ctx.fill();
            ctx.lineWidth = 1.5;
            ctx.strokeStyle = '#ffffff';
            ctx.stroke();

            // Pulse ring
            ctx.beginPath();
            ctx.arc(px, py, pinR * 1.8, 0, Math.PI * 2);
            ctx.strokeStyle = 'rgba(13, 184, 211, 0.35)';
            ctx.lineWidth = 1;
            ctx.stroke();

            // Label Position with dedicated offset
            const targetX = px + c.offsetX * (isMobile ? 0.7 : uv);
            const targetY = py + c.offsetY * (isMobile ? 0.7 : uv);

            ctx.beginPath();
            ctx.moveTo(px, py);
            ctx.lineTo(targetX, targetY);
            ctx.strokeStyle = 'rgba(13, 184, 211, 0.5)';
            ctx.lineWidth = 1;
            ctx.stroke();

            const titleText = c.city;
            const subText = c.company;
            const titleSize = isMobile ? 9 : Math.max(9.5, 11 * uv);
            const subSize = isMobile ? 7.5 : Math.max(8, 9 * uv);

            ctx.font = `700 ${titleSize}px 'Lato', sans-serif`;
            const w1 = ctx.measureText(titleText).width;
            ctx.font = `500 ${subSize}px 'Poppins', sans-serif`;
            const w2 = ctx.measureText(subText).width;
            const badgeW = Math.max(w1, w2) + 14;
            const badgeH = titleSize + subSize + 10;

            let badgeX = targetX;
            if (c.alignX === 'right') {
              badgeX = targetX - badgeW;
            } else if (c.alignX === 'center') {
              badgeX = targetX - badgeW / 2;
            }
            const badgeY = targetY - badgeH / 2;

            ctx.beginPath();
            if (ctx.roundRect) {
              ctx.roundRect(badgeX, badgeY, badgeW, badgeH, 6);
            } else {
              ctx.rect(badgeX, badgeY, badgeW, badgeH);
            }
            ctx.fillStyle = 'rgba(255, 255, 255, 0.94)';
            ctx.shadowColor = 'rgba(6, 91, 152, 0.18)';
            ctx.shadowBlur = 6;
            ctx.shadowOffsetY = 2;
            ctx.fill();
            ctx.shadowColor = 'transparent';
            ctx.strokeStyle = 'rgba(13, 184, 211, 0.25)';
            ctx.lineWidth = 1;
            ctx.stroke();

            ctx.font = `900 ${titleSize}px 'Lato', sans-serif`;
            ctx.textAlign = 'left';
            ctx.fillStyle = '#065B98';
            ctx.fillText(titleText, badgeX + 7, badgeY + titleSize + 2);

            ctx.font = `600 ${subSize}px 'Poppins', sans-serif`;
            ctx.fillStyle = '#193546';
            ctx.fillText(subText, badgeX + 7, badgeY + titleSize + subSize + 5);

            ctx.restore();
          }
        });

        ctx.restore();
        if (!isReduced) requestAnimationFrame(drawGlobe);
      }

      requestAnimationFrame(drawGlobe);

      // 4. Horizon Glow Transition
      const hz = document.getElementById('glowEdge');
      const hwrap = document.querySelector('.hwrap');

      function updateGlow(scrollY, vh, vw) {
        if (!hz || !hwrap || vw <= 992) {
          if (hz) hz.style.display = 'none';
          return;
        }
        const wrapH = hwrap.offsetHeight;
        const e = (wrapH - scrollY) / vh - 0.47;

        if (e > 1.04 || e < -0.4) {
          hz.style.display = 'none';
        } else {
          hz.style.display = 'block';

          let drawnEdge = e;
          if (e <= 0.12) {
            drawnEdge = -0.03 + 0.15 * Math.exp((e - 0.12) / 0.15);
          }

          const fade = Math.max(0, Math.min(1, (-0.12 - e) / 0.4));
          const op = 1 - (fade < 0.5 ? 2 * fade * fade : 1 - Math.pow(-2 * fade + 2, 2) / 2);
          hz.style.opacity = op;

          const Rx = Math.max(0.75 * vw, 0.9 * vh);
          const Ry = 0.72 * vh;
          const centerY = drawnEdge * vh - Ry;

          hz.style.background = `radial-gradient(${Rx}px ${Ry}px at 50% ${centerY}px, rgba(255,255,255,0) 0px, rgba(251,245,248,0) ${0.985 * Rx}px, rgba(13, 184, 211,0.6) ${1.00 * Rx}px, #0DB8D3 ${1.06 * Rx}px, #193546 ${1.14 * Rx}px, #065B98 ${1.236 * Rx}px, #065B98 ${1.32 * Rx}px, #0DB8D3 ${1.42 * Rx}px, #ecdbe6 ${1.53 * Rx}px, #ffffff ${1.65 * Rx}px)`;
        }

        const k = Math.max(0, Math.min(1, (0.95 - e) / 0.42));
        const copyBlock = document.querySelector('.copy');
        if (copyBlock) {
          copyBlock.style.opacity = 1 - k;
          copyBlock.style.transform = `translateY(${-5 * k}vh)`;
        }
      }

      // 5. Stats Intersection & Counting Animations
      let statsFired = false;
      const statsObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting && !statsFired) {
            statsFired = true;
            revealStats();
          }
        });
      }, { threshold: 0, rootMargin: '0px 0px -15% 0px' });

      const statsSec = document.getElementById('about');
      if (statsSec) statsObserver.observe(statsSec);

      function revealStats() {
        const photo = document.querySelector('.ph');
        if (photo) {
          photo.animate([
            { clipPath: 'inset(100% 0 0 0)' },
            { clipPath: 'inset(0)' }
          ], { duration: 1100, easing: 'cubic-bezier(.7,0,.2,1)', fill: 'forwards' });
        }

        const headlineLines = document.querySelectorAll('h2.big span.ln');
        headlineLines.forEach((ln, i) => glitchReveal(ln, i * 130));

        const statItems = document.querySelectorAll('ul.nums li');
        statItems.forEach((li, i) => {
          const numEl = li.querySelector('.stat-number');
          const targetVal = parseFloat(li.dataset.val);
          const suffix = li.dataset.suffix;
          const fmt = li.dataset.fmt;

          setTimeout(() => {
            fadeUp(li, 0, 12);
            glitchReveal(numEl, 60);

            if (fmt === 'int') {
              animateCount(numEl, 0, targetVal, 1600, (v) => Math.floor(v).toLocaleString('id-ID') + suffix);
            } else if (fmt === 'dec') {
              animateCount(numEl, 0, targetVal, 1600, (v) => v.toFixed(1) + suffix);
            }
          }, i * 150);
        });
      }

      function animateCount(el, start, end, duration, formatFn) {
        const st = performance.now();
        function step(now) {
          const progress = Math.min((now - st) / duration, 1);
          const ease = 1 - Math.pow(1 - progress, 3);
          const cur = start + (end - start) * ease;
          el.textContent = formatFn(cur);
          if (progress < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
      }

                        // 6. PROCEDURAL 2D SKELETAL STORYBOARD RUNNER (ULTRA-LIVELY, FLUID & ANATOMICALLY ACCURATE)
      const runnerCanvas = document.getElementById('runnerCanvas');
      const rCtx = runnerCanvas ? runnerCanvas.getContext('2d') : null;
      const track = document.getElementById('services');
      const strip = document.getElementById('servicesStrip');
      const letters = document.getElementById('giantLetters');
      const readout = document.getElementById('speedReadout');
      const phaseBadge = document.getElementById('runnerPhaseBadge');

      let currentScrollProgress = 0;
      let smoothedRunnerProgress = 0;
      let lastScrollY = window.scrollY;
      let lastTime = performance.now();
      let smoothedSpeed = 0;
      let runCycleTime = 0;
      let landingShake = 0;

      // Particle Systems
      const impactClouds = [];
      const blastSparks = [];
      const groundDust = [];
      const speedStreaks = [];

      // Initialize ambient speed streaks (flowing left to right / parallax)
      for (let i = 0; i < 24; i++) {
        speedStreaks.push({
          x: Math.random() * 1920,
          y: 20 + Math.random() * 380,
          len: 55 + Math.random() * 125,
          spd: 12 + Math.random() * 25,
          op: 0.15 + Math.random() * 0.25
        });
      }

      function triggerHeroImpact(ix, iy) {
        landingShake = 12; // Camera screen shake
        // Spawn comic billowing smoke clouds (matching user storyboard Frame 3)
        for (let i = 0; i < 28; i++) {
          const angle = Math.PI + (Math.random() - 0.5) * Math.PI * 1.5;
          const dist = 10 + Math.random() * 45;
          const spd = 3.5 + Math.random() * 7.5;
          impactClouds.push({
            x: ix + Math.cos(angle) * dist,
            y: iy - 8 - Math.random() * 22,
            vx: Math.cos(angle) * spd,
            vy: Math.sin(angle) * spd * 0.45 - (1.5 + Math.random() * 2),
            r: 18 + Math.random() * 28,
            maxR: 45 + Math.random() * 45,
            grow: 0.8 + Math.random() * 1.2,
            life: 1.0,
            decay: 0.016 + Math.random() * 0.015,
            shade: Math.random() > 0.4 ? 'rgba(6, 91, 152, ' : 'rgba(13, 184, 211, '
          });
        }
        // Spawn explosive blast lines
        for (let j = 0; j < 14; j++) {
          const a = -Math.PI * 0.95 + (j / 13) * Math.PI * 0.9;
          const len = 35 + Math.random() * 45;
          blastSparks.push({
            x1: ix + Math.cos(a) * 15,
            y1: iy - 5 + Math.sin(a) * 8,
            x2: ix + Math.cos(a) * (15 + len),
            y2: iy - 5 + Math.sin(a) * (8 + len * 0.6),
            life: 1.0,
            decay: 0.035
          });
        }
      }

      function spawnFootDust(x, y, power) {
        const p = power || 1;
        for (let i = 0; i < 5; i++) {
          groundDust.push({
            x: x - 12 - Math.random() * 14 * p,
            y: y - 2 - Math.random() * 8,
            vx: -2.5 * p - Math.random() * 3.5 * p,
            vy: -0.8 * p - Math.random() * 2.2 * p,
            r: 7 + Math.random() * 10 * p,
            life: 1.0,
            decay: 0.035 + Math.random() * 0.02
          });
        }
      }

      let hasLanded = false;
      let lastDustSpawn = 0;

      function lerp(a, b, t) {
        return a + (b - a) * t;
      }

      function smoothStep(t) {
        const c = Math.max(0, Math.min(1, t));
        return c * c * (3 - 2 * c);
      }

      /*
        SKELETAL KEYFRAMES:
        Coordinates relative to character origin [0, 0].
        Facing RIGHT (+x), UP is (-y).
        Torso spine incorporates spineCtrl for natural leftward hunch (bungkuk ke kiri).
      */
      const KEYFRAMES = [
        // 0: High Sky Dive - Diving from top-left to bottom-right! (Frame 1)
        {
          head: [38, -12, 15],
          chest: [20, -6],
          spineCtrl: [0, -14],
          pelvis: [-16, 2],
          rShoulder: [18, -10], rElbow: [-4, -26], rHand: [-28, -32],
          lShoulder: [18, -2],  lElbow: [0, 18],   lHand: [-24, 24],
          rHip: [-16, -2], rKnee: [-48, -12], rFoot: [-80, -6],
          lHip: [-16, 4],  lKnee: [-44, 18],  lFoot: [-74, 22]
        },
        // 1: Atmosphere Entry / Rotating feet down (Frame 2)
        {
          head: [24, -30, 15],
          chest: [12, -18],
          spineCtrl: [-6, -16],
          pelvis: [-10, 4],
          rShoulder: [10, -20], rElbow: [-10, -34], rHand: [-28, -44],
          lShoulder: [10, -14], lElbow: [20, -28],  lHand: [32, -40],
          rHip: [-10, 2], rKnee: [-24, 20], rFoot: [-30, 46],
          lHip: [-10, 6], lKnee: [8, 22],   lFoot: [4, 48]
        },
        // 2: Pre-Impact Preparation (Knees bend, ready for touchdown)
        {
          head: [14, -44, 15],
          chest: [6, -30],
          spineCtrl: [-12, -24],
          pelvis: [-4, -8],
          rShoulder: [6, -30], rElbow: [16, -16], rHand: [20, 0],
          lShoulder: [6, -26], lElbow: [-14, -24], lHand: [-26, -16],
          rHip: [-4, -8], rKnee: [14, 10], rFoot: [12, 30],
          lHip: [-4, -6], lKnee: [-22, 12], lFoot: [-26, 28]
        },
        // 3: Hero Touchdown Impact (3-Point Landing, Frame 3)
        {
          head: [18, -46, 15],
          chest: [8, -34],
          spineCtrl: [-16, -28],
          pelvis: [-18, -16],
          rShoulder: [6, -34], rElbow: [18, -16], rHand: [22, 0],
          lShoulder: [6, -32], lElbow: [-18, -36], lHand: [-30, -26],
          rHip: [-18, -16], rKnee: [8, -16], rFoot: [10, 0],
          lHip: [-18, -14], lKnee: [-38, -6], lFoot: [-32, 0]
        },
        // 4: Sprinter Crouch Push-Off (Frame 4)
        {
          head: [22, -64, 15],
          chest: [12, -50],
          spineCtrl: [-14, -42],
          pelvis: [-10, -24],
          rShoulder: [10, -48], rElbow: [24, -30], rHand: [34, -18],
          lShoulder: [10, -46], lElbow: [-10, -34], lHand: [-24, -24],
          rHip: [-10, -24], rKnee: [12, -18], rFoot: [14, 0],
          lHip: [-10, -20], lKnee: [-30, -10], lFoot: [-26, 0]
        },
        // 5: Acceleration Launch Stride (Frame 5)
        {
          head: [26, -76, 15],
          chest: [16, -60],
          spineCtrl: [-12, -48],
          pelvis: [-6, -28],
          rShoulder: [14, -56], rElbow: [34, -42], rHand: [46, -54],
          lShoulder: [14, -54], lElbow: [-10, -44], lHand: [-26, -52],
          rHip: [-6, -28], rKnee: [18, -16], rFoot: [18, 0],
          lHip: [-6, -26], lKnee: [-32, -18], lFoot: [-52, -8]
        }
      ];

      function interpolateSkeleton(k1, k2, t) {
        const res = {};
        for (const key in k1) {
          if (Array.isArray(k1[key])) {
            res[key] = [];
            for (let i = 0; i < k1[key].length; i++) {
              res[key].push(lerp(k1[key][i], k2[key][i], t));
            }
          }
        }
        return res;
      }

      function drawRunnerScene(q) {
        if (!runnerCanvas || !rCtx) return;
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        const w = runnerCanvas.clientWidth;
        const h = runnerCanvas.clientHeight;
        if (runnerCanvas.width !== w * dpr || runnerCanvas.height !== h * dpr) {
          runnerCanvas.width = w * dpr;
          runnerCanvas.height = h * dpr;
        }
        rCtx.save();
        rCtx.scale(dpr, dpr);

        if (landingShake > 0) {
          const sx = (Math.random() - 0.5) * landingShake;
          const sy = (Math.random() - 0.5) * landingShake;
          rCtx.translate(sx, sy);
          landingShake *= 0.88;
          if (landingShake < 0.2) landingShake = 0;
        }

        rCtx.clearRect(0, 0, w, h);

        const isMobile = window.innerWidth <= 992;
        const groundY = isMobile ? h * 0.44 : h * 0.48;
        const now = performance.now();

        // 1. DYNAMIC ATMOSPHERE & HORIZON GLOW (Transparent canvas allows .giant-letters to show behind)
        // Background sky gradient is rendered in CSS on .scene

        // Wind Speed Streaks (horizontal motion)
        const streakSpeedMultiplier = 1 + q * 2.8;
        rCtx.strokeStyle = 'rgba(13, 184, 211, 0.22)';
        rCtx.lineWidth = 1.8;
        for (let i = 0; i < speedStreaks.length; i++) {
          const s = speedStreaks[i];
          s.x -= s.spd * streakSpeedMultiplier * 0.4;
          if (s.x + s.len < 0) {
            s.x = w + Math.random() * 200;
            s.y = 20 + Math.random() * (groundY - 30);
          }
          rCtx.beginPath();
          rCtx.moveTo(s.x, s.y);
          rCtx.lineTo(s.x + s.len, s.y);
          rCtx.stroke();
        }

        // Ambient Drifting Clouds
        rCtx.fillStyle = 'rgba(255, 255, 255, 0.8)';
        for (let c = 0; c < 4; c++) {
          const cx = ((c * 420 + now * 0.035) % (w + 400)) - 200;
          const cy = 40 + (c % 2) * 55;
          rCtx.beginPath();
          rCtx.arc(cx, cy, 38, 0, Math.PI * 2);
          rCtx.arc(cx + 32, cy - 14, 30, 0, Math.PI * 2);
          rCtx.arc(cx + 64, cy, 34, 0, Math.PI * 2);
          rCtx.fill();
        }

        // Ground Track Baseline with glowing aurora border
        rCtx.beginPath();
        rCtx.moveTo(0, groundY);
        rCtx.lineTo(w, groundY);
        rCtx.strokeStyle = '#193546';
        rCtx.lineWidth = 3.5;
        rCtx.stroke();

        const groundGrad = rCtx.createLinearGradient(0, groundY, 0, groundY + 36);
        groundGrad.addColorStop(0, 'rgba(13, 184, 211, 0.18)');
        groundGrad.addColorStop(1, 'rgba(6, 91, 152, 0)');
        rCtx.fillStyle = groundGrad;
        rCtx.fillRect(0, groundY, w, 36);

        // 2. STAGES & PHASES (Original 3 core phases)
        const phaseNames = [
          '<i class="fa-solid fa-person-falling" style="color: #193546;"></i> FASE 1: MELANGKAH & TERJUN KE TANTANGAN BARU',
          '<i class="fa-solid fa-bolt" style="color: #193546;"></i> FASE 2: MENDARAT TEGAK DI JALUR PROFESIONAL',
          '<i class="fa-solid fa-person-running" style="color: #193546;"></i> FASE 3: BERLARI KENCANG MENUJU PUNCAK KARIER IMPIAN'
        ];

        let phaseIdx = 0;
        let charX = w * 0.45;
        let charY = groundY;
        let currentSkel = null;
        let rotAngle = 0;
        let charScale = isMobile ? 0.8 : 1.05;

        function drawShadow(sx, sy, sw, op) {
          rCtx.save();
          rCtx.beginPath();
          rCtx.ellipse(sx, sy, sw * charScale, (sw * 0.24) * charScale, 0, 0, Math.PI * 2);
          rCtx.fillStyle = `rgba(25, 53, 70, ${Math.max(0, Math.min(0.65, op))})`;
          rCtx.fill();
          rCtx.restore();
        }

        if (q < 0.32) hasLanded = false;

        if (q < 0.16) {
          // --- FASE 1: TERJUN DARI KIRI KE KANAN ---
          phaseIdx = 0;
          const t = q / 0.16;
          // Gliding from left to right: starts at w * 0.22, reaches w * 0.36
          charX = (w * 0.22) + (w * 0.14) * t;
          charY = 65 + (groundY * 0.40) * (t * t);
          // Angle +30 deg (down and to the right)
          rotAngle = Math.PI * 0.28;

          // Diagonal wind streaks from top-left trailing behind diver
          rCtx.strokeStyle = 'rgba(13, 184, 211, 0.4)';
          rCtx.lineWidth = 2.2;
          for (let s = 0; s < 5; s++) {
            const ox = charX - 35 - s * 16;
            const oy = charY - 45 - s * 14;
            rCtx.beginPath();
            rCtx.moveTo(ox, oy);
            rCtx.lineTo(ox - 55, oy - 65);
            rCtx.stroke();
          }

          const flutter = Math.sin(now * 0.015) * 4;
          currentSkel = interpolateSkeleton(KEYFRAMES[0], KEYFRAMES[1], t * 0.45);
          currentSkel.rFoot[1] += flutter;
          currentSkel.lFoot[1] -= flutter;

        } else if (q < 0.34) {
          // --- FASE 2: ATMOSPHERE TRANSITION (KIRI KE KANAN -> FEET DOWN) ---
          phaseIdx = 0;
          const t = (q - 0.16) / (0.34 - 0.16);
          const st = smoothStep(t);
          charX = (w * 0.36) + (w * 0.10) * st;
          charY = (groundY * 0.40 + 65) + (groundY - (groundY * 0.40 + 65) - 24) * Math.pow(st, 1.35);
          rotAngle = lerp(Math.PI * 0.28, 0, st);

          currentSkel = interpolateSkeleton(KEYFRAMES[1], KEYFRAMES[2], st);

          // Smoke trail billowing top-left behind falling body
          for (let sm = 0; sm < 4; sm++) {
            const smX = charX - 24 - sm * 24;
            const smY = charY - 28 - sm * 28;
            const smR = (14 + sm * 9 + Math.sin(now * 0.01 + sm) * 4) * charScale;
            rCtx.beginPath();
            rCtx.arc(smX, smY, smR, 0, Math.PI * 2);
            rCtx.fillStyle = 'rgba(13, 184, 211, 0.16)';
            rCtx.fill();
            rCtx.strokeStyle = 'rgba(6, 91, 152, 0.2)';
            rCtx.lineWidth = 1.2;
            rCtx.stroke();
          }

          drawShadow(charX, groundY, 14 + st * 28, st * 0.5);

        } else if (q < 0.48) {
          // --- FASE 3: HERO IMPACT LANDING ---
          phaseIdx = 1;
          charX = w * 0.46;
          charY = groundY;
          const t = (q - 0.34) / (0.48 - 0.34);
          const st = smoothStep(t);
          rotAngle = 0;

          if (!hasLanded) {
            hasLanded = true;
            triggerHeroImpact(charX, groundY);
          }

          const shockR = (20 + 95 * st) * charScale;
          rCtx.save();
          rCtx.beginPath();
          rCtx.ellipse(charX, groundY, shockR, shockR * 0.26, 0, 0, Math.PI * 2);
          rCtx.strokeStyle = `rgba(13, 184, 211, ${1 - st})`;
          rCtx.lineWidth = 3.5;
          rCtx.stroke();
          rCtx.restore();

          drawShadow(charX, groundY, 48, 0.65);
          currentSkel = interpolateSkeleton(KEYFRAMES[2], KEYFRAMES[3], Math.min(1, st * 1.8));

        } else if (q < 0.64) {
          // --- FASE 4: CROUCH TO PUSH-OFF ---
          phaseIdx = 1;
          charX = w * 0.46;
          charY = groundY;
          const t = (q - 0.48) / (0.64 - 0.48);
          const st = smoothStep(t);
          rotAngle = 0;

          drawShadow(charX, groundY, 44, 0.6);
          currentSkel = interpolateSkeleton(KEYFRAMES[3], KEYFRAMES[4], st);

} else if (q < 0.72) {
          // --- FASE 5: EXPLOSIVE CROUCH PUSH-OFF (TOLAKAN DARI JONGKOK) ---
          phaseIdx = 2;
          const t = (q - 0.64) / (0.72 - 0.64);
          const st = smoothStep(t);
          charX = (w * 0.46) + (w * 0.02) * st;
          charY = groundY;
          rotAngle = 0;

          if (now - lastDustSpawn > 120) {
            lastDustSpawn = now;
            spawnFootDust(charX - 14, groundY, 1.5);
          }

          drawShadow(charX, groundY, 42, 0.55);
          // Transisi mulus dari pose jongkok (KEYFRAMES[4]) ke pose awal sprint rendah (sprintEase = 0)
          const startSprintSkel = computeRunningSkeleton(0.4, 0);
          currentSkel = interpolateSkeleton(KEYFRAMES[4], startSprintSkel, st);

} else {
          // --- FASE 6: FULL ATHLETIC SPRINT ---
          phaseIdx = 2;
          const t = (q - 0.72) / 0.28;
          const launchT = Math.min(1, t / 0.22);
          const sprintEase = 1 - Math.pow(1 - launchT, 2);

          charX = (w * 0.48) + (w * 0.025) * Math.sin(t * Math.PI * 6);
          charY = groundY;
          rotAngle = 0;

          // Kecepatan dasar dibuat tinggi konstan (0.24) agar tetap sprint kencang meski user berhenti scroll
          const boost = Math.min(0.14, smoothedSpeed * 0.004);
          runCycleTime += 0.24 + boost;
          const cycle = runCycleTime % (Math.PI * 2);

          // Efek tubuh sedikit melayang saat langkah sprint
          const bounce = -Math.abs(Math.sin(cycle)) * 7;

          if (Math.abs(Math.sin(cycle)) > 0.92 && now - lastDustSpawn > 90) {
            lastDustSpawn = now;
            spawnFootDust(charX - 24, groundY, 1.6);
          }

          drawShadow(charX, groundY, 42 + bounce * 1.2, 0.55);

          currentSkel = computeRunningSkeleton(cycle, sprintEase);
          currentSkel.pelvis[1] += bounce;
          currentSkel.chest[1] += bounce * 0.85;
          currentSkel.head[1] += bounce * 0.75;
          currentSkel.spineCtrl[1] += bounce * 0.85;

          // Aurora Motion Blur / Speed Ghosts behind runner
          for (let g = 2; g >= 1; g--) {
            rCtx.save();
            rCtx.translate(charX - g * 24, groundY + bounce * 0.5);
            rCtx.scale(charScale * (1 - g * 0.02), charScale * (1 - g * 0.02));
            rCtx.globalAlpha = 0.14 * (3 - g);
            drawSkeletalFigure(computeRunningSkeleton(cycle - g * 0.45, sprintEase), '#193546', '#065B98');
            rCtx.restore();
          }
        }

        if (currentSkel) {
          rCtx.save();
          rCtx.translate(charX, charY);
          rCtx.scale(charScale, charScale);
          if (rotAngle !== 0) {
            rCtx.rotate(rotAngle);
          }
          drawSkeletalFigure(currentSkel, '#193546', '#193546');
          rCtx.restore();
        }

        // 3. RENDER DYNAMIC PARTICLES
        for (let i = impactClouds.length - 1; i >= 0; i--) {
          const c = impactClouds[i];
          c.x += c.vx;
          c.y += c.vy;
          c.r += (c.maxR - c.r) * 0.05 * c.grow;
          c.life -= c.decay;

          if (c.life <= 0) {
            impactClouds.splice(i, 1);
            continue;
          }

          rCtx.save();
          rCtx.beginPath();
          rCtx.arc(c.x, c.y, c.r * charScale, 0, Math.PI * 2);
          rCtx.fillStyle = c.shade + (c.life * 0.4) + ')';
          rCtx.fill();
          rCtx.strokeStyle = `rgba(25, 53, 70, ${c.life * 0.55})`;
          rCtx.lineWidth = 1.6;
          rCtx.stroke();
          rCtx.restore();
        }

        for (let j = blastSparks.length - 1; j >= 0; j--) {
          const s = blastSparks[j];
          s.life -= s.decay;
          if (s.life <= 0) {
            blastSparks.splice(j, 1);
            continue;
          }
          rCtx.save();
          rCtx.beginPath();
          rCtx.moveTo(s.x1, s.y1);
          rCtx.lineTo(s.x2, s.y2);
          rCtx.strokeStyle = `rgba(13, 184, 211, ${s.life * 0.9})`;
          rCtx.lineWidth = 2.5 * s.life;
          rCtx.stroke();
          rCtx.restore();
        }

        for (let k = groundDust.length - 1; k >= 0; k--) {
          const d = groundDust[k];
          d.x += d.vx;
          d.y += d.vy;
          d.r += 0.7;
          d.life -= d.decay;

          if (d.life <= 0) {
            groundDust.splice(k, 1);
            continue;
          }

          rCtx.save();
          rCtx.beginPath();
          rCtx.arc(d.x, d.y, d.r * charScale, 0, Math.PI * 2);
          rCtx.fillStyle = `rgba(13, 184, 211, ${d.life * 0.32})`;
          rCtx.fill();
          rCtx.strokeStyle = `rgba(25, 53, 70, ${d.life * 0.4})`;
          rCtx.lineWidth = 1;
          rCtx.stroke();
          rCtx.restore();
        }

        if (phaseBadge) {
          phaseBadge.innerHTML = phaseNames[phaseIdx];
        }

        rCtx.restore();
      }

// Explosive Sprint Kinematics: starts low from crouch (sprintEase 0 -> 1) into aggressive forward sprint
      function computeRunningSkeleton(cycle, sprintEase = 1) {
        // Sudut condong tubuh: saat tolakan dari jongkok condong 42 derajat (0.74 rad),
        // lalu stabil di sudut sprint agresif 26 derajat (0.45 rad)
        const lean = 0.74 - sprintEase * 0.29;

        const pelvisY = -30 - sprintEase * 3;
        const pelvis = [-2, pelvisY];

        const chest = [
          pelvis[0] + Math.sin(lean) * 35,
          pelvis[1] - Math.cos(lean) * 35
        ];
        const spineCtrl = [
          (pelvis[0] + chest[0]) * 0.5 - 2,
          (pelvis[1] + chest[1]) * 0.5 - 1
        ];
        const head = [chest[0] + 11, chest[1] - 15, 14.5];

        const thighLen = 22;
        const shinLen = 22;
        const upperArmLen = 16.5;
        const foreArmLen = 15.5;

        function calcLeg(hip, phase) {
          const legSin = Math.sin(phase);
          const legCos = Math.cos(phase);

          // Ayunan paha lebih lebar untuk langkah sprint panjang
          const thighAngle = legSin * 0.95 + 0.14;

          // Lutut terlipat tinggi di belakang saat fase dorongan
          const kneeBend = Math.max(0.12, (1 - legCos) * 0.85 + (legSin < 0 ? -legSin * 0.55 : 0.08));
          const shinAngle = thighAngle - kneeBend;

          const kneeX = hip[0] + Math.sin(thighAngle) * thighLen;
          const kneeY = hip[1] + Math.cos(thighAngle) * thighLen;

          let footX = kneeX + Math.sin(shinAngle) * shinLen;
          let footY = kneeY + Math.cos(shinAngle) * shinLen;

          if (footY > 0) footY = 0;

          return { knee: [kneeX, kneeY], foot: [footX, footY] };
        }

        function calcArm(shoulder, phase) {
          const armSin = Math.sin(phase);
          // Ayunan pompa lengan agresif dari bahu
          const upperAngle = -armSin * 1.05 + 0.15;
          const elbowBend = 1.48 + Math.max(0, -armSin) * 0.35;
          const foreAngle = upperAngle + elbowBend;

          const elbowX = shoulder[0] + Math.sin(upperAngle) * upperArmLen;
          const elbowY = shoulder[1] + Math.cos(upperAngle) * upperArmLen;

          const handX = elbowX + Math.sin(foreAngle) * foreArmLen;
          const handY = elbowY + Math.cos(foreAngle) * foreArmLen;

          return { elbow: [elbowX, elbowY], hand: [handX, handY] };
        }

        const rShoulder = [chest[0] + 1, chest[1] + 4];
        const lShoulder = [chest[0] - 2, chest[1] + 4];
        const rHip = [pelvis[0] + 1, pelvis[1]];
        const lHip = [pelvis[0] - 1, pelvis[1]];

        const rLeg = calcLeg(rHip, cycle);
        const lLeg = calcLeg(lHip, cycle + Math.PI);
        const rArm = calcArm(rShoulder, cycle);
        const lArm = calcArm(lShoulder, cycle + Math.PI);

        return {
          head, chest, spineCtrl, pelvis,
          rShoulder, rElbow: rArm.elbow, rHand: rArm.hand,
          lShoulder, lElbow: lArm.elbow, lHand: lArm.hand,
          rHip, rKnee: rLeg.knee, rFoot: rLeg.foot,
          lHip, lKnee: lLeg.knee, lFoot: lLeg.foot
        };
      }   

      function drawSkeletalFigure(sk, mainColor, rimColor) {
        rCtx.save();
        rCtx.lineCap = 'round';
        rCtx.lineJoin = 'round';

        // Warna anggota tubuh belakang sedikit lebih lembut untuk efek kedalaman (3D depth)
        const backLimbColor = '#065B98';

        // 1. Lengan Belakang (Left Arm)
        rCtx.strokeStyle = backLimbColor;
        rCtx.lineWidth = 9.5;
        rCtx.beginPath();
        rCtx.moveTo(sk.lShoulder[0], sk.lShoulder[1]);
        rCtx.lineTo(sk.lElbow[0], sk.lElbow[1]);
        rCtx.lineTo(sk.lHand[0], sk.lHand[1]);
        rCtx.stroke();

        // 2. Kaki Belakang (Left Leg)
        rCtx.lineWidth = 10.5;
        rCtx.beginPath();
        rCtx.moveTo(sk.lHip[0], sk.lHip[1]);
        rCtx.lineTo(sk.lKnee[0], sk.lKnee[1]);
        rCtx.lineTo(sk.lFoot[0], sk.lFoot[1]);
        // Telapak kaki belakang
        rCtx.lineTo(sk.lFoot[0] + 6, sk.lFoot[1]);
        rCtx.stroke();

        // 3. Badan / Torso
        rCtx.strokeStyle = mainColor;
        rCtx.lineWidth = 13;
        rCtx.beginPath();
        rCtx.moveTo(sk.pelvis[0], sk.pelvis[1]);
        if (sk.spineCtrl) {
          rCtx.quadraticCurveTo(sk.spineCtrl[0], sk.spineCtrl[1], sk.chest[0], sk.chest[1]);
        } else {
          rCtx.lineTo(sk.chest[0], sk.chest[1]);
        }
        rCtx.stroke();

        // 4. Kepala
        rCtx.fillStyle = mainColor;
        rCtx.beginPath();
        rCtx.arc(sk.head[0], sk.head[1], sk.head[2], 0, Math.PI * 2);
        rCtx.fill();

        // 5. Kaki Depan (Right Leg)
        rCtx.strokeStyle = mainColor;
        rCtx.lineWidth = 11;
        rCtx.beginPath();
        rCtx.moveTo(sk.rHip[0], sk.rHip[1]);
        rCtx.lineTo(sk.rKnee[0], sk.rKnee[1]);
        rCtx.lineTo(sk.rFoot[0], sk.rFoot[1]);
        // Telapak kaki depan agar pijakan terlihat tegas
        rCtx.lineTo(sk.rFoot[0] + 7, sk.rFoot[1]);
        rCtx.stroke();

        // 6. Lengan Depan (Right Arm)
        rCtx.lineWidth = 10;
        rCtx.beginPath();
        rCtx.moveTo(sk.rShoulder[0], sk.rShoulder[1]);
        rCtx.lineTo(sk.rElbow[0], sk.rElbow[1]);
        rCtx.lineTo(sk.rHand[0], sk.rHand[1]);
        rCtx.stroke();

        // 7. Highlight Aurora pada kepala
        rCtx.strokeStyle = rimColor;
        rCtx.lineWidth = 2.2;
        rCtx.beginPath();
        rCtx.arc(sk.head[0] + 3, sk.head[1] - 2, sk.head[2] - 2, -Math.PI * 0.4, Math.PI * 0.2);
        rCtx.stroke();

        rCtx.restore();
      }


      function onScrollLoop() {
        const scrollY = window.scrollY;
        const vh = html.clientHeight;
        const vw = html.clientWidth;

        updateGlow(scrollY, vh, vw);

        if (track) {
          const trackRect = track.getBoundingClientRect();
          const trackTop = trackRect.top + scrollY;
          const A = window._trackA || 2.4;
          const B = window._trackB || 2.0;

          const q = Math.max(0, Math.min(1, (scrollY - trackTop) / (A * vh)));
          currentScrollProgress = q;

          smoothedRunnerProgress += (currentScrollProgress - smoothedRunnerProgress) * 0.15;
          drawRunnerScene(smoothedRunnerProgress);

          const r = Math.max(0, Math.min(1, (scrollY - trackTop - A * vh) / (B * vh)));
          const stripW = window._stripW || 1200;
          if (strip) {
            const stripX = vw - r * (stripW + 0.35 * vw);
            strip.style.transform = `translateX(${stripX}px)`;
          }
          if (letters) {
            const lettersW = letters.scrollWidth;
            const lettersX = vw - r * (lettersW + vw * 0.5);
            letters.style.transform = `translateX(${lettersX}px)`;
          }
        }

        const now = performance.now();
        const dt = (now - lastTime) / 1000;
        if (dt > 0.016) {
          const dy = Math.abs(scrollY - lastScrollY);
          const instSpeed = (dy / dt) / 28;
          smoothedSpeed += (instSpeed - smoothedSpeed) * 0.12;
          const displaySpeed = Math.min(48, Math.floor(smoothedSpeed));
          if (readout) {
            readout.innerHTML = `<i class="fa-solid fa-gauge-high"></i> ${displaySpeed < 10 ? '0' : ''}${displaySpeed} KM/H • PACE SPRINT`;
          }
          lastScrollY = scrollY;
          lastTime = now;
        }

        requestAnimationFrame(onScrollLoop);
      }

      requestAnimationFrame(onScrollLoop);

      
    })();
  
  </script>
</body>
</html>
