<?php

use App\Http\Controllers\AuthController;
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

Route::get('/loker', [JobController::class, 'index'])
    ->middleware('auth')
    ->name('loker');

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
    Route::view('/pasang-lowongan', 'hr.pasang-lowongan')->name('pasang');
});

Route::get('/about', function () {
    return view('about');
})->name('about');