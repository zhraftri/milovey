<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

/* ===== WELCOME ===== */
Route::get('/', function () {
    if (auth()->check()) {
        return match (auth()->user()->role) {
            'siswa' => redirect()->route('dashboard.siswa'),
            'admin' => redirect()->route('dashboard.admin'),
            'super_admin' => redirect()->route('dashboard.super'),
        };
    }

    return view('welcome');
});

Route::get('/login', function () {
    return view('pages.auth.login');
});

/* ===== Route Homepage ===== */
Route::middleware('guest')->group(function () {
    Route::get('/login-siswa', [AuthController::class, 'showLoginSiswa']);
    Route::post('/login-siswa', [AuthController::class, 'loginSiswa']);

    Route::get('/login-admin', [AuthController::class, 'showLoginAdmin']);
    Route::post('/login-admin', [AuthController::class, 'loginAdmin']);

    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register']);
});

/* ===== SISWA ===== */
Route::middleware(['auth', 'role:siswa'])->get(
    '/dashboard-siswa',
    [DashboardController::class, 'siswa']
)->name('dashboard.siswa');

/* ===== ADMIN ===== */
Route::middleware(['auth', 'role:admin'])->get(
    '/dashboard-admin',
    [DashboardController::class, 'admin']
)->name('dashboard.admin');

Route::resource('books', App\Http\Controllers\BookController::class)->middleware(['auth', 'role:admin']);

/* ===== SUPER ADMIN ===== */
Route::middleware(['auth', 'role:super_admin'])->get(
    '/dashboard-super',
    [DashboardController::class, 'superAdmin']
)->name('dashboard.super');

Route::post('/logout', [AuthController::class, 'logout']);

require __DIR__.'/settings.php';