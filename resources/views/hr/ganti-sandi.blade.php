@extends('auth.layout')

@section('title', 'Ganti Kata Sandi HR')

@section('content')
  <div class="card-badge-icon">
    @if ($step === 'verify')
      <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>
      </svg>
    @else
      <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.78 7.78 5.5 5.5 0 0 1 7.78-7.78zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/>
      </svg>
    @endif
  </div>

  <span class="portal-chip">Ubah Kata Sandi HR</span>
  <div class="steps" aria-hidden="true">
    <span class="on"></span>
    <span class="{{ in_array($step, ['verify', 'reset'], true) ? 'on' : '' }}"></span>
    <span class="{{ $step === 'reset' ? 'on' : '' }}"></span>
  </div>

  @if ($step === 'current')
    <h1>Ganti Kata Sandi</h1>
    <p class="subtitle">
      Masukkan kata sandi Anda saat ini. Kami akan mengirimkan kode OTP ke email terdaftar untuk verifikasi.
    </p>
  @elseif ($step === 'verify')
    <h1>Masukkan Kode OTP</h1>
    <p class="subtitle">
      Kode 6 angka sudah dikirim ke <strong>{{ $maskedEmail }}</strong>.
      Berlaku {{ $ttl }} menit.
    </p>
  @else
    <h1>Buat Kata Sandi Baru</h1>
    <p class="subtitle">
      Kode OTP terverifikasi untuk <strong>{{ $maskedEmail }}</strong>. Masukkan kata sandi baru minimal 8 karakter.
    </p>
  @endif

  @if ($errors->any())
    <div class="status-msg error">{{ $errors->first() }}</div>
  @elseif (session('status'))
    <div class="status-msg success">{{ session('status') }}</div>
  @endif

  {{-- Langkah 1: kata sandi saat ini --}}
  @if ($step === 'current')
    <form method="POST" action="{{ route('hr.ganti-sandi.start') }}">
      @csrf
      <div class="input-group">
        <svg class="left-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
        </svg>
        <input id="current_password" type="password" name="current_password" placeholder="Kata sandi saat ini" required autofocus autocomplete="current-password" />
        <button type="button" class="toggle-pass" id="toggleCurrentBtn" title="Tampilkan/Sembunyikan Sandi">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
            <line x1="1" y1="1" x2="23" y2="23"/>
          </svg>
        </button>
      </div>

      <button type="submit" class="btn-submit">Kirim Kode OTP</button>
    </form>
  @endif

  {{-- Langkah 2: kode OTP --}}
  @if ($step === 'verify')
    <form method="POST" action="{{ route('hr.ganti-sandi.verify') }}">
      @csrf
      <div class="input-group">
        <input type="text" name="otp" class="otp-input" inputmode="numeric" pattern="[0-9]{6}"
               maxlength="6" autocomplete="one-time-code" placeholder="••••••" required autofocus />
      </div>

      <button type="submit" class="btn-submit">Verifikasi</button>
    </form>

    <form method="POST" action="{{ route('hr.ganti-sandi.resend') }}" class="sub-actions">
      @csrf
      Belum menerima kode?
      <button type="submit" class="link-btn">Kirim ulang kode</button>
    </form>
  @endif

  {{-- Langkah 3: kata sandi baru --}}
  @if ($step === 'reset')
    <form method="POST" action="{{ route('hr.ganti-sandi.update') }}">
      @csrf
      @method('PATCH')

      <div class="input-group">
        <svg class="left-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
        </svg>
        <input id="password" type="password" name="password" placeholder="Kata sandi baru" required minlength="8" autofocus autocomplete="new-password" />
        <button type="button" class="toggle-pass" id="togglePassBtn" title="Tampilkan/Sembunyikan Sandi">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
            <line x1="1" y1="1" x2="23" y2="23"/>
          </svg>
        </button>
      </div>

      <div class="input-group">
        <svg class="left-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
        </svg>
        <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Konfirmasi kata sandi baru" required minlength="8" autocomplete="new-password" />
      </div>

      <button type="submit" class="btn-submit">Simpan Kata Sandi</button>
    </form>
  @endif
@endsection

@section('back-link')
  <a href="{{ route('hr.dashboard') }}" class="back-home">&larr; Kembali ke Dashboard HR</a>
@endsection

@push('scripts')
  <script>
    const toggleCurrentBtn = document.getElementById('toggleCurrentBtn');
    if (toggleCurrentBtn) {
      toggleCurrentBtn.addEventListener('click', () => {
        const input = document.getElementById('current_password');
        input.type = input.type === 'password' ? 'text' : 'password';
      });
    }

    const togglePassBtn = document.getElementById('togglePassBtn');
    if (togglePassBtn) {
      togglePassBtn.addEventListener('click', () => {
        const pass = document.getElementById('password');
        const confirm = document.getElementById('password_confirmation');
        const type = pass.type === 'password' ? 'text' : 'password';
        pass.type = type;
        confirm.type = type;
      });
    }
  </script>
@endpush
