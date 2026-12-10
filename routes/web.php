<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\HrJobController;
use App\Http\Controllers\JobController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Login / daftar dengan akun Google (OAuth)
Route::middleware('guest')->group(function () {
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');
});

Route::get('/loker', [JobController::class, 'index'])
    ->middleware('auth')
    ->name('loker');

// Portal Pencari Kerja (Employee): hanya untuk user dengan peran seeker/employee
Route::middleware(['auth', 'role:seeker,employee'])->group(function () {
    Route::get('/employee/dashboard', [EmployeeController::class, 'dashboard'])->name('employee.dashboard');
    Route::patch('/employee/profile', [EmployeeController::class, 'updateProfile'])->name('employee.profile.update');
    Route::patch('/employee/password', [EmployeeController::class, 'updatePassword'])->name('employee.password.update');
    Route::get('/employee/applications/{application}/cv', [EmployeeController::class, 'downloadCv'])->name('employee.applications.cv');
    Route::post('/loker/{jobPost}/apply', [EmployeeController::class, 'apply'])->name('loker.apply');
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
});

Route::get('/about', function () {
    return view('about');
})->name('about');
