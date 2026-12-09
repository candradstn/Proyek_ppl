<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    const STATUS_TERSEDIA = 'Tersedia';

    const STATUS_DIPESAN = 'Dipesan';

    const STATUS_TERISI = 'Terisi';

    const STATUS_KOTOR = 'Kotor';

    const STATUS_SEDANG_DIBERSIHKAN = 'Sedang Dibersihkan';

    protected $table = 'kamar';

    protected $primaryKey = 'id_kamar';

    protected $fillable = [
        'id_tipe',
        'nomor_kamar',
        'lantai',
        'status_kamar',
        'foto',
        'foto_2',
        'foto_3',
        'foto_4',
        'foto_5',
    ];

    public function tipeKamar()
    {
        return $this->belongsTo(TipeKamar::class, 'id_tipe', 'id_tipe');
    }

    public function detailReservasi()
    {
        return $this->hasMany(DetailReservasi::class, 'id_kamar', 'id_kamar');
    }

    public function cleaningKamar()
    {
        return $this->hasMany(CleaningKamar::class, 'id_kamar', 'id_kamar');
    }
}
