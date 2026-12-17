<?php

use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EksemplarController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\Anggota\PinjamanSayaController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\RiwayatController;
use Illuminate\Support\Facades\Route;

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'form'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1');
});
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    // Halaman pertama setelah login: admin ke Dashboard, anggota ke Pinjaman Saya
    Route::get('/', function () {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('pinjaman-saya.index');
    })->name('home');

    // Modul Katalog Buku (admin dan anggota)
    Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
    Route::get('/katalog/{buku}', [KatalogController::class, 'show'])->name('katalog.show');

    // Modul Riwayat Peminjaman (admin: semua, anggota: milik sendiri)
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');

    // Anggota
    Route::middleware('role:user')->group(function () {
        Route::get('/pinjaman-saya', [PinjamanSayaController::class, 'index'])->name('pinjaman-saya.index');
        Route::post('/pinjaman-saya/{peminjaman}/perpanjang', [PinjamanSayaController::class, 'perpanjang'])
            ->name('pinjaman-saya.perpanjang');
    });

    // Admin
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('kategori', KategoriController::class)->except('show')
            ->parameters(['kategori' => 'kategori']);
        Route::resource('buku', BukuController::class)->parameters(['buku' => 'buku']);

        Route::get('/eksemplar/label', [EksemplarController::class, 'label'])->name('eksemplar.label');
        Route::resource('eksemplar', EksemplarController::class)->except('show')
            ->parameters(['eksemplar' => 'eksemplar']);

        Route::get('/peminjaman/info-anggota/{user}', [PeminjamanController::class, 'infoAnggota'])
            ->name('peminjaman.info-anggota');
        Route::get('/peminjaman/cek-eksemplar', [PeminjamanController::class, 'cekEksemplar'])
            ->name('peminjaman.cek-eksemplar');
        Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::get('/peminjaman/tambah', [PeminjamanController::class, 'create'])->name('peminjaman.create');
        Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
        Route::post('/peminjaman/{peminjaman}/kembalikan', [PeminjamanController::class, 'kembalikan'])
            ->name('peminjaman.kembalikan');
        Route::post('/peminjaman/{peminjaman}/lunas', [PeminjamanController::class, 'lunas'])
            ->name('peminjaman.lunas');
        Route::post('/peminjaman/{peminjaman}/perpanjang', [PeminjamanController::class, 'perpanjang'])
            ->name('peminjaman.perpanjang');

        Route::resource('member', MemberController::class)->except('show')
            ->parameters(['member' => 'member']);
    });
});
