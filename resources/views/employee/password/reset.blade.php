@extends('auth.layout')

@section('title', 'Buat Kata Sandi Baru')

@section('content')
  <div class="card-badge-icon">
    <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.78 7.78 5.5 5.5 0 0 1 7.78-7.78zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/>
    </svg>
  </div>

  <span class="portal-chip">Ubah Kata Sandi</span>
  <div class="steps" aria-hidden="true"><span class="on"></span><span class="on"></span><span class="on"></span></div>

  <h1>Buat Kata Sandi Baru</h1>
  <p class="subtitle">
    Kode OTP terverifikasi untuk <strong>{{ $maskedEmail }}</strong>. Masukkan kata sandi baru minimal 8 karakter.
  </p>

  @if ($errors->any())
    <div class="status-msg error">{{ $errors->first() }}</div>
  @endif

  <form method="POST" action="{{ route('employee.password.update') }}">
    @csrf
    @method('PATCH')

    <div class="input-group">
      <svg class="left-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
      </svg>
      <input type="password" id="passwordInput" name="password" placeholder="Kata Sandi Baru" minlength="8" required autofocus autocomplete="new-password" />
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
      <input type="password" id="confirmInput" name="password_confirmation" placeholder="Konfirmasi Kata Sandi Baru" minlength="8" required autocomplete="new-password" />
    </div>

    <button type="submit" class="btn-submit">Simpan Kata Sandi Baru</button>
  </form>
@endsection

@section('back-link')
  <a href="{{ route('employee.dashboard') }}" class="back-home">&larr; Batal &amp; kembali ke Dashboard Pelamar</a>
@endsection

@push('scripts')
  <script>
    document.getElementById('togglePassBtn').addEventListener('click', () => {
      const type = document.getElementById('passwordInput').type === 'password' ? 'text' : 'password';
      document.getElementById('passwordInput').type = type;
      document.getElementById('confirmInput').type = type;
    });
  </script>
@endpush
