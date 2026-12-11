<?php

namespace App\Support;

use App\Models\Komputer;
use App\Models\Paket;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Keranjang booking berbasis SESSION.
 * Satu item = satu booking (1 PC + 1 paket + jam datang).
 * Struktur: 'keranjang' => [ 'kunci' => ['komputer_id'=>, 'paket_id'=>, 'waktu_datang'=>], ... ]
 */
class Keranjang
{
    public const KEY = 'keranjang';

    public static function raw(): array
    {
        return session(self::KEY, []);
    }

    public static function jumlah(): int
    {
        return count(self::raw());
    }

    public static function tambah(int $komputerId, int $paketId, Carbon $waktuDatang): void
    {
        $cart = self::raw();
        $cart[Str::random(8)] = [
            'komputer_id'  => $komputerId,
            'paket_id'     => $paketId,
            'waktu_datang' => $waktuDatang->format('Y-m-d H:i:s'),
        ];
        session([self::KEY => $cart]);
    }

    public static function hapus(string $kunci): void
    {
        $cart = self::raw();
        unset($cart[$kunci]);
        session([self::KEY => $cart]);
    }

    /**
     * Item lengkap: model komputer, model paket, jam datang & rencana selesai.
     * Item yang PC / paketnya sudah dihapus admin otomatis dibuang.
     */
    public static function items()
    {
        $cart = self::raw();
        if (empty($cart)) {
            return collect();
        }

        $komputer = Komputer::with('tipePc')
            ->whereIn('id', collect($cart)->pluck('komputer_id'))->get()->keyBy('id');
        $paket = Paket::whereIn('id', collect($cart)->pluck('paket_id'))->get()->keyBy('id');

        $items = collect();
        $bersih = [];

        foreach ($cart as $kunci => $row) {
            $pc = $komputer->get($row['komputer_id']);
            $pk = $paket->get($row['paket_id']);
            if (! $pc || ! $pk) {
                continue;
            }

            $awal = Carbon::parse($row['waktu_datang']);
            $items->push([
                'kunci'         => $kunci,
                'komputer'      => $pc,
                'paket'         => $pk,
                'waktu_datang'  => $awal,
                'waktu_selesai' => $awal->copy()->addHours($pk->durasi_jam),
                'harga'         => $pk->harga,
            ]);
            $bersih[$kunci] = $row;
        }

        if ($bersih !== $cart) {
            session([self::KEY => $bersih]);
        }

        return $items;
    }

    public static function total(): int
    {
        return (int) self::items()->sum('harga');
    }

    /** Apakah PC yang sama sudah ada di keranjang pada rentang waktu yang beririsan? */
    public static function bentrok(int $komputerId, Carbon $awal, Carbon $akhir): bool
    {
        return self::items()->contains(function ($i) use ($komputerId, $awal, $akhir) {
            return $i['komputer']->id === $komputerId
                && $i['waktu_datang'] < $akhir
                && $i['waktu_selesai'] > $awal;
        });
    }

    public static function kosongkan(): void
    {
        session()->forget(self::KEY);
    }
}
