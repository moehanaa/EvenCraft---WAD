<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketCategoryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - EventCraft (Laravel 11)
| Modul Kategori Tiket & Benefit (Individu C)
|--------------------------------------------------------------------------
*/

// Redirect Halaman Utama
Route::get('/', function () {
    return auth()->check() ? redirect()->route('tickets.index') : redirect()->route('login');
});

// =========================================================================
// 1. RUTE AUTENTIKASI (Khusus Guest / Belum Login)
// =========================================================================
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    // Register / Buat Akun Baru
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// =========================================================================
// 2. RUTE LOGOUT (Khusus Pengguna yang Sedang Login)
// =========================================================================
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// =========================================================================
// 3. RUTE MODUL TIKET & PENGATURAN AKUN (Wajib Login / Protected by Auth)
// =========================================================================
Route::middleware('auth')->group(function () {
    // Pengaturan Akun: Ganti Email & Password
    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    // Hak Akses: Admin & Role Ke-2 (Staff) bisa Lihat (Read), Tambah (Create), dan Ubah (Update)
    Route::resource('tickets', TicketCategoryController::class)->except(['destroy']);

    // Hak Akses Khusus: HANYA ADMIN yang Boleh Menghapus Data (Delete) via Role Middleware
    Route::delete('tickets/{ticket}', [TicketCategoryController::class, 'destroy'])
        ->name('tickets.destroy')
        ->middleware('role:admin');
});

// Endpoint API untuk praktikum deployment
Route::get('/api/ticket_categories', function () {
    return \App\Models\TicketCategory::all();
});
