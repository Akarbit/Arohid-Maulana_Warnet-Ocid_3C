<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipePc;
use Illuminate\Http\Request;

class TipePcController extends Controller
{
    public function index(Request $request)
    {
        $tipePc = TipePc::withCount(['komputer', 'paket'])
            ->when($request->q, fn ($query, $cari) => $query->where('nama_tipe_pc', 'like', "%{$cari}%"))
            ->orderBy('nama_tipe_pc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.tipe-pc.index', compact('tipePc'));
    }

    public function create()
    {
        $tipePc = new TipePc();
        return view('admin.tipe-pc.create', compact('tipePc'));
    }

    public function store(Request $request)
    {
        TipePc::create($this->validasi($request));

        return redirect()->route('admin.tipe-pc.index')
            ->with('success', 'Tipe PC berhasil ditambahkan.');
    }

    public function edit(TipePc $tipePc)
    {
        return view('admin.tipe-pc.edit', compact('tipePc'));
    }

    public function update(Request $request, TipePc $tipePc)
    {
        $tipePc->update($this->validasi($request));

        return redirect()->route('admin.tipe-pc.index')
            ->with('success', 'Tipe PC berhasil diperbarui.');
    }

    public function destroy(TipePc $tipePc)
    {
        // Relasi di database cascade: menghapus tipe akan ikut menghapus PC & paket.
        // Karena itu dicegah selama masih dipakai.
        if ($tipePc->komputer()->exists() || $tipePc->paket()->exists()) {
            return back()->with('error', 'Tipe PC tidak bisa dihapus karena masih dipakai oleh komputer atau paket.');
        }

        $tipePc->delete();

        return redirect()->route('admin.tipe-pc.index')
            ->with('success', 'Tipe PC berhasil dihapus.');
    }

    private function validasi(Request $request)
    {
        return $request->validate([
            'nama_tipe_pc' => 'required|string|max:50',
        ]);
    }
}
