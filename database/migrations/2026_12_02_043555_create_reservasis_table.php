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
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id('id_reservasi');
            $table->string('kode_booking', 25)->unique();
            $table->foreignId('id_tamu')->constrained('tamu', 'id_tamu');
            $table->foreignId('id_channel')->constrained('channel_reservasi', 'id_channel');
            $table->foreignId('id_pegawai')->nullable()->constrained('users');
            $table->foreignId('id_metode_bayar_awal')->nullable()->constrained('metode_pembayaran', 'id_metode');
            $table->dateTime('tgl_pesan');
            $table->date('tgl_checkin_rencana');
            $table->date('tgl_checkout_rencana');
            $table->unsignedBigInteger('total_harga_kamar');
            $table->unsignedBigInteger('nominal_bayar_awal')->default(0);
            $table->unsignedBigInteger('sisa_tagihan_kamar')->default(0);
            $table->string('bukti_bayar')->nullable();
            $table->enum('status_bayar_kamar', ['Belum Bayar', 'DP Lunas', 'Lunas'])->default('Belum Bayar');
            $table->enum('status_reservasi', ['Pending', 'Confirmed', 'Checked-In', 'Selesai', 'Batal'])->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasis');
    }
};
