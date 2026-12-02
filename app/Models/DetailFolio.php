<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailFolio extends Model
{
    protected $table = 'detail_folio';
    protected $primaryKey = 'id_detail_folio';

    protected $fillable = [
        'id_folio',
        'id_jenis_denda',
        'id_pegawai',
        'waktu_kejadian',
        'jumlah',
        'nominal_satuan',
        'subtotal',
        'catatan_kejadian',
    ];

    public function folio()
    {
        return $this->belongsTo(Folio::class, 'id_folio', 'id_folio');
    }

    public function jenisDenda()
    {
        return $this->belongsTo(JenisDenda::class, 'id_jenis_denda', 'id_jenis_denda');
    }

    public function pegawai()
    {
        return $this->belongsTo(User::class, 'id_pegawai', 'id');
    }
}
