<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Komputer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    // Daftar booking + pencarian (nota / nama / email / PC) + filter status
    public function index(Request $request)
    {
        $booking = Booking::with(['user', 'komputer.tipePc', 'paket'])
            ->when($request->q, function ($query, $cari) {
                $nota = ltrim($cari, '#');

                $query->where(function ($w) use ($cari, $nota) {
                    if (ctype_digit($nota)) {
                        $w->orWhere('id', (int) $nota);
                    }
                    $w->orWhereHas('user', function ($u) use ($cari) {
                        $u->where('name', 'like', "%{$cari}%")
                          ->orWhere('email', 'like', "%{$cari}%");
                    })->orWhereHas('komputer', fn ($k) => $k->where('nama_pc', 'like', "%{$cari}%"));
                });
            })
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->orderByDesc('waktu_datang')
            ->paginate(10)
            ->withQueryString();

        return view('admin.booking.index', compact('booking'));
    }

    // User sudah datang: sesi dimulai, PC berstatus "dipakai"
    public function aktifkan(Booking $booking)
    {
        [$jenis, $pesan] = DB::transaction(function () use ($booking) {
            $b = Booking::lockForUpdate()->find($booking->id);

            if ($b->status !== 'menunggu') {
                return ['error', 'Booking ini tidak berstatus menunggu.'];
            }

            $pc = Komputer::lockForUpdate()->find($b->komputer_id);

            if ($pc->status !== 'tersedia') {
                return ['error', "{$pc->nama_pc} sedang {$pc->status}, belum bisa diaktifkan."];
            }

            $b->update([
                'status'        => 'berjalan',
                'waktu_mulai'   => now(),
                'waktu_selesai' => now()->addHours($b->durasi_jam),
            ]);
            $pc->update(['status' => 'dipakai']);

            return ['success', "Sesi {$pc->nama_pc} dimulai untuk {$b->user->name}."];
        });

        return back()->with($jenis, $pesan);
    }

    // Sesi selesai: PC kembali "tersedia"
    public function selesai(Booking $booking)
    {
        DB::transaction(function () use ($booking) {
            $b = Booking::lockForUpdate()->find($booking->id);

            if ($b->status === 'berjalan') {
                $b->update(['status' => 'selesai', 'waktu_selesai' => now()]);
                Komputer::where('id', $b->komputer_id)->update(['status' => 'tersedia']);
            }
        });

        return back()->with('success', 'Sesi diakhiri, PC kembali tersedia.');
    }

    // Admin membatalkan booking (user tidak datang, dsb.)
    public function batal(Booking $booking)
    {
        if (! $booking->batalkan()) {
            return back()->with('error', 'Hanya booking berstatus menunggu yang bisa dibatalkan.');
        }

        return back()->with('success', 'Booking dibatalkan dan stok paket dikembalikan.');
    }
}
