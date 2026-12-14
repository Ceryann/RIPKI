{{--
  Footer seragam RIPKI.
  Pemakaian: <x-footer /> atau <x-footer :flush="true" /> (tanpa margin-top).
--}}
@props(['flush' => false])

@once
  <style>
    .site-footer {
      margin-top: 40px;
      background: linear-gradient(180deg, #1B7FDC 0%, #065B98 55%, #193546 100%);
      color: #E2F5FB;
      padding: 24px 24px;
      border-top: none;
      font-family: 'Plus Jakarta Sans', 'Lato', system-ui, -apple-system, sans-serif;
      box-sizing: border-box;
      position: relative;
      z-index: 2;
    }

    .site-footer.site-footer--flush {
      margin-top: 0;
    }

    .site-footer *,
    .site-footer *::before,
    .site-footer *::after {
      box-sizing: border-box;
    }

    .site-footer .footer-container {
      max-width: 1140px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 24px;
    }

    .site-footer .footer-col h4 {
      margin: 0 0 8px 0;
      font-size: 12px;
      font-weight: 800;
      color: #ffffff;
      text-transform: uppercase;
      letter-spacing: .08em;
    }

    .site-footer .footer-links {
      margin: 0;
      padding: 0;
      list-style: none;
      display: flex;
      flex-wrap: wrap;
      gap: 6px 18px;
    }

    .site-footer .footer-links a {
      font-size: 12.5px;
      color: #E2F5FB;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 7px;
      transition: color 0.2s;
    }

    .site-footer .footer-links a:hover {
      color: #ffffff;
    }

    .site-footer .footer-icon {
      width: 13px;
      height: 13px;
      flex-shrink: 0;
      fill: currentColor;
      opacity: 0.9;
    }

    .site-footer .footer-copyright {
      font-size: 12px;
      color: #D2ECF7;
      line-height: 1.5;
      text-align: right;
      max-width: 380px;
      flex-shrink: 0;
    }

    @media (max-width: 768px) {
      .site-footer {
        padding: 20px 18px;
      }
      .site-footer .footer-container {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
      }
      .site-footer .footer-copyright {
        text-align: left;
        max-width: 100%;
      }
    }

    @media print {
      .site-footer {
        display: none;
      }
    }
  </style>
@endonce

<footer {{ $attributes->class(['site-footer', 'site-footer--flush' => $flush]) }}>
  <div class="footer-container">
    <div class="footer-col">
      <h4>Kontak &amp; Bantuan</h4>
      <ul class="footer-links">
        <li>
          <a href="mailto:halo@ripki.id">
            <svg class="footer-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>
            halo@ripki.id
          </a>
        </li>
        <li>
          <a href="tel:+622180897475">
            <svg class="footer-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.02-.24c1.12.37 2.33.57 3.57.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1.02l-2.2 2.2z"/></svg>
            +62 (021) 8089-RIPKI
          </a>
        </li>
        <li>
          <a href="{{ route('about') }}">
            <svg class="footer-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>
            Gedung Bursa Karier Indonesia, Jakarta
          </a>
        </li>
        <li>
          <a href="{{ route('privacy') }}">
            <svg class="footer-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 4 5v6.09c0 5.05 3.41 9.76 8 10.91 4.59-1.15 8-5.86 8-10.91V5l-8-3zm0 17.92c-3.17-.99-5.5-4.35-5.5-8.83V6.3l5.5-2.06v15.68z"/></svg>
            Kebijakan Privasi
          </a>
        </li>
      </ul>
    </div>

    <div class="footer-copyright">
      &copy; 2026 RIPKI (Recruitment, Internship &amp; Professional Karier Indonesia). Hak Cipta Dilindungi Undang-Undang.
    </div>
  </div>
</footer>
