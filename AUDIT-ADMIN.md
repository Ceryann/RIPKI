# Audit Terfokus Ekosistem Admin — RIPKI (`a1d9cbb`)

Audit ini bersifat **read-only** terhadap ekosistem **Admin (Pengawas & Bagian ACD)** beserta titik integrasinya pada commit `a1d9cbb`.

---

## 1. Inventaris Fitur Admin yang Sudah Ada di Commit `a1d9cbb`

### A. Controller di `app/Http/Controllers/Admin/`
Seluruh rute admin berada di `routes/web.php` (baris 192–211) dengan prefix `/admin`, nama `admin.*`, dan middleware `['auth', 'role:admin']`.

| Controller | Method & Rute | Validasi & Aksi Database | View |
|---|---|---|---|
| `DashboardController` | `index` (`GET /admin`, `admin.dashboard`) | Menghitung 6 metrik agregat (`User` seeker/employee, `User` employer, `company_verified_at` terisi, `JobPost::visible()`, `hidden_at` terisi, `disabled_at` terisi), jumlah `JobReport` berstatus `baru`, dan 5 laporan terbaru (`with('jobPost:id,title,company')`). | `admin.dashboard` |
| `CompanyVerificationController` | `index` (`GET /admin/perusahaan`, `admin.companies.index`) | Daftar `User` dengan `role = 'employer'` + `withCount('jobPosts')`, filter `verified`/`unverified`, pencarian `q` (escape `LIKE` `%_\`), paginasi 20. | `admin.companies` |
| `CompanyVerificationController` | `verify` (`POST /admin/perusahaan/{user}/verifikasi`, `admin.companies.verify`) | `abort_unless($user->role === 'employer', 404)`, mengisi `company_verified_at = now()`. | Redirect back |
| `CompanyVerificationController` | `revoke` (`DELETE /admin/perusahaan/{user}/verifikasi`, `admin.companies.revoke`) | `abort_unless($user->role === 'employer', 404)`, mengosongkan `company_verified_at = null`. | Redirect back |
| `JobModerationController` | `index` (`GET /admin/lowongan`, `admin.jobs.index`) | Daftar `JobPost` + `employer:id,name,company_verified_at`, `withCount(['applications', 'reports as pending_reports_count'])`, filter `?hidden=1` (`whereNotNull('hidden_at')`), pencarian `q`, paginasi 20. | `admin.jobs` |
| `JobModerationController` | `hide` (`POST /admin/lowongan/{jobPost}/sembunyikan`, `admin.jobs.hide`) | Validasi `reason` (`required|string|max:255`), mengisi `hidden_at = now()` dan `hidden_reason`. | Redirect back |
| `JobModerationController` | `unhide` (`POST /admin/lowongan/{jobPost}/tampilkan`, `admin.jobs.unhide`) | Mengosongkan `hidden_at = null` dan `hidden_reason = null`. | Redirect back |
| `JobModerationController` | `destroy` (`DELETE /admin/lowongan/{jobPost}`, `admin.jobs.destroy`) | Memanggil `$jobPost->delete()`; hook `JobPost::booted()` menghapus seluruh file CV pelamar terkait di disk `local` sebelum cascade DB menghapus `applications`. | Redirect back |
| `ReportController` | `index` (`GET /admin/laporan`, `admin.reports.index`) | Filter `?status=` (`baru`, `ditindak`, `ditolak`; default `baru`), eager load `jobPost.employer` dan `reporter`, paginasi 20. | `admin.reports` |
| `ReportController` | `act` (`POST /admin/laporan/{jobReport}/tindak`, `admin.reports.act`) | Validasi `admin_note` (`nullable|string|max:500`). Dalam `DB::transaction`: menyembunyikan lowongan terkait (`hidden_at = now()`, `hidden_reason = 'Dilaporkan: ...'`), lalu mengubah semua `JobReport` berstatus `baru` pada `job_post_id` tersebut menjadi `ditindak` beserta `handled_by`, `handled_at`, `admin_note`. | Redirect back |
| `ReportController` | `dismiss` (`POST /admin/laporan/{jobReport}/tolak`, `admin.reports.dismiss`) | Validasi `admin_note` (`nullable|string|max:500`), mengubah laporan menjadi `status = 'ditolak'`, mengisi `handled_by`, `handled_at`, `admin_note`. | Redirect back |
| `UserAdminController` | `index` (`GET /admin/pengguna`, `admin.users.index`) | Filter `role` (`seeker` -> `['seeker', 'employee']`, `employer`, `admin`), pencarian `q`, paginasi 20. | `admin.users` |
| `UserAdminController` | `disable` (`POST /admin/pengguna/{user}/nonaktifkan`, `admin.users.disable`) | Menolak jika target adalah diri sendiri atau `isAdmin()`; mengisi `disabled_at = now()`, mencabut seluruh sesi & merotasi `remember_token` (`UserSessionService::revokeAll`), dan bila `employer` otomatis menyembunyikan lowongan aktif dengan `hidden_reason = JobPost::HIDDEN_REASON_ACCOUNT_DISABLED`. | Redirect back |
| `UserAdminController` | `enable` (`POST /admin/pengguna/{user}/aktifkan`, `admin.users.enable`) | Mengosongkan `disabled_at = null`, dan bila `employer` memulihkan lowongan yang ber-`hidden_reason === JobPost::HIDDEN_REASON_ACCOUNT_DISABLED`. | Redirect back |

### B. Console Commands Terkait Admin & Operasional
- **`app/Console/Commands/CreateAdminUser.php`** (`php artisan admin:create {email} {--name=Admin RIPKI}`):
  Memvalidasi email unik dan kata sandi minimal 12 karakter (`Password::min(12)`), membuat `User` dengan `role => 'admin'` dan `email_verified_at = now()`.
- **`app/Console/Commands/ReviewJobReports.php`** (`php artisan reports:review {--dismiss=}`):
  Menampilkan tabel lowongan yang memiliki `openReports()` atau menandai `dismissed_at = now()` pada `openReports()` milik satu `JobPost`.
- **`app/Console/Commands/PurgeOldApplications.php`** (`php artisan applications:purge {--months=} {--dry-run}`):
  Menghapus lamaran (dan file CV via event `deleting` pada `Application`) yang lebih tua dari `config('privacy.retention_months')` (default 24 bulan).

### C. Pembuatan Akun, Role & Alur Login/Redirect Admin
- **Pembuatan akun:** Tidak bisa didaftarkan dari halaman publik; `AuthController::register()` membatasi `role` pada `Rule::in(['seeker', 'employee', 'employer'])`. Akun admin hanya dibuat lewat `php artisan admin:create`.
- **Nilai kolom `role`:** Saat ini hanya ada satu nilai role admin yaitu `'admin'` (belum dipisahkan antara Pengawas dan Bagian ACD).
- **Redirect setelah login & routing:**
  - `User::homeRoute()` memetakan `'admin' => 'admin.dashboard'`.
  - `AuthController::login()`, `TwoFactorChallengeController::verify()`, `GoogleAuthController::callback()`, `JobController::index()`, `JobController::show()`, dan `bootstrap/app.php` (`redirectUsersTo`) semuanya memakai `$user->homeRoute()`, sehingga admin diarahkan ke `/admin` dan dicegah mengakses `/loker`.
- **Anomali alur login Admin saat ini:**
  - Form `resources/views/login.blade.php` selalu mengirim hidden input `role` bernilai `'seeker'` atau `'employer'` (tidak ada mode/tab admin).
  - Pada `AuthController::login()` (baris 59–72), kondisi `if ($isSelectedEmployer !== $isUserEmployer)` hanya membedakan `employer` vs non-`employer`. Akibatnya, admin **hanya bisa masuk lewat tab "Pencari Kerja"** (`role=seeker`), dan bila masuk lewat tab HR akan ditolak dengan pesan keliru: *"Akun ini terdaftar sebagai Pencari Kerja"*.
  - `PasswordResetController::PORTALS` hanya mengenal portal `'hr'` (`employer`) dan `'employee'` (`seeker`, `employee`), sehingga admin **tidak bisa menggunakan fitur Lupa Sandi OTP**.

### D. Konsistensi Layout & Navigasi `resources/views/admin/*`
- **Link internal panel admin:** Seluruh 5 view di `resources/views/admin/` (`dashboard`, `companies`, `jobs`, `reports`, `users`) mewarisi `resources/views/panel/layout.blade.php` (Tailwind CSS via `@vite`). Semua nama rute yang dipanggil (`admin.dashboard`, `admin.jobs.index/hide/unhide/destroy`, `admin.users.index/disable/enable`, `admin.companies.index/verify/revoke`, `admin.reports.index/act/dismiss`, `security.activity`, `home`, `logout`) terdaftar aktif di `routes/web.php` — **tidak ada link mati di dalam `resources/views/admin/*`**.
- **Temuan inkonsistensi navigasi:**
  1. `resources/views/panel/layout.blade.php` menautkan menu **"Keamanan"** ke `security.activity` (`LoginActivityController@show`), bukan langsung ke pengaturan 2FA (`two-factor.show`), meskipun `CreateAdminUser` memberi pesan *"Aktifkan autentikasi dua faktor di menu Keamanan setelah login"* (tautan ke `two-factor.show` ada di teks pengantar dalam `security/activity.blade.php`).
  2. `resources/views/components/navbar.blade.php` dipakai di `home`, `about`, dan `two-factor.settings`. Komponen ini hanya mengecek `$isEmployer` vs `elseif ($user)`, sehingga bila Admin membuka halaman yang memakai `<x-navbar />`, navbar **menampilkan menu Pencari Kerja** (`Dashboard` -> `employee.dashboard`, `Buat CV ATS` -> `employee.cv.builder`, `Member` -> `member.index`) yang seluruhnya mengembalikan `403 Forbidden`, dan tidak menyediakan tautan kembali ke `admin.dashboard`.
  3. Kartu metrik di `resources/views/admin/dashboard.blade.php` bersifat statis (tidak menjadi tautan ke halaman manajemen terkait).

---

## 2. Analisis Celah & Kekurangan Modul Admin (Pengawas + Bagian ACD)

### A. Sisi Pengawas (Moderation & Trust)
1. **Bug Kritis Sinkronisasi `JobReport`: `dismissed_at` vs `status`:**
   - `JobPost::openReports()` memfilter `whereNull('dismissed_at')`, dan `JobPost::visible()` / `JobPost::isHidden()` menyembunyikan lowongan secara otomatis bila `openReports()->count() >= config('hiring.report_hide_threshold')` (nilai = `3`).
   - `Admin\ReportController::dismiss()` **hanya** meng-update `status = 'ditolak'`, `handled_by`, `handled_at`, `admin_note` tanpa mengisi `dismissed_at = now()`. Jika suatu lowongan sudah tersembunyi otomatis karena >= 3 laporan lalu Admin menolak laporannya via UI, `openReports()` tetap >= 3 sehingga **lowongan tetap tersembunyi permanen**.
   - `Admin\JobModerationController::unhide()` hanya mengosongkan `hidden_at` dan `hidden_reason`, tidak menutup/mendismiss `openReports` — sehingga lowongan yang pernah ditindak (`ReportController::act`) atau terkena auto-hide >= 3 laporan tetap mengembalikan `$job->isHidden() === true` setelah di-unhide.
   - Sebaliknya, `ReviewJobReports.php` (`php artisan reports:review --dismiss={id}`) hanya mengisi `dismissed_at = now()` tanpa mengubah `status`, `handled_at`, sehingga laporan yang sudah di-dismiss via CLI tetap muncul di tab **"Baru"** pada `admin.reports.index`.
2. **Duplikasi Kolom `detail` vs `details` pada `job_reports`:**
   - Migrasi `2026_12_13_030000_add_hiring_transparency.php` membuat kolom `details`, sedangkan `2026_12_13_030500_add_admin_columns_to_job_reports_table.php` menambah kolom `detail`. `admin/reports.blade.php` hanya membaca `$report->detail`. Jika ada laporan masuk yang hanya mengisi `details`, keterangan tidak tampil di panel admin.
3. **Ketiadaan Audit Log & Alasan pada Aksi Moderasi:**
   - Hanya tabel `job_reports` yang mencatat pelaku (`handled_by`, `handled_at`, `admin_note`).
   - Aksi `CompanyVerificationController::verify()/revoke()`, `UserAdminController::disable()/enable()`, serta `JobModerationController::hide()/unhide()/destroy()` **tidak menulis audit log** (siapa admin pelaku, waktu, target, alasan, sebelum/sesudah).
   - `UserAdminController::disable()` tidak menyimpan alasan penonaktifan (`disabled_reason`).
   - `JobModerationController::destroy()` melakukan **hard delete permanen** (menghapus lowongan, seluruh `applications`, dan file CV) tanpa soft-delete, tanpa alasan tertulis, dan tanpa rekam jejak audit.
4. **Keterbatasan Filter & Visibilitas Trust:**
   - `JobModerationController::index()` dengan filter `?hidden=1` hanya memeriksa `whereNotNull('hidden_at')`, sehingga lowongan yang disembunyikan otomatis karena `openReports >= 3` (`hidden_at === null`) **tidak terjaring filter tersebut**.
   - `UserAdminController::index()` belum memiliki filter status akun (`aktif` vs `dinonaktifkan`).
   - `CompanyVerificationController` hanya menyimpan timestamp `company_verified_at` pada `users` — belum ada tabel/dokumen pengajuan verifikasi perusahaan (NIB/NPWP/website/catatan verifikator) maupun notifikasi email ke HR saat diverifikasi/dicabut/dinonaktifkan.
   - Komponen `<x-verified-badge>` sudah dibuat dan relasi `employer:id,company_verified_at` sudah di-load di `JobController`, tetapi badge **belum ditampilkan** di `resources/views/loker.blade.php`, `loker-detail.blade.php`, maupun `partials/island-map.blade.php` (baru tampil di panel admin dan `employee/application-detail.blade.php`).

### B. Sisi Bagian ACD (Keuangan, Langganan & Operasional)
Saat ini modul **Bagian ACD belum dibuat sama sekali (0% pada panel Admin)**:
1. **Monitoring Transaksi `Payment` (Midtrans):** Belum ada controller, route, atau view di `Admin/` untuk memantau tabel `payments` (`order_id`, `user_id`, `amount`, `method`, `status` `pending`/`paid`/`expired`, `expires_at`, `paid_at`, `redirect_url`).
2. **Manajemen Status Membership (`users.member_since`):** `UserAdminController` dan `admin/users.blade.php` belum menampilkan status member (`isMember()`, tanggal `member_since`), belum bisa memfilter member vs non-member, dan belum memiliki kontrol aktivasi/pencabutan membership manual (jika ada komplain/kendala pembayaran) yang tercatat di audit log.
3. **Rekonsiliasi Pembayaran Manual:** Apabila webhook `/midtrans/notification` gagal atau tertunda dan user tidak membuka halaman `/member/bayar/{payment}`, Admin ACD belum memiliki tombol untuk memicu `MembershipPayments::sync($payment)` langsung ke API Midtrans dari panel Admin.
4. **Statistik Keuangan & Kesehatan Operasional:** `Admin\DashboardController` belum menampilkan total pendapatan lunas, jumlah tagihan `pending`/`expired`, jumlah member aktif, pemakaian kuota lamaran harian (`ApplicationQuota`), serta daftar HR dengan metrik `EmployerResponsiveness` buruk (`overdue >= low_response_overdue` atau `blocked`).
5. **Belum Ada Pemisahan Sub-Role Admin:** Pengawas dan Bagian ACD belum dipisahkan pada level role/permission, sehingga semua admin memiliki akses penuh yang sama.

### C. Celah Keamanan & Otorisasi Admin
1. **Mass-Assignment Attribute `role` pada `User` (`app/Models/User.php:15`):**
   - `'role'` masih tercantum di `#[Fillable(['name', 'email', 'password', 'role', 'google_id'])]`. Meskipun `AuthController::register()` saat ini memvalidasi `Rule::in(['seeker', 'employee', 'employer'])`, membiarkan `'role'` di `Fillable` berisiko privilege escalation menjadi `'admin'` jika ada pemanggilan `$user->update(...)` atau `create(...)` yang tidak disaring di masa depan.
2. **Celah Bypass 2FA Admin melalui Google OAuth (`app/Http/Controllers/GoogleAuthController.php:61-95`):**
   - Jika akun admin memiliki alamat email yang sama dengan akun Google dan seseorang masuk lewat tombol Google di tab Pencari Kerja (`role=seeker`), `GoogleAuthController::callback()` langsung menautkan `google_id` dan memanggil `Auth::login($user, true)` **tanpa memeriksa `$user->hasTwoFactorEnabled()`** (berbeda dengan `AuthController::login()`). Akun dengan `role === 'admin'` seharusnya ditolak di `GoogleAuthController` atau wajib melewati 2FA challenge.
3. **Tidak Ada Enforcement 2FA Wajib untuk Akun Admin:**
   - `CreateAdminUser` hanya mengimbau admin mengaktifkan 2FA; belum ada middleware yang mewajibkan akun `admin` mengaktifkan 2FA sebelum mengakses data sensitif di `/admin/*`.
4. **Inkonsistensi Challenge Role saat Admin Login dengan 2FA (`AuthController.php:78`):**
   - `AuthController::login()` mengirim `$user->role === 'employer' ? 'employer' : 'seeker'` ke `TwoFactorAuthenticator::startChallenge()`. Jika admin salah memasukkan kode 2FA 5 kali, `TwoFactorChallengeController` mengarahkannya kembali ke `login?role=seeker`.
5. **Unhide Lowongan Milik Akun HR yang Dinonaktifkan (`JobModerationController::unhide`):**
   - `JobModerationController::unhide()` mengosongkan `hidden_at` tanpa memeriksa apakah `$jobPost->employer?->isDisabled()` bernilai `true`. Admin berisiko menayangkan kembali lowongan dari akun HR yang statusnya masih dinonaktifkan.
6. **Null-Safety & Edge Case Lainnya:**
   - `ReportController::act()` mengakses `$job->id` tanpa guard jika `$jobReport->jobPost` null; `admin/dashboard.blade.php` mengakses `$report->jobPost->title` tanpa null-safe (`?->`).
   - Seluruh rute `/admin/*` sudah aman terhadap CSRF (`preventRequestForgery` hanya mengecualikan `midtrans/notification`), terlindung `RoleMiddleware` (`role:admin`), `EnsureAccountActive` (otomatis logout bila `disabled_at` diisi), serta escaping wildcard `LIKE`.

---

## 3. Peta Dampak ke Modul Non-Admin (Boundary Check)

File di luar `Admin/` yang **wajib disentuh minimal** saat mengembangkan modul Admin Pengawas & ACD, beserta batas keamanan agar alur Employee & HRD tidak terganggu:

| File Target (Non-Admin) | Perubahan Minimal yang Diperlukan | Peringatan Boundary (Jangan Merusak Alur Eksisting) |
|---|---|---|
| `routes/web.php` | Menambah grup rute Admin ACD (transaksi, membership, audit log) dan menyesuaikan middleware role bila Pengawas & ACD dipisah (mis. `role:admin,pengawas` / `role:admin,acd`). | Jangan mengubah nama/prefix rute `employee.*`, `hr.*`, `loker.*`, maupun endpoint webhook `midtrans.notification` (`POST /midtrans/notification`). |
| `app/Models/User.php` | Hapus `'role'` dari `#[Fillable]`; tambah helper peran admin (`isAdmin()`, `isSupervisor()`, `isAcd()`), relasi `payments()`, dan relasi `adminAuditLogs()`. | Pastikan `AuthController::register`, `GoogleAuthController`, `CreateAdminUser`, dan `UserFactory` tetap mengisi `role` secara eksplisit (`forceFill` / assignment langsung). Pertahankan `homeRoute()`, `isMember()`, `isDisabled()`, `hasVerifiedCompany()`. |
| `app/Models/JobPost.php` & `app/Models/JobReport.php` | Selaraskan definisi "laporan terbuka/aktif" antara `openReports()` (`dismissed_at`), `visible()`, `isHidden()`, dan `JobReport::status` agar `dismiss` dan `unhide` sinkron. | Pertahankan aturan auto-hide setelah 3 laporan dari akun berbeda (`config('hiring.report_hide_threshold')`) yang diuji di `HiringTransparencyTest` dan `TrustAndSafetyTest`. |
| `app/Models/Payment.php` | Tambah scope filter (status, method, tanggal, pencarian `order_id`/email user) untuk tampilan ACD. | Jangan mengubah konstanta `PENDING`, `PAID`, `EXPIRED` maupun logika idempotency `MembershipPayments::apply()`. |
| `app/Http/Controllers/AuthController.php` & `GoogleAuthController.php` | Tolak akun `admin*` di `GoogleAuthController::callback()`, perbaiki pesan error tab login untuk admin (atau sediakan deteksi role admin tanpa membocorkan status `disabled_at`), dan perbaiki `loginRole` pada 2FA. | Pertahankan pengecekan ketat tab `seeker` vs `employer` yang diuji oleh `EmployeeFlowTest` dan `TwoFactorAuthenticationTest`. |
| `resources/views/components/navbar.blade.php` & `resources/views/panel/layout.blade.php` | Pada `navbar.blade.php`, tambahkan cabang khusus untuk `admin` (link ke `admin.dashboard`, bukan menu `employee.*`). Pada `panel/layout.blade.php`, tambahkan menu ACD dan tautan 2FA yang jelas. | Jangan mengubah elemen/ID `#navJobBadge` atau struktur menu untuk `employer`, `seeker`, dan tamu. |
| `app/Console/Commands/ReviewJobReports.php` | Update `--dismiss` agar turut mengisi `status = JobReport::STATUS_DISMISSED` dan `handled_at = now()`. | Pertahankan signature `reports:review {--dismiss=}` yang diuji oleh `HiringTransparencyTest`. |
| `resources/views/loker.blade.php` & `loker-detail.blade.php` | *(Opsional UX Trust)* Tampilkan `<x-verified-badge :user="$job->employer" />` karena datanya sudah di-load di `JobController`. | Hanya tambahkan rendering badge tanpa mengubah struktur form lamaran atau modal laporan. |

---

## 4. Checklist Action Plan Pengembangan Admin (Siap Eksekusi)

### Tahap 1 — Perbaikan Bug Kritis & Penguatan Keamanan (Wajib Lebih Dulu)
- [ ] **Sinkronkan `JobReport::dismissed_at` dan `status`** di `app/Http/Controllers/Admin/ReportController.php` (`act` & `dismiss` mengisi `dismissed_at = now()`), `app/Http/Controllers/Admin/JobModerationController.php` (`unhide` turut menutup/mendismiss `openReports` atau menandai tinjauan ulang), dan `app/Console/Commands/ReviewJobReports.php` (`--dismiss` turut mengisi `status` & `handled_at`).
- [ ] **Cegah `unhide` lowongan milik HR yang dinonaktifkan** di `app/Http/Controllers/Admin/JobModerationController.php` (`unhide()` mengecek `! $jobPost->employer?->isDisabled()`).
- [ ] **Perbaiki celah mass-assignment & login admin** di `app/Models/User.php` (keluarkan `'role'` dari `#[Fillable]`), `app/Http/Controllers/AuthController.php` (update `register()` & `login()`), `app/Http/Controllers/GoogleAuthController.php` (tolak login Google untuk akun admin & cek `hasTwoFactorEnabled()`), dan `app/Http/Controllers/PasswordResetController.php` (tentukan mekanisme reset sandi admin, mis. via CLI atau portal khusus).
- [ ] **Perbaiki navigasi Admin lintas layout** di `resources/views/components/navbar.blade.php` dan `resources/views/panel/layout.blade.php` (link langsung ke `two-factor.show`, perbaikan cabang menu admin di `navbar.blade.php`).
- [ ] **Tambahkan tes regresi untuk bug di atas** di `tests/Feature/TrustAndSafetyTest.php` (kasus dismiss pada lowongan ber-3 laporan, unhide setelah laporan ditindak, blokir unhide saat HR disabled, blokir Google OAuth untuk admin).

### Tahap 2 — Audit Log & Penyempurnaan Modul Pengawas
- [ ] **Buat migrasi & model Audit Log Admin** (`database/migrations/2026_12_xx_create_admin_audit_logs_table.php`, `app/Models/AdminAuditLog.php`, `app/Services/AdminAuditLogger.php`) untuk merekam `admin_id`, `action`, `target_type`, `target_id`, `reason`, `metadata` (JSON), `ip_address`.
- [ ] **Tambahkan kolom alasan penonaktifan & metadata verifikasi** (`database/migrations/2026_12_xx_add_admin_audit_fields.php` untuk `users.disabled_reason`, `users.company_verified_by`, `users.company_verification_note`).
- [ ] **Catat audit log di seluruh controller Pengawas:** `CompanyVerificationController`, `JobModerationController` (wajibkan alasan saat `destroy()`), `ReportController`, dan `UserAdminController` (wajibkan `reason` saat `disable()`).
- [ ] **Tambahkan halaman Audit Log & detail moderasi** (`app/Http/Controllers/Admin/AuditLogController.php`, `resources/views/admin/audit-logs.blade.php`), perbaiki filter `?hidden=1` di `JobModerationController` agar mencakup lowongan auto-hidden (`openReports >= 3`), tambah filter status aktif/nonaktif di `UserAdminController`, dan tampilkan `<x-verified-badge>` di `resources/views/loker.blade.php` & `loker-detail.blade.php`.
- [ ] *(Opsional)* **Middleware wajib 2FA untuk Admin** (`app/Http/Middleware/EnsureAdminTwoFactor.php`) yang didaftarkan di `bootstrap/app.php` dan dipasang pada grup rute `admin.*`.

### Tahap 3 — Pembangunan Modul Bagian ACD (Keuangan, Langganan & Operasional)
- [ ] **Pisahkan sub-role Admin Pengawas & Admin ACD** (atau buat permission helper di `app/Models/User.php` + `app/Console/Commands/CreateAdminUser.php` dengan opsi `--role=admin_pengawas|admin_acd|admin`, serta sesuaikan `routes/web.php`).
- [ ] **Buat Controller & View Transaksi Pembayaran ACD:**
  - `app/Http/Controllers/Admin/PaymentAdminController.php` (`index`, `show`, `sync` memanggil `MembershipPayments::sync($payment)` untuk rekonsiliasi status ke Midtrans).
  - `resources/views/admin/payments.blade.php` (tabel transaksi `payments`: filter status `pending`/`paid`/`expired`, metode bayar, rentang tanggal, pencarian `order_id`/email, tombol "Sinkronkan ke Midtrans").
- [ ] **Tambahkan Manajemen Membership Manual (ACD):**
  - Endpoint `grantMembership` & `revokeMembership` pada `app/Http/Controllers/Admin/UserAdminController.php` (atau `MembershipAdminController.php`) dengan input alasan wajib dan pencatatan ke `AdminAuditLog`, serta tampilkan kolom status Member (`member_since`) & filter member di `resources/views/admin/users.blade.php`.
- [ ] **Perluas `DashboardController` & `resources/views/admin/dashboard.blade.php`:**
  - Tambah ringkasan keuangan ACD (pendapatan lunas bulan ini/total, jumlah member aktif, tagihan pending/expired) dan operasional (daftar HR kurang responsif dari `EmployerResponsiveness`), dengan kartu yang dapat diklik menuju modul terkait.
- [ ] **Tambahkan Feature Test lengkap untuk Modul ACD & Pemisahan Role** di `tests/Feature/AdminAcdTest.php` (otorisasi Pengawas vs ACD, daftar transaksi `Payment`, rekonsiliasi manual Midtrans via `Http::fake()`, grant/revoke membership manual + audit log).
