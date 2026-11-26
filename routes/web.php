<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Sementara: akan diganti view dan controller asli
Route::get('/loker', function () {
    return 'Halaman loker (sementara)';
})->name('loker');

Route::get('/hr/dashboard', function () {
    return 'Dashboard HR (sementara)';
})->middleware(['auth', 'role:employer'])->name('hr.dashboard');