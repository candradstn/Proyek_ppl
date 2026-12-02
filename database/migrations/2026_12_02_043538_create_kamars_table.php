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
        Schema::create('kamar', function (Blueprint $table) {
            $table->id('id_kamar');
            $table->foreignId('id_tipe')->constrained('tipe_kamar', 'id_tipe');
            $table->string('nomor_kamar', 10)->unique();
            $table->unsignedTinyInteger('lantai');
            $table->enum('status_kamar', [
                'Tersedia',
                'Dipesan',
                'Terisi',
                'Kotor',
                'Sedang Dibersihkan',
            ])->default('Tersedia');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kamars');
    }
};
