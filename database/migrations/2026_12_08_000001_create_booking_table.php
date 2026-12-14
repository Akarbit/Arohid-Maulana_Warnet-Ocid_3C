<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking', function (Blueprint $table) {
            $table->id();

            $table->foreignId('penjualan_id')->constrained('penjualan')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('komputer_id')->constrained('komputer')->restrictOnDelete();
            $table->foreignId('paket_id')->constrained('paket')->restrictOnDelete();
            $table->dateTime('waktu_datang');
            $table->dateTime('waktu_mulai')->nullable();
            $table->dateTime('waktu_selesai');
            $table->unsignedInteger('durasi_jam');
            $table->unsignedInteger('total_bayar');
            $table->enum('status', ['menunggu', 'berjalan', 'selesai', 'dibatalkan'])->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking');
    }
};
