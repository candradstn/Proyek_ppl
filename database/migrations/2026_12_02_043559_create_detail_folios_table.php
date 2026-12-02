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
        Schema::create('detail_folio', function (Blueprint $table) {
            $table->id('id_detail_folio');
            $table->foreignId('id_folio')->constrained('folio', 'id_folio')->cascadeOnDelete();
            $table->foreignId('id_jenis_denda')->constrained('jenis_denda', 'id_jenis_denda');
            $table->foreignId('id_pegawai')->constrained('users');
            $table->dateTime('waktu_kejadian');
            $table->unsignedInteger('jumlah')->default(1);
            $table->unsignedBigInteger('nominal_satuan');
            $table->unsignedBigInteger('subtotal');
            $table->text('catatan_kejadian')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_folios');
    }
};
