<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggan';
    protected $fillable = ['nama', 'no_hp', 'alamat'];

    public function penyewaan() { return $this->hasMany(Penyewaan::class, 'pelanggan_id'); }
}
