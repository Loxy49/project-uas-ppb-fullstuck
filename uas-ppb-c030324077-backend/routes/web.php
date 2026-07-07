<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PemesananController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Customer\AuthController as CustomerAuthController;
use App\Http\Controllers\Customer\RiwayatController;
use App\Http\Controllers\PemesananPublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik - form Pesan Produk (boleh tanpa login / boleh login)
|--------------------------------------------------------------------------
*/
Route::get('/', [PemesananPublicController::class, 'create'])->name('pemesanan.create');
Route::post('/pesan', [PemesananPublicController::class, 'store'])->name('pemesanan.store');
Route::get('/pesan/{pemesanan}/sukses', [PemesananPublicController::class, 'success'])->name('pemesanan.success');

/*
|--------------------------------------------------------------------------
| Pelanggan - Daftar akun & Login (opsional, tidak wajib untuk memesan)
|--------------------------------------------------------------------------
*/
Route::prefix('akun')->name('customer.')->group(function () {
    Route::get('/daftar', [CustomerAuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [CustomerAuthController::class, 'register']);
    Route::get('/masuk', [CustomerAuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [CustomerAuthController::class, 'login']);
    Route::post('/keluar', [CustomerAuthController::class, 'logout'])->name('logout');

    Route::middleware('auth')->group(function () {
        Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat');
    });
});

/*
|--------------------------------------------------------------------------
| Admin - Login & halaman terproteksi (khusus role admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login']);
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('produk', ProdukController::class)->except(['show']);

        Route::get('/pemesanan', [PemesananController::class, 'index'])->name('pemesanan.index');
        Route::get('/pemesanan/{pemesanan}', [PemesananController::class, 'show'])->name('pemesanan.show');
        Route::patch('/pemesanan/{pemesanan}/status', [PemesananController::class, 'updateStatus'])->name('pemesanan.updateStatus');
    });
});
