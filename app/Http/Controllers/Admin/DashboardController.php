<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Komputer;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\Penyewaan;
use App\Models\TipePc;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKomputer     = Komputer::count();
        $pcTersedia        = Komputer::where('status', 'tersedia')->count();
        $totalTipe         = TipePc::count();
        $totalPaket        = Paket::count();
        $totalPelanggan    = Pelanggan::count();
        $penyewaanBerjalan = Penyewaan::where('status', 'berjalan')->count();

        $bookingMenunggu = Booking::where('status', 'menunggu')->count();
        $bookingBerjalan = Booking::where('status', 'berjalan')->count();

        $sah = Penjualan::where('status', '!=', 'Dibatalkan');

        $totalPenjualan     = (clone $sah)->count() + Penyewaan::count();
        $pendapatan         = (int) (clone $sah)->sum('total_bayar') + (int) Penyewaan::sum('total_biaya');
        $pendapatanBulanIni = (int) (clone $sah)->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('total_bayar')
            + (int) Penyewaan::whereYear('waktu_mulai', now()->year)
                ->whereMonth('waktu_mulai', now()->month)
                ->sum('total_biaya');

        $stokMenipis = Paket::where('stok', '<=', 5)->orderBy('stok')->take(5)->get();

        $penjualanTerbaru = Penjualan::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalKomputer', 'pcTersedia', 'totalTipe', 'totalPaket', 'totalPelanggan',
            'penyewaanBerjalan', 'bookingMenunggu', 'bookingBerjalan', 'totalPenjualan',
            'pendapatan', 'pendapatanBulanIni', 'stokMenipis', 'penjualanTerbaru'
        ));
    }
}
