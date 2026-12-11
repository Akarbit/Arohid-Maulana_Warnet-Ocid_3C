<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PenjualanDetail extends Model
{
    protected $table = 'penjualan_detail';
    protected $fillable = ['penjualan_id', 'paket_id', 'qty', 'harga', 'subtotal'];

    public function penjualan() { return $this->belongsTo(Penjualan::class, 'penjualan_id'); }
    public function paket() { return $this->belongsTo(Paket::class, 'paket_id'); }
}
