<?php

namespace App\Http\Controllers;

use App\Models\Komputer;
use App\Models\Paket;
use App\Models\TipePc;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        $tipePc = TipePc::orderBy('nama_tipe_pc')->get();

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
