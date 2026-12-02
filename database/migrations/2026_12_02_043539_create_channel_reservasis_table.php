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
        Schema::create('channel_reservasi', function (Blueprint $table) {
            $table->id('id_channel');
            $table->string('nama_channel', 50);
            $table->enum('skema_bayar_awal', ['Lunas', 'DP']);
            $table->unsignedTinyInteger('persen_bayar_awal'); // 100 untuk Di Tempat, 30 untuk Online
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('channel_reservasis');
    }
};
