<?php
namespace Database\Seeders;

use App\Models\Komputer;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\TipePc;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin Warnet Ocid',
            'email' => 'admin@warnetocid.test',
            'password' => 'password',
            'role' => 'admin',
            'no_hp' => '081234567890',
        ]);

        $member = User::create([
            'name' => 'Member Ocid',
            'email' => 'user@warnetocid.test',
            'password' => 'password',
            'role' => 'user',
            'no_hp' => '089876543210',
            'poin' => 50,
        ]);

        $reguler = TipePc::create(['nama_tipe_pc' => 'Reguler']);
        $vip     = TipePc::create(['nama_tipe_pc' => 'VIP']);
        $gaming  = TipePc::create(['nama_tipe_pc' => 'Gaming Pro']);

        // 15 PC otomatis dari Factory
        Komputer::factory()->count(15)->create();

        // 15 pelanggan dummy (supaya pagination terlihat: 10 per halaman)
        Pelanggan::factory()->count(15)->create();

        // Paket Billing (produk yang di-checkout pengunjung)
        $p1 = Paket::create(['tipe_pc_id' => $reguler->id, 'nama_paket' => 'Reguler 1 Jam', 'durasi_jam' => 1, 'harga' => 5000, 'stok' => 25]);
        $p2 = Paket::create(['tipe_pc_id' => $reguler->id, 'nama_paket' => 'Reguler Paket 3 Jam', 'durasi_jam' => 3, 'harga' => 13000, 'stok' => 20]);
        $p3 = Paket::create(['tipe_pc_id' => $vip->id, 'nama_paket' => 'VIP 1 Jam', 'durasi_jam' => 1, 'harga' => 10000, 'stok' => 15]);
        $p4 = Paket::create(['tipe_pc_id' => $vip->id, 'nama_paket' => 'VIP Paket Malam (5 Jam)', 'durasi_jam' => 5, 'harga' => 40000, 'stok' => 10]);
        $p5 = Paket::create(['tipe_pc_id' => $gaming->id, 'nama_paket' => 'Gaming Pro 2 Jam', 'durasi_jam' => 2, 'harga' => 25000, 'stok' => 8]);

        // Contoh penjualan supaya halaman Penjualan & dashboard admin tidak kosong.
        // Stok paket ikut dikurangi, sama seperti checkout sungguhan.
        $this->buatPenjualan($member, [[$p1, 2], [$p3, 1]]);
        $this->buatPenjualan($member, [[$p4, 1]]);
        $this->buatPenjualan($member, [[$p2, 3], [$p5, 1]]);
    }

    private function buatPenjualan(User $user, array $baris): void
    {
        $total = 0;
        foreach ($baris as [$paket, $qty]) {
            $total += $paket->harga * $qty;
        }

        $penjualan = Penjualan::create([
            'user_id' => $user->id,
            'total_bayar' => $total,
            'status' => 'Lunas',
        ]);

        foreach ($baris as [$paket, $qty]) {
            $penjualan->details()->create([
                'paket_id' => $paket->id,
                'qty' => $qty,
                'harga' => $paket->harga,
                'subtotal' => $paket->harga * $qty,
            ]);
            $paket->decrement('stok', $qty);
        }
    }
}
