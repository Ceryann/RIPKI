# Panduan Kolaborator RIPKI

Panduan ini untuk menjalankan proyek **RIPKI** (portal lowongan kerja, Laravel 13) di komputer lokal, lalu ikut mengerjakannya lewat GitHub.

Repositori: https://github.com/Ceryann/RIPKI

---

## 1. Yang harus terpasang

| Perangkat | Versi | Cek dengan |
|---|---|---|
| PHP | **8.4.1 atau lebih baru** | `php -v` |
| Composer | 2.x | `composer --version` |
| MySQL / MariaDB | bebas (WAMP, XAMPP, atau Laragon) | buka phpMyAdmin |
| Git | bebas | `git --version` |
| Node.js + npm | LTS (opsional) | `node -v` |

Ekstensi PHP yang dibutuhkan: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl`, `zip`, `xml`.

**Peringatan versi PHP (sering jadi masalah):** WAMP/XAMPP biasanya membawa PHP lama (misalnya 8.0), sedangkan Laravel 13 butuh 8.4.1+. Kalau `php -v` di terminal Anda menampilkan versi di bawah 8.4, perintah `php artisan` dan `composer install` akan gagal. Pasang PHP 8.4 dan pastikan terminal yang Anda pakai memanggil PHP 8.4 itu.

Node.js hanya opsional: halaman RIPKI saat ini tidak memakai Vite.

---

## 2. Terima akses repositori

Pemilik repositori (Ceryann) akan mengirim undangan collaborator. Buka email atau notifikasi GitHub Anda, lalu klik **Accept invitation** (berlaku 7 hari).

Tanpa undangan, Anda tetap bisa melihat dan mengunduh repositori ini karena sifatnya public. Namun, Anda tidak bisa push langsung.

---

## 3. Unduh proyek

Pilih folder kerja (untuk WAMP biasanya `C:\wamp64\www\`), lalu jalankan:

```powershell
git clone https://github.com/Ceryann/RIPKI.git
cd RIPKI
```

Atur identitas Git (sekali saja, pakai nama dan email akun GitHub Anda):

```powershell
git config --global user.name "Nama Anda"
git config --global user.email "email@anda.com"
```

---

## 4. Pasang dependensi PHP

```powershell
composer install
```

Hasil yang benar: berakhir tanpa error dan folder `vendor` terbentuk.

---

## 5. Siapkan file `.env`

File `.env` berisi pengaturan lokal dan **tidak ada di GitHub**, jadi Anda membuatnya sendiri dari contoh:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Buka `.env` di editor, lalu pastikan baris database berisi nilai berikut (hapus tanda `#` di depan baris kalau ada):

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ripki
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` kalau MySQL Anda memakai kata sandi.

---

## 6. Buat database

Buka phpMyAdmin, lalu buat database kosong bernama **`ripki`** (collation `utf8mb4_unicode_ci`).

---

## 7. Buat tabel dan isi data awal

```powershell
php artisan migrate
php artisan db:seed --class=JobPostSeeder
```

Hasil yang benar:

- `migrate` menampilkan daftar migration dengan tanda `DONE`.
- Tabel `job_posts` berisi 4 lowongan contoh.

Catatan: pengaturan `'engine' => 'InnoDB'` di `config/database.php` sudah ada di repositori. Pengaturan ini wajib supaya migration tidak gagal dengan error "Specified key was too long". Jangan dihapus.

---

## 8. Jalankan aplikasi

```powershell
php artisan serve
```

Buka http://127.0.0.1:8000 di browser.

Cek cepat:

1. Halaman beranda tampil.
2. Buka `/login`, lalu daftar akun baru (pilih peran **Pencari Kerja**, kata sandi minimal 8 karakter).
3. Setelah daftar, Anda diarahkan ke `/loker` dan melihat 4 kartu lowongan.

Database Anda berdiri sendiri. Akun yang dibuat pemilik repositori tidak ikut, jadi daftar akun Anda sendiri.

---

## 9. Status proyek (per 26 November 2026)

**Sudah jalan:** login dan daftar (peran `seeker` dan `employer`), middleware peran, halaman beranda, halaman lowongan dengan filter dan pencarian di server, tombol keluar.

**Masih sementara:** `/hr/dashboard` hanya menampilkan teks. Form **Lamar Loker** masih demo (belum menyimpan apa pun).

**Belum dikerjakan:** dashboard HR (tambah dan hapus lowongan, lihat pelamar, ubah status), lamaran asli dengan upload CV, halaman kebijakan privasi, dan deploy.

---

## 10. Cara kerja bareng lewat Git

Supaya pekerjaan tidak saling menimpa, kerjakan setiap fitur di cabang (branch) sendiri.

**Sebelum mulai bekerja:**

```powershell
git switch main
git pull
php artisan migrate
```

Perintah `php artisan migrate` penting kalau ada migration baru dari rekan Anda.

**Mulai fitur baru:**

```powershell
git switch -c nama-fitur
```

**Setelah selesai sebagian:**

```powershell
git add .
git commit -m "Jelaskan perubahan singkat"
git push -u origin nama-fitur
```

Lalu buka repositori di GitHub dan klik **Compare & pull request**. Pemilik repositori meninjau dan menggabungkannya ke `main`.

**Aturan penting:**

- **Jangan** commit file `.env`. Sudah masuk `.gitignore`, tapi tetap cek `git status` sebelum `git add .`.
- **Jangan** memakai `php artisan migrate:fresh` pada database yang datanya ingin Anda simpan, karena perintah itu menghapus semua tabel.
- Repositori ini public. Jangan unggah kata sandi, kunci API, atau data pribadi asli (CV, nomor telepon, email pelamar sungguhan).
- Kalau mengubah struktur tabel, buat migration baru (`php artisan make:migration ...`). Jangan mengedit migration lama yang sudah dipakai orang lain.

---

## 11. Kalau ada masalah

| Gejala | Penyebab dan solusi |
|---|---|
| `php artisan` atau `composer install` gagal soal versi PHP | PHP di terminal bukan 8.4+. Cek `php -v`, pasang atau arahkan ke PHP 8.4. |
| `could not find driver` | Ekstensi `pdo_mysql` belum aktif di `php.ini` PHP 8.4 yang dipakai. |
| `Unknown database 'ripki'` | Database belum dibuat (langkah 6). |
| `Access denied for user` | `DB_USERNAME` atau `DB_PASSWORD` di `.env` tidak cocok dengan MySQL Anda. |
| `Specified key was too long` | Pastikan `'engine' => 'InnoDB'` ada di blok `mysql` pada `config/database.php`. |
| `No application encryption key has been generated` | Jalankan `php artisan key:generate`. |
| `419 Page Expired` saat login | Hapus cookie situs, lalu buka lewat `http://127.0.0.1:8000` secara konsisten (jangan campur dengan `localhost`). |
| `View [...] not found` | Nama atau lokasi file di `resources/views` salah. Cek ejaan dan ekstensi `.blade.php`. |
| Port 8000 sudah dipakai | Jalankan `php artisan serve --port=8001`. |
| Perubahan `.env` tidak terbaca | Hentikan `php artisan serve` (Ctrl+C), lalu jalankan lagi. |
