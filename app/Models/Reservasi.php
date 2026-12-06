<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $table = 'reservasi';
    protected $primaryKey = 'id_reservasi';

    protected $fillable = [
        'kode_booking',
        'id_tamu',
        'id_channel',
        'id_pegawai',
        'id_metode_bayar_awal',
        'tgl_pesan',
        'tgl_checkin_rencana',
        'tgl_checkout_rencana',
        'total_harga_kamar',
        'nominal_bayar_awal',
        'sisa_tagihan_kamar',
        'bukti_bayar',
        'status_bayar_kamar',
        'status_reservasi',
    ];

    public function tamu()
    {
        return $this->belongsTo(Tamu::class, 'id_tamu', 'id_tamu');
    }

    public function channel()
    {
        return $this->belongsTo(ChannelReservasi::class, 'id_channel', 'id_channel');
    }

    public function pegawai()
    {
        return $this->belongsTo(User::class, 'id_pegawai', 'id');
    }

    public function metodeBayarAwal()
    {
        return $this->belongsTo(MetodePembayaran::class, 'id_metode_bayar_awal', 'id_metode');
    }

    public function details()
    {
        return $this->hasMany(DetailReservasi::class, 'id_reservasi', 'id_reservasi');
    }

    public function checkIn()
    {
        return $this->hasOne(CheckIn::class, 'id_reservasi', 'id_reservasi');
    }

    public function detailReservasi()
    {
        return $this->hasMany(DetailReservasi::class, 'id_reservasi', 'id_reservasi');
    }
}
