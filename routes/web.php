<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PeminjamanController;

/*
|--------------------------------------------------------------------------
| AUTH (LOGIN PROJECT)
|--------------------------------------------------------------------------
*/

// halaman pertama buka web → login project
Route::get('/', function () {
    return view('login');
})->name('login');

// login
Route::post('/login-proses', [AuthController::class, 'login'])->name('login.proses');

// logout
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| AREA ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->group(function () {

    // dashboard admin
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');

    // DATA BARANG
    Route::get('/barang', [BarangController::class, 'index'])->name('barang');
    Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create');
    Route::post('/barang/store', [BarangController::class, 'store'])->name('barang.store');
    Route::get('/barang/edit/{id}', [BarangController::class, 'edit'])->name('barang.edit');
    Route::post('/barang/update/{id}', [BarangController::class, 'update'])->name('barang.update');
    Route::get('/barang/delete/{id}', [BarangController::class, 'delete'])->name('barang.delete');

    // DATA USER (GURU)
    Route::get('/user', [UserController::class, 'index'])->name('user');
    Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
    Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
    Route::get('/user/delete/{id}', [UserController::class, 'delete'])->name('user.delete');

    // VERIFIKASI PEMINJAMAN & PENGEMBALIAN
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman');
    Route::get('/verifikasi/{id}', [PeminjamanController::class, 'verifikasi'])->name('verifikasi');
    Route::get('/kembali/{id}', [PeminjamanController::class, 'kembali'])->name('kembali');

    // LAPORAN
    Route::get('/laporan', [PeminjamanController::class, 'laporan'])->name('laporan');
});


/*
|--------------------------------------------------------------------------
| AREA GURU / USER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('guru')->group(function () {

    // dashboard guru
    Route::get('/dashboard', [DashboardController::class, 'guru'])->name('guru.dashboard');

    // PINJAM BARANG
    Route::get('/pinjam', [PeminjamanController::class, 'formPinjam'])->name('guru.pinjam');
    Route::post('/pinjam/store', [PeminjamanController::class, 'storePinjam'])->name('guru.pinjam.store');

    // RIWAYAT PEMINJAMAN
    Route::get('/riwayat', [PeminjamanController::class, 'riwayat'])->name('guru.riwayat');
});