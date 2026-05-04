<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;

// Route untuk guest (belum login)
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [UserController::class, 'showLogin'])->name('login');
    Route::post('/login', [UserController::class, 'login'])->name('login.store');
});

// Route untuk authenticated user
Route::middleware(['auth'])->group(function () {
    // Logout
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');

    // Route untuk Data Peminjaman (siswa only)
    Route::get('/data-peminjaman', [LoanController::class, 'dataPeminjaman'])->name('loans.data-peminjaman');

    // Routes yang hanya bisa diakses oleh admin (siswa akan di-redirect)
    Route::middleware(['siswa'])->group(function () {
        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Resource routes untuk Items
        Route::resource('items', ItemController::class);
        
        // Resource routes untuk Loans
        Route::resource('loans', LoanController::class);

        // Route khusus untuk pengembalian
        Route::post('/loans/{id}/return', [LoanController::class, 'return'])->name('loans.return');
    });
});

// Route untuk admin only
Route::middleware(['auth', 'admin'])->group(function () {
    // User management
    Route::resource('users', UserController::class);
});
