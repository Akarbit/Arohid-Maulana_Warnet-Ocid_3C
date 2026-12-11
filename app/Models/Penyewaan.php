<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyewaan extends Model
{
    protected $table = 'penyewaan';
    protected $fillable = [
        'pelanggan_id', 'komputer_id', 'durasi_jam',
        'waktu_mulai', 'waktu_selesai', 'total_biaya', 'status',
    ];

    protected function casts(): array
    {
        return [
            'waktu_mulai'   => 'datetime',
            'waktu_selesai' => 'datetime',
        ];
    }

    public function pelanggan() { return $this->belongsTo(Pelanggan::class, 'pelanggan_id'); }
    public function komputer()  { return $this->belongsTo(Komputer::class, 'komputer_id'); }
}