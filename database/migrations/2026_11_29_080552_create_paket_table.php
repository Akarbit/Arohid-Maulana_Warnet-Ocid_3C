<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('paket', function (Blueprint $table) {
        $table->id();
        $table->foreignId('tipe_pc_id')->constrained('tipe_pc')->cascadeOnDelete();
        $table->string('nama_paket', 100);
        $table->unsignedInteger('durasi_jam');
        $table->unsignedInteger('harga');
        $table->unsignedInteger('stok')->default(10);
        $table->string('gambar')->nullable();
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('paket');
    }
};
