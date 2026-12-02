<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetodePembayaran extends Model
{
    protected $table = 'metode_pembayaran';
    protected $primaryKey = 'id_metode';

    protected $fillable = [
        'nama_metode',
        'nomor_rekening',
    ];

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class, 'id_metode_bayar_awal', 'id_metode');
    }

    public function checkIn()
    {
        return $this->hasMany(CheckIn::class, 'id_metode_pelunasan', 'id_metode');
    }

    public function checkOut()
    {
        return $this->hasMany(CheckOut::class, 'id_metode_bayar_akhir', 'id_metode');
    }
}
