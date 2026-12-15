<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        $online = Penjualan::query()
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
            ->when($request->sampai, fn ($q, $tgl) => $q->whereDate('created_at', '<=', $tgl))
            ->with('user')
            ->withCount('details')
            ->get();

        $langsung = Penyewaan::with(['pelanggan', 'komputer'])
            ->when($request->q, function ($query, $cari) {
                $query->whereHas('pelanggan', function ($p) use ($cari) {
                    $p->where('nama', 'like', "%{$cari}%")
                      ->orWhere('no_hp', 'like', "%{$cari}%");
                });
            })
            ->when($request->dari, fn ($q, $tgl) => $q->whereDate('waktu_mulai', '>=', $tgl))
            ->when($request->sampai, fn ($q, $tgl) => $q->whereDate('waktu_mulai', '<=', $tgl))
            ->get();

        $baris = collect();

        foreach ($online as $p) {
            $baris->push((object) [
                'kode'    => '#' . $p->id,
                'jenis'   => 'online',
                'pembeli' => $p->user->name ?? '-',
                'kontak'  => $p->user->email ?? '-',
                'item'    => $p->details_count,
                'total'   => $p->total_bayar,
                'status'  => $p->status,
                'waktu'   => $p->created_at,
                'url'     => route('admin.penjualan.show', $p),
            ]);
        }

        foreach ($langsung as $s) {
            $baris->push((object) [
                'kode'    => 'S-' . $s->id,
                'jenis'   => 'langsung',
                'pembeli' => $s->pelanggan->nama ?? '-',
                'kontak'  => $s->pelanggan->no_hp ?? '-',
                'item'    => '1 (' . $s->komputer->nama_pc . ', ' . $s->durasi_jam . ' jam)',
                'total'   => $s->total_biaya,
                'status'  => $s->status === 'berjalan' ? 'Berjalan' : 'Lunas',
                'waktu'   => $s->waktu_mulai,
                'url'     => null,
            ]);
        }

        $totalPendapatan = $online->where('status', '!=', 'Dibatalkan')->sum('total_bayar')
            + $langsung->sum('total_biaya');

        $baris = $baris->sortByDesc(fn ($r) => $r->waktu->timestamp)->values();

        $halaman = (int) $request->query('page', 1);
        $penjualan = new LengthAwarePaginator(
            $baris->forPage($halaman, 10)->values(),
            $baris->count(),
            10,
            $halaman,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.penjualan.index', compact('penjualan', 'totalPendapatan'));
    }

    public function show(Penjualan $penjualan)
    {
        $penjualan->load(['user', 'details.paket']);

        return view('admin.penjualan.show', compact('penjualan'));
    }
}
