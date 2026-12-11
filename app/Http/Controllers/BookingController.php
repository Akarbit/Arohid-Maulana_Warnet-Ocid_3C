<?php

namespace App\Http\Controllers;

use App\Models\Komputer;
use App\Models\Paket;
use App\Models\TipePc;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Form booking bertahap:
     * 1) pilih tipe PC (GET ?tipe=)  2) pilih PC  3) pilih paket  4) jam datang.
     * Langkah 2-4 baru muncul setelah tipe dipilih.
     */
    public function create(Request $request)
    {
        $tipePc = TipePc::orderBy('nama_tipe_pc')->get();

        // Datang dari tombol "Booking Paket Ini": tipe PC ikut paket yang dipilih
        $paketDipilih = $request->paket ? Paket::find($request->paket) : null;
        $tipeId = $request->tipe ?: $paketDipilih?->tipe_pc_id;

        $komputer = collect();
        $paket = collect();

        if ($tipeId) {
            $komputer = Komputer::where('tipe_pc_id', $tipeId)
                ->where('status', '!=', 'rusak')
                ->orderBy('nama_pc')
                ->get();

            $paket = Paket::where('tipe_pc_id', $tipeId)
                ->where('stok', '>', 0)
                ->orderBy('durasi_jam')
                ->get();
        }

        return view('user.booking', compact('tipePc', 'tipeId', 'komputer', 'paket', 'paketDipilih'));
    }
}
