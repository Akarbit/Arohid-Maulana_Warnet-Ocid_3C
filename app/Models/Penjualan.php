<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualan';
    protected $fillable = ['user_id', 'total_bayar', 'status'];

    public function user() { return $this->belongsTo(User::class)->withTrashed(); }
    public function details() { return $this->hasMany(PenjualanDetail::class, 'penjualan_id'); }
    public function bookings() { return $this->hasMany(Booking::class, 'penjualan_id'); }
}
