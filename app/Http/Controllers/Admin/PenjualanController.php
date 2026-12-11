<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    // Daftar penjualan + cari (no. nota / nama / email pembeli) + filter tanggal
    public function index(Request $request)
    {
        $query = Penjualan::query()
            ->when($request->q, function ($query, $cari) {
                $nota = ltrim($cari, '#');

                $query->where(function ($w) use ($cari, $nota) {
                    if (ctype_digit($nota)) {
                        $w->orWhere('id', (int) $nota);
                    }
                    $w->orWhereHas('user', function ($u) use ($cari) {
                        $u->where('name', 'like', "%{$cari}%")
                          ->orWhere('email', 'like', "%{$cari}%");
                    });
                });
            })
            ->when($request->dari, fn ($q, $tgl) => $q->whereDate('created_at', '>=', $tgl))
            ->when($request->sampai, fn ($q, $tgl) => $q->whereDate('created_at', '<=', $tgl));

        // Total pendapatan mengikuti filter yang sedang aktif
        $totalPendapatan = (clone $query)->where('status', '!=', 'Dibatalkan')->sum('total_bayar');

        $penjualan = $query->with('user')
            ->withCount('details')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.penjualan.index', compact('penjualan', 'totalPendapatan'));
    }

    public function show(Penjualan $penjualan)
    {
        $penjualan->load(['user', 'details.paket']);

        return view('admin.penjualan.show', compact('penjualan'));
    }
}
