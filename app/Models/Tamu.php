<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    const PANJANG_NIK = 16;

    protected $table = 'tamu';
    protected $primaryKey = 'id_tamu';

    protected $fillable = [
        'user_id',
        'nik_ktp',
        'nama_lengkap',
        'no_hp',
        'email',
        'alamat',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class, 'id_tamu', 'id_tamu');
    }
}
