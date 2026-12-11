<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KomputerController;
use App\Http\Controllers\Admin\PaketController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\PenjualanController;
use App\Http\Controllers\Admin\PenyewaanController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| POV PENGUNJUNG (publik: tamu, user, admin boleh melihat)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'beranda'])->name('beranda');
Route::get('/paket', [HomeController::class, 'katalog'])->name('paket.katalog');

/*
| Route "resepsionis": semua redirect setelah login/register menuju ke sini,
| lalu dibelokkan sesuai role (admin -> dashboard admin, user -> beranda).
*/
Route::get('/dashboard', function () {
    return Auth::user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('beranda');
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| POV PENGUNJUNG (wajib login + role user): keranjang, checkout, pesanan
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:user'])->group(function () {
    // Form booking bertahap: tipe PC -> komputer -> paket -> jam datang
    Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');

    // Keranjang berisi item booking
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
    Route::delete('/keranjang/{kunci}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');

    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Booking saya + nota
    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{penjualan}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::patch('/pesanan/booking/{booking}/batal', [PesananController::class, 'batal'])->name('pesanan.batal');
});

/*
|--------------------------------------------------------------------------
| POV ADMIN (wajib login + role admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('komputer', KomputerController::class);
    Route::resource('pelanggan', PelangganController::class)->except('show');

    // Master data: tipe PC diisi lewat seeder (Reguler, VIP, Gaming Pro)
    Route::resource('paket', PaketController::class)->except('show');

    // Transaksi
    Route::resource('penyewaan', PenyewaanController::class)->only(['index', 'store']);
    Route::patch('penyewaan/{penyewaan}/selesai', [PenyewaanController::class, 'selesai'])->name('penyewaan.selesai');

    // Booking dari pengunjung: admin mengaktifkan sesi saat user datang
    Route::get('booking', [AdminBookingController::class, 'index'])->name('booking.index');
    Route::patch('booking/{booking}/aktifkan', [AdminBookingController::class, 'aktifkan'])->name('booking.aktifkan');
    Route::patch('booking/{booking}/selesai', [AdminBookingController::class, 'selesai'])->name('booking.selesai');
    Route::patch('booking/{booking}/batal', [AdminBookingController::class, 'batal'])->name('booking.batal');

    // Transaksi penjualan (hasil checkout pengunjung)
    Route::resource('penjualan', PenjualanController::class)->only(['index', 'show']);
});

/*
|--------------------------------------------------------------------------
| PROFIL (semua yang sudah login: admin & user)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
