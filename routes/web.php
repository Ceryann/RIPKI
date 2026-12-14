<?php

use App\Http\Controllers\Admin\AuditLogController as AdminAuditLogController;
use App\Http\Controllers\Admin\CompanyVerificationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\JobModerationController;
use App\Http\Controllers\Admin\MembershipAdminController;
use App\Http\Controllers\Admin\PaymentAdminController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Controllers\ApplicationMessageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CvBuilderController;
use App\Http\Controllers\EmployeeApplicationController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeProfileController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\HrApplicantController;
use App\Http\Controllers\HrApplicationController;
use App\Http\Controllers\HrInterviewController;
use App\Http\Controllers\HrJobController;
use App\Http\Controllers\HrPasswordController;
use App\Http\Controllers\HrVerificationController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\JobReportController;
use App\Http\Controllers\LoginActivityController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ReplyTemplateController;
use App\Http\Controllers\TwoFactorChallengeController;
use App\Http\Controllers\TwoFactorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::view('/kebijakan-privasi', 'privacy')->name('privacy');
Route::get('/loker-image/{filename}', [JobController::class, 'image'])->name('loker.image');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.attempt');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Login / daftar dengan akun Google (OAuth)
Route::middleware('guest')->group(function () {
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');
});

Route::get('/loker', [JobController::class, 'index'])
    ->middleware('auth')
    ->name('loker');

// Halaman detail satu lowongan (dibuka dari kartu di bursa lowongan atau peta)
Route::get('/loker/{jobPost}', [JobController::class, 'show'])
    ->whereNumber('jobPost')
    ->middleware(['auth', 'visible.job'])
    ->name('loker.show');

// Reset kata sandi dengan kode OTP (email -> OTP -> sandi baru).
// Satu controller, dua portal: default rute `portal` menentukan HR atau pencari kerja.
$passwordResetRoutes = function (string $portal) {
    Route::get('/', [PasswordResetController::class, 'showRequest'])->defaults('portal', $portal)->name('request');
    Route::post('/', [PasswordResetController::class, 'sendOtp'])->defaults('portal', $portal)->middleware('throttle:5,1')->name('send');
    Route::post('/kirim-ulang', [PasswordResetController::class, 'resendOtp'])->defaults('portal', $portal)->middleware('throttle:5,1')->name('resend');
    Route::get('/verifikasi', [PasswordResetController::class, 'showVerify'])->defaults('portal', $portal)->name('verify');
    Route::post('/verifikasi', [PasswordResetController::class, 'verifyOtp'])->defaults('portal', $portal)->middleware('throttle:10,1')->name('verify.attempt');
    Route::get('/sandi-baru', [PasswordResetController::class, 'showReset'])->defaults('portal', $portal)->name('reset');
    Route::post('/sandi-baru', [PasswordResetController::class, 'resetPassword'])->defaults('portal', $portal)->name('reset.attempt');
};

Route::middleware('guest')->group(function () use ($passwordResetRoutes) {
    // Pencari kerja: /lupa-sandi/*
    Route::prefix('lupa-sandi')->name('password.')->group(fn () => $passwordResetRoutes('employee'));

    // HR: /hr/lupa-sandi/*
    Route::prefix('hr/lupa-sandi')->name('hr.password.')->group(fn () => $passwordResetRoutes('hr'));
});

// Langkah kedua login untuk akun yang mengaktifkan autentikasi dua faktor (Google Authenticator).
Route::middleware('guest')->prefix('verifikasi-dua-langkah')->group(function () {
    Route::get('/', [TwoFactorChallengeController::class, 'show'])->name('two-factor.challenge');
    Route::post('/', [TwoFactorChallengeController::class, 'verify'])->middleware('throttle:10,1')->name('two-factor.challenge.attempt');
});

// Pengaturan autentikasi dua faktor (opsional): pencari kerja maupun HR yang sudah login.
Route::middleware('auth')->prefix('keamanan/dua-langkah')->name('two-factor.')->group(function () {
    Route::get('/', [TwoFactorController::class, 'show'])->name('show');
    Route::post('/', [TwoFactorController::class, 'enable'])->name('enable');
    Route::post('/konfirmasi', [TwoFactorController::class, 'confirm'])->middleware('throttle:10,1')->name('confirm');
    Route::post('/batal', [TwoFactorController::class, 'cancel'])->name('cancel');
    Route::post('/kode-pemulihan', [TwoFactorController::class, 'regenerateRecoveryCodes'])->middleware('throttle:5,1')->name('recovery-codes');
    Route::delete('/', [TwoFactorController::class, 'disable'])->middleware('throttle:5,1')->name('disable');
});

// Riwayat login dan sesi aktif: semua peran yang sudah login (pencari kerja, HR, admin).
Route::middleware('auth')->prefix('keamanan/aktivitas')->name('security.')->group(function () {
    Route::get('/', [LoginActivityController::class, 'show'])->name('activity');
    Route::post('/keluar-semua', [LoginActivityController::class, 'logoutOthers'])->middleware('throttle:5,1')->name('logout-others');
    Route::delete('/sesi/{reference}', [LoginActivityController::class, 'revokeSession'])->where('reference', '[a-f0-9]{64}')->middleware('throttle:20,1')->name('sessions.revoke');
});

// Percakapan per lamaran: dipakai HR pemilik lowongan dan pelamarnya (dijaga ApplicationPolicy::converse).
Route::middleware('auth')->prefix('lamaran/{application}/pesan')->name('messages.')->group(function () {
    Route::get('/', [ApplicationMessageController::class, 'index'])->name('index');
    Route::post('/', [ApplicationMessageController::class, 'store'])->middleware('throttle:20,1')->name('store');
});
// Member: sekali bayar lewat Midtrans (pencari kerja & HR)
Route::middleware(['auth', 'role:seeker,employee,employer'])->group(function () {
    Route::get('/member', [MembershipController::class, 'index'])->name('member.index');
    Route::post('/member/checkout', [MembershipController::class, 'checkout'])->middleware('throttle:10,1')->name('member.checkout');
    Route::get('/member/selesai', [MembershipController::class, 'finish'])->name('member.finish');
    Route::get('/member/bayar/{payment}', [MembershipController::class, 'payment'])->middleware('throttle:30,1')->name('member.payment');
    Route::get('/member/struk/{payment}', [MembershipController::class, 'receipt'])->name('member.receipt');
});

// Portal Pencari Kerja (Employee): hanya untuk user dengan peran seeker/employee
Route::middleware(['auth', 'role:seeker,employee'])->group(function () {
    Route::get('/employee/dashboard', [EmployeeController::class, 'dashboard'])->name('employee.dashboard');
    Route::get('/employee/profil', [EmployeeProfileController::class, 'show'])->name('employee.profile.show');
    Route::patch('/employee/profile', [EmployeeProfileController::class, 'update'])->name('employee.profile.update');
    Route::get('/employee/profil/foto', [EmployeeProfileController::class, 'photo'])->name('employee.profile.photo');
    Route::delete('/employee/profil/foto', [EmployeeProfileController::class, 'destroyPhoto'])->name('employee.profile.photo.destroy');
    Route::post('/employee/profil/sertifikat', [EmployeeProfileController::class, 'storeCertification'])->name('employee.profile.certifications.store');
    Route::get('/employee/profil/sertifikat/{certId}', [EmployeeProfileController::class, 'downloadCertification'])->name('employee.profile.certifications.file');
    Route::delete('/employee/profil/sertifikat/{certId}', [EmployeeProfileController::class, 'destroyCertification'])->name('employee.profile.certifications.destroy');
    // Alur ubah kata sandi (tergabung di halaman Keamanan Akun / 2FA): (1) sandi saat ini -> (2) verifikasi OTP -> (3) kata sandi baru
    Route::post('/employee/password/mulai', [EmployeeController::class, 'startPasswordChange'])->middleware('throttle:5,1')->name('employee.password.start');
    Route::get('/employee/password/verifikasi', [EmployeeController::class, 'showPasswordVerify'])->name('employee.password.verify');
    Route::post('/employee/password/verifikasi', [EmployeeController::class, 'verifyPasswordOtp'])->middleware('throttle:10,1')->name('employee.password.verify.attempt');
    Route::post('/employee/password/kirim-ulang', [EmployeeController::class, 'resendPasswordOtp'])->middleware('throttle:5,1')->name('employee.password.resend');
    Route::get('/employee/password/sandi-baru', [EmployeeController::class, 'showPasswordReset'])->name('employee.password.reset');
    Route::patch('/employee/password', [EmployeeController::class, 'updatePassword'])->middleware('throttle:10,1')->name('employee.password.update');
    Route::get('/employee/applications/{application}', [EmployeeApplicationController::class, 'show'])->name('employee.applications.show');
    Route::get('/employee/applications/{application}/cv', [EmployeeController::class, 'downloadCv'])->name('employee.applications.cv');
    Route::post('/employee/wawancara/{interview}/konfirmasi', [EmployeeApplicationController::class, 'confirmInterview'])->middleware('throttle:20,1')->name('employee.interviews.confirm');
    Route::post('/employee/wawancara/{interview}/tolak', [EmployeeApplicationController::class, 'declineInterview'])->middleware('throttle:20,1')->name('employee.interviews.decline');
    Route::get('/loker/peta-data', [JobController::class, 'mapData'])->name('loker.map');
    Route::post('/loker/{jobPost}/apply', [EmployeeController::class, 'apply'])->middleware('visible.job')->name('loker.apply');
    Route::post('/loker/{jobPost}/lapor', [JobReportController::class, 'quickStore'])->middleware('throttle:5,1')->name('loker.report');

    // Laporkan lowongan mencurigakan (masuk ke panel admin)
    Route::get('/loker/{jobPost}/laporkan', [JobReportController::class, 'create'])->whereNumber('jobPost')->middleware('visible.job')->name('loker.report.create');
    Route::post('/loker/{jobPost}/laporkan', [JobReportController::class, 'store'])->whereNumber('jobPost')->middleware(['visible.job', 'throttle:10,1'])->name('loker.report.store');

    // Pembuat CV ATS otomatis (khusus member)
    Route::middleware('member')->group(function () {
        Route::get('/employee/cv-builder', [CvBuilderController::class, 'show'])->name('employee.cv.builder');
        Route::post('/employee/cv-builder', [CvBuilderController::class, 'save'])->name('employee.cv.save');
        Route::post('/employee/cv-builder/import-profile', [CvBuilderController::class, 'importFromProfile'])->name('employee.cv.import-profile');
        Route::post('/employee/cv-builder/pdf', [CvBuilderController::class, 'pdf'])->name('employee.cv.pdf');
    });
});

// Pintu masuk portal HR (tombol "Pasang Loker (HR)"):
// HR yang sudah login -> dashboard; selain itu -> halaman login tab HR.
Route::get('/hr', function (Request $request) {
    if ($request->user()?->role === 'employer') {
        return redirect()->route('hr.dashboard');
    }

    return redirect()->route('login', ['role' => 'employer']);
})->name('hr.entry');

// Portal HR: hanya untuk user dengan peran employer
Route::middleware(['auth', 'role:employer'])->prefix('hr')->name('hr.')->group(function () {
    Route::get('/dashboard', [HrJobController::class, 'dashboard'])->name('dashboard');
    Route::post('/verifikasi-perusahaan', [HrVerificationController::class, 'store'])->middleware('throttle:5,1')->name('verification.submit');
    Route::patch('/lowongan-aktif/{jobPost}', [HrJobController::class, 'update'])->whereNumber('jobPost')->name('lowongan.update');
    Route::delete('/lowongan-aktif/{jobPost}', [HrJobController::class, 'destroy'])->whereNumber('jobPost')->name('lowongan.destroy');
    Route::get('/pelamar', [HrApplicantController::class, 'index'])->name('pelamar');
    Route::get('/pelamar/{application}/cv', [HrApplicantController::class, 'cv'])->name('pelamar.cv');
    Route::patch('/pelamar/{application}/status', [HrApplicantController::class, 'updateStatus'])->name('pelamar.status');
    Route::get('/pasang-lowongan', [HrJobController::class, 'create'])->name('pasang');
    Route::post('/pasang-lowongan', [HrJobController::class, 'store'])->name('pasang.store');

    // Pelamar, status, CV, dan jadwal wawancara
    Route::get('/lamaran', [HrApplicationController::class, 'index'])->name('lamaran.index');
    Route::get('/lamaran/{application}', [HrApplicationController::class, 'show'])->name('lamaran.show');
    Route::get('/lamaran/{application}/cv', [HrApplicationController::class, 'cv'])->name('lamaran.cv');
    Route::patch('/lamaran/{application}/status', [HrApplicationController::class, 'updateStatus'])->name('lamaran.status');
    Route::post('/lamaran/{application}/wawancara', [HrInterviewController::class, 'store'])->middleware('throttle:20,1')->name('wawancara.store');
    Route::post('/wawancara/{interview}/batal', [HrInterviewController::class, 'cancel'])->name('wawancara.cancel');
    Route::post('/wawancara/{interview}/selesai', [HrInterviewController::class, 'complete'])->name('wawancara.complete');

    // Template balasan
    Route::get('/template', [ReplyTemplateController::class, 'index'])->name('templates.index');
    Route::post('/template', [ReplyTemplateController::class, 'store'])->name('templates.store');
    Route::patch('/template/{replyTemplate}', [ReplyTemplateController::class, 'update'])->name('templates.update');
    Route::delete('/template/{replyTemplate}', [ReplyTemplateController::class, 'destroy'])->name('templates.destroy');

    // Ganti kata sandi (OTP email), alur sama dengan pencari kerja
    Route::get('/ganti-sandi', [HrPasswordController::class, 'show'])->name('ganti-sandi.show');
    Route::post('/ganti-sandi/mulai', [HrPasswordController::class, 'start'])->middleware('throttle:5,1')->name('ganti-sandi.start');
    Route::post('/ganti-sandi/verifikasi', [HrPasswordController::class, 'verify'])->middleware('throttle:10,1')->name('ganti-sandi.verify');
    Route::post('/ganti-sandi/kirim-ulang', [HrPasswordController::class, 'resend'])->middleware('throttle:5,1')->name('ganti-sandi.resend');
    Route::patch('/ganti-sandi', [HrPasswordController::class, 'update'])->middleware('throttle:10,1')->name('ganti-sandi.update');
});

// Panel admin: moderasi lowongan, akun, verifikasi perusahaan, dan laporan.
// Akun admin dibuat lewat `php artisan admin:create`, tidak bisa didaftarkan dari halaman publik.
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/lowongan', [JobModerationController::class, 'index'])->name('jobs.index');
    Route::post('/lowongan/{jobPost}/sembunyikan', [JobModerationController::class, 'hide'])->name('jobs.hide');
    Route::post('/lowongan/{jobPost}/tampilkan', [JobModerationController::class, 'unhide'])->name('jobs.unhide');
    Route::delete('/lowongan/{jobPost}', [JobModerationController::class, 'destroy'])->name('jobs.destroy');

    Route::get('/pengguna', [UserAdminController::class, 'index'])->name('users.index');
    Route::post('/pengguna/{user}/nonaktifkan', [UserAdminController::class, 'disable'])->name('users.disable');
    Route::post('/pengguna/{user}/aktifkan', [UserAdminController::class, 'enable'])->name('users.enable');

    Route::get('/perusahaan', [CompanyVerificationController::class, 'index'])->name('companies.index');
    Route::post('/perusahaan/{user}/verifikasi', [CompanyVerificationController::class, 'verify'])->name('companies.verify');
    Route::post('/perusahaan/{user}/tolak', [CompanyVerificationController::class, 'reject'])->name('companies.reject');
    Route::delete('/perusahaan/{user}/verifikasi', [CompanyVerificationController::class, 'revoke'])->name('companies.revoke');
    Route::get('/perusahaan/{user}/dokumen', [CompanyVerificationController::class, 'document'])->name('companies.document');

    Route::get('/laporan', [AdminReportController::class, 'index'])->name('reports.index');
    Route::post('/laporan/{jobReport}/tindak', [AdminReportController::class, 'act'])->name('reports.act');
    Route::post('/laporan/{jobReport}/tolak', [AdminReportController::class, 'dismiss'])->name('reports.dismiss');

    Route::get('/audit-log', [AdminAuditLogController::class, 'index'])->name('audit-logs.index');

    Route::get('/transaksi', [PaymentAdminController::class, 'index'])->name('payments.index');
    Route::post('/transaksi/{payment}/sinkron', [PaymentAdminController::class, 'sync'])->name('payments.sync');
    Route::get('/transaksi/ekspor', [PaymentAdminController::class, 'export'])->name('payments.export');

    Route::get('/membership', [MembershipAdminController::class, 'index'])->name('memberships.index');
    Route::post('/membership/{user}/aktifkan', [MembershipAdminController::class, 'grant'])->name('memberships.grant');
    Route::delete('/membership/{user}/cabut', [MembershipAdminController::class, 'revoke'])->name('memberships.revoke');
});

// Notifikasi pembayaran dari server Midtrans: tanpa login, diverifikasi lewat tanda tangan.
Route::post('/midtrans/notification', [MembershipController::class, 'notification'])->name('midtrans.notification');

Route::get('/about', function () {
    return view('about');
})->name('about');
