<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\TipePc;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Halaman utama pengunjung
    public function beranda()
    {
        $paketPilihan = Paket::with('tipePc')
            ->where('stok', '>', 0)
            ->latest()
            ->take(3)
            ->get();

        $tipePc = TipePc::withCount('komputer')->orderBy('nama_tipe_pc')->get();

        return view('user.beranda', compact('paketPilihan', 'tipePc'));
    }

    // Katalog paket + pencarian (?q=) + filter tipe (?tipe=) + pagination
    public function katalog(Request $request)
    {
        $paket = Paket::with('tipePc')
            ->when($request->q, fn ($query, $cari) => $query->where('nama_paket', 'like', "%{$cari}%"))
            ->when($request->tipe, fn ($query, $tipe) => $query->where('tipe_pc_id', $tipe))
            ->orderBy('nama_paket')
            ->paginate(9)
            ->withQueryString();

        $tipePc = TipePc::orderBy('nama_tipe_pc')->get();

        return view('user.katalog', compact('paket', 'tipePc'));
    }
}
