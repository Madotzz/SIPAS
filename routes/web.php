<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AsetController;
use App\Http\Controllers\KategoriAsetController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PengaturanController;
use App\Models\Aset;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Aset - semua role bisa lihat
    Route::get('/aset', [AsetController::class, 'index'])->name('aset.index');
    Route::get('/aset/{aset}', [AsetController::class, 'show'])
        ->name('aset.show')
        ->whereNumber('aset');

    // Peminjaman (Create & Store) - SEMUA ROLE BISA AKSES
    Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');

    // Aset - hanya admin & pengelola
    Route::middleware('role:admin,pengelola_aset')->group(function () {
        Route::get('/aset/create', [AsetController::class, 'create'])->name('aset.create');
        Route::post('/aset', [AsetController::class, 'store'])->name('aset.store');
        Route::get('/aset/{aset}/edit', [AsetController::class, 'edit'])->name('aset.edit');
        Route::put('/aset/{aset}', [AsetController::class, 'update'])->name('aset.update');
        Route::delete('/aset/{aset}', [AsetController::class, 'destroy'])->name('aset.destroy');

        // Kategori
        Route::get('/kategori-aset', [KategoriAsetController::class, 'index'])->name('kategori.index');
        Route::post('/kategori-aset', [KategoriAsetController::class, 'store'])->name('kategori.store');
        Route::put('/kategori-aset/{kategori}', [KategoriAsetController::class, 'update'])->name('kategori.update');
        Route::delete('/kategori-aset/{kategori}', [KategoriAsetController::class, 'destroy'])->name('kategori.destroy');

        // Peminjaman (Hanya view & batalkan untuk Admin/Pengelola)
        Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'show'])->name('peminjaman.show');
        Route::patch('/peminjaman/{peminjaman}/batalkan', [PeminjamanController::class, 'batalkan'])->name('peminjaman.batalkan');

        // Pengembalian
        Route::get('/pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');
        Route::get('/pengembalian/create', [PengembalianController::class, 'create'])->name('pengembalian.create');
        Route::post('/pengembalian', [PengembalianController::class, 'store'])->name('pengembalian.store');
        Route::get('/pengembalian/{pengembalian}', [PengembalianController::class, 'show'])->name('pengembalian.show');

        // Laporan
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/aset', [LaporanController::class, 'aset'])->name('laporan.aset');
        Route::get('/laporan/peminjaman', [LaporanController::class, 'peminjaman'])->name('laporan.peminjaman');
    });

    // Hanya admin
    Route::middleware('role:admin')->group(function () {
        Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
        Route::get('/pengguna/create', [PenggunaController::class, 'create'])->name('pengguna.create');
        Route::post('/pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
        Route::get('/pengguna/{pengguna}/edit', [PenggunaController::class, 'edit'])->name('pengguna.edit');
        Route::put('/pengguna/{pengguna}', [PenggunaController::class, 'update'])->name('pengguna.update');
        Route::delete('/pengguna/{pengguna}', [PenggunaController::class, 'destroy'])->name('pengguna.destroy');

        Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::post('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
    });
});

require __DIR__ . '/auth.php';