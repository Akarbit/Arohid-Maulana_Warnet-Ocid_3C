<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Komputer;
use App\Models\TipePc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KomputerController extends Controller
{
    // Daftar + pencarian TIPE PC (?q=Reguler / VIP / Gaming) + filter status + pagination
    public function index(Request $request)
    {
        $komputer = Komputer::with('tipePc')
            ->when($request->q, function ($query, $cari) {
                $query->whereHas('tipePc', fn ($t) => $t->where('nama_tipe_pc', 'like', "%{$cari}%"));
            })
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->orderBy('nama_pc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.komputer.index', compact('komputer'));
    }

    public function create()
    {
        $tipePc = TipePc::orderBy('nama_tipe_pc')->get();
        $komputer = new Komputer();

        return view('admin.komputer.create', compact('tipePc', 'komputer'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        // Upload foto: disimpan di storage/app/public/komputer
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('komputer', 'public');
        }

        Komputer::create($data);

        return redirect()->route('admin.komputer.index')
            ->with('success', 'Data komputer berhasil ditambahkan.');
    }

    public function show(Komputer $komputer)
    {
        return view('admin.komputer.show', compact('komputer'));
    }

    public function edit(Komputer $komputer)
    {
        $tipePc = TipePc::orderBy('nama_tipe_pc')->get();

        return view('admin.komputer.edit', compact('tipePc', 'komputer'));
    }

    public function update(Request $request, Komputer $komputer)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('gambar')) {
            if ($komputer->gambar) {
                Storage::disk('public')->delete($komputer->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('komputer', 'public');
        }

        $komputer->update($data);

        return redirect()->route('admin.komputer.index')
            ->with('success', 'Data komputer berhasil diperbarui.');
    }

    public function destroy(Komputer $komputer)
    {
        if ($komputer->penyewaan()->exists() || $komputer->bookings()->exists()) {
            return back()->with('error', 'Komputer tidak bisa dihapus karena sudah punya riwayat penyewaan atau booking.');
        }

        if ($komputer->gambar) {
            Storage::disk('public')->delete($komputer->gambar);
        }

        $komputer->delete();

        return redirect()->route('admin.komputer.index')
            ->with('success', 'Data komputer berhasil dihapus.');
    }

    private function validasi(Request $request)
    {
        return $request->validate([
            'nama_pc'       => 'required|string|max:50',
            'tipe_pc_id'    => 'required|exists:tipe_pc,id',
            'spesifikasi'   => 'required|string',
            'harga_per_jam' => 'required|integer|min:0',
            'status'        => 'required|in:tersedia,dipakai,rusak',
            'gambar'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);
    }
}
