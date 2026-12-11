<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KamarController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\ReservasiController as AdminReservasiController;
use App\Http\Controllers\Admin\TipeKamarController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservasiController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ===== POV USER (terbuka untuk umum) ===== //
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');
Route::get('/kamar', [HomeController::class, 'katalogKamar'])->name('user.katalog-kamar');
Route::get('/kamar/{kamar}', [HomeController::class, 'detailKamar'])->name('user.detail-kamar');

// ===== PENGARAH SETELAH LOGIN / REGISTER ===== //
Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.beranda');
})->middleware('auth')->name('dashboard');

// ===== PROFIL (semua yang sudah login) ===== //
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== POV USER (wajib login DAN role user): keranjang, checkout, riwayat ===== //
Route::name('user.')->middleware(['auth', 'role:user'])->group(function () {
    // Keranjang disimpan di SESSION
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang/{kamar}', [KeranjangController::class, 'store'])->name('keranjang.store');
    Route::patch('/keranjang/{kamar}', [KeranjangController::class, 'update'])->name('keranjang.update');
    Route::delete('/keranjang/{kamar}', [KeranjangController::class, 'destroy'])->name('keranjang.destroy');

    // Checkout = membuat reservasi + mengurangi stok kamar
    Route::get('/checkout', [ReservasiController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [ReservasiController::class, 'store'])->name('checkout.store');

    // Riwayat reservasi milik user yang login
    Route::get('/reservasi-saya', [ReservasiController::class, 'index'])->name('reservasi.index');
    Route::get('/reservasi-saya/{reservasi}', [ReservasiController::class, 'show'])->name('reservasi.show');
    Route::patch('/reservasi-saya/{reservasi}/batal', [ReservasiController::class, 'batal'])->name('reservasi.batal');
});

// ===== POV ADMIN (wajib login DAN role admin) ===== //
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD (index, create, store, show, edit, update, destroy)
    Route::resource('kamar', KamarController::class);
    Route::resource('tipe-kamar', TipeKamarController::class)->except('show');

    // Transaksi reservasi: daftar + detail + ubah status
    Route::resource('reservasi', AdminReservasiController::class)->only(['index', 'show']);
    Route::patch('reservasi/{reservasi}/status', [AdminReservasiController::class, 'status'])->name('reservasi.status');

    Route::get('pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
});

// ===== ROUTE LOGIN, REGISTER, LOGOUT, LUPA PASSWORD (dari Breeze) ===== //
require __DIR__.'/auth.php';
