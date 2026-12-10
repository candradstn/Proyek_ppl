<?php

namespace Database\Seeders;

use App\Models\ChannelReservasi;
use App\Models\JenisDenda;
use App\Models\Kamar;
use App\Models\MetodePembayaran;
use App\Models\Tamu;
use App\Models\TipeKamar;
use Illuminate\Database\Seeder;

class MasterHotelSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Channel Reservasi (2 Jalur)
        ChannelReservasi::firstOrCreate(
            ['nama_channel' => 'Di Tempat'],
            ['skema_bayar_awal' => 'Lunas', 'persen_bayar_awal' => 100]
        );
        ChannelReservasi::firstOrCreate(
            ['nama_channel' => 'Online Website'],
            ['skema_bayar_awal' => 'DP', 'persen_bayar_awal' => 30]
        );

        // 2. Tipe Kamar (M1)
        $standard = TipeKamar::firstOrCreate(
            ['nama_tipe' => 'Standard'],
            [
                'kapasitas_tamu'  => 2,
                'harga_per_malam' => 350000,
                'fasilitas'       => 'AC, TV 32 Inch, WiFi, Queen Bed',
            ]
        );
        $superior = TipeKamar::firstOrCreate(
            ['nama_tipe' => 'Superior'],
            [
                'kapasitas_tamu'  => 2,
                'harga_per_malam' => 450000,
                'fasilitas'       => 'AC, Smart TV, WiFi, Twin/Queen Bed, Pembuat Kopi',
            ]
        );
        $deluxe = TipeKamar::firstOrCreate(
            ['nama_tipe' => 'Deluxe'],
            [
                'kapasitas_tamu'  => 3,
                'harga_per_malam' => 600000,
                'fasilitas'       => 'AC, Smart TV 43 Inch, WiFi, Water Heater, Balkon',
            ]
        );
        $suite = TipeKamar::firstOrCreate(
            ['nama_tipe' => 'Executive Suite'],
            [
                'kapasitas_tamu'  => 4,
                'harga_per_malam' => 950000,
                'fasilitas'       => 'AC, Smart TV, WiFi, Bathtub, Ruang Tamu, Minibar',
            ]
        );

        // 3. Unit Kamar (berelasi ke Tipe Kamar)
        $daftarKamar = [
            ['id_tipe' => $standard->id_tipe, 'nomor_kamar' => '101', 'lantai' => 1, 'status_kamar' => 'Tersedia'],
            ['id_tipe' => $standard->id_tipe, 'nomor_kamar' => '102', 'lantai' => 1, 'status_kamar' => 'Tersedia'],
            ['id_tipe' => $standard->id_tipe, 'nomor_kamar' => '103', 'lantai' => 1, 'status_kamar' => 'Tersedia'],
            ['id_tipe' => $superior->id_tipe, 'nomor_kamar' => '201', 'lantai' => 2, 'status_kamar' => 'Tersedia'],
            ['id_tipe' => $superior->id_tipe, 'nomor_kamar' => '202', 'lantai' => 2, 'status_kamar' => 'Tersedia'],
            ['id_tipe' => $deluxe->id_tipe,   'nomor_kamar' => '301', 'lantai' => 3, 'status_kamar' => 'Tersedia'],
            ['id_tipe' => $deluxe->id_tipe,   'nomor_kamar' => '302', 'lantai' => 3, 'status_kamar' => 'Tersedia'],
            ['id_tipe' => $suite->id_tipe,    'nomor_kamar' => '401', 'lantai' => 4, 'status_kamar' => 'Tersedia'],
        ];

        foreach ($daftarKamar as $k) {
            $nomor = $k['nomor_kamar'];
            $k['foto'] = 'images/kamar/kamar-'.$nomor.'.jpg';
            $k['foto_2'] = 'images/kamar/kamar-'.$nomor.'-2.jpg';
            $k['foto_3'] = 'images/kamar/kamar-'.$nomor.'-3.jpg';
            $k['foto_4'] = 'images/kamar/kamar-'.$nomor.'-4.jpg';
            $k['foto_5'] = 'images/kamar/kamar-'.$nomor.'-5.jpg';

            $kamar = Kamar::firstOrCreate(['nomor_kamar' => $nomor], $k);
            if (! $kamar->foto) {
                $kamar->update([
                    'foto' => $k['foto'],
                    'foto_2' => $k['foto_2'],
                    'foto_3' => $k['foto_3'],
                    'foto_4' => $k['foto_4'],
                    'foto_5' => $k['foto_5'],
                ]);
            }
        }

        // 4. Tambahan Data Tamu Walk-in (tanpa user_id login)
        Tamu::firstOrCreate(
            ['nik_ktp' => '3578031504950003'],
            [
                'user_id'      => null,
                'nama_lengkap' => 'Dedi Santoso',
                'no_hp'        => '085611223344',
                'email'        => 'dedi.walkin@mail.test',
                'alamat'       => 'Jl. Ahmad Yani No. 88, Sidoarjo',
            ]
        );

        // 5. Jenis Denda
        $denda = [
            ['nama_item' => 'Merokok di Dalam Kamar', 'kategori' => 'Pelanggaran', 'nominal_denda' => 250000],
            ['nama_item' => 'Late Check-Out (> 2 Jam)', 'kategori' => 'Pelanggaran', 'nominal_denda' => 150000],
            ['nama_item' => 'Kunci / Kartu Akses Hilang', 'kategori' => 'Kerusakan', 'nominal_denda' => 150000],
            ['nama_item' => 'Gelas / Cangkir Pecah', 'kategori' => 'Kerusakan', 'nominal_denda' => 50000],
            ['nama_item' => 'Sprei / Handuk Noda Permanen', 'kategori' => 'Kerusakan', 'nominal_denda' => 200000],
        ];

        foreach ($denda as $d) {
            JenisDenda::firstOrCreate(['nama_item' => $d['nama_item']], $d);
        }

        // 6. Metode Pembayaran
        $metode = [
            ['nama_metode' => 'Tunai', 'nomor_rekening' => null],
            ['nama_metode' => 'Transfer BCA', 'nomor_rekening' => '1234567890 a.n. Hotel California'],
            ['nama_metode' => 'QRIS', 'nomor_rekening' => null],
        ];

        foreach ($metode as $m) {
            MetodePembayaran::firstOrCreate(['nama_metode' => $m['nama_metode']], $m);
        }
    }
}
