# Audit Sistem Menyeluruh — RIPKI (`a1d9cbb`)

Dokumen ini merupakan hasil **audit menyeluruh (strict read-only)** terhadap repository Laravel **RIPKI** pada commit `a1d9cbb`, mencakup seluruh modul bisnis dan teknis sekaligus menyediakan **deep-dive dan blueprint eksekusi khusus ekosistem Admin (Pengawas & Bagian ACD)**.

---

## 1. Peta Kondisi Aktual Seluruh Codebase (Pasca-Commit `a1d9cbb`)

### A. Skema Database (`database/migrations/` & `app/Models/`)
Seluruhnya terdapat **19 file migrasi** dan **11 model Eloquent**:

| Tabel | Migrasi Terkait | Model & Relasi Utama | Catatan Kondisi Aktual |
|---|---|---|---|
| `users` | `0001_01_01_000000`, `2026_12_10_000000`, `2026_12_10_120000`, `2026_12_13_000000`, `2026_12_13_000400` | `User`: `hasMany(JobPost)`, `hasMany(Application)`, `hasMany(LoginActivity)`, `hasOne(CvProfile)` | Memiliki `role` (`'seeker'`/`'employee'`/`'employer'`/`'admin'`), `google_id`, `password` nullable, 4 kolom 2FA, `member_since`, `disabled_at`, `company_verified_at`. `'role'` masih ada di `#[Fillable]`. Belum ada tabel terpisah untuk `companies` atau `candidate_profiles`. |
| `password_reset_tokens` & `sessions` & `cache` & `jobs` | `0001_01_01_000000..000002` | — | `password_reset_tokens` **tidak terpakai** (digantikan `password_otps`). `sessions` dipakai untuk manajemen sesi aktif & `UserSessionService`. |
| `password_otps` | `2026_12_09_170000` | `PasswordOtp` | OTP 6 digit hashed untuk reset & ubah sandi (TTL 10 menit, maks 5 percobaan, cooldown 60 detik). |
| `job_posts` | `2026_11_26_063405`, `2026_11_26_075704`, `2026_12_10_090000`, `2026_12_10_100000`, `2026_12_12_000001`, `2026_12_13_000400` | `JobPost`: `belongsTo(User, 'user_id')`, `hasMany(Application)`, `hasMany(JobReport)`, `openReports()`, scope `visible()` | Menyimpan `company` sebagai string salinan `users.name`, `category` sebagai label dipisah spasi, koordinat peta (`island`, `province`, `city`, `address`, `latitude`, `longitude`), detail (`education`, `experience`, `responsibilities`, `requirements`, `benefits`, `apply_url`, `apply_note`), serta `hidden_at` & `hidden_reason`. Hook `deleting` membersihkan file CV terkait di disk `local`. |
| `applications` | `2026_11_26_063415`, `2026_12_12_000000`, `2026_12_12_000100`, `2026_12_12_000200`, `2026_12_13_030000` | `Application`: `belongsTo(JobPost)`, `belongsTo(User)`, `hasMany(Interview)`, `hasMany(ApplicationMessage)` | Memiliki unique index `['job_post_id', 'user_id']`, `consented_at`, `viewed_at` (waktu pertama CV dibuka HR), dan `cv_path` di disk `local` (privat). Hook `deleting` menghapus file CV. |
| `cv_profiles` | `2026_12_10_120000` | `CvProfile`: `belongsTo(User)` | Menyimpan 1 kolom JSON `data` per user (belum ternormalisasi per entitas pengalaman/pendidikan/skill). |
| `interviews` | `2026_12_13_000100` | `Interview`: `belongsTo(Application)` | `scheduled_at`, `duration_minutes`, `mode` (`online`/`onsite`), `location`, `note`, `status` (`diusulkan`/`dikonfirmasi`/`ditolak`/`dibatalkan`/`selesai`), `response_note`, `responded_at`, `reminder_sent_at`. |
| `application_messages` | `2026_12_13_000200` | `ApplicationMessage`: `belongsTo(Application)`, `belongsTo(User, 'user_id')` | Percakapan 2 arah per lamaran (`sender_role` `hr`/`seeker`, `body`, `read_at`). |
| `reply_templates` | `2026_12_13_000300` | `ReplyTemplate`: `belongsTo(User)` | Template balasan kustom milik HR (maks 30 per user) + 3 template bawaan (`ReplyTemplate::DEFAULTS`). |
| `job_reports` | `2026_12_13_030000`, `2026_12_13_030500` | `JobReport`: `belongsTo(JobPost)`, `belongsTo(User, 'user_id')`, `belongsTo(User, 'handled_by')` | Unique `['job_post_id', 'user_id']`. **Ada duplikasi kolom:** `details` + `dismissed_at` (migrasi `030000`) vs `detail` + `status` + `handled_by` + `handled_at` + `admin_note` (migrasi `030500`). |
| `payments` | `2026_12_13_000000`, `2026_12_13_010000`, `2026_12_13_020000` | `Payment`: `belongsTo(User)` | `order_id` unik (`MBR-...`), `amount`, `method`, `status` (`pending`/`paid`/`expired`), `expires_at`, `paid_at`, `redirect_url`. Belum ada kolom `plan`/`target_role` untuk membedakan Employee vs HRD. |
| `login_activities` | `2026_12_13_000600` | `LoginActivity` (`Prunable` 90 hari): `belongsTo(User)` | Mencatat login berhasil via `sandi`, `daftar`, `google`, atau `dua-langkah` lewat listener `RecordLoginActivity`. |

---

### B. Modul Employee (Pencari Kerja)
- **Bursa & Peta 3D (`JobController`, `loker.blade.php`, `partials/island-map.blade.php`):**
  - Pencarian server-side berdasarkan tab (`freshgrad`, `bumn`, `profesional`, `remote`), `industry`, `loc` (5 opsi statis), dan keyword `q` (wildcard `LIKE` di-escape). Menampilkan sisa kuota harian, cuplikan deskripsi, rapor responsivitas HR (`partials/employer-report.blade.php`), serta tombol "Tampilkan lebih banyak" (client-side).
  - Peta 3D MapLibre (`/loker/peta-data` dengan polling 20 detik + `mapVersion`) berjalan baik. Namun, filter di form atas **tidak memfilter data peta**, dan pagination belum server-side (`->get()`).
- **Detail Loker & Pelaporan (`JobController::show`, `loker-detail.blade.php`, `JobReportController`, `loker-laporkan.blade.php`):**
  - Menampilkan deskripsi, tanggung jawab, kualifikasi, benefit, catatan anti-penipuan, rapor HR, lowongan terkait, serta form laporan cepat (`loker.report`). Rute khusus `/loker/{jobPost}/laporkan` (`loker.report.create`) tersedia dan berfungsi, tetapi tidak ditautkan dari `loker-detail.blade.php`.
  - `<x-verified-badge>` **belum ditampilkan** pada `loker.blade.php` maupun `loker-detail.blade.php` meskipun `employer:id,company_verified_at` sudah di-load.
- **CV Builder ATS (`CvBuilderController`, `cv-builder.blade.php`, `cv-pdf.blade.php`):**
  - Menyimpan data ke `cv_profiles.data`, live preview, dan export/stream PDF A4 via DomPDF. Saat ini **diblokir total** untuk non-member oleh middleware `EnsureMember` (`member`), bukan mode terbatas.
- **Lamaran, Kuota, Interview & Messaging (`EmployeeController`, `EmployeeApplicationController`, `ApplicationMessageController`):**
  - `EmployeeController::apply` memvalidasi persetujuan privasi (`consent`), mencegah duplikat (controller + DB unique constraint), menegakkan kuota harian dengan `lockForUpdate()`, dan menyimpan CV (upload PDF atau render ATS) ke disk `local`. Belum mengirim email konfirmasi pendaftaran maupun email konfirmasi lamaran terkirim.
  - **Temuan Kritis UI Employee:** `EmployeeApplicationController::show` (`employee.applications.show` -> `employee/application-detail.blade.php`) menyediakan halaman percakapan HR & konfirmasi/tolak wawancara, namun **tidak ada satu pun tautan menuju `employee.applications.show`** di `resources/views/employee/dashboard.blade.php` (atau view lain).
- **Profil & Akun (`EmployeeController`):**
  - Hanya bisa mengubah `name` (`updateProfile`), mengubah sandi via OTP 3 langkah (gagal jika user mendaftar via Google karena `password = null`), dan menghapus akun beserta seluruh data pribadi (`destroyAccount`, mendukung konfirmasi `"HAPUS"` untuk user Google). **Belum ada halaman profil publik & edit profil ala LinkedIn** (foto, headline, bio, portofolio, pengalaman/pendidikan terstruktur).

---

### C. Modul HRD (Employer)
- **Dashboard & Lowongan Aktif (`HrJobController`, `hr/dashboard.blade.php`, `hr/lowongan-aktif.blade.php`, `hr/pasang-lowongan.blade.php`):**
  - Sudah terhubung ke database (bukan lagi dummy `localStorage`): menampilkan statistik lowongan & jumlah pelamar real, edit ringkas (`title`, `location`, `salary`, `badge`), hapus/tutup lowongan (`destroy` dengan cek `user_id`), serta pasang lowongan dengan validasi hierarki `config/regions.php` + jarak Haversine ≤ 120 km + pemblokiran bila `overdue >= 5` (`EmployerResponsiveness`).
  - **Celah:** `HrJobController::update()` mengizinkan pengubahan teks `location` tanpa memperbarui `island`/`province`/`city`/`address`/`latitude`/`longitude` untuk peta, dan belum ada kuota jumlah lowongan (maks 5 pada Free).
- **Dualisme Manajemen Pelamar (`HrApplicantController` vs `HrApplicationController`):**
  - Terdapat **dua alur terpisah** untuk mengelola pelamar di portal HR:
    1. `/hr/pelamar` (`HrApplicantController`, memakai `<x-navbar />`): mencatat `viewed_at` saat CV dibuka, mewajibkan `viewed_at !== null` sebelum ubah status, dan menampilkan rapor `EmployerResponsiveness`. Tidak punya fitur pesan/interview.
    2. `/hr/lamaran` (`HrApplicationController` + `HrInterviewController` + `ReplyTemplateController`, memakai `panel.layout`): memiliki fitur lengkap (chat, jadwal wawancara, template balasan, `hr/lamaran-detail.blade.php`), **tetapi `HrApplicationController::cv()` tidak mencatat `viewed_at`, `updateStatus()` tidak mengecek `viewed_at`, dan rute `hr.lamaran.index` / `hr.templates.index` tidak ditautkan di `<x-navbar />`** maupun `hr/dashboard.blade.php`.
- **Ganti Sandi & Profil Perusahaan (`HrPasswordController`, `hr/ganti-sandi.blade.php`):**
  - Ganti sandi 3 langkah via OTP sudah berjalan (hanya untuk user yang memiliki password; user Google tidak bisa).
  - **Belum ada sama sekali:** Halaman profil & edit profil perusahaan/HRD ala LinkedIn (logo, deskripsi perusahaan, industri, ukuran, situs web, dokumen legalitas), serta belum ada kuota pelamar (maks 50 pelamar/lowongan pada Free).

---

### D. Modul Monetisasi & Payment Gateway
- **Implementasi Saat Ini (`Midtrans.php`, `MembershipPayments.php`, `MembershipController.php`, `config/membership.php`, `ApplicationQuota.php`):**
  - Integrasi Midtrans Snap REST API + cek status (`/v2/{id}/status`) + verifikasi webhook SHA-512 + `lockForUpdate()` idempotency + validasi kecocokan `gross_amount` berjalan solid.
  - Paket saat ini: **khusus Pencari Kerja**, sekali bayar **Rp 5.000 berlaku selamanya** (`users.member_since`).
  - Kuota Free saat ini: **maksimal 5 perusahaan berbeda per hari** (reset pukul 00:00 `Asia/Jakarta`) dan **blokir penuh** akses `CvBuilderController` oleh middleware `member`.
  - **Gap terhadap Kebutuhan Bisnis:** Belum ada paket berbayar/kuota untuk **HRD** (maks 5 lowongan & maks 50 pelamar/lowongan untuk Free), serta belum ada antarmuka Admin/ACD untuk memantau atau merekonsiliasi tabel `payments`.

---

### E. Modul Autentikasi & Keamanan
- **Berjalan Baik:** Rate limiting pada login/register/OTP/2FA (`throttle:*`), proteksi `EnsureAccountActive` pada grup `web`, `SecurityHeaders` (`nosniff`, `SAMEORIGIN`, `Referrer-Policy`, `Permissions-Policy`, HSTS di HTTPS), `ApplicationPolicy` (`manage` & `converse`), penyimpanan CV di disk privat `local` dengan `X-Content-Type-Options: nosniff`, `LoginActivity` + `UserSessionService` (cabut sesi per perangkat / semua perangkat lain), serta `TwoFactorAuthenticator` + `Totp` RFC 6238 yang teruji.
- **Temuan Celah Keamanan:**
  1. `GoogleAuthController::callback()` langsung memanggil `Auth::login($user, true)` tanpa memeriksa `$user->hasTwoFactorEnabled()` — **bypass 2FA** jika akun menautkan email Google.
  2. `'role'` masih ada di `User::$fillable`.
  3. Akun Google (`password = null`) tidak bisa menyetel kata sandi maupun menonaktifkan/mengelola 2FA (`current_password` selalu gagal).
  4. `EnsureJobVisible` hanya mengecek `hidden_at !== null`, bukan `$job->isHidden()` (yang mencakup auto-hide 3 laporan); walau `JobController::show` & `EmployeeController::apply` memanggil `$job->isHidden()`, `JobReportController::create`/`store` hanya mengandalkan `EnsureJobVisible` sehingga lowongan yang auto-hidden 3 laporan masih bisa dibuka form `/laporkan`-nya.

---

### F. Modul Admin (Fondasi Awal di Commit `a1d9cbb`)
- Sudah tersedia 5 controller di `app/Http/Controllers/Admin/` (`DashboardController`, `CompanyVerificationController`, `JobModerationController`, `ReportController`, `UserAdminController`), 5 view di `resources/views/admin/` berbasis `panel.layout`, 3 command (`CreateAdminUser`, `ReviewJobReports`, `PurgeOldApplications`), dan pengujian di `tests/Feature/TrustAndSafetyTest.php`.
- **Pengawas** sudah memiliki fondasi awal (moderasi hide/unhide/delete lowongan, verifikasi perusahaan `company_verified_at`, nonaktifkan/aktifkan user, tindak/tolak laporan), namun masih memiliki bug sinkronisasi laporan dan belum memiliki audit log.
- **Bagian ACD** (monitoring `payments`, status membership, rekonsiliasi pembayaran, statistik keuangan) **belum ada sama sekali (0%)**.

---

## 2. Evaluasi Sistem Menyeluruh (Ditambahkan, Dikurangi, Diganti)

### Perlu Ditambahkan
1. **Modul Admin Bagian ACD & Audit Log Admin:** Halaman monitoring transaksi `payments`, sinkronisasi/rekonsiliasi Midtrans manual, manajemen status membership manual, laporan keuangan & operasional HR, serta tabel `admin_audit_logs` untuk seluruh aksi Pengawas & ACD.
2. **Halaman Profil Publik & Edit Profil Ala LinkedIn (Employee & HRD/Company):**
   - Tabel `companies` (relasi ke user HRD: logo, deskripsi, industri, ukuran, website, alamat kantor pusat, dokumen verifikasi) dan halaman profil perusahaan publik + edit profil HRD.
   - Tabel/ekspansi profil kandidat (`candidate_profiles` + pengalaman, pendidikan, skill terstruktur) dengan halaman profil kandidat & edit profil Employee yang juga bisa ditinjau HRD saat melihat pelamar.
3. **Monetisasi & Kuota HRD (Free vs Premium):** Skema paket/langganan untuk HRD (Free: maks 5 lowongan & maks 50 pelamar/lowongan; Premium: tak terbatas) terhubung ke `Midtrans` & `MembershipPayments` (dengan pembedaan paket/tier di `payments`).
4. **Penyatuan Tautan Fitur yang Sudah Dibangun:** Tautkan `employee.applications.show` dari `employee/dashboard.blade.php`, tautkan `hr.lamaran.index` & `hr.templates.index` dari `<x-navbar />`, dan tampilkan `<x-verified-badge>` di `loker.blade.php` & `loker-detail.blade.php`.
5. **Notifikasi Email Transaksional:** Email konfirmasi registrasi akun dan konfirmasi lamaran terkirim ke pelamar (melengkapi email wawancara & OTP yang sudah ada).

### Perlu Dikurangi / Disederhanakan
1. **Gabungkan Dualisme Alur Pelamar HR:** Hapus duplikasi antara `/hr/pelamar` (`HrApplicantController`) dan `/hr/lamaran` (`HrApplicationController`) menjadi **satu** modul pengelolaan pelamar yang memiliki fitur lengkap (pencatatan `viewed_at` + pelacakan pesan/wawancara/template) serta satu layout konsisten.
2. **Bersihkan File Sisa Starter & Dokumentasi Usang:** Hapus `resources/views/welcome.blade.php`, perbarui `DatabaseSeeder.php`, rapikan/arsipkan `CLAUDE.md` & `PANDUAN-KOLABORATOR.md`, serta hapus badge angka statis `'45K+'` di `navbar.blade.php` (atau ganti dengan hitungan real `JobPost::visible()->count()`).
3. **Konsolidasi Layout & Tampilan OTP/Ganti Sandi:** Satukan UI `panel/layout.blade.php` (Vite/Tailwind) dan `<x-navbar />` (inline CSS) agar navigasi tidak terputus antara modul.

### Perlu Diganti / Direfaktor
1. **Perbaiki Inkonsistensi `job_reports` (`dismissed_at` vs `status` & `detail` vs `details`):** Gunakan satu sumber kebenaran status laporan; saat Admin menolak laporan atau menampilkan kembali lowongan (`unhide`), `dismissed_at` wajib ikut diperbarui.
2. **Normalisasi Role (`seeker`/`employee` & Sub-Role Admin):** Satukan `'seeker'` dan `'employee'` menjadi satu nilai kanonik (via migrasi data), keluarkan `'role'` dari `User::$fillable`, dan siapkan pemisahan hak akses Pengawas vs ACD tanpa memutus akun `'admin'` bawaan `CreateAdminUser`.
3. **Perbaiki Celah Keamanan Auth & Google OAuth:** Tolak login Google OAuth untuk akun admin (atau wajibkan 2FA challenge di `GoogleAuthController::callback()`), serta sediakan alur "Atur Kata Sandi" bagi user Google (`password = null`).
4. **Sinkronisasi Filter Peta 3D & Pagination `/loker`:** Terapkan pagination pada `JobController::index` dan teruskan parameter filter ke data peta atau sediakan toggle sinkronisasi.
5. **Refactor `CvBuilderController` Free vs Premium:** Jika CV ATS Free harus bersifat *terbatas* (bukan diblokir total seperti `EnsureMember` saat ini), ganti mekanisme blokir route menjadi pembatasan fitur (mis. batas entri/watermark atau fitur export tertentu) sesuai keputusan bisnis final.

---

## 3. Matriks Perbandingan Spesifikasi & Progres Realistis (%)

| Domain / Modul | Spesifikasi Target | Kondisi Aktual Pasca-`a1d9cbb` | Gap / Kekurangan Utama | Progres |
|---|---|---|---|---|
| **Pencari Kerja (Employee)** | Cari loker, profil & edit profil ala LinkedIn, CV ATS (terbatas saat Free, penuh saat Premium), melamar kerja (maks 5 saat Free, tak terbatas saat Premium). | Bursa loker + detail + peta 3D + lapor ada; CV ATS Builder + PDF ada; lamaran + kuota `5 perusahaan/hari` ada; detail lamaran (chat & wawancara) ada di backend/view tetapi belum ditautkan dari dashboard; profil baru sebatas edit nama. | Belum ada profil publik & edit profil ala LinkedIn; `employee/dashboard` belum menautkan ke `employee.applications.show`; CV ATS diblokir total di Free (bukan terbatas); belum ada email konfirmasi daftar/lamar; filter peta belum sinkron dengan form pencarian. | **62%** |
| **HRD (Employer)** | Profil & edit profil perusahaan/HRD ala LinkedIn, buat lowongan (maks 5 saat Free, tak terbatas saat Premium), kelola pelamar (maks 50 pelamar/loker saat Free, tak terbatas saat Premium). | CRUD lowongan aktif + peta koordinat + rapor `EmployerResponsiveness` berjalan; fitur pelamar, jadwal wawancara, reminder email, pesan, dan template balasan sudah ada tetapi terpecah di dua controller (`/hr/pelamar` vs `/hr/lamaran`). | Belum ada tabel/halaman profil & edit profil perusahaan ala LinkedIn; dualisme `/hr/pelamar` vs `/hr/lamaran` (`viewed_at` tidak tercatat di `/hr/lamaran`); belum ada pembatasan kuota Free/Premium untuk HRD (5 lowongan & 50 pelamar/loker) maupun checkout paket HRD. | **52%** |
| **Admin (Pengawas & Bagian ACD)** | Pengawas (moderasi loker, verifikasi perusahaan, kelola user, tindak laporan) + Bagian ACD (monitoring Midtrans, status membership/langganan, laporan & rekonsiliasi pembayaran). | **Pengawas:** 5 controller & 5 view dasar + CLI (`admin:create`, `reports:review`, `applications:purge`) sudah ada. **ACD:** 0%. | Bug `dismissed_at` pada `ReportController::dismiss` & `JobModerationController::unhide`; belum ada audit log admin, alasan suspend, maupun detail perusahaan; **Bagian ACD belum ada sama sekali** (tabel `payments`, rekonsiliasi Midtrans, aktivasi membership manual, statistik pendapatan). | **35%** *(Pengawas ~65%, ACD 0%)* |
| **Autentikasi, Keamanan & Testing** | Google OAuth, reset password, 2FA/OTP, anti-IDOR, proteksi file privat, kelulusan seluruh `tests/Feature/*`. | Auth manual, Google OAuth, OTP reset/ubah sandi, 2FA TOTP, `ApplicationPolicy`, CV di disk `local`, `SecurityHeaders`, `EnsureAccountActive`, `LoginActivity`, dan 16 file test tersedia. | Bypass 2FA pada `GoogleAuthController`; `'role'` masih di `User::$fillable`; user Google terkunci dari ubah sandi/2FA; `EnsureJobVisible` belum mengecek auto-hide 3 laporan; beberapa fitur baru belum memiliki test (Google OAuth, filter `/loker`, ACD). *Catatan eksekusi:* `TotpTest` lulus (`14 passed`), namun full suite `php artisan test` di sandbox Windows ini gagal bootstrap `D:\laragon\www\RIPKI\vendor/autoload.php` pada `phpunit.xml` sehingga perlu diverifikasi di terminal lokal/CI. | **75%** |

---

## 4. Deep-Dive Khusus Admin (Fokus Pengerjaan Utama)

### A. Audit Detail Implementasi Admin Saat Ini

#### 1. Peta Route, Controller, Middleware & View
| Route Name | HTTP & URI | Controller@Method | Middleware | View / Output |
|---|---|---|---|---|
| `admin.dashboard` | `GET /admin` | `Admin\DashboardController@index` | `auth`, `role:admin`, `EnsureAccountActive` (web) | `admin/dashboard.blade.php` |
| `admin.jobs.index` | `GET /admin/lowongan` | `Admin\JobModerationController@index` | `auth`, `role:admin`, `EnsureAccountActive` | `admin/jobs.blade.php` |
| `admin.jobs.hide` | `POST /admin/lowongan/{jobPost}/sembunyikan` | `Admin\JobModerationController@hide` | idem | Redirect back |
| `admin.jobs.unhide` | `POST /admin/lowongan/{jobPost}/tampilkan` | `Admin\JobModerationController@unhide` | idem | Redirect back |
| `admin.jobs.destroy` | `DELETE /admin/lowongan/{jobPost}` | `Admin\JobModerationController@destroy` | idem | Redirect back |
| `admin.users.index` | `GET /admin/pengguna` | `Admin\UserAdminController@index` | idem | `admin/users.blade.php` |
| `admin.users.disable` | `POST /admin/pengguna/{user}/nonaktifkan` | `Admin\UserAdminController@disable` | idem | Redirect back |
| `admin.users.enable` | `POST /admin/pengguna/{user}/aktifkan` | `Admin\UserAdminController@enable` | idem | Redirect back |
| `admin.companies.index` | `GET /admin/perusahaan` | `Admin\CompanyVerificationController@index` | idem | `admin/companies.blade.php` |
| `admin.companies.verify` | `POST /admin/perusahaan/{user}/verifikasi` | `Admin\CompanyVerificationController@verify` | idem | Redirect back |
| `admin.companies.revoke` | `DELETE /admin/perusahaan/{user}/verifikasi` | `Admin\CompanyVerificationController@revoke` | idem | Redirect back |
| `admin.reports.index` | `GET /admin/laporan` | `Admin\ReportController@index` | idem | `admin/reports.blade.php` |
| `admin.reports.act` | `POST /admin/laporan/{jobReport}/tindak` | `Admin\ReportController@act` | idem | Redirect back |
| `admin.reports.dismiss` | `POST /admin/laporan/{jobReport}/tolak` | `Admin\ReportController@dismiss` | idem | Redirect back |

#### 2. Temuan Bug, Validasi, Query & Navigasi
- **Bug Kritis `dismissed_at` vs `status`:**
  - `JobPost::openReports()` memeriksa `whereNull('dismissed_at')` dan `JobPost::isHidden()` menganggap lowongan tersembunyi jika `openReports()->count() >= 3`.
  - `ReportController::dismiss()` tidak mengisi `dismissed_at = now()`; `JobModerationController::unhide()` tidak mendismiss `openReports`; `ReviewJobReports` (`--dismiss`) tidak mengubah `status = 'ditolak'` / `handled_at`. Akibatnya lowongan auto-hide **terkunci tersembunyi** walau laporan sudah ditolak atau lowongan sudah di-unhide oleh Admin.
- **Filter `hidden=1` tidak akurat:** `JobModerationController::index()` hanya memfilter `whereNotNull('hidden_at')`, sehingga lowongan yang auto-hidden akibat >= 3 laporan (`hidden_at === null`) tidak muncul di filter "Hanya yang disembunyikan".
- **Unhide mengabaikan status akun HR:** `JobModerationController::unhide()` tidak memblokir pemulihan lowongan jika `$jobPost->employer?->isDisabled()` masih `true`.
- **Missing Validation:** `UserAdminController::disable()` tidak mewajibkan alasan penonaktifan; `JobModerationController::destroy()` tidak meminta alasan penghapusan permanen; `CompanyVerificationController::verify()`/`revoke()` tidak mencatat catatan/bukti verifikasi.
- **Cek N+1 Query:** Query di seluruh 5 controller Admin saat ini **sudah memakai `with()` dan `withCount()`** dengan baik (`DashboardController` eager-load `jobPost`, `JobModerationController` eager-load `employer` + `withCount`, `ReportController` eager-load `jobPost.employer` + `reporter`). Satu catatan kecil: di `admin/reports.blade.php` baris 53 memanggil `$report->handler?->name` padahal `ReportController::index()` belum memasukkan `'handler:id,name'` ke dalam `->with([...])` (memicu 1 query tambahan per baris pada tab `Ditindak`/`Ditolak`).
- **Cek Link & Navigasi:** Semua link internal di `resources/views/admin/*.blade.php` valid. Namun, `resources/views/components/navbar.blade.php` belum memiliki cabang untuk role `'admin'` (bila Admin membuka `/` atau `/keamanan/dua-langkah`, navbar menampilkan link Employee yang memicu `403`).

---

### B. Gap Analysis Admin Pengawas vs Bagian ACD & Desain Hak Akses

#### 1. Kekurangan Sisi Pengawas
- Belum ada **Audit Log** untuk mencatat seluruh aksi sensitif (verify/revoke perusahaan, disable/enable akun, hide/unhide/delete lowongan).
- Belum ada alasan tertulis dan notifikasi email kepada HR/pelamar saat akun dinonaktifkan, lowongan ditakedown, atau verifikasi perusahaan diputuskan.
- Belum ada halaman **detail inspeksi perusahaan** (melihat seluruh lowongan milik HR, rasio `EmployerResponsiveness`, riwayat laporan, dan metadata verifikasi) maupun **detail inspeksi lowongan** langsung di panel admin sebelum memoderasi.
- Belum ada manajemen `JobPost` yang lebih aman dibanding hard-delete (mis. soft-delete atau arsip).

#### 2. Kekurangan Sisi Bagian ACD (Belum Ada — 0%)
- **Dashboard & Tabel Monitoring Transaksi (`payments`):** Tampilkan `order_id`, nama/email user, nominal (`amount`), metode bayar (`methodLabel()`), status (`pending`/`paid`/`expired`), `expires_at`, `paid_at`, serta filter status/metode/rentang tanggal.
- **Rekonsiliasi Manual ke Midtrans:** Tombol/aksi untuk memanggil `MembershipPayments::sync($payment)` langsung dari panel ACD bila webhook gagal/terlambat.
- **Manajemen Status Membership Manual:** Kontrol di halaman ACD/pengguna untuk mengaktifkan atau mencabut `member_since` secara manual dengan alasan wajib dan pencatatan audit log.
- **Statistik Keuangan & Langganan:** Total pendapatan lunas, pendapatan bulan berjalan, rasio pembayaran sukses vs kedaluwarsa, jumlah member aktif (nantinya dipisah Employee vs HRD setelah monetisasi HRD dibuat), serta ekspor CSV laporan transaksi.

#### 3. Evaluasi Struktur Hak Akses (Single Role vs Sub-Role)
- **Rekomendasi Arsitektur Terbaik (Kompatibel Penuh dengan `a1d9cbb`):**
  - **Pertahankan `'admin'` sebagai peran utama / super-admin** agar `CreateAdminUser`, `TrustAndSafetyTest`, `User::isAdmin()`, dan login tidak rusak.
  - **Tambahkan dukungan 2 sub-role baru** di `users.role`: `'admin_pengawas'` dan `'admin_acd'` (atau kolom `admin_scope` nullable jika ingin tetap memakai `role = 'admin'`).
  - **Mengapa pakai `role` terpisah (`'admin'` = akses semua, `'admin_pengawas'` = Pengawas, `'admin_acd'` = ACD) lebih bersih dengan pola `RoleMiddleware` yang sudah ada?**
    - `routes/web.php` sudah menggunakan `role:...` (`RoleMiddleware` menerima variadic `string ...$roles`).
    - Grup rute Pengawas cukup memakai `role:admin,admin_pengawas`, dan grup rute ACD memakai `role:admin,admin_acd`!
    - `php artisan admin:create` tetap default `role = 'admin'` (lulus `TrustAndSafetyTest` tanpa perubahan breaking), ditambah opsi opsional `--role=admin|admin_pengawas|admin_acd`.
    - `User::isAdmin()` diperluas menjadi `in_array($this->role, ['admin', 'admin_pengawas', 'admin_acd'], true)` (atau helper spesifik `isSuperAdmin()`, `isSupervisor()`, `isAcd()`), dan `User::homeRoute()` mengarahkan ketiganya ke `'admin.dashboard'` (atau ACD langsung ke dashboard ringkasan/keuangan).

---

### C. Peta Batas Aman (Boundary Map) Terhadap Modul Tim Lain

| Kategori | Daftar File | Aturan Main & Batas Aman |
|---|---|---|
| **Aman Dibaca / Direlasikan** *(Read-only / Service Reuse)* | `app/Models/Payment.php`, `User.php`, `JobPost.php`, `JobReport.php`, `Application.php`, `LoginActivity.php`, `app/Services/MembershipPayments.php`, `EmployerResponsiveness.php`, `UserSessionService.php`, `ApplicationQuota.php` | Modul Admin boleh memanggil query Eloquent, scope, dan service (`MembershipPayments::sync()`, `EmployerResponsiveness::forEmployers()`, `UserSessionService::revokeAll()`) secara langsung tanpa menduplikasi logika bisnis di controller Admin. |
| **Milik Inti Employee / HRD — Hindari Modifikasi** | `EmployeeController.php`, `EmployeeApplicationController.php`, `CvBuilderController.php`, `HrJobController.php`, `HrApplicantController.php`, `HrApplicationController.php`, `HrInterviewController.php`, `ReplyTemplateController.php`, `JobController.php`, `MembershipController.php`, serta seluruh `resources/views/employee/*`, `hr/*`, `membership/*`, `loker*.blade.php` | Jangan mengubah logika atau view di area ini selama mengerjakan sprint Admin, agar tidak menimbulkan merge conflict dengan rekan tim yang sedang menyempurnakan fitur Employee/HRD. |
| **Titik Sentuh Minimal (Shared Files)** | `routes/web.php` (hanya blok `prefix('admin')`), `app/Models/User.php` (helper role, hapus `'role'` dari `Fillable`, relasi `payments`), `app/Models/JobPost.php` & `JobReport.php` (sinkronisasi `dismissed_at`/`status`), `app/Http/Controllers/AuthController.php` & `GoogleAuthController.php` (guard login admin & 2FA), `resources/views/panel/layout.blade.php`, `resources/views/components/navbar.blade.php`, `app/Console/Commands/CreateAdminUser.php` & `ReviewJobReports.php` | Lakukan perubahan terisolasi hanya pada baris/blok milik Admin atau bug sinkronisasi yang teridentifikasi. Pastikan seluruh test non-admin (`EmployeeFlowTest`, `CvBuilderTest`, `MembershipTest`, `HrActiveJobsTest`, `InteractionTest`, `HiringTransparencyTest`) tetap hijau. |

---

### D. Blueprint & Urutan Pengerjaan Lengkap Modul Admin

#### Step 1 — Perbaikan Bug Kritis, Keamanan & Navigasi Dasar
1. **Perbaiki Sinkronisasi `JobReport`:**
   - Modifikasi `app/Http/Controllers/Admin/ReportController.php`: isi `dismissed_at = now()` saat `dismiss()` (dan bila perlu saat `act()` tutup status agar `openReports()` konsisten), tambah eager load `'handler:id,name'` di `index()`, dan tambahkan guard jika `$jobReport->jobPost === null`.
   - Modifikasi `app/Http/Controllers/Admin/JobModerationController.php`: pada `unhide()`, tolak jika `$jobPost->employer?->isDisabled()` dan tandai `openReports()` pada lowongan itu sebagai `dismissed_at = now()` + `status = JobReport::STATUS_DISMISSED` bila sebelumnya disembunyikan oleh laporan. Pada `index()`, perbaiki filter `onlyHidden` agar memakai `whereNotNull('hidden_at')->orHas('openReports', '>=', config('hiring.report_hide_threshold'))`.
   - Modifikasi `app/Console/Commands/ReviewJobReports.php`: `--dismiss` ikut mengisi `status = JobReport::STATUS_DISMISSED` dan `handled_at = now()`.
2. **Penguatan Keamanan & Auth Admin:**
   - Modifikasi `app/Models/User.php`: hapus `'role'` dari `#[Fillable]`, tambahkan helper `isSupervisor()`, `isAcd()`, dan perbarui `isAdmin()` + `homeRoute()` untuk `'admin'`, `'admin_pengawas'`, `'admin_acd'`.
   - Modifikasi `app/Http/Controllers/AuthController.php`: tetapkan `role` secara eksplisit pada `register()` (bukan lewat mass assignment), dan tangani login akun admin dengan bersih (jangan tolak dengan pesan *"Akun ini terdaftar sebagai Pencari Kerja"* atau bocorkan 2FA ke tab `seeker`).
   - Modifikasi `app/Http/Controllers/GoogleAuthController.php`: blokir login/penautan Google OAuth untuk akun ber-peran admin (`if ($user->isAdmin())`), serta tambahkan cek `$user->hasTwoFactorEnabled()` untuk user non-admin.
   - Modifikasi `resources/views/components/navbar.blade.php` & `resources/views/panel/layout.blade.php`: pisahkan menu navbar saat `$user->isAdmin()` (arahkan ke `admin.dashboard`), pisahkan navigasi Pengawas vs ACD di `panel/layout.blade.php`, dan tampilkan tautan langsung ke `two-factor.show`.
3. **Verifikasi Tes:** Perbarui `tests/Feature/TrustAndSafetyTest.php` untuk mencakup seluruh skenario perbaikan di atas.

#### Step 2 — Audit Log & Penyempurnaan Modul Admin Pengawas
1. **Migrasi & Model Audit Log + Metadata Moderasi:**
   - Buat `database/migrations/2026_12_14_000100_create_admin_audit_logs_table.php` (`id`, `admin_id` FK `users`, `action`, `target_type`, `target_id`, `reason`, `metadata` JSON, `ip_address`, `created_at`).
   - Buat `database/migrations/2026_12_14_000200_add_moderation_audit_fields.php` (`users.disabled_reason`, `users.company_verified_by`, `users.company_verification_note`).
   - Buat `app/Models/AdminAuditLog.php` dan `app/Services/AdminAuditLogger.php`.
2. **Integrasi Audit Log & Detail Moderasi Pengawas:**
   - Perbarui `CompanyVerificationController`, `JobModerationController` (wajibkan `reason` saat `destroy()`), `UserAdminController` (wajibkan `reason` saat `disable()`, tambah filter status aktif/dinonaktifkan), dan `ReportController` untuk mencatat lewat `AdminAuditLogger`.
   - Buat `app/Http/Controllers/Admin/AuditLogController.php` dan `resources/views/admin/audit-logs.blade.php` (filter berdasarkan admin, aksi, rentang tanggal).
   - *(Opsional)* Buat `app/Http/Middleware/EnsureAdminTwoFactor.php` untuk mewajibkan akun admin mengaktifkan 2FA sebelum membuka halaman operasional `/admin/*` (kecuali rute `two-factor.*`).
   - *(Opsional)* Buat `app/Mail/AccountModerationMail.php` untuk memberi notifikasi email saat perusahaan terverifikasi/dicabut atau akun/lowongan ditindak.

#### Step 3 — Pembangunan Modul Bagian ACD (Keuangan, Langganan & Operasional)
1. **Sub-Role & CLI:**
   - Perbarui `app/Console/Commands/CreateAdminUser.php` dengan opsi `--role=admin` (`admin`, `admin_pengawas`, `admin_acd`).
   - Pisahkan grup middleware di `routes/web.php`: Pengawas (`role:admin,admin_pengawas`) dan ACD (`role:admin,admin_acd`), sedangkan `admin.dashboard` & `admin.audit-logs.index` dapat diakses `role:admin,admin_pengawas,admin_acd` (dengan metrik disesuaikan peran).
2. **Controller & Request Bagian ACD:**
   - Buat `app/Http/Controllers/Admin/PaymentAdminController.php`:
     - `index(Request $request)` -> daftar transaksi `Payment::with('user')`, filter `status` (`pending`/`paid`/`expired`), `method`, rentang tanggal, pencarian `order_id`/nama/email, plus ringkasan metrik keuangan (total lunas, pending, kedaluwarsa).
     - `sync(Payment $payment, MembershipPayments $payments)` -> panggil `$payments->sync($payment)`, catat di `AdminAuditLogger`, kembalikan status terbaru.
     - `export(Request $request)` -> unduh CSV laporan transaksi `payments` (dengan sanitasi formula CSV).
   - Buat `app/Http/Controllers/Admin/MembershipAdminController.php`:
     - `index(Request $request)` -> daftar member & non-member (termasuk statistik penggunaan kuota harian & metrik HR kurang responsif dari `EmployerResponsiveness`).
     - `grant(Request $request, User $user)` & `revoke(Request $request, User $user)` -> validasi `reason` wajib, ubah `member_since`, dan catat di `AdminAuditLogger`.
3. **Views Bagian ACD & Pembaruan Dashboard:**
   - Buat `resources/views/admin/payments.blade.php` dan `resources/views/admin/memberships.blade.php` (mewarisi `panel.layout`).
   - Perbarui `app/Http/Controllers/Admin/DashboardController.php` & `resources/views/admin/dashboard.blade.php` untuk menampilkan kartu ringkasan Pengawas + kartu ringkasan ACD (pendapatan, member aktif, tagihan pending) yang dapat diklik ke modul masing-masing.
4. **Feature Test Lengkap Admin Pengawas & ACD:**
   - Buat `tests/Feature/AdminPengawasTest.php` (audit log untuk seluruh aksi, filter auto-hidden, blokir unhide saat HR disabled, proteksi `EnsureAdminTwoFactor`).
   - Buat `tests/Feature/AdminAcdTest.php` (otorisasi `admin_acd` vs `admin_pengawas` vs `admin`, daftar & filter `payments`, ekspor CSV, rekonsiliasi manual Midtrans via `Http::fake()`, aktivasi/pencabutan membership manual + audit log).
