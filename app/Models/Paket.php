<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    use HasFactory;
    protected $table = 'paket';
    protected $fillable = ['tipe_pc_id', 'nama_paket', 'durasi_jam', 'harga', 'stok', 'gambar'];

    public function tipePc() { return $this->belongsTo(TipePc::class, 'tipe_pc_id'); }
    public function details() { return $this->hasMany(PenjualanDetail::class, 'paket_id'); }
    public function bookings() { return $this->hasMany(Booking::class, 'paket_id'); }

    public function getGambarUrlAttribute(): string {
        return $this->gambar
            ? asset('storage/' . $this->gambar)
            : asset('assetsAdmin/img/undraw_posting_photo.svg');
    }
}
