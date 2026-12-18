<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PermintaanController;
use App\Http\Controllers\StokMasukController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin Gudang only
    Route::middleware('role:' . User::ROLE_ADMIN_GUDANG)->group(function () {
        Route::resource('units', UnitController::class)->except(['show', 'create']);
        Route::resource('kategoris', KategoriController::class)->except(['show', 'create']);
        Route::resource('barangs', BarangController::class)->except(['show']);
        Route::patch('barangs/{barang}/toggle-aktif', [BarangController::class, 'toggleAktif'])->name('barangs.toggle-aktif');
        Route::resource('users', UserController::class)->except(['show']);

        Route::get('stok-masuk', [StokMasukController::class, 'index'])->name('stok-masuk.index');
        Route::post('stok-masuk', [StokMasukController::class, 'store'])->name('stok-masuk.store');

        Route::get('laporan/mutasi', [LaporanController::class, 'mutasi'])->name('laporan.mutasi');
        Route::patch('permintaans/{permintaan}/handover', [PermintaanController::class, 'handover'])->name('permintaans.handover');
    });

    // Admin Gudang & Kepala Bagian
    Route::middleware('role:' . User::ROLE_ADMIN_GUDANG . ',' . User::ROLE_KEPALA_BAGIAN)->group(function () {
        Route::get('laporan/stok', [LaporanController::class, 'stok'])->name('laporan.stok');
    });

    // Kepala Bagian only
    Route::middleware('role:' . User::ROLE_KEPALA_BAGIAN)->group(function () {
        Route::patch('permintaans/{permintaan}/approve', [PermintaanController::class, 'approve'])->name('permintaans.approve');
        Route::patch('permintaans/{permintaan}/reject', [PermintaanController::class, 'reject'])->name('permintaans.reject');
    });

    // Staf Unit only
    Route::middleware('role:' . User::ROLE_STAF_UNIT)->group(function () {
        Route::get('permintaans/create', [PermintaanController::class, 'create'])->name('permintaans.create');
        Route::post('permintaans', [PermintaanController::class, 'store'])->name('permintaans.store');
        Route::patch('permintaans/{permintaan}/cancel', [PermintaanController::class, 'cancel'])->name('permintaans.cancel');
    });

    // Permintaan shared index & show (with per-unit scoping inside controller)
    Route::get('permintaans', [PermintaanController::class, 'index'])->name('permintaans.index');
    Route::get('permintaans/{permintaan}', [PermintaanController::class, 'show'])->name('permintaans.show');
});
