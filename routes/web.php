<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::resource('/kategori', KategoriController::class);

    Route::resource('/barang', BarangController::class);

    Route::resource('/peminjaman', PeminjamanController::class);

    Route::get(
        '/peminjaman/{id}/kembali',
        [PeminjamanController::class, 'updateStatus']
    );

    Route::get(
        '/pengembalian',
        [PengembalianController::class, 'index']
    )->name('pengembalian.index');

});