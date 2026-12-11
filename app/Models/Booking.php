<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class Booking extends Model
{
    protected $table = 'booking';

    protected $fillable = [
        'penjualan_id', 'user_id', 'komputer_id', 'paket_id',
        'waktu_datang', 'waktu_mulai', 'waktu_selesai',
        'durasi_jam', 'total_bayar', 'status',
    ];

    protected function casts(): array
    {
        return [
            'waktu_datang'  => 'datetime',
            'waktu_mulai'   => 'datetime',
            'waktu_selesai' => 'datetime',
        ];
    }

    public function penjualan() { return $this->belongsTo(Penjualan::class, 'penjualan_id'); }
    public function user()      { return $this->belongsTo(User::class)->withTrashed(); }
    public function komputer()  { return $this->belongsTo(Komputer::class, 'komputer_id'); }
    public function paket()     { return $this->belongsTo(Paket::class, 'paket_id'); }

    // Warna badge Bootstrap per status (dipanggil sebagai $booking->status_badge)
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'menunggu' => 'warning',
            'berjalan' => 'primary',
            'selesai'  => 'secondary',
            default    => 'danger',
        };
    }

    /**
     * Cek apakah PC sudah terpakai pada rentang waktu tertentu:
     * oleh booking lain (menunggu / berjalan) atau penyewaan walk-in yang masih berjalan.
     */
    public static function bentrok(int $komputerId, Carbon $awal, Carbon $akhir): bool
    {
        $adaBooking = static::where('komputer_id', $komputerId)
            ->whereIn('status', ['menunggu', 'berjalan'])
            ->where('waktu_datang', '<', $akhir)
            ->where('waktu_selesai', '>', $awal)
            ->exists();

        if ($adaBooking) {
            return true;
        }

        return Penyewaan::where('komputer_id', $komputerId)
            ->where('status', 'berjalan')
            ->where('waktu_mulai', '<', $akhir)
            ->where('waktu_selesai', '>', $awal)
            ->exists();
    }

    /**
     * Batalkan booking yang masih "menunggu":
     * stok paket dikembalikan dan nilai penjualannya dikurangi.
     * Dipakai oleh user (batal sendiri) maupun admin.
     */
    public function batalkan(): bool
    {
        return DB::transaction(function () {
            $booking = static::lockForUpdate()->find($this->id);

            if (! $booking || $booking->status !== 'menunggu') {
                return false;
            }

            $booking->update(['status' => 'dibatalkan']);

            Paket::where('id', $booking->paket_id)->increment('stok');

            $penjualan = Penjualan::lockForUpdate()->find($booking->penjualan_id);
            $detail = $penjualan->details()->where('paket_id', $booking->paket_id)->first();

            if ($detail) {
                if ($detail->qty <= 1) {
                    $detail->delete();
                } else {
                    $detail->update([
                        'qty'      => $detail->qty - 1,
                        'subtotal' => $detail->subtotal - $booking->total_bayar,
                    ]);
                }
            }

            $sisa = max(0, $penjualan->total_bayar - $booking->total_bayar);
            $penjualan->update([
                'total_bayar' => $sisa,
                'status'      => $sisa === 0 ? 'Dibatalkan' : $penjualan->status,
            ]);

            return true;
        });
    }
}
