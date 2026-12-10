@extends('auth.layout')

@section('title', 'Verifikasi Dua Langkah')

@section('content')
  <div class="card-badge-icon">
    <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>
    </svg>
  </div>

  <h1>Verifikasi Dua Langkah</h1>
  <p class="subtitle" id="challengeHint">
    Buka aplikasi <strong>Google Authenticator</strong> di ponsel Anda, lalu masukkan kode 6 angka untuk akun RIPKI ini.
  </p>

  @if ($errors->any())
    <div class="status-msg error">{{ $errors->first() }}</div>
  @endif

  <form method="POST" action="{{ route('two-factor.challenge.attempt') }}">
    @csrf
    <div class="input-group">
      <input type="text" name="code" id="codeInput" class="otp-input" inputmode="numeric"
             maxlength="32" autocomplete="one-time-code" placeholder="••••••" required autofocus />
    </div>

    <button type="submit" class="btn-submit">Verifikasi &amp; Masuk</button>
  </form>

  <p class="sub-actions">
    <button type="button" class="link-btn" id="toggleRecovery">Tidak bisa membuka aplikasi? Gunakan kode pemulihan</button>
  </p>
@endsection

@push('scripts')
  <script>
    (function () {
      var input = document.getElementById('codeInput');
      var toggle = document.getElementById('toggleRecovery');
      var hint = document.getElementById('challengeHint');
      var recoveryMode = false;

      toggle.addEventListener('click', function () {
        recoveryMode = !recoveryMode;
        input.value = '';
        input.classList.toggle('otp-input', !recoveryMode);
        input.setAttribute('inputmode', recoveryMode ? 'text' : 'numeric');
        input.setAttribute('placeholder', recoveryMode ? 'xxxxx-xxxxx' : '••••••');
        input.style.textAlign = recoveryMode ? 'center' : '';
        hint.textContent = recoveryMode
          ? 'Masukkan salah satu kode pemulihan yang Anda simpan saat mengaktifkan 2FA. Setiap kode hanya bisa dipakai sekali.'
          : 'Buka aplikasi Google Authenticator di ponsel Anda, lalu masukkan kode 6 angka untuk akun RIPKI ini.';
        toggle.textContent = recoveryMode
          ? 'Kembali memakai kode dari aplikasi autentikator'
          : 'Tidak bisa membuka aplikasi? Gunakan kode pemulihan';
        input.focus();
      });
    })();
  </script>
@endpush
