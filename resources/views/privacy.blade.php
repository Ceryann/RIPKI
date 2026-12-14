<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Kebijakan Privasi — RIPKI Karier Indonesia</title>
  <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
  <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/favicon-192.png') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@700;800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --cyan: #0DB8D3;
      --royal: #065B98;
      --slate: #193546;
      --bg: #F4F9FC;
      --muted: #557082;
      --border: #dce9f2;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: var(--bg);
      color: var(--slate);
      line-height: 1.7;
      font-size: 14.5px;
    }

    .wrap { max-width: 820px; margin: 0 auto; padding: 32px 20px 72px; }

    .back { display: inline-block; margin-bottom: 22px; color: var(--royal); font-weight: 600; font-size: 13px; text-decoration: none; }
    .back:hover { text-decoration: underline; }

    h1 { font-family: 'Lato', sans-serif; font-weight: 900; font-size: 30px; line-height: 1.2; margin-bottom: 6px; }
    .updated { color: var(--muted); font-size: 12.5px; margin-bottom: 26px; }

    .card {
      background: #fff;
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 24px 26px;
      margin-bottom: 16px;
    }

    h2 { font-family: 'Lato', sans-serif; font-weight: 800; font-size: 17px; margin-bottom: 10px; color: var(--royal); }
    p + p, p + ul, ul + p { margin-top: 10px; }
    ul { padding-left: 20px; }
    li { margin-top: 4px; }
    a { color: var(--royal); }
    strong { font-weight: 600; }

    @media (max-width: 480px) {
      h1 { font-size: 24px; }
      .card { padding: 20px 18px; }
    }
  </style>
</head>
<body>
  <main class="wrap">
    <a href="{{ route('home') }}" class="back">&larr; Kembali ke Beranda</a>

    <h1>Kebijakan Privasi</h1>
    <p class="updated">Terakhir diperbarui: 13 Desember 2026</p>

    <section class="card">
      <h2>1. Data yang kami kumpulkan</h2>
      <p>RIPKI mengumpulkan data pribadi hanya sebatas yang diperlukan untuk menjalankan layanan:</p>
      <ul>
        <li><strong>Akun:</strong> nama, alamat email, kata sandi (disimpan dalam bentuk hash, bukan teks asli), dan peran akun (pencari kerja atau HR).</li>
        <li><strong>Masuk dengan Google:</strong> nama, email, dan ID akun Google Anda. Kami tidak menerima kata sandi Google Anda.</li>
        <li><strong>Lamaran:</strong> nama, email, nomor WhatsApp, dan file CV (PDF yang Anda unggah, atau CV ATS yang dibuat dari data profil Anda).</li>
        <li><strong>Riwayat pembacaan:</strong> waktu perusahaan pertama kali membuka CV Anda.</li>
        <li><strong>Laporan lowongan:</strong> alasan dan keterangan yang Anda kirim saat melaporkan sebuah lowongan. Identitas pelapor tidak ditampilkan kepada perusahaan.</li>
        <li><strong>CV ATS tersimpan:</strong> isi CV yang Anda ketik di fitur Pembuat CV (pengalaman, pendidikan, keahlian, dan sejenisnya).</li>
        <li><strong>Keamanan akun:</strong> kode OTP sementara untuk ubah/reset kata sandi, serta kunci autentikasi dua langkah (disimpan terenkripsi) bila Anda mengaktifkannya.</li>
        <li><strong>Pembayaran member:</strong> nomor pesanan, nominal, metode, status, dan waktu pembayaran. Data rekening, kartu, atau e-wallet Anda tidak disimpan oleh RIPKI.</li>
        <li><strong>Data teknis:</strong> cookie sesi agar Anda tetap masuk, dan catatan teknis server untuk keamanan dan perbaikan masalah.</li>
      </ul>
    </section>

    <section class="card">
      <h2>2. Untuk apa data digunakan</h2>
      <ul>
        <li>Membuat dan mengamankan akun Anda.</li>
        <li>Mengirim lamaran Anda ke perusahaan pemilik lowongan dan menampilkan status lamaran.</li>
        <li>Mengirim email kode OTP untuk verifikasi keamanan.</li>
        <li>Mencegah penyalahgunaan layanan, misalnya percobaan masuk berulang.</li>
      </ul>
      <p>Kami tidak menjual data pribadi Anda dan tidak menggunakannya untuk iklan pihak ketiga.</p>
    </section>

    <section class="card">
      <h2>3. Dasar pemrosesan dan persetujuan</h2>
      <p>Data akun diproses untuk menjalankan layanan yang Anda minta. Saat mendaftar, Anda diminta mencentang persetujuan atas Kebijakan Privasi ini. Data lamaran diproses berdasarkan <strong>persetujuan</strong> Anda: sebelum mengirim lamaran, Anda diminta mencentang persetujuan, dan kami mencatat waktu persetujuan tersebut. Anda dapat menarik persetujuan kapan saja dengan menghapus akun (lihat bagian 6).</p>
    </section>

    <section class="card">
      <h2>4. Dengan siapa data dibagikan</h2>
      <ul>
        <li><strong>Perusahaan pemilik lowongan</strong> yang Anda lamar akan menerima nama, email, nomor WhatsApp, dan CV pada lamaran tersebut. Itu inti dari layanan melamar. Perusahaan menggunakan data itu untuk proses rekrutmen mereka sendiri.</li>
        <li><strong>Penyedia infrastruktur</strong> yang membantu kami menjalankan layanan: hosting server, pengiriman email, dan Google (hanya bila Anda memilih masuk dengan Google).</li>
        <li><strong>Midtrans</strong> (penyedia pembayaran), bila Anda membeli member: nama, email, dan rincian tagihan.</li>
        <li>Pihak berwenang, bila diwajibkan oleh hukum yang berlaku.</li>
      </ul>
    </section>

    <section class="card">
      <h2>5. Penyimpanan, keamanan, dan masa simpan</h2>
      <ul>
        <li>File CV disimpan di penyimpanan privat dan hanya dapat dibuka lewat akun yang berhak, bukan lewat tautan publik.</li>
        <li>Kata sandi di-hash, dan Anda dapat mengaktifkan autentikasi dua langkah di menu keamanan.</li>
        <li>Lamaran (beserta file CV-nya) disimpan paling lama <strong>{{ config('privacy.retention_months') }} bulan</strong> sejak dikirim, lalu dihapus.</li>
        <li>Data akun disimpan selama akun Anda aktif, dan dihapus saat Anda menghapus akun.</li>
      </ul>
      <p>Tidak ada sistem yang sepenuhnya bebas risiko. Bila terjadi insiden yang berdampak pada data Anda, kami akan memberi tahu sesuai ketentuan yang berlaku.</p>
    </section>

    <section class="card">
      <h2>6. Hak Anda atas data pribadi</h2>
      <p>Sesuai UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi, Anda berhak:</p>
      <ul>
        <li><strong>Mengakses dan memperbaiki</strong> data Anda. Nama dapat diubah di Dashboard Pelamar, dan CV ATS dapat diedit kapan saja di Pembuat CV.</li>
        <li><strong>Menghapus data dan menarik persetujuan.</strong> Di Dashboard Pelamar tersedia tombol <em>Hapus Akun &amp; Data Saya</em>. Penghapusan akan menghilangkan akun, CV ATS tersimpan, seluruh lamaran, dan file CV Anda dari sistem kami secara permanen.</li>
        <li><strong>Mengajukan keberatan atau pertanyaan</strong> mengenai pemrosesan data Anda.</li>
      </ul>
      <p>Perlu diketahui: salinan lamaran yang sudah diterima perusahaan (misalnya diunduh atau dicatat oleh HR) berada di bawah kendali perusahaan tersebut, sehingga permintaan penghapusan salinan itu perlu diajukan juga kepada perusahaan terkait.</p>
    </section>

    <section class="card">
      <h2>7. Kontak</h2>
      @if (config('privacy.contact_email'))
        <p>Untuk permintaan terkait data pribadi Anda, hubungi <a href="mailto:{{ config('privacy.contact_email') }}">{{ config('privacy.contact_email') }}</a>.</p>
      @else
        <p>Untuk permintaan terkait data pribadi Anda, silakan hubungi pengelola RIPKI. Untuk pelamar, penghapusan data dapat dilakukan langsung lewat tombol Hapus Akun di Dashboard Pelamar.</p>
      @endif
    </section>

    <section class="card">
      <h2>8. Perubahan kebijakan</h2>
      <p>Kebijakan ini dapat diperbarui. Tanggal pembaruan terakhir tercantum di bagian atas halaman, dan perubahan penting akan diumumkan di layanan.</p>
    </section>
  </main>

  <x-footer />
</body>
</html>
