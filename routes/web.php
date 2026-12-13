<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CvBuilderController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\HrJobController;
use App\Http\Controllers\HrPasswordController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\TwoFactorChallengeController;
use App\Http\Controllers\TwoFactorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::view('/kebijakan-privasi', 'privacy')->name('privacy');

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
    ->middleware('auth')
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
// Portal Pencari Kerja (Employee): hanya untuk user dengan peran seeker/employee
Route::middleware(['auth', 'role:seeker,employee'])->group(function () {
    Route::get('/employee/dashboard', [EmployeeController::class, 'dashboard'])->name('employee.dashboard');
    Route::patch('/employee/profile', [EmployeeController::class, 'updateProfile'])->name('employee.profile.update');
    // Hapus akun beserta seluruh data lamaran dan file CV (hak penghapusan data pribadi)
    Route::delete('/employee/account', [EmployeeController::class, 'destroyAccount'])->middleware('throttle:5,1')->name('employee.account.destroy');
    // Alur ubah kata sandi: (1) sandi saat ini -> (2) verifikasi OTP -> (3) kata sandi baru
    Route::post('/employee/password/mulai', [EmployeeController::class, 'startPasswordChange'])->middleware('throttle:5,1')->name('employee.password.start');
    Route::get('/employee/password/verifikasi', [EmployeeController::class, 'showPasswordVerify'])->name('employee.password.verify');
    Route::post('/employee/password/verifikasi', [EmployeeController::class, 'verifyPasswordOtp'])->middleware('throttle:10,1')->name('employee.password.verify.attempt');
    Route::post('/employee/password/kirim-ulang', [EmployeeController::class, 'resendPasswordOtp'])->middleware('throttle:5,1')->name('employee.password.resend');
    Route::get('/employee/password/sandi-baru', [EmployeeController::class, 'showPasswordReset'])->name('employee.password.reset');
    Route::patch('/employee/password', [EmployeeController::class, 'updatePassword'])->middleware('throttle:10,1')->name('employee.password.update');
    Route::get('/employee/applications/{application}/cv', [EmployeeController::class, 'downloadCv'])->name('employee.applications.cv');
    Route::get('/loker/peta-data', [JobController::class, 'mapData'])->name('loker.map');
    Route::post('/loker/{jobPost}/apply', [EmployeeController::class, 'apply'])->name('loker.apply');

    // Member: sekali bayar lewat Midtrans
    Route::get('/member', [MembershipController::class, 'index'])->name('member.index');
    Route::post('/member/checkout', [MembershipController::class, 'checkout'])->middleware('throttle:10,1')->name('member.checkout');
    Route::get('/member/selesai', [MembershipController::class, 'finish'])->name('member.finish');
    Route::get('/member/bayar/{payment}', [MembershipController::class, 'payment'])->middleware('throttle:30,1')->name('member.payment');
    Route::get('/member/struk/{payment}', [MembershipController::class, 'receipt'])->name('member.receipt');

    // Pembuat CV ATS otomatis (khusus member)
    Route::middleware('member')->group(function () {
        Route::get('/employee/cv-builder', [CvBuilderController::class, 'show'])->name('employee.cv.builder');
        Route::post('/employee/cv-builder', [CvBuilderController::class, 'save'])->name('employee.cv.save');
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
    Route::view('/dashboard', 'hr.dashboard')->name('dashboard');
    Route::view('/lowongan-aktif', 'hr.lowongan-aktif')->name('lowongan');
    Route::view('/pelamar', 'hr.pelamar')->name('pelamar');
    Route::get('/pasang-lowongan', [HrJobController::class, 'create'])->name('pasang');
    Route::post('/pasang-lowongan', [HrJobController::class, 'store'])->name('pasang.store');

    // Ganti kata sandi (OTP email), alur sama dengan pencari kerja
    Route::get('/ganti-sandi', [HrPasswordController::class, 'show'])->name('ganti-sandi.show');
    Route::post('/ganti-sandi/mulai', [HrPasswordController::class, 'start'])->middleware('throttle:5,1')->name('ganti-sandi.start');
    Route::post('/ganti-sandi/verifikasi', [HrPasswordController::class, 'verify'])->middleware('throttle:10,1')->name('ganti-sandi.verify');
    Route::post('/ganti-sandi/kirim-ulang', [HrPasswordController::class, 'resend'])->middleware('throttle:5,1')->name('ganti-sandi.resend');
    Route::patch('/ganti-sandi', [HrPasswordController::class, 'update'])->middleware('throttle:10,1')->name('ganti-sandi.update');
});

// Notifikasi pembayaran dari server Midtrans: tanpa login, diverifikasi lewat tanda tangan.
Route::post('/midtrans/notification', [MembershipController::class, 'notification'])->name('midtrans.notification');

Route::get('/about', function () {
    return view('about');
})->name('about');
