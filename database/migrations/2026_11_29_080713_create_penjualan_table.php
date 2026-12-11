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
    Schema::create('penjualan', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
        $table->unsignedInteger('total_bayar');
        $table->string('status')->default('Lunas');
        $table->timestamps();
    });

    Schema::create('penjualan_detail', function (Blueprint $table) {
        $table->id();
        $table->foreignId('penjualan_id')->constrained('penjualan')->cascadeOnDelete();
        $table->foreignId('paket_id')->constrained('paket')->cascadeOnDelete();
        $table->unsignedInteger('qty');
        $table->unsignedInteger('harga');
        $table->unsignedInteger('subtotal');
        $table->timestamps();
    });
}

};
