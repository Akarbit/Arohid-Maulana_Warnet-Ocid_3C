<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('komputer', function (Blueprint $table) {
            $table->unsignedInteger('harga_per_jam')->default(5000)->after('spesifikasi');
        });
    }

    public function down(): void
    {
        Schema::table('komputer', function (Blueprint $table) {
            $table->dropColumn('harga_per_jam');
        });
    }
};
