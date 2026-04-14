<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\transaksiController;
use App\Http\Controllers\pengembalianController;
use App\Http\Controllers\laporanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\userController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\riwayatController;
use App\Http\Middleware\PrevenBackHistory;
/*
|--------------------------------------------------------------------------
| Guest: Hanya bisa diakses sebelum login
|--------------------------------------------------------------------------
*/
Route::middleware(['guest', 'prevent-back'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| Auth: Hanya bisa diakses setelah login
|--------------------------------------------------------------------------
*/
// Ganti 'Cant-back' jadi 'Cantback' sesuai nama middleware kamu
Route::middleware(['auth', 'prevent-back'])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /* --- Alat --- */
    Route::get('alat/trash', [AlatController::class, 'trash'])->name('alat.trash');
    Route::get('alat/{id}/restore', [AlatController::class, 'restore'])->name('alat.restore');
    Route::delete('alat/{id}/force-delete', [AlatController::class, 'forceDelete'])->name('alat.forceDelete');
    Route::resource('alat', AlatController::class);

    /* --- Peminjaman & Transaksi --- */
    Route::get('/pinjam', [TransaksiController::class, 'create'])->name('pinjam.create');
    Route::post('/pinjam', [TransaksiController::class, 'store'])->name('pinjam.store');
    Route::get('/transaksi', [transaksiController::class, 'index'])->name('transaksi.index');
    Route::post('/transaksi/{id}/setuju', [TransaksiController::class, 'setuju'])->name('transaksi.setuju');
    Route::post('/transaksi/{id}/tolak', [TransaksiController::class, 'tolak'])->name('transaksi.tolak');

    /* --- Pengembalian --- */
    Route::post('/pengembalian/{id}', [pengembalianController::class, 'store'])->name('pengembalian.store');
    Route::post('/pengembalian/{id}/setuju', [pengembalianController::class, 'persetujuanPengembalian'])->name('pengembalian.setuju');

    /* --- Laporan & Log --- */
    Route::get('/laporan', [laporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [laporanController::class, 'exportPdf'])->name('laporan.pdf');
    Route::get('/riwayat', [riwayatController::class, 'index'])->name('riwayat.index');
    Route::get('/log', [LogController::class, 'index'])->name('log.index');

    /* --- Master Data --- */
    Route::resource('user', userController::class);
    Route::resource('kategori', KategoriController::class);
    Route::get('/katalog', [AlatController::class, 'user'])->name('user.alat');

    // Rute untuk melihat alat yang sedang dipinjam
Route::get('/petugas/dipinjam', [App\Http\Controllers\TransaksiController::class, 'dipinjam'])->name('petugas.dipinjam');

// Rute untuk melihat alat yang terlambat
Route::get('/petugas/terlambat', [App\Http\Controllers\TransaksiController::class, 'terlambat'])->name('petugas.terlambat');
});

Route::post('/pengembalian/{id}/setuju', [App\Http\Controllers\TransaksiController::class, 'terimaPengembalian'])->name('pengembalian.setuju');
