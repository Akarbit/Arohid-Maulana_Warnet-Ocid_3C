<?php
namespace Database\Factories;
use App\Models\TipePc;
use Illuminate\Database\Eloquent\Factories\Factory;

class KomputerFactory extends Factory
{
    public function definition(): array
    {
        static $nomor = 1;
        return [
            'tipe_pc_id'  => TipePc::inRandomOrder()->value('id'),
            'nama_pc'     => 'PC-' . str_pad($nomor++, 2, '0', STR_PAD_LEFT),
            'spesifikasi' => fake()->randomElement([
                'Intel Core i3-12100F, RAM 8GB, GTX 1650, Monitor 24" 75Hz',
                'Intel Core i5-12400F, RAM 16GB, RTX 3060, Monitor 27" 165Hz',
                'Intel Core i7-13700K, RAM 32GB, RTX 4070, Dual Monitor 240Hz',
            ]),
            'harga_per_jam' => fake()->randomElement([5000, 8000, 10000, 15000]),
            'status'      => fake()->randomElement(['tersedia', 'dipakai', 'rusak']),
        ];
    }
}
