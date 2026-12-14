<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Keamanan Akun — RIPKI Karier Indonesia</title>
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

    .sec-hero {
      background:
        radial-gradient(circle at 82% 24%, rgba(13, 184, 211, 0.45) 0%, rgba(27, 127, 220, 0.22) 38%, transparent 70%),
        linear-gradient(180deg, #193546 0%, #065B98 38%, #1B7FDC 68%, #9CE3F0 88%, #F4F9FC 100%);
      color: #ffffff;
      padding: 136px 24px 86px;
    }

    .sec-hero-inner { max-width: 860px; margin: 0 auto; }

    .sec-badge {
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
      margin-bottom: 10px;
    }

    .sec-hero h1 {
      font-family: 'Lato', sans-serif;
      font-size: clamp(24px, 3.4vw, 36px);
      font-weight: 900;
      line-height: 1.18;
      text-shadow: 0 4px 16px rgba(25, 53, 70, 0.25);
    }

    .sec-hero p { font-size: 13.5px; color: #e2f5fb; margin-top: 6px; max-width: 620px; }

    .sec-container { max-width: 860px; margin: -45px auto 0; padding: 0 24px 90px; position: relative; z-index: 10; }

    .card {
      background: #ffffff;
      border: 1px solid var(--border);
      border-radius: 22px;
      padding: 28px;
      margin-bottom: 24px;
      box-shadow: 0 10px 28px -8px rgba(25, 53, 70, 0.08);
    }

    .card-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 18px; }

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

    .state-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 5px 12px;
      border-radius: 999px;
      font-size: 11.5px;
      font-weight: 700;
    }
    .state-pill.on { background: #d1fae5; color: #065f46; }
    .state-pill.off { background: #eaf4fa; color: var(--arctic-royal); }

    .steps-list { list-style: none; counter-reset: step; display: grid; gap: 14px; margin-bottom: 22px; }
    .steps-list li {
      counter-increment: step;
      position: relative;
      padding-left: 42px;
      font-size: 13.5px;
      line-height: 1.65;
      color: var(--text-dark);
    }
    .steps-list li::before {
      content: counter(step);
      position: absolute;
      left: 0;
      top: 0;
      width: 28px;
      height: 28px;
      border-radius: 50%;
      background: rgba(13, 184, 211, 0.16);
      color: var(--arctic-royal);
      font-family: 'Lato', sans-serif;
      font-weight: 900;
      display: grid;
      place-items: center;
      font-size: 13px;
    }

    .secret-box {
      margin-top: 8px;
      padding: 14px 16px;
      border-radius: 14px;
      background: #eaf4fa;
      border: 1.5px dashed #9ec5da;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      flex-wrap: wrap;
    }
    .secret-box code {
      font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', monospace;
      font-size: 17px;
      font-weight: 700;
      letter-spacing: .08em;
      color: var(--arctic-slate);
      word-break: break-all;
    }

    .setup-meta { font-size: 12.5px; color: var(--muted); margin-top: 8px; line-height: 1.6; }
    .setup-meta a { color: var(--arctic-ocean); font-weight: 600; }

    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; font-size: 12px; font-weight: 600; color: var(--arctic-slate); margin-bottom: 6px; }
    .form-group input {
      width: 100%;
      padding: 12px 14px;
      border-radius: 12px;
      border: 1.5px solid #cfe0ec;
      background: #F6FAFC;
      font-family: 'Poppins', sans-serif;
      font-size: 13.5px;
      color: var(--text-dark);
      outline: none;
      transition: border-color .2s, background .2s;
    }
    .form-group input:focus { border-color: var(--arctic-cyan); background: #ffffff; }
    .form-group input.code-input {
      max-width: 240px;
      text-align: center;
      font-family: 'Lato', sans-serif;
      font-size: 22px;
      font-weight: 800;
      letter-spacing: .4em;
      text-indent: .4em;
    }

    .field-error { font-size: 11.5px; color: #b91c1c; margin-top: 5px; }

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
    .alert-success { background: rgba(16, 135, 91, 0.1); border: 1px solid rgba(16, 135, 91, 0.35); color: #0e724d; }
    .alert-warning { background: rgba(217, 119, 6, 0.1); border: 1px solid rgba(217, 119, 6, 0.35); color: #92400e; align-items: flex-start; line-height: 1.55; }
    .alert-error { background: rgba(185, 28, 28, 0.08); border: 1px solid rgba(185, 28, 28, 0.3); color: #991b1b; }

    .pwd-steps { display: flex; gap: 6px; margin-bottom: 16px; }
    .pwd-steps span { flex: 1; height: 4px; border-radius: 999px; background: #dce9f2; }
    .pwd-steps span.on { background: var(--arctic-cyan); }

    .btn-primary, .btn-secondary, .btn-danger {
      padding: 12px 22px;
      border: none;
      border-radius: 999px;
      font-family: 'Lato', sans-serif;
      font-size: 13.5px;
      font-weight: 800;
      cursor: pointer;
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
    .btn-danger { background: #fee2e2; color: #991b1b; }
    .btn-danger:hover { background: #fecaca; }

    .btn-row { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }

    .recovery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
      gap: 10px;
      margin: 14px 0 18px;
    }
    .recovery-grid code {
      display: block;
      padding: 11px 12px;
      border-radius: 12px;
      background: #F6FAFC;
      border: 1px solid var(--border);
      text-align: center;
      font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', monospace;
      font-size: 14px;
      font-weight: 700;
      letter-spacing: .06em;
      color: var(--arctic-slate);
    }

    .split { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 300px), 1fr)); gap: 24px; }
    .split .card { margin-bottom: 0; }

    @media (max-width: 992px) { .sec-hero { padding: 115px 20px 75px; } }
    @media (max-width: 480px) {
      .sec-container { padding: 0 14px 64px; }
      .card { padding: 20px 18px; }
    }
  </style>
</head>
<body>

  <x-navbar />

  <section class="sec-hero">
    <div class="sec-hero-inner">
      <div class="sec-badge"><i class="fa-solid fa-shield-halved"></i> Keamanan Akun</div>
      @if ($showPasswordSection)
        <h1>Keamanan Akun</h1>
        <p>Kelola kata sandi dan autentikasi dua faktor (Google Authenticator) untuk akun {{ $user->email }} dalam satu halaman.</p>
      @else
        <h1>Autentikasi Dua Faktor</h1>
        <p>Lindungi akun {{ $user->email }} dengan kode sekali pakai dari Google Authenticator. Fitur ini opsional dan bisa dimatikan kapan saja.</p>
      @endif
    </div>
  </section>

  <main class="sec-container">

    @if (session('two_factor_status'))
      <div class="alert alert-success">
        <i class="fa-solid fa-circle-check"></i> {{ session('two_factor_status') }}
      </div>
    @endif

    @if ($showPasswordSection)
      <section class="card" id="ganti-sandi">
        <div class="card-header">
          <div>
            <h2 class="card-title"><i class="fa-solid fa-key"></i> Ganti Kata Sandi</h2>
            @if ($passwordStep === 'current')
              <p class="card-sub">Masukkan kata sandi saat ini. Kami akan mengirimkan kode OTP ke email terdaftar untuk verifikasi.</p>
            @elseif ($passwordStep === 'verify')
              <p class="card-sub"><strong>Masukkan Kode OTP</strong> — Kode 6 angka sudah dikirim ke <strong>{{ $maskedEmail }}</strong>. Berlaku {{ $otpTtl }} menit.</p>
            @else
              <p class="card-sub"><strong>Buat Kata Sandi Baru</strong> — Kode OTP terverifikasi untuk <strong>{{ $maskedEmail }}</strong>. Masukkan kata sandi baru minimal 8 karakter.</p>
            @endif
          </div>
          <span class="state-pill off">
            Langkah {{ $passwordStep === 'current' ? '1' : ($passwordStep === 'verify' ? '2' : '3') }} dari 3
          </span>
        </div>

        <div class="pwd-steps" aria-hidden="true">
          <span class="on"></span>
          <span class="{{ in_array($passwordStep, ['verify', 'reset'], true) ? 'on' : '' }}"></span>
          <span class="{{ $passwordStep === 'reset' ? 'on' : '' }}"></span>
        </div>

        @if (session('status'))
          <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i> {{ session('status') }}
          </div>
        @endif

        @if ($passwordStep === 'current')
          <form method="POST" action="{{ route($passwordRoutes['start']) }}">
            @csrf
            <div class="form-group">
              <label for="currentPassword">Kata Sandi Saat Ini</label>
              <input type="password" id="currentPassword" name="current_password" required autocomplete="current-password" placeholder="Masukkan kata sandi saat ini">
              @error('current_password')
                <div class="field-error">{{ $message }}</div>
              @enderror
            </div>
            <button type="submit" class="btn-primary">Kirim Kode OTP</button>
          </form>
        @elseif ($passwordStep === 'verify')
          <form method="POST" action="{{ route($passwordRoutes['verify']) }}">
            @csrf
            <div class="form-group">
              <label for="otpInput">Kode OTP (6 angka)</label>
              <input type="text" id="otpInput" name="otp" class="code-input" inputmode="numeric" pattern="[0-9]{6}"
                     maxlength="6" autocomplete="one-time-code" placeholder="••••••" required>
              @error('otp')
                <div class="field-error">{{ $message }}</div>
              @enderror
            </div>
            <div class="btn-row">
              <button type="submit" class="btn-primary">Verifikasi OTP</button>
            </div>
          </form>
          <form method="POST" action="{{ route($passwordRoutes['resend']) }}" style="margin-top: 12px;">
            @csrf
            <button type="submit" class="btn-secondary">Kirim Ulang Kode OTP</button>
          </form>
        @else
          <form method="POST" action="{{ route($passwordRoutes['update']) }}">
            @csrf
            @method('PATCH')
            <div class="form-group">
              <label for="newPassword">Kata Sandi Baru</label>
              <input type="password" id="newPassword" name="password" required minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter">
              @error('password')
                <div class="field-error">{{ $message }}</div>
              @enderror
            </div>
            <div class="form-group">
              <label for="newPasswordConfirm">Konfirmasi Kata Sandi Baru</label>
              <input type="password" id="newPasswordConfirm" name="password_confirmation" required minlength="8" autocomplete="new-password" placeholder="Ulangi kata sandi baru">
            </div>
            <button type="submit" class="btn-primary">Simpan Kata Sandi Baru</button>
          </form>
        @endif
      </section>
    @endif

    {{-- Kode pemulihan: hanya muncul sekali setelah aktivasi atau pembuatan ulang --}}
    @if (! empty($recoveryCodes))
      <section class="card">
        <div class="card-header">
          <div>
            <h2 class="card-title"><i class="fa-solid fa-key"></i> Simpan Kode Pemulihan Anda</h2>
            <p class="card-sub">Kode ini dipakai untuk masuk kalau ponsel Anda hilang atau aplikasi autentikator tidak bisa dibuka.</p>
          </div>
        </div>

        <div class="alert alert-warning">
          <i class="fa-solid fa-triangle-exclamation" style="margin-top: 2px;"></i>
          <span>Kode hanya ditampilkan sekali dan masing-masing hanya berlaku satu kali. Simpan di tempat aman, misalnya pengelola kata sandi.</span>
        </div>

        <div class="recovery-grid" id="recoveryGrid">
          @foreach ($recoveryCodes as $recoveryCode)
            <code>{{ $recoveryCode }}</code>
          @endforeach
        </div>

        <button type="button" class="btn-secondary" id="copyRecovery">
          <i class="fa-regular fa-copy"></i> Salin semua kode
        </button>
      </section>
    @endif

    @if ($enabled)
      {{-- ===== 2FA aktif ===== --}}
      <section class="card">
        <div class="card-header">
          <div>
            <h2 class="card-title"><i class="fa-solid fa-lock"></i> Status Perlindungan</h2>
            <p class="card-sub">
              Aktif sejak {{ $user->two_factor_confirmed_at?->format('d M Y, H:i') }}.
              Setiap login meminta kode dari Google Authenticator setelah email dan kata sandi benar.
            </p>
          </div>
          <span class="state-pill on"><i class="fa-solid fa-circle-check"></i> Aktif</span>
        </div>
        <p class="card-sub">Kode pemulihan tersisa: <strong>{{ $remainingRecoveryCodes }}</strong> dari 8.</p>
      </section>

      <div class="split">
        <section class="card">
          <div class="card-header">
            <div>
              <h2 class="card-title"><i class="fa-solid fa-rotate"></i> Kode Pemulihan Baru</h2>
              <p class="card-sub">Buat 8 kode baru. Kode lama langsung tidak berlaku.</p>
            </div>
          </div>

          <form method="POST" action="{{ route('two-factor.recovery-codes') }}">
            @csrf
            <div class="form-group">
              <label for="recoveryPassword">Kata Sandi Saat Ini</label>
              <input type="password" id="recoveryPassword" name="current_password" required autocomplete="current-password">
              @if ($errors->recovery->has('current_password'))
                <div class="field-error">{{ $errors->recovery->first('current_password') }}</div>
              @endif
            </div>
            <button type="submit" class="btn-secondary">Buat Kode Baru</button>
          </form>
        </section>

        <section class="card">
          <div class="card-header">
            <div>
              <h2 class="card-title"><i class="fa-solid fa-shield-xmark"></i> Nonaktifkan 2FA</h2>
              <p class="card-sub">Login akan kembali hanya memakai email dan kata sandi.</p>
            </div>
          </div>

          <form method="POST" action="{{ route('two-factor.disable') }}">
            @csrf
            @method('DELETE')
            <div class="form-group">
              <label for="disablePassword">Kata Sandi Saat Ini</label>
              <input type="password" id="disablePassword" name="current_password" required autocomplete="current-password">
              @if ($errors->disable->has('current_password'))
                <div class="field-error">{{ $errors->disable->first('current_password') }}</div>
              @endif
            </div>
            <button type="submit" class="btn-danger">Nonaktifkan</button>
          </form>
        </section>
      </div>

    @elseif ($setupSecret)
      {{-- ===== Penyiapan berjalan: kunci sudah dibuat, menunggu konfirmasi ===== --}}
      <section class="card">
        <div class="card-header">
          <div>
            <h2 class="card-title"><i class="fa-solid fa-mobile-screen-button"></i> Hubungkan Google Authenticator</h2>
            <p class="card-sub">2FA belum aktif sampai Anda memasukkan kode dari aplikasi di langkah terakhir.</p>
          </div>
          <span class="state-pill off">Menunggu konfirmasi</span>
        </div>

        <ol class="steps-list">
          <li>
            Pasang <strong>Google Authenticator</strong> di ponsel (Play Store atau App Store), lalu buka aplikasinya.
          </li>
          <li>
            Ketuk <strong>+</strong> &rarr; <strong>Masukkan kunci penyiapan</strong>. Isi nama akun dengan <strong>{{ $user->email }}</strong>,
            lalu masukkan kunci ini dan pilih jenis <strong>Berbasis waktu</strong>:
            <div class="secret-box">
              <code id="setupSecret">{{ $setupSecret }}</code>
              <button type="button" class="btn-secondary" id="copySecret" style="padding: 8px 16px; font-size: 12px;">
                <i class="fa-regular fa-copy"></i> Salin
              </button>
            </div>
            <p class="setup-meta">
              Membuka halaman ini dari ponsel yang sama?
              <a href="{{ $setupUri }}">Tambahkan otomatis ke aplikasi autentikator</a>.
            </p>
          </li>
          <li>
            Masukkan kode 6 angka yang tampil di aplikasi untuk mengonfirmasi.
          </li>
        </ol>

        <form method="POST" action="{{ route('two-factor.confirm') }}">
          @csrf
          <div class="form-group">
            <label for="confirmCode">Kode dari Aplikasi</label>
            <input type="text" id="confirmCode" name="code" class="code-input" inputmode="numeric"
                   maxlength="7" autocomplete="one-time-code" placeholder="••••••" required>
            @error('code')
              <div class="field-error">{{ $message }}</div>
            @enderror
          </div>
          <div class="btn-row">
            <button type="submit" class="btn-primary">Konfirmasi &amp; Aktifkan</button>
          </div>
        </form>

        <form method="POST" action="{{ route('two-factor.cancel') }}" style="margin-top: 12px;">
          @csrf
          <button type="submit" class="btn-secondary">Batalkan</button>
        </form>
      </section>

    @else
      {{-- ===== 2FA belum diaktifkan ===== --}}
      <section class="card">
        <div class="card-header">
          <div>
            <h2 class="card-title"><i class="fa-solid fa-shield-halved"></i> Tambahkan Lapisan Keamanan</h2>
            <p class="card-sub">
              Dengan 2FA, orang yang tahu kata sandi Anda tetap tidak bisa masuk tanpa kode 6 angka dari ponsel Anda.
              Kode berganti setiap 30 detik dan dibuat oleh aplikasi Google Authenticator.
            </p>
          </div>
          <span class="state-pill off">Belum aktif</span>
        </div>

        <form method="POST" action="{{ route('two-factor.enable') }}">
          @csrf
          <button type="submit" class="btn-primary">Aktifkan Autentikasi Dua Faktor</button>
        </form>
      </section>
    @endif

  </main>

  <script>
    (function () {
      function copyText(text, button) {
        var original = button.innerHTML;
        function done() {
          button.innerHTML = '<i class="fa-solid fa-check"></i> Tersalin';
          setTimeout(function () { button.innerHTML = original; }, 1800);
        }
        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(text).then(done);
        }
      }

      var copyRecovery = document.getElementById('copyRecovery');
      if (copyRecovery) {
        copyRecovery.addEventListener('click', function () {
          var codes = Array.prototype.map.call(
            document.querySelectorAll('#recoveryGrid code'),
            function (el) { return el.textContent.trim(); }
          );
          copyText(codes.join('\n'), copyRecovery);
        });
      }

      var copySecret = document.getElementById('copySecret');
      if (copySecret) {
        copySecret.addEventListener('click', function () {
          copyText(document.getElementById('setupSecret').textContent.replace(/\s+/g, ''), copySecret);
        });
      }
    })();
  </script>

  <x-footer />
</body>
</html>
