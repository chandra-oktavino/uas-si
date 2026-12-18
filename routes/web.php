<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin & kasir
    Route::resource('pelanggan', PelangganController::class)->except('show');
    Route::resource('penjualan', PenjualanController::class)->only(['index', 'create', 'store', 'show']);

    // Khusus admin
    Route::middleware(RoleMiddleware::class . ':admin')->group(function () {
        Route::delete('/penjualan/{id}', [PenjualanController::class, 'destroy'])->name('penjualan.destroy');
        Route::resource('kategori', KategoriController::class)->except('show');
        Route::resource('produk', ProdukController::class)->except('show');
        Route::resource('users', UserController::class)->except('show');
    });
});
