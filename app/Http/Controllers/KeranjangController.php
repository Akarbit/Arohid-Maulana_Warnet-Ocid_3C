<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Komputer;
use App\Models\Paket;
use App\Support\Keranjang;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class KeranjangController extends Controller
{
    public function index()
    {
        $items = Keranjang::items();
        $total = $items->sum('harga');

        $booking = Booking::with(['komputer.tipePc', 'paket'])
            ->where('user_id', Auth::id())
            ->orderByDesc('waktu_datang')
            ->paginate(5);

        return view('user.keranjang', compact('items', 'total', 'booking'));
    }

    public function tambah(Request $request)
    {
        $data = $request->validate([
            'komputer_id'  => 'required|exists:komputer,id',
            'paket_id'     => 'required|exists:paket,id',
            'waktu_datang' => 'required|date|after:now|before:' . now()->addDays(7)->toDateTimeString(),
        ], [
            'required' => ':attribute wajib dipilih.',
            'exists'   => ':attribute yang dipilih tidak valid.',
            'date'     => ':attribute tidak valid.',
            'after'    => ':attribute harus setelah waktu sekarang.',
            'before'   => ':attribute maksimal 7 hari dari sekarang.',
        ], [
            'komputer_id'  => 'Komputer',
            'paket_id'     => 'Paket',
            'waktu_datang' => 'Jam kedatangan',
        ]);

        $komputer = Komputer::findOrFail($data['komputer_id']);
        $paket    = Paket::findOrFail($data['paket_id']);
        $awal     = Carbon::parse($data['waktu_datang']);
        $akhir    = $awal->copy()->addHours($paket->durasi_jam);

        if ($komputer->status === 'rusak') {
            return back()->withInput()->withErrors(['komputer_id' => "{$komputer->nama_pc} sedang rusak."]);
        }

        if ($paket->tipe_pc_id !== $komputer->tipe_pc_id) {
            return back()->withInput()->withErrors(['paket_id' => 'Paket tidak cocok dengan tipe PC yang dipilih.']);
        }

        $sudahDiKeranjang = Keranjang::items()->where('paket.id', $paket->id)->count();
        if ($paket->stok < $sudahDiKeranjang + 1) {
            return back()->withInput()->withErrors(['paket_id' => "Stok {$paket->nama_paket} tidak cukup (sisa {$paket->stok})."]);
        }

        if (Booking::bentrok($komputer->id, $awal, $akhir) || Keranjang::bentrok($komputer->id, $awal, $akhir)) {
            return back()->withInput()->withErrors([
                'waktu_datang' => "{$komputer->nama_pc} sudah dipesan pada jam tersebut. Pilih jam atau PC lain.",
            ]);
        }

        Keranjang::tambah($komputer->id, $paket->id, $awal);

        return redirect()->route('keranjang.index')
            ->with('success', "{$komputer->nama_pc} ({$paket->nama_paket}) ditambahkan ke keranjang.");
    }

    public function hapus(string $kunci)
    {
        Keranjang::hapus($kunci);

        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}
