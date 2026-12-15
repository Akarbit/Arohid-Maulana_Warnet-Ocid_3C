<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Komputer;
use App\Models\Pelanggan;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class PenyewaanController extends Controller
{
    public function index(Request $request)
    {
        $komputer  = Komputer::where('status', 'tersedia')->orderBy('nama_pc')->get();

        $baris = collect();

        foreach (Penyewaan::with(['pelanggan', 'komputer'])->get() as $p) {
            $baris->push((object) [
                'jenis'     => 'sewa',
                'id'        => $p->id,
                'pelanggan' => $p->pelanggan->nama,
                'pc'        => $p->komputer->nama_pc,
                'mulai'     => $p->waktu_mulai,
                'selesai'   => $p->waktu_selesai,
                'durasi'    => $p->durasi_jam,
                'biaya'     => $p->total_biaya,
                'status'    => $p->status,
            ]);
        }

        $booking = Booking::with(['user', 'komputer'])
            ->where('status', '!=', 'dibatalkan')
            ->get();

        foreach ($booking as $b) {
            $baris->push((object) [
                'jenis'     => 'booking',
                'id'        => $b->id,
                'pelanggan' => $b->user->name,
                'pc'        => $b->komputer->nama_pc,
                'mulai'     => $b->status === 'menunggu' ? $b->waktu_datang : $b->waktu_mulai,
                'selesai'   => $b->waktu_selesai,
                'durasi'    => $b->durasi_jam,
                'biaya'     => $b->total_bayar,
                'status'    => $b->status === 'menunggu' ? 'booking' : $b->status,
            ]);
        }

        $baris = $baris->sortBy(fn ($r) => [
            $r->status === 'booking' ? 0 : 1,
            $r->status === 'booking' ? $r->mulai->timestamp : -$r->mulai->timestamp,
        ])->values();

        $halaman = (int) $request->query('page', 1);
        $baris = new LengthAwarePaginator(
            $baris->forPage($halaman, 10)->values(),
            $baris->count(),
            10,
            $halaman,
            ['path' => $request->url()]
        );

        return view('admin.penyewaan.index', compact('komputer', 'baris'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'no_hp'          => 'nullable|string|max:20',
            'komputer_id'    => 'required|exists:komputer,id',
            'durasi'         => 'required|integer|min:1|max:24',
        ]);

        $berhasil = DB::transaction(function () use ($data) {
            $komputer = Komputer::lockForUpdate()->find($data['komputer_id']);

            if (! $komputer || $komputer->status !== 'tersedia') {
                return false;
            }

            $pelanggan = Pelanggan::firstOrCreate([
                'nama'  => $data['nama_pelanggan'],
                'no_hp' => $data['no_hp'] ?? null,
            ]);

            Penyewaan::create([
                'pelanggan_id'  => $pelanggan->id,
                'komputer_id'   => $komputer->id,
                'durasi_jam'    => $data['durasi'],
                'waktu_mulai'   => now(),
                'waktu_selesai' => now()->addHours((int) $data['durasi']),
                'total_biaya'   => $komputer->harga_per_jam * $data['durasi'],
                'status'        => 'berjalan',
            ]);

            $komputer->update(['status' => 'dipakai']);

            return true;
        });

        if (! $berhasil) {
            return back()->withInput()->with('error', 'Komputer tidak tersedia.');
        }

        return redirect()->route('admin.penyewaan.index')
            ->with('success', 'Penyewaan berhasil dimulai.');
    }

    public function selesai(Penyewaan $penyewaan)
    {
        if ($penyewaan->status === 'berjalan') {
            DB::transaction(function () use ($penyewaan) {
                $penyewaan->update([
                    'status'        => 'selesai',
                    'waktu_selesai' => now(),
                ]);
                $penyewaan->komputer()->update(['status' => 'tersedia']);
            });
        }

        return redirect()->route('admin.penyewaan.index')
            ->with('success', 'Penyewaan diakhiri.');
    }
}
