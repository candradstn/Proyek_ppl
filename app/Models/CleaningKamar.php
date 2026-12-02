<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CleaningKamar extends Model
{
    const STATUS_MENUNGGU          = 'Menunggu';
    const STATUS_SEDANG_DIKERJAKAN = 'Sedang Dikerjakan';
    const STATUS_SELESAI           = 'Selesai';

    protected $table = 'cleaning_kamar';
    protected $primaryKey = 'id_cleaning';

    protected $fillable = [
        'id_kamar',
        'id_checkout',
        'id_pegawai_hk',
        'waktu_mulai',
        'waktu_selesai',
        'status_cleaning',
        'catatan_kondisi_kamar',
    ];

    public function kamar()
    {
        return $this->belongsTo(Kamar::class, 'id_kamar', 'id_kamar');
    }

    public function checkOut()
    {
        return $this->belongsTo(CheckOut::class, 'id_checkout', 'id_checkout');
    }

    public function pegawaiHk()
    {
        return $this->belongsTo(User::class, 'id_pegawai_hk', 'id');
    }
}
