@extends('auth.layout')

@section('title', 'Verifikasi OTP Ubah Kata Sandi')

@section('content')
  <div class="card-badge-icon">
    <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>
    </svg>
  </div>

  <span class="portal-chip">Ubah Kata Sandi</span>
  <div class="steps" aria-hidden="true"><span class="on"></span><span class="on"></span><span></span></div>

  <h1>Masukkan Kode OTP</h1>
  <p class="subtitle">
    Kode 6 angka sudah dikirim ke <strong>{{ $maskedEmail }}</strong>.
    Kode berlaku {{ $ttl }} menit.
  </p>

  @if ($errors->any())
    <div class="status-msg error">{{ $errors->first() }}</div>
  @elseif (session('status'))
    <div class="status-msg success">{{ session('status') }}</div>
  @endif

  <form method="POST" action="{{ route('employee.password.verify.attempt') }}">
    @csrf
    <div class="input-group">
      <input type="text" name="otp" class="otp-input" inputmode="numeric" pattern="[0-9]{6}"
             maxlength="6" autocomplete="one-time-code" placeholder="••••••" required autofocus />
    </div>

    <button type="submit" class="btn-submit">Verifikasi Kode OTP</button>
  </form>

  <form method="POST" action="{{ route('employee.password.resend') }}" class="sub-actions">
    @csrf
    Belum menerima kode?
    <button type="submit" class="link-btn">Kirim ulang</button>
  </form>
@endsection

@section('back-link')
  <a href="{{ route('employee.dashboard') }}" class="back-home">&larr; Kembali ke Dashboard Pelamar</a>
@endsection
