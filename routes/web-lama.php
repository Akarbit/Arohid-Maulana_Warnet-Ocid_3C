<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KomputerController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\PenyewaanController;

// Langsung arahkan alamat utama (/) ke dashboard admin
Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('komputer', KomputerController::class);
    // Pelanggan hanya punya 3 kolom & semuanya sudah tampil di tabel, jadi 'show' dicoret
    Route::resource('pelanggan', PelangganController::class)->except('show');

    // Penyewaan: daftar + form mulai (index, store) dan tombol Selesai
    Route::resource('penyewaan', PenyewaanController::class)->only(['index', 'store']);
    Route::patch('penyewaan/{penyewaan}/selesai', [PenyewaanController::class, 'selesai'])->name('penyewaan.selesai');
});
