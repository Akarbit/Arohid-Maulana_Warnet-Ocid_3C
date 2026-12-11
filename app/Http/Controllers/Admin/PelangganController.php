<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    // Daftar + pencarian (nama / no HP) + pagination
    public function index(Request $request)
    {
        $pelanggan = Pelanggan::query()
            ->when($request->q, function ($query, $cari) {
                $query->where(function ($w) use ($cari) {
                    $w->where('nama', 'like', "%{$cari}%")
                      ->orWhere('no_hp', 'like', "%{$cari}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pelanggan.index', compact('pelanggan'));
    }

    public function create()
    {
        $pelanggan = new Pelanggan();
        return view('admin.pelanggan.create', compact('pelanggan'));
    }

    public function store(Request $request)
    {
        Pelanggan::create($this->validasi($request));

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('admin.pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $pelanggan->update($this->validasi($request));

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        // Pelanggan yang sudah punya riwayat penyewaan tidak boleh dihapus
        if ($pelanggan->penyewaan()->exists()) {
            return back()->with('error', 'Pelanggan tidak bisa dihapus karena sudah punya riwayat penyewaan.');
        }

        $pelanggan->delete();

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }

    private function validasi(Request $request)
    {
        return $request->validate([
            'nama'   => 'required|string|max:100',
            'no_hp'  => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);
    }
}
