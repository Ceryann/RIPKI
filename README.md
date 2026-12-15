<p align="center">
  <img src="public/assets/favicon-192.png" alt="Logo RIPKI" width="110">
</p>

<h1 align="center">RIPKI</h1>

<p align="center">
  <b>Recruitment, Internship &amp; Professional Karier Indonesia</b><br>
  Portal lowongan kerja dan magang terpadu yang mempertemukan pencari kerja, perusahaan terverifikasi, dan pengelolaan karier profesional.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.3+">
  <img src="https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white" alt="Tailwind CSS 4">
  <img src="https://img.shields.io/badge/Vite-8-646CFF?logo=vite&logoColor=white" alt="Vite 8">
  <img src="https://img.shields.io/badge/Database-MySQL%20%7C%20SQLite-4479A1?logo=mysql&logoColor=white" alt="MySQL | SQLite">
</p>

---

## Daftar Isi

- [Tentang RIPKI](#tentang-ripki)
- [Tim Pengembang](#tim-pengembang)
- [Fitur](#fitur)
- [Teknologi](#teknologi)
- [Memulai](#memulai)
- [Akun Demo, Admin & Data Awal](#akun-demo-admin--data-awal)
- [Halaman & Rute](#halaman--rute)
- [Filter Lowongan](#filter-lowongan)
- [Skema Database](#skema-database)
- [Struktur Proyek](#struktur-proyek)
- [Pengujian](#pengujian)
- [Cara Kerja Bareng Lewat Git](#cara-kerja-bareng-lewat-git)
- [Peta Kode Otomatis](#peta-kode-otomatis)
- [Peta Jalan](#peta-jalan)
- [Pemecahan Masalah](#pemecahan-masalah)
- [Lisensi](#lisensi)

---

## Tentang RIPKI

RIPKI adalah portal lowongan kerja dan magang berbahasa Indonesia dengan tiga peran pengguna:

- **Pencari kerja (`seeker` / `employee`)** menjelajahi bursa lowongan dan peta interaktif, memfilter berdasarkan kategori, industri, dan lokasi, mengelola profil & sertifikat, membuat CV ATS (khusus member), melamar pekerjaan, memantau jadwal wawancara, serta berkomunikasi langsung dengan HR.
- **Perusahaan / HR (`employer`)** mengajukan verifikasi perusahaan, memasang dan mengelola lowongan, meninjau pelamar & mengunduh CV, memperbarui status lamaran, menjadwalkan wawancara, menggunakan template balasan, serta mengirim pesan ke pelamar.
- **Administrator (`admin`)** mengelola moderasi lowongan, akun pengguna, verifikasi perusahaan, tindak lanjut laporan lowongan mencurigakan, log audit, serta transaksi pembayaran & membership (Bagian ACD).

Lowongan contoh mencakup BUMN, fresh graduate (ODP), profesional, hingga posisi remote, supaya tampilan dan filter bisa langsung dicoba setelah instalasi.

## Tim Pengembang

| Nama Lengkap | NIM | Peran | Cakupan Modul |
| :--- | :--- | :--- | :--- |
| **Rahmat Hidayat** | `25051204070` | *Backend Developer* | Skema basis data SQLite, autentikasi & manajemen peran, serta modul CRUD inti lowongan/magang (`database/`, `app/Models/`, `app/Http/Controllers/`) |
| **Muhammad Ghazwan Caesaryan** | `25051204097` | *Backend Developer* | Logika bisnis pencarian, penyaringan (*filtering*), alur pengajuan lamaran, seeders/factories, & pengujian otomatis (`app/Http/Controllers/`, `database/seeders/`, `tests/`) |
| **Izad Emil Laahut** | `25051204147` | *Frontend Developer* | Sistem desain (*Arctic Depths* & aset logo), konfigurasi Tailwind CSS v4 + Vite v8, serta layout & komponen utama Blade (`resources/css/`, `resources/views/layouts/`) |
| **Rifqi Ilham Rizqullah** | `25051204209` | *Frontend Developer* | Halaman interaktif (autentikasi, detail lowongan, formulir lamaran, dashboard), responsivitas UI/UX, & integrasi data (`resources/views/`) |

## Fitur

### Autentikasi, Keamanan & Privasi
- Halaman masuk / daftar terpadu dengan pemilihan peran (`seeker` atau `employer`) dan pengalihan otomatis sesuai peran.
- Masuk / daftar menggunakan akun Google (OAuth via Laravel Socialite).
- Reset dan ubah kata sandi dengan kode OTP 6 angka lewat email (berlaku 10 menit, maks. 5 percobaan, jeda kirim ulang 60 detik, dan otomatis mengeluarkan sesi lain).
- Autentikasi dua langkah (2FA Google Authenticator) opsional beserta kode pemulihan.
- Riwayat aktivitas login, daftar sesi aktif, dan fitur cabut sesi perangkat lain (`/keamanan/aktivitas`).
- Pembatasan akses per peran (`role`), proteksi rate limiting (`throttle`), serta halaman **Kebijakan Privasi** (`/kebijakan-privasi`) dan persetujuan data saat mendaftar maupun melamar.

### Bursa Lowongan & Peta Interaktif
- Bursa lowongan (`/loker`) dengan filter sisi server: tab kategori, kata kunci (dengan escape karakter `LIKE`), industri, lokasi, serta badge perusahaan terverifikasi.
- Peta interaktif lokasi lowongan (`/loker/peta-data`).
- Halaman detail lowongan (`/loker/{jobPost}`) lengkap dengan formulir lamaran dan fitur laporkan lowongan mencurigakan.

### Portal Pencari Kerja & Membership
- Dashboard pencari kerja (`/employee/dashboard`), pengelolaan profil, foto profil, serta unggah/unduh sertifikat (`/employee/profil`).
- Alur melamar dengan unggah CV PDF, pelacakan status lamaran, konfirmasi/penolakan jadwal wawancara, dan percakapan langsung dengan HR (`/lamaran/{application}/pesan`).
- Sistem **Membership** sekali bayar melalui Midtrans (`/member`, struk pembayaran, dan webhook notifikasi).
- **Pembuat CV ATS Otomatis** (`/employee/cv-builder`, khusus member) dengan fitur impor dari profil dan ekspor ke PDF.

### Portal Perusahaan / HR
- Dashboard HR (`/hr/dashboard`) dan pengajuan **verifikasi perusahaan** beserta unggah dokumen pendukung.
- Tambah, ubah, dan hapus lowongan kerja.
- Manajemen pelamar & lamaran: lihat detail pelamar, unduh CV, perbarui status, kirim pesan, jadwalkan/batalkan/selesaikan wawancara, dan kelola template balasan.

### Panel Admin
- Antarmuka sidebar bertema *Arctic Depths* (`/admin`) dengan ringkasan metrik Pengawasan & Bagian ACD.
- Moderasi lowongan (sembunyikan, tampilkan, hapus), kelola akun pengguna (aktifkan/nonaktifkan), dan verifikasi/tolak/cabut status perusahaan beserta peninjauan dokumen.
- Penanganan laporan lowongan mencurigakan (tindak atau tolak) dan pencatatan **Log Audit** (`/admin/audit-log`).
- Pengelolaan **Transaksi Pembayaran** Midtrans (sinkronisasi status & ekspor) serta pengelolaan **Membership** pengguna (aktifkan/cabut).

### Halaman Publik
- Beranda (`/`), halaman **Tentang RIPKI** (`/about`) yang memuat visi-misi, filosofi logo & warna *Arctic Depths*, serta komitmen privasi, dan halaman **Kebijakan Privasi** (`/kebijakan-privasi`).

## Teknologi

| Lapisan | Pilihan |
| --- | --- |
| Backend | Laravel 13, PHP 8.3 atau lebih baru |
| Frontend | Blade, Tailwind CSS 4, Vite 8 |
| Database | MySQL / MariaDB (pengembangan di WAMP) atau SQLite |
| Autentikasi & Email | Laravel Socialite (Google OAuth), Resend / SMTP / Log |
| Pembayaran & PDF | Midtrans (Membership), `barryvdh/laravel-dompdf` (CV ATS PDF) |
| Sesi, cache, antrean | Driver `database` (bawaan Laravel) |
| Pengujian & Gaya kode | PHPUnit 12, Laravel Pint |

## Memulai

### Prasyarat

- PHP **8.3+** (dengan ekstensi `pdo_mysql` atau `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`)
- Composer 2
- Node.js 22 atau lebih baru dan npm
- MySQL (misalnya lewat WAMP/XAMPP) **atau** SQLite

### Instalasi

```bash
# 1. Unduh proyek
git clone https://github.com/Ceryann/RIPKI.git ripki
cd ripki

# 2. Pasang dependensi PHP dan JavaScript
composer install
npm install --ignore-scripts

# 3. Siapkan environment
cp .env.example .env          # Windows PowerShell: copy .env.example .env
php artisan key:generate
```

> Sebagai jalan pintas, `composer setup` menjalankan seluruh langkah di atas
> (termasuk `migrate` dan `npm run build`) dengan konfigurasi bawaan SQLite.

### Pengaturan Database

**Opsi A: MySQL (WAMP/XAMPP)**

Buat database kosong bernama `ripki` di phpMyAdmin, lalu ubah `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ripki
DB_USERNAME=root
DB_PASSWORD=
```

**Opsi B: SQLite (tanpa server database)**

```bash
touch database/database.sqlite   # Windows PowerShell: New-Item database/database.sqlite
```

`.env.example` sudah memakai `DB_CONNECTION=sqlite`, jadi tidak ada yang perlu diubah.

### Migrasi dan Data Awal

```bash
php artisan migrate
php artisan db:seed --class=JobPostSeeder
```

### Menjalankan Aplikasi

```bash
composer dev
```

Atau jalankan manual di dua terminal:

```bash
php artisan serve     # http://localhost:8000
npm run dev           # Vite dengan hot reload
```

Untuk build produksi (wajib dijalankan setiap ada perubahan view Tailwind jika tidak menjalankan `npm run dev`):

```bash
npm run build
```

## Reset Sandi & OTP

Alur: masukkan email, masukkan kode OTP 6 angka, lalu buat sandi baru. Kode berlaku 10 menit, hanya sekali pakai, dan dihanguskan setelah 5 kali salah. Kirim ulang kode dibatasi jeda 60 detik. Setelah sandi diganti, semua sesi lain milik akun tersebut dikeluarkan.

Halaman memberi respons yang sama untuk email terdaftar maupun tidak, dan email HR tidak bisa memakai portal pelamar (begitu pula sebaliknya).

Di lokal, `.env.example` memakai `MAIL_MAILER=log`, sehingga email OTP tercatat di `storage/logs/laravel.log`. Untuk produksi, konfigurasikan **Resend** atau SMTP di `.env`.

## Akun Demo, Admin & Data Awal

- **Lowongan Contoh (`JobPostSeeder`)**: membuat perusahaan contoh (Telkom Indonesia, Bank Mandiri, Shopee, Pelindo Multi Terminal, dsb.) beserta lowongan awal yang aman dijalankan berulang kali (`updateOrCreate`).
- **Mencoba Pencari Kerja / HR**: daftar akun baru lewat halaman `/login` (tab daftar) atau masuk dengan Google, lalu pilih peran `seeker` atau `employer`.
- **Membuat Akun Admin**: akun admin tidak dapat didaftarkan dari halaman publik; buat melalui Artisan:

```bash
php artisan admin:create
```

## Halaman & Rute

### Publik & Autentikasi

| Metode | URL | Nama Rute | Akses | Keterangan |
| --- | --- | --- | --- | --- |
| GET | `/` | `home` | Publik | Beranda |
| GET | `/about` | `about` | Publik | Tentang RIPKI & komitmen privasi |
| GET | `/kebijakan-privasi` | `privacy` | Publik | Kebijakan Privasi RIPKI |
| GET, POST | `/login`, `/register` | `login`, `login.attempt`, `register` | Publik | Masuk & daftar akun |
| GET | `/auth/google`, `/auth/google/callback` | `google.redirect`, `google.callback` | Tamu | Masuk / daftar dengan Google |
| POST | `/logout` | `logout` | Login | Keluar |
| GET, POST | `/lupa-sandi/*` | `password.*` | Tamu | Reset sandi OTP pencari kerja |
| GET, POST | `/hr/lupa-sandi/*` | `hr.password.*` | Tamu | Reset sandi OTP HR |
| GET, POST | `/verifikasi-dua-langkah` | `two-factor.challenge*` | Tamu | Tantangan 2FA saat login |

### Lintas Peran (Sudah Login)

| Metode | URL | Nama Rute | Akses | Keterangan |
| --- | --- | --- | --- | --- |
| GET | `/loker`, `/loker/{jobPost}` | `loker`, `loker.show` | Login | Bursa lowongan & detail lowongan |
| GET, POST, DELETE | `/keamanan/dua-langkah/*` | `two-factor.*` | Login | Pengaturan 2FA & kode pemulihan |
| GET, POST, DELETE | `/keamanan/aktivitas/*` | `security.*` | Login | Riwayat login & cabut sesi aktif |
| GET, POST | `/lamaran/{application}/pesan` | `messages.*` | Login | Percakapan HR & pelamar |
| GET, POST | `/member/*` | `member.*` | `seeker`, `employer` | Checkout Midtrans & struk membership |

### Portal Pencari Kerja, HR & Admin

| Prefix URL | Nama Rute | Akses | Keterangan |
| --- | --- | --- | --- |
| `/employee/*` | `employee.*` | `seeker` / `employee` | Dashboard, profil, sertifikat, lamaran, wawancara, CV ATS Builder (`/employee/cv-builder`) |
| `/loker/{jobPost}/apply`, `/loker/{jobPost}/laporkan` | `loker.apply`, `loker.report.*` | `seeker` / `employee` | Lamar lowongan & laporkan lowongan mencurigakan |
| `/hr/*` | `hr.*` | `employer` | Dashboard HR, verifikasi perusahaan, CRUD lowongan, pelamar, wawancara, template balasan, ganti sandi |
| `/admin/*` | `admin.*` | `admin` | Dashboard admin, moderasi lowongan, pengguna, verifikasi perusahaan, laporan, log audit, transaksi & membership |

## Filter Lowongan

Halaman `/loker` menerima parameter query berikut. Nilai yang tidak dikenal diabaikan.

| Parameter | Nilai yang Valid | Contoh |
| --- | --- | --- |
| `cat` | `freshgrad`, `bumn`, `profesional`, `remote` | `/loker?cat=bumn` |
| `industry` | `tech`, `bumn`, `fmcg`, `logistik` | `/loker?industry=tech` |
| `loc` | `jakarta`, `bandung`, `surabaya`, `medan`, `remote` | `/loker?loc=surabaya` |
| `q` | Teks bebas (judul, perusahaan, lokasi, atau keunggulan) | `/loker?q=data` |

Parameter bisa digabung, misalnya `/loker?cat=profesional&loc=remote&q=analytics`.

## Skema Database

Tabel dan model utama di dalam `app/Models/`:

- `users` (`User`) — data akun, peran (`seeker`, `employee`, `employer`, `admin`), verifikasi perusahaan, status membership (`member_since`), OAuth Google, serta pengaturan 2FA.
- `job_posts` (`JobPost`) — lowongan kerja/magang milik `employer`, kategori, lokasi, koordinat peta, status moderasi.
- `applications` (`Application`) — lamaran pencari kerja (kontak, file CV, status, waktu dibaca HR).
- `application_messages` (`ApplicationMessage`) — percakapan antara HR dan pelamar per lamaran.
- `interviews` (`Interview`) — jadwal wawancara beserta konfirmasi/penolakan dari pelamar.
- `employee_profiles` (`EmployeeProfile`) & `cv_profiles` (`CvProfile`) — profil pelamar, sertifikat, dan data CV ATS Builder.
- `payments` (`Payment`) — transaksi pembayaran membership Midtrans.
- `job_reports` (`JobReport`) — laporan lowongan mencurigakan dari pencari kerja untuk ditinjau admin.
- `admin_audit_logs` (`AdminAuditLog`) — catatan aktivitas moderasi & administratif.
- `login_activities` (`LoginActivity`) & `password_otps` (`PasswordOtp`) — riwayat login dan kode OTP reset/ubah sandi.
- `reply_templates` (`ReplyTemplate`) — template balasan pesan milik HR.

## Struktur Proyek

```text
app/
├─ Console/Commands/            # admin:create, pengingat wawancara, moderasi, dll.
├─ Http/
│  ├─ Controllers/
│  │  ├─ Admin/                 # Dashboard, moderasi lowongan, pengguna, perusahaan, laporan, audit, pembayaran, membership
│  │  ├─ AuthController.php     # masuk, daftar, keluar
│  │  ├─ GoogleAuthController.php
│  │  ├─ JobController.php      # bursa lowongan, peta, detail
│  │  ├─ Employee*Controller.php & CvBuilderController.php
│  │  ├─ Hr*Controller.php & ReplyTemplateController.php
│  │  └─ MembershipController.php, TwoFactor*Controller.php, PasswordResetController.php
│  └─ Middleware/               # RoleMiddleware, EnsureMember, EnsureVisibleJob, dll.
└─ Models/                      # User, JobPost, Application, Interview, Payment, JobReport, dll.
bootstrap/app.php               # alias middleware & konfigurasi routing
database/
├─ migrations/                  # seluruh migrasi skema basis data
└─ seeders/                     # JobPostSeeder, DummyHrSeeder, DatabaseSeeder
public/
├─ assets/                      # logo biru (favicon-192.png), ikon, aset mitra & ilustrasi
└─ css/                         # navbar.css, responsive.css, arctic-theme.css
resources/
├─ css/ & js/                   # sumber Tailwind CSS v4 & Vite
└─ views/                       # admin/, panel/, employee/, hr/, membership/, security/, components/, about, privacy, home, loker
routes/web.php                  # seluruh rute web
tests/                          # Unit dan Feature tests
```

## Pengujian

```bash
composer test
```

Perintah ini membersihkan cache konfigurasi lalu menjalankan `php artisan test`. Pengujian memakai SQLite `:memory:` sehingga tidak menyentuh database pengembangan.

Merapikan gaya kode PHP:

```bash
./vendor/bin/pint
```

## Cara Kerja Bareng Lewat Git

1. Ambil perubahan terbaru: `git checkout main && git pull`.
2. Buat branch baru untuk setiap pekerjaan, misalnya `fitur/dashboard-hr` atau `ui/revisi-loker`.
3. Commit kecil dan sering dengan pesan yang jelas.
4. Jalankan `composer test` dan `./vendor/bin/pint` sebelum push.
5. Push branch, lalu buka Pull Request ke `main`.

Jangan pernah meng-commit file `.env`. Berkas ini sudah ada di `.gitignore`.

## Peta Kode Otomatis

Setiap push ke `main`, GitHub Actions (`.github/workflows/graph.yml`) membangun peta kode dengan [Graphify](https://pypi.org/project/graphifyy/) dan menyimpannya di `graphify-out/GRAPH_REPORT.md`. Peta ini membantu asisten AI memahami proyek dengan lebih hemat token. Prosesnya hanya membaca kode (tanpa LLM dan tanpa API key) dan bisa dijalankan manual lewat tombol **Run workflow**.

Untuk memperbarui di lokal:

```bash
pip install "graphifyy==0.8.3"
graphify update .
```

## Peta Jalan

- [x] Autentikasi multi-peran (`seeker`, `employer`, `admin`) & OAuth Google
- [x] Reset & ubah kata sandi via OTP email, 2FA Google Authenticator, & riwayat sesi login
- [x] Bursa lowongan dengan filter sisi server, peta interaktif, & halaman detail lowongan
- [x] Portal pencari kerja: profil, sertifikat, alur melamar + unggah CV PDF, wawancara, & pesan HR
- [x] Portal HR: verifikasi perusahaan, CRUD lowongan, manajemen pelamar, wawancara, & template balasan
- [x] Membership via Midtrans & Pembuat CV ATS (ekspor PDF)
- [x] Panel Admin: moderasi lowongan, pengguna, verifikasi perusahaan, laporan, log audit, transaksi & membership
- [x] Halaman Tentang RIPKI & Kebijakan Privasi
- [ ] Paginasi lanjutan & optimasi performa pencarian skala besar
- [ ] Persiapan & otomatisasi deploy produksi

## Pemecahan Masalah

**`php artisan` memakai PHP versi lama (misalnya 8.0 bawaan WAMP).**
Laravel 13 butuh PHP 8.3+. Cek dengan `php -v`. Di Windows, pastikan `PATH` mengarah ke PHP 8.3+ atau panggil binernya langsung, atau jalankan dari terminal tempat versi yang benar aktif.

**`could not find driver` saat migrate.**
Aktifkan ekstensi di `php.ini` milik PHP yang dipakai CLI: `pdo_mysql` untuk MySQL, atau `pdo_sqlite` dan `sqlite3` untuk SQLite. Restart terminal setelahnya.

**Gaya halaman (terutama Panel Admin) tidak muncul atau berantakan.**
Jalankan `npm run dev` (pengembangan) atau `npm run build` (produksi), lalu *hard refresh* (`Ctrl + Shift + R`). Folder `public/build` tidak ikut di Git sehingga perlu di-build ulang setiap kali mengambil perubahan view Tailwind baru.

**Sesi atau cache error setelah ganti database.**
Sesi dan cache memakai driver `database`. Pastikan `php artisan migrate` sudah dijalankan pada database yang aktif.

## Lisensi

Proyek ini dibangun di atas [Laravel](https://laravel.com), kerangka kerja sumber terbuka berlisensi [MIT](https://opensource.org/licenses/MIT).
