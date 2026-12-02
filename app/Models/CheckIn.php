<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CheckIn extends Model
{
    protected $table = 'check_in';
    protected $primaryKey = 'id_checkin';

    protected $fillable = [
        'id_reservasi',
        'id_pegawai',
        'id_metode_pelunasan',
        'waktu_checkin_aktual',
        'nominal_pelunasan_kamar',
        'jenis_dokumen_jaminan',
        'nomor_dokumen_jaminan',
        'status_jaminan',
    ];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class, 'id_reservasi', 'id_reservasi');
    }

    public function pegawai()
    {
        return $this->belongsTo(User::class, 'id_pegawai', 'id');
    }

    public function metodePelunasan()
    {
        return $this->belongsTo(MetodePembayaran::class, 'id_metode_pelunasan', 'id_metode');
    }

    public function folio()
    {
        return $this->hasOne(Folio::class, 'id_checkin', 'id_checkin');
    }

    public function checkOut()
    {
        return $this->hasOne(CheckOut::class, 'id_checkin', 'id_checkin');
    }
}
