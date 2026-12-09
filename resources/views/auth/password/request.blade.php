@extends('auth.layout')

@section('title', 'Lupa Kata Sandi')

@section('content')
  <div class="card-badge-icon">
    <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
      <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 9.9-1"/>
    </svg>
  </div>

  <span class="portal-chip">{{ $portalLabel }}</span>
  <div class="steps" aria-hidden="true"><span class="on"></span><span></span><span></span></div>

  <h1>Lupa Kata Sandi</h1>
  <p class="subtitle">
    Masukkan email akun {{ $portal === 'hr' ? 'HR / perusahaan' : 'pelamar' }} Anda. Kami akan mengirim kode OTP 6 angka untuk mengatur ulang kata sandi.
  </p>

  @if ($errors->any())
    <div class="status-msg error">{{ $errors->first() }}</div>
  @elseif (session('status'))
    <div class="status-msg success">{{ session('status') }}</div>
  @endif

  <form method="POST" action="{{ route($routePrefix.'send') }}">
    @csrf
    <div class="input-group">
      <svg class="left-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
      </svg>
      <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
             placeholder="{{ $portal === 'hr' ? 'Email Resmi Perusahaan / HRD' : 'Email Pribadi' }}" />
    </div>

    <button type="submit" class="btn-submit">Kirim Kode OTP</button>
  </form>
@endsection
