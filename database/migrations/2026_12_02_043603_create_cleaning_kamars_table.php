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
        Schema::create('cleaning_kamar', function (Blueprint $table) {
            $table->id('id_cleaning');
            $table->foreignId('id_kamar')->constrained('kamar', 'id_kamar');
            $table->foreignId('id_checkout')->constrained('check_out', 'id_checkout');
            $table->foreignId('id_pegawai_hk')->nullable()->constrained('users');
            $table->dateTime('waktu_mulai')->nullable();
            $table->dateTime('waktu_selesai')->nullable();
            $table->enum('status_cleaning', ['Menunggu', 'Sedang Dikerjakan', 'Selesai'])->default('Menunggu');
            $table->text('catatan_kondisi_kamar')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cleaning_kamars');
    }
};
