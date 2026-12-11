<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TipePc extends Model
{
    protected $table = 'tipe_pc';
    protected $fillable = ['nama_tipe_pc'];

    public function komputer() { return $this->hasMany(Komputer::class, 'tipe_pc_id'); }
    public function paket() { return $this->hasMany(Paket::class, 'tipe_pc_id'); }
}
