<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MetodePembayaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $metode = [
            ['nama_metode' => 'Tunai'],
            ['nama_metode' => 'Transfer Bank'],
            ['nama_metode' => 'QRIS'],
            ['nama_metode' => 'Kartu Debit/Kredit'],
            ['nama_metode' => 'Virtual Account OTA'],
        ];

        DB::table('metode_pembayarans')->insertOrIgnore($metode);
    }
}
