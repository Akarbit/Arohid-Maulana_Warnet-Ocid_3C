<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\TipePc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function beranda()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('paket.katalog');
        }

        $tipePc = TipePc::orderBy('nama_tipe_pc')->get();

        return view('user.beranda', compact('tipePc'));
    }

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
