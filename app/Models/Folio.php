<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Folio extends Model
{
    protected $table = 'folio';
    protected $primaryKey = 'id_folio';

    protected $fillable = [
        'id_checkin',
        'total_biaya_kamar',
        'total_biaya_denda',
        'total_sudah_dibayar',
        'sisa_tagihan',
        'status_folio',
    ];

    public function checkIn()
    {
        return $this->belongsTo(CheckIn::class, 'id_checkin', 'id_checkin');
    }

    public function details()
    {
        return $this->hasMany(DetailFolio::class, 'id_folio', 'id_folio');
    }

    public function checkOut()
    {
        return $this->hasOne(CheckOut::class, 'id_folio', 'id_folio');
    }
}
