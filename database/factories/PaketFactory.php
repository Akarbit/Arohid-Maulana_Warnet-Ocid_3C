<?php

namespace Database\Factories;

use App\Models\Paket;
use App\Models\TipePc;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Paket>
 */
class PaketFactory extends Factory
{
    public function definition(): array
    {
        $durasi = fake()->randomElement([1, 2, 3, 5, 8]);

        return [
            'tipe_pc_id' => TipePc::inRandomOrder()->value('id'),
            'nama_paket' => 'Paket ' . $durasi . ' Jam ' . fake()->word(),
            'durasi_jam' => $durasi,
            'harga'      => $durasi * fake()->randomElement([4000, 5000, 8000, 10000]),
            'stok'       => fake()->numberBetween(0, 20),
        ];
    }
}
