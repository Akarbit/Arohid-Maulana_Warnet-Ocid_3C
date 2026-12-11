<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Komputer;
use App\Models\Paket;
use App\Models\Penjualan;
use App\Support\Keranjang;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    /**
     * Checkout keranjang:
     *  - buat 1 penjualan (nota) + detail per paket
     *  - buat 1 booking per item keranjang (status "menunggu")
     *  - KURANGI STOK paket
     * Semua dalam satu transaksi: kalau satu langkah gagal, semuanya dibatalkan.
     */
    public function store()
    {
        $items = Keranjang::items();

        if ($items->isEmpty()) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang masih kosong.');
        }

        try {
            $penjualan = DB::transaction(function () use ($items) {
                // lockForUpdate: dua pembeli tidak bisa merebut PC / stok yang sama bersamaan
                $komputer = Komputer::whereIn('id', $items->pluck('komputer')->pluck('id')->unique()->all())
                    ->lockForUpdate()->get()->keyBy('id');
                $paket = Paket::whereIn('id', $items->pluck('paket')->pluck('id')->unique()->all())
                    ->lockForUpdate()->get()->keyBy('id');

                // Jumlah booking per paket: [paket_id => jumlah]
                $butuh = $items->countBy(fn ($i) => $i['paket']->id);

                foreach ($butuh as $paketId => $jumlah) {
                    $p = $paket->get($paketId);
                    if (! $p || $p->stok < $jumlah) {
                        $nama = $p->nama_paket ?? 'Paket';
                        $sisa = $p->stok ?? 0;
                        throw new \RuntimeException("Stok {$nama} tidak cukup (sisa {$sisa}).");
                    }
                }

                $total = $items->sum(fn ($i) => $paket->get($i['paket']->id)->harga);

                $penjualan = Penjualan::create([
                    'user_id'     => Auth::id(),
                    'total_bayar' => $total,
                    'status'      => 'Lunas',
                ]);

                foreach ($items as $i) {
                    $pc = $komputer->get($i['komputer']->id);
                    $p  = $paket->get($i['paket']->id);

                    if (! $pc || $pc->status === 'rusak') {
                        throw new \RuntimeException('Salah satu PC sedang rusak atau sudah tidak tersedia.');
                    }
                    if ($i['waktu_datang']->isPast()) {
                        throw new \RuntimeException("Jam kedatangan {$pc->nama_pc} sudah lewat. Hapus lalu booking ulang.");
                    }
                    if (Booking::bentrok($pc->id, $i['waktu_datang'], $i['waktu_selesai'])) {
                        throw new \RuntimeException("{$pc->nama_pc} sudah dipesan orang lain pada jam tersebut.");
                    }

                    Booking::create([
                        'penjualan_id'  => $penjualan->id,
                        'user_id'       => Auth::id(),
                        'komputer_id'   => $pc->id,
                        'paket_id'      => $p->id,
                        'waktu_datang'  => $i['waktu_datang'],
                        'waktu_selesai' => $i['waktu_datang']->copy()->addHours($p->durasi_jam),
                        'durasi_jam'    => $p->durasi_jam,
                        'total_bayar'   => $p->harga,
                        'status'        => 'menunggu',
                    ]);
                }

                foreach ($butuh as $paketId => $jumlah) {
                    $p = $paket->get($paketId);

                    $penjualan->details()->create([
                        'paket_id' => $p->id,
                        'qty'      => $jumlah,
                        'harga'    => $p->harga,
                        'subtotal' => $p->harga * $jumlah,
                    ]);

                    // Stok di database berkurang -> admin melihat stok terbaru di halaman Paket
                    $p->decrement('stok', $jumlah);
                }

                return $penjualan;
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('keranjang.index')->with('error', $e->getMessage());
        }

        Keranjang::kosongkan();

        return redirect()->route('pesanan.show', $penjualan)
            ->with('success', 'Booking berhasil! Datang sesuai jam yang dipilih, lalu lapor ke admin untuk mengaktifkan sesi.');
    }
}
