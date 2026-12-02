<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisDenda extends Model
{
    protected $table = 'jenis_denda';
    protected $primaryKey = 'id_jenis_denda';

    protected $fillable = [
        'nama_item',
        'kategori',
        'nominal_denda',
    ];

    public function detailFolio()
    {
        return $this->hasMany(DetailFolio::class, 'id_jenis_denda', 'id_jenis_denda');
    }
}
