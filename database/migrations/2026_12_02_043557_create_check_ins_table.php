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
        Schema::create('check_in', function (Blueprint $table) {
            $table->id('id_checkin');
            $table->foreignId('id_reservasi')->unique()->constrained('reservasi', 'id_reservasi');
            $table->foreignId('id_pegawai')->constrained('users');
            $table->foreignId('id_metode_pelunasan')->nullable()->constrained('metode_pembayaran', 'id_metode');
            $table->dateTime('waktu_checkin_aktual');
            $table->unsignedBigInteger('nominal_pelunasan_kamar')->default(0);
            $table->string('jenis_dokumen_jaminan', 20)->default('KTP');
            $table->string('nomor_dokumen_jaminan', 30);
            $table->enum('status_jaminan', ['Ditahan', 'Dikembalikan'])->default('Ditahan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('check_ins');
    }
};
