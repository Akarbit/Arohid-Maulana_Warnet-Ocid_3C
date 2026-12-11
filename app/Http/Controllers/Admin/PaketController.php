<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use App\Models\TipePc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaketController extends Controller
{
    // Daftar paket + pencarian + filter tipe + pagination
    public function index(Request $request)
    {
        $paket = Paket::with('tipePc')
            ->when($request->q, fn ($query, $cari) => $query->where('nama_paket', 'like', "%{$cari}%"))
            ->when($request->tipe, fn ($query, $tipe) => $query->where('tipe_pc_id', $tipe))
            ->orderBy('nama_paket')
            ->paginate(10)
            ->withQueryString();

        $tipePc = TipePc::orderBy('nama_tipe_pc')->get();

        return view('admin.paket.index', compact('paket', 'tipePc'));
    }

    public function create()
    {
        $tipePc = TipePc::orderBy('nama_tipe_pc')->get();
        $paket = new Paket();

        return view('admin.paket.create', compact('tipePc', 'paket'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('paket', 'public');
        }

        Paket::create($data);

        return redirect()->route('admin.paket.index')
            ->with('success', 'Paket berhasil ditambahkan.');
    }

    public function edit(Paket $paket)
    {
        $tipePc = TipePc::orderBy('nama_tipe_pc')->get();

        return view('admin.paket.edit', compact('tipePc', 'paket'));
    }

    public function update(Request $request, Paket $paket)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('gambar')) {
            if ($paket->gambar) {
                Storage::disk('public')->delete($paket->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('paket', 'public');
        }

        $paket->update($data);

        return redirect()->route('admin.paket.index')
            ->with('success', 'Paket berhasil diperbarui.');
    }

    public function destroy(Paket $paket)
    {
        // Relasi detail penjualan cascade: menghapus paket akan menghapus riwayat penjualannya.
        if ($paket->details()->exists() || $paket->bookings()->exists()) {
            return back()->with('error', 'Paket tidak bisa dihapus karena sudah ada di riwayat penjualan. Ubah stoknya menjadi 0 jika tidak dijual lagi.');
        }

        if ($paket->gambar) {
            Storage::disk('public')->delete($paket->gambar);
        }

        $paket->delete();

        return redirect()->route('admin.paket.index')
            ->with('success', 'Paket berhasil dihapus.');
    }

    private function validasi(Request $request)
    {
        return $request->validate([
            'tipe_pc_id' => 'required|exists:tipe_pc,id',
            'nama_paket' => 'required|string|max:100',
            'durasi_jam' => 'required|integer|min:1|max:24',
            'harga'      => 'required|integer|min:0',
            'stok'       => 'required|integer|min:0',
            'gambar'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);
    }
}
