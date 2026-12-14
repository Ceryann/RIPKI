<p align="center">
  <img src="public/assets/logo-growth.png" alt="Logo RIPKI" width="120">
</p>

<h1 align="center">RIPKI</h1>

<p align="center">
  <b>Recruitment Internship &amp; Professional Karier Indonesia</b><br>
  Portal lowongan kerja yang mempertemukan pencari kerja dan perusahaan.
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
- [Tim Pengembang](#tim-pengembang).
- [Fitur](#fitur)
- [Teknologi](#teknologi)
- [Memulai](#memulai)
- [Akun Demo & Data Awal](#akun-demo--data-awal)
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

RIPKI adalah portal lowongan kerja berbahasa Indonesia dengan dua peran pengguna:

- **Pencari kerja (`seeker`)** menjelajahi bursa lowongan, memfilter berdasarkan kategori, industri, dan lokasi, lalu melamar.
- **Perusahaan / HR (`employer`)** memasang lowongan dan mengelola pelamar yang masuk.

Lowongan contoh mencakup BUMN, fresh graduate (ODP), profesional, hingga posisi remote, supaya tampilan dan filter bisa langsung dicoba setelah instalasi.

## Tim Pengembang

| Nama Lengkap | NIM | Peran | Cakupan Modul |
| :--- | :--- | :--- | :--- |
| **Rahmat Hidayat** | `25051204070` | *Backend Developer* | Skema basis data SQLite, autentikasi & manajemen peran, serta modul CRUD inti lowongan/magang (`database/`, `app/Models/`, `app/Http/Controllers/`) |
| **Muhammad Ghazwan Caesaryan** | `25051204097` | *Backend Developer* | Logika bisnis pencarian, penyaringan (*filtering*), alur pengajuan lamaran, seeders/factories, & pengujian otomatis (`app/Http/Controllers/`, `database/seeders/`, `tests/`) |
| **Izad Emil Laahut** | `25051204147` | *Frontend Developer* | Sistem desain (*Arctic Depths* & aset logo), konfigurasi Tailwind CSS v4 + Vite v8, serta layout & komponen utama Blade (`resources/css/`, `resources/views/layouts/`) |
| **Rifqi Ilham Rizqullah** | `25051204209` | *Frontend Developer* | Halaman interaktif (autentikasi, detail lowongan, formulir lamaran, dashboard), responsivitas UI/UX, & integrasi data (`resources/views/`) |


## Fitur

**Sudah berjalan**

- Beranda (landing page) dan halaman masuk / daftar dalam satu tampilan.
- Pendaftaran akun dengan pilihan peran `seeker` atau `employer`, lalu diarahkan otomatis sesuai peran.
- Bursa lowongan (`/loker`) dengan filter di sisi server: tab kategori, kata kunci, industri, dan lokasi.
- Pencarian aman: karakter khusus `LIKE` (`%`, `_`) dari input pengguna di-escape.
- Pembatasan akses per peran lewat middleware `role`.
- Reset kata sandi dengan kode OTP 6 angka lewat email, untuk HR (`/hr/lupa-sandi`) dan pencari kerja (`/lupa-sandi`).
- Seeder 4 lowongan awal yang aman dijalankan berulang kali (`updateOrCreate`).
- Model dan tabel `applications` untuk lamaran (nama, email, telepon, CV, status).

**Sedang dikembangkan**

- Dashboard HR: pasang, ubah, dan hapus lowongan; daftar pelamar; ubah status; unduh CV.
- Alur melamar dengan unggah CV (PDF).

## Teknologi

| Lapisan | Pilihan |
| --- | --- |
| Backend | Laravel 13, PHP 8.3 atau lebih baru |
| Frontend | Blade, Tailwind CSS 4, Vite 8 |
| Database | MySQL / MariaDB (pengembangan di WAMP) atau SQLite |
| Sesi, cache, antrean | Driver `database` (bawaan Laravel) |
| Pengujian | PHPUnit 12 |
| Gaya kode | Laravel Pint |

## Memulai

### Prasyarat

- PHP **8.3+** (dengan ekstensi `pdo_mysql` atau `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`)
- Composer 2
- Node.js 22 atau lebih baru dan npm
- MySQL (misalnya lewat WAMP/XAMPP) **atau** SQLite

### Instalasi

```bash
# 1. Unduh proyek
git clone <url-repositori> ripki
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

### Pengaturan database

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

### Migrasi dan data awal

```bash
php artisan migrate
php artisan db:seed --class=JobPostSeeder
```

### Menjalankan aplikasi

```bash
composer dev
```

Atau jalankan manual di dua terminal:

```bash
php artisan serve     # http://localhost:8000
npm run dev           # Vite dengan hot reload
```

Untuk build produksi: `npm run build`.

## Reset Sandi dengan OTP

Alur: masukkan email, masukkan kode OTP 6 angka, lalu buat sandi baru. Kode berlaku 10 menit, hanya sekali pakai, dan dihanguskan setelah 5 kali salah. Kirim ulang kode dibatasi jeda 60 detik. Setelah sandi diganti, semua sesi lain milik akun tersebut dikeluarkan.

Halaman memberi respons yang sama untuk email terdaftar maupun tidak, dan email HR tidak bisa memakai portal pelamar (begitu pula sebaliknya).

Di lokal, `.env.example` memakai `MAIL_MAILER=log`, sehingga email OTP tidak benar-benar terkirim. Lihat kodenya di `storage/logs/laravel.log`. Untuk produksi, isi pengaturan SMTP (`MAIL_MAILER=smtp`, `MAIL_HOST`, dan seterusnya) di `.env`. Jalankan `php artisan migrate` agar tabel `password_otps` terbentuk.

## Akun Demo & Data Awal

`JobPostSeeder` membuat satu akun pemilik lowongan contoh:

| Email | Peran | Keterangan |
| --- | --- | --- |
| `demo@ripki.test` | `employer` | Sandi acak, **tidak bisa dipakai login**. Hanya sebagai pemilik 4 lowongan contoh. |

Untuk mencoba aplikasi, daftar akun baru lewat halaman `/login` (tab daftar) dan pilih peran `seeker` atau `employer`.

Empat lowongan contoh: Cloud Infrastructure & DevOps Engineer (Telkom Indonesia), ODP Risk & Finance (Bank Mandiri), Senior Data Analytics Lead (Shopee), dan Operations Superintendent & Port Logistics Lead (Pelindo Multi Terminal).

## Halaman & Rute

| Metode | URL | Nama rute | Akses | Keterangan |
| --- | --- | --- | --- | --- |
| GET | `/` | `home` | Publik | Beranda |
| GET | `/login` | `login` | Publik | Halaman masuk / daftar |
| POST | `/login` | `login.attempt` | Publik | Proses masuk |
| POST | `/register` | `register` | Publik | Proses pendaftaran |
| POST | `/logout` | `logout` | Login | Keluar |
| GET | `/loker` | `loker` | Login | Bursa lowongan dengan filter |
| GET | `/hr/dashboard` | `hr.dashboard` | Login + `employer` | Dashboard HR |
| GET, POST | `/lupa-sandi` | `password.request`, `password.send` | Tamu | Pencari kerja: minta kode OTP |
| GET, POST | `/lupa-sandi/verifikasi` | `password.verify`, `password.verify.attempt` | Tamu | Pencari kerja: masukkan kode OTP |
| GET, POST | `/lupa-sandi/sandi-baru` | `password.reset`, `password.reset.attempt` | Tamu + OTP terverifikasi | Pencari kerja: sandi baru |
| GET, POST | `/hr/lupa-sandi`, `/hr/lupa-sandi/verifikasi`, `/hr/lupa-sandi/sandi-baru` | `hr.password.*` | Tamu | Alur yang sama untuk HR |

Setelah masuk atau mendaftar, `employer` diarahkan ke `hr.dashboard` dan `seeker` ke `loker`.

## Filter Lowongan

Halaman `/loker` menerima parameter query berikut. Nilai yang tidak dikenal diabaikan.

| Parameter | Nilai yang valid | Contoh |
| --- | --- | --- |
| `cat` | `freshgrad`, `bumn`, `profesional`, `remote` | `/loker?cat=bumn` |
| `industry` | `tech`, `bumn`, `fmcg`, `logistik` | `/loker?industry=tech` |
| `loc` | `jakarta`, `bandung`, `surabaya`, `medan`, `remote` | `/loker?loc=surabaya` |
| `q` | Teks bebas (judul, perusahaan, lokasi, atau keunggulan) | `/loker?q=data` |

Parameter bisa digabung, misalnya `/loker?cat=profesional&loc=remote&q=analytics`.

Kolom `category` pada tabel `job_posts` menyimpan beberapa label dipisah spasi (contoh: `bumn tech`), sehingga satu lowongan bisa muncul di beberapa filter.

## Skema Database

```
users
 ├─ id, name, email (unik), password
 ├─ role            default 'seeker'  ('seeker' | 'employer')
 └─ timestamps

job_posts
 ├─ id, user_id → users (hapus berantai)
 ├─ title, company, category, location, salary
 ├─ badge, job_type (default 'Full-Time'), perk, image_url
 ├─ description (nullable)
 └─ timestamps

password_otps
 ├─ id, email (unik)
 ├─ code            hash OTP (bukan kode asli)
 ├─ attempts        jumlah salah input (maks. 5)
 ├─ expires_at      berlaku 10 menit
 └─ timestamps

applications
 ├─ id, job_post_id → job_posts (hapus berantai)
 ├─ user_id → users (nullable, jadi NULL jika akun dihapus)
 ├─ name, email, phone, cv_path
 ├─ status          default 'baru'
 └─ timestamps
```

Relasi Eloquent: `User hasMany JobPost`, `JobPost belongsTo User (employer)`, `JobPost hasMany Application`, `Application belongsTo JobPost` dan `User`.

## Struktur Proyek

```
app/
├─ Http/
│  ├─ Controllers/
│  │  ├─ AuthController.php     # masuk, daftar, keluar
│  │  └─ JobController.php      # bursa lowongan + filter
│  └─ Middleware/
│     └─ RoleMiddleware.php     # alias `role:<peran>`
└─ Models/                      # User, JobPost, Application
bootstrap/app.php               # alias middleware & konfigurasi routing
database/
├─ migrations/                  # users, job_posts, applications, dst.
└─ seeders/JobPostSeeder.php    # 4 lowongan awal
resources/                      # view Blade, CSS, dan JS
routes/web.php                  # seluruh rute web
tests/                          # Unit dan Feature
```

## Pengujian

```bash
composer test
```

Perintah ini membersihkan cache konfigurasi lalu menjalankan `php artisan test`. Pengujian memakai SQLite `:memory:` sehingga tidak menyentuh database pengembangan.

Merapikan gaya kode:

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

- [x] Autentikasi dengan peran `seeker` dan `employer`
- [x] Bursa lowongan dengan filter sisi server
- [x] Seeder lowongan contoh
- [x] Skema tabel `applications`
- [ ] Dashboard HR (kelola lowongan dan pelamar)
- [ ] Alur melamar dengan unggah CV PDF
- [ ] Halaman detail lowongan
- [ ] Verifikasi email dan reset sandi
- [ ] Paginasi pada bursa lowongan
- [ ] Persiapan deploy ke hosting

## Pemecahan Masalah

**`php artisan` memakai PHP versi lama (misalnya 8.0 bawaan WAMP).**
Laravel 13 butuh PHP 8.3+. Cek dengan `php -v`. Di Windows, pastikan `PATH` mengarah ke PHP 8.3+ atau panggil binernya langsung, atau jalankan dari terminal tempat versi yang benar aktif.

**`could not find driver` saat migrate.**
Aktifkan ekstensi di `php.ini` milik PHP yang dipakai CLI: `pdo_mysql` untuk MySQL, atau `pdo_sqlite` dan `sqlite3` untuk SQLite. Restart terminal setelahnya.

**Gaya halaman tidak muncul.**
Jalankan `npm run dev` (pengembangan) atau `npm run build` (produksi). Folder `public/build` tidak ikut di Git.

**Sesi atau cache error setelah ganti database.**
Sesi dan cache memakai driver `database`. Pastikan `php artisan migrate` sudah dijalankan pada database yang aktif.

## Lisensi

Proyek ini dibangun di atas [Laravel](https://laravel.com), kerangka kerja sumber terbuka berlisensi [MIT](https://opensource.org/licenses/MIT).
