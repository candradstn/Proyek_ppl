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
        Schema::create('folio', function (Blueprint $table) {
            $table->id('id_folio');
            $table->foreignId('id_checkin')->unique()->constrained('check_in', 'id_checkin');
            $table->unsignedBigInteger('total_biaya_kamar');
            $table->unsignedBigInteger('total_biaya_denda')->default(0);
            $table->unsignedBigInteger('total_sudah_dibayar')->default(0);
            $table->unsignedBigInteger('sisa_tagihan')->default(0);
            $table->enum('status_folio', ['Aktif', 'Lunas'])->default('Aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('folios');
    }
};
