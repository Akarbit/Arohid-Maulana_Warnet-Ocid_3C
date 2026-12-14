<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Penjualan;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    public function index()
    {
        $booking = Booking::with(['komputer.tipePc', 'paket'])
            ->where('user_id', Auth::id())
            ->orderByDesc('waktu_datang')
            ->paginate(10);

        return view('user.pesanan.index', compact('booking'));
    }

    public function show(Penjualan $penjualan)
    {
        abort_unless($penjualan->user_id === Auth::id(), 403);

        $penjualan->load(['details.paket', 'bookings.komputer', 'bookings.paket']);

        return view('user.pesanan.show', compact('penjualan'));
    }

    public function batal(Booking $booking)
    {
        abort_unless($booking->user_id === Auth::id(), 403);

        if (! $booking->batalkan()) {
            return back()->with('error', 'Booking ini tidak bisa dibatalkan karena sudah berjalan atau selesai.');
        }

        return back()->with('success', 'Booking dibatalkan. Stok paket dikembalikan.');
    }
}
