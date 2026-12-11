<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('komputer', function (Blueprint $table) {
        $table->id();
        $table->foreignId('tipe_pc_id')->constrained('tipe_pc')->cascadeOnDelete();
        $table->string('nama_pc', 50); // PC-01, PC-02
        $table->text('spesifikasi');
        $table->enum('status', ['tersedia', 'dipakai', 'rusak'])->default('tersedia');
        $table->string('gambar')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('komputer');
    }
};
