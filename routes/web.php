<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengelolaController;
use App\Http\Controllers\UmkmController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik (Pembeli & Konsumen)
|--------------------------------------------------------------------------
*/
Route::get('/', [UmkmController::class, 'index'])->name('home');
Route::get('/produk/{id}', [UmkmController::class, 'show'])->whereNumber('id')->name('produk');
Route::post('/produk/{id}/pesan', [UmkmController::class, 'storeOrder'])->whereNumber('id')->name('pesanan.store');
Route::get('/pesanan/{kode}', [UmkmController::class, 'showOrder'])->name('pesanan.show');
Route::get('/sitemap.xml', [UmkmController::class, 'sitemap'])->name('sitemap');

/*
|--------------------------------------------------------------------------
| Autentikasi Pengelola (Pemilik Toko & Admin)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Panel Pengelola (Database-backed CRUD & Manajemen Pesanan)
|--------------------------------------------------------------------------
*/
Route::prefix('pengelola')->name('pengelola.')->group(function () {
    Route::get('/', [PengelolaController::class, 'index'])->name('index');

    // CRUD Produk
    Route::get('/produk/tambah', [PengelolaController::class, 'create'])->name('produk.create');
    Route::post('/produk', [PengelolaController::class, 'store'])->name('produk.store');
    Route::get('/produk/{id}/edit', [PengelolaController::class, 'edit'])->whereNumber('id')->name('produk.edit');
    Route::put('/produk/{id}', [PengelolaController::class, 'update'])->whereNumber('id')->name('produk.update');
    Route::delete('/produk/{id}', [PengelolaController::class, 'destroy'])->whereNumber('id')->name('produk.destroy');

    // Pesanan Masuk
    Route::get('/pesanan', [PengelolaController::class, 'orders'])->name('pesanan');
    Route::put('/pesanan/{id}/status', [PengelolaController::class, 'updateOrderStatus'])->whereNumber('id')->name('pesanan.status');

    // Metode Pembayaran (Admin)
    Route::get('/pembayaran', [PengelolaController::class, 'editPembayaran'])->name('pembayaran');
    Route::put('/pembayaran', [PengelolaController::class, 'updatePembayaran'])->name('pembayaran.update');
});
