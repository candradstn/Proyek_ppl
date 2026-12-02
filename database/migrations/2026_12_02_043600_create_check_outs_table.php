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
        Schema::create('check_out', function (Blueprint $table) {
            $table->id('id_checkout');
            $table->foreignId('id_checkin')->unique()->constrained('check_in', 'id_checkin');
            $table->foreignId('id_folio')->constrained('folio', 'id_folio');
            $table->foreignId('id_pegawai')->constrained('users');
            $table->foreignId('id_metode_bayar_akhir')->nullable()->constrained('metode_pembayaran', 'id_metode');
            $table->dateTime('waktu_checkout_aktual');
            $table->unsignedBigInteger('total_biaya_kamar');
            $table->unsignedBigInteger('total_denda_folio')->default(0);
            $table->unsignedBigInteger('total_keseluruhan');
            $table->unsignedBigInteger('nominal_bayar_akhir')->default(0);
            $table->boolean('jaminan_dikembalikan')->default(false);
            $table->text('catatan_checkout')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('check_outs');
    }
};
