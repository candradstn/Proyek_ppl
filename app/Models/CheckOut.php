<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CheckOut extends Model
{
    protected $table = 'check_out';
    protected $primaryKey = 'id_checkout';

    protected $fillable = [
        'id_checkin',
        'id_folio',
        'id_pegawai',
        'id_metode_bayar_akhir',
        'waktu_checkout_aktual',
        'total_biaya_kamar',
        'total_denda_folio',
        'total_keseluruhan',
        'nominal_bayar_akhir',
        'jaminan_dikembalikan',
        'catatan_checkout',
    ];

    public function checkIn()
    {
        return $this->belongsTo(CheckIn::class, 'id_checkin', 'id_checkin');
    }

    public function folio()
    {
        return $this->belongsTo(Folio::class, 'id_folio', 'id_folio');
    }

    public function pegawai()
    {
        return $this->belongsTo(User::class, 'id_pegawai', 'id');
    }

    public function metodeBayarAkhir()
    {
        return $this->belongsTo(MetodePembayaran::class, 'id_metode_bayar_akhir', 'id_metode');
    }

    public function cleaningKamar()
    {
        return $this->hasMany(CleaningKamar::class, 'id_checkout', 'id_checkout');
    }
}
