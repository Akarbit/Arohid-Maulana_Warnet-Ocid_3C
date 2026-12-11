<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('paket', function (Blueprint $table) {
        $table->id();
        $table->foreignId('tipe_pc_id')->constrained('tipe_pc')->cascadeOnDelete();
        $table->string('nama_paket', 100); // Paket Reguler 1 Jam, Paket Malam VIP, dll
        $table->unsignedInteger('durasi_jam');
        $table->unsignedInteger('harga');
        $table->unsignedInteger('stok')->default(10); // Berkurang saat pengunjung checkout
        $table->string('gambar')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paket');
    }
};
