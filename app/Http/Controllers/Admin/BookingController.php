<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Komputer;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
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

    public function batal(Booking $booking)
    {
        if (! $booking->batalkan()) {
            return back()->with('error', 'Hanya booking berstatus menunggu yang bisa dibatalkan.');
        }

        return back()->with('success', 'Booking dibatalkan dan stok paket dikembalikan.');
    }
}
