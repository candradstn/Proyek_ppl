<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChannelReservasi extends Model
{
    const SKEMA_LUNAS = 'Lunas';
    const SKEMA_DP    = 'DP';

    protected $table = 'channel_reservasi';
    protected $primaryKey = 'id_channel';

    protected $fillable = [
        'nama_channel',
        'skema_bayar_awal',
        'persen_bayar_awal',
    ];

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class, 'id_channel', 'id_channel');
    }
}
