<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PemesananApiController;
use App\Http\Controllers\Api\ProdukApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public API - dapat diakses tanpa login (dipakai Flutter untuk pelanggan/tamu)
|--------------------------------------------------------------------------
*/
Route::get('/produk', [ProdukApiController::class, 'index']);
Route::post('/pemesanan', [PemesananApiController::class, 'store']);

/*
|--------------------------------------------------------------------------
| Auth - dipakai admin & pelanggan dari aplikasi Flutter
|--------------------------------------------------------------------------
*/
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

/*
|--------------------------------------------------------------------------
| Protected API - butuh token Sanctum (admin & pelanggan)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::patch('/me', [AuthController::class, 'updateProfile']);

    // Riwayat pesanan milik pelanggan yang sedang login
    Route::get('/pemesanan/riwayat', [PemesananApiController::class, 'riwayat']);
});

/*
|--------------------------------------------------------------------------
| Protected API - khusus Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::get('/pemesanan', [PemesananApiController::class, 'index']);
    Route::patch('/pemesanan/{pemesanan}/status', [PemesananApiController::class, 'updateStatus']);
});
