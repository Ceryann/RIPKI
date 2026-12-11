<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ ($purpose ?? 'reset') === 'change' ? 'Kode OTP Ubah Kata Sandi RIPKI' : 'Kode OTP Reset Kata Sandi RIPKI' }}</title>
</head>
<body style="margin:0;padding:24px;background:#F4FAFD;font-family:Arial,Helvetica,sans-serif;color:#193546;">
  <div style="max-width:460px;margin:0 auto;background:#ffffff;border:1px solid #d5e7f2;border-radius:16px;padding:28px;">
    <h2 style="margin:0 0 12px;color:#065B98;">RIPKI Karier Indonesia</h2>
    <p style="margin:0 0 14px;font-size:14px;line-height:1.6;">Halo {{ $name }},</p>
    <p style="margin:0 0 14px;font-size:14px;line-height:1.6;">
      @if (($purpose ?? 'reset') === 'change')
        Kami menerima permintaan untuk mengubah kata sandi akun Anda. Masukkan kode OTP berikut di halaman ubah kata sandi:
      @else
        Kami menerima permintaan untuk mereset kata sandi akun Anda. Masukkan kode OTP berikut di halaman reset sandi:
      @endif
    </p>
    <p style="margin:18px 0;text-align:center;font-size:32px;font-weight:700;letter-spacing:10px;color:#065B98;">{{ $otp }}</p>
    <p style="margin:0 0 14px;font-size:13px;line-height:1.6;color:#546e7f;">
      Kode berlaku selama {{ $minutes }} menit dan hanya dapat dipakai sekali.
      Jangan bagikan kode ini kepada siapa pun, termasuk pihak yang mengaku dari RIPKI.
    </p>
    <p style="margin:0;font-size:13px;line-height:1.6;color:#546e7f;">
      Jika Anda tidak merasa meminta {{ ($purpose ?? 'reset') === 'change' ? 'perubahan kata sandi' : 'reset sandi' }}, abaikan email ini. Kata sandi Anda tidak akan berubah.
    </p>
  </div>
</body>
</html>
