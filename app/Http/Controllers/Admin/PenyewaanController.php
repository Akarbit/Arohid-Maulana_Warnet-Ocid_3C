<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Komputer;
use App\Models\Pelanggan;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenyewaanController extends Controller
{
    // Form "Mulai Penyewaan" + daftar penyewaan
    public function index()
    {
        $pelanggan = Pelanggan::orderBy('nama')->get();
        $komputer  = Komputer::where('status', 'tersedia')->orderBy('nama_pc')->get();
        $penyewaan = Penyewaan::with(['pelanggan', 'komputer'])
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.penyewaan.index', compact('pelanggan', 'komputer', 'penyewaan'));
    }

    // Mulai sewa: hitung biaya, simpan, ubah status komputer jadi "dipakai"
    public function store(Request $request)
    {
        $data = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'komputer_id'  => 'required|exists:komputer,id',
            'durasi'       => 'required|integer|min:1|max:24',
        ]);

        $berhasil = DB::transaction(function () use ($data) {
            // lockForUpdate: mencegah dua admin menyewa PC yang sama bersamaan
            $komputer = Komputer::lockForUpdate()->find($data['komputer_id']);

            if (! $komputer || $komputer->status !== 'tersedia') {
                return false;
            }

            Penyewaan::create([
                'pelanggan_id'  => $data['pelanggan_id'],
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

    // Akhiri sewa: status selesai, PC kembali tersedia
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
