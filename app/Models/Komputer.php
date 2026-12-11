<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Komputer extends Model
{
    use HasFactory;
    protected $table = 'komputer';
    protected $fillable = ['tipe_pc_id', 'nama_pc', 'spesifikasi', 'harga_per_jam', 'status', 'gambar'];

    public function tipePc() { return $this->belongsTo(TipePc::class, 'tipe_pc_id'); }
    public function penyewaan() { return $this->hasMany(Penyewaan::class, 'komputer_id'); }
    public function bookings() { return $this->hasMany(Booking::class, 'komputer_id'); }

    public function getGambarUrlAttribute(): string {
        return $this->gambar
            ? asset('storage/' . $this->gambar)
            : asset('assetsAdmin/img/undraw_posting_photo.svg');
    }
}
