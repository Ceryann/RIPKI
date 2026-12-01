<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\JobController;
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

Route::middleware(['auth', 'role:seeker,employee'])->group(function () {
    Route::get('/employee/dashboard', [EmployeeController::class, 'dashboard'])->name('employee.dashboard');
    Route::patch('/employee/profile', [EmployeeController::class, 'updateProfile'])->name('employee.profile.update');
    Route::patch('/employee/password', [EmployeeController::class, 'updatePassword'])->name('employee.password.update');
    Route::get('/employee/applications/{application}/cv', [EmployeeController::class, 'downloadCv'])->name('employee.applications.cv');
    Route::post('/loker/{jobPost}/apply', [EmployeeController::class, 'apply'])->name('loker.apply');
});

// Sementara: akan diganti view dan controller asli
Route::get('/hr/dashboard', function () {
    return 'Dashboard HR (sementara)';
})->middleware(['auth', 'role:employer'])->name('hr.dashboard');