<?php

namespace Tests\Feature;

use App\Models\CheckIn;
use App\Models\CheckOut;
use App\Models\CleaningKamar;
use App\Models\Folio;
use App\Models\JenisDenda;
use App\Models\Kamar;
use App\Models\MetodePembayaran;
use App\Models\Reservasi;
use App\Models\Tamu;
use App\Models\User;
use Database\Seeders\MasterHotelSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TransaksiEndToEndTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            RoleSeeder::class,
            UserSeeder::class,
            MasterHotelSeeder::class,
        ]);
    }

    public function test_siklus_lengkap_reservasi_online_hingga_cleaning_kamar(): void
    {
        Storage::fake('public');

        $tamuUser    = User::where('email', 'tamu@hotel.test')->firstOrFail();
        $resepsionis = User::where('email', 'resepsionis@hotel.test')->firstOrFail();
        $housekeeper = User::where('email', 'housekeeper@hotel.test')->firstOrFail();

        // Kamar 201 (Superior: Rp 450.000/malam, status Tersedia)
        $kamar       = Kamar::where('nomor_kamar', '201')->firstOrFail();
        $metodeTransfer = MetodePembayaran::where('nama_metode', 'Transfer BCA')->firstOrFail();
        $metodeTunai = MetodePembayaran::where('nama_metode', 'Tunai')->firstOrFail();
        $jenisDenda  = JenisDenda::where('nama_item', 'Gelas / Cangkir Pecah')->firstOrFail(); // Rp 50.000

        $tglCheckIn  = now()->toDateString();
        $tglCheckOut = now()->addDays(2)->toDateString(); // 2 malam = Rp 900.000 (DP 30% = Rp 270.000)

        // =========================================================================
        // TAHAP 1: Tamu melakukan Booking Online (Status Pending, kunci kamar 15 menit)
        // =========================================================================
        $resBooking = $this->actingAs($tamuUser)->post(route('booking.store'), [
            'nik_ktp'              => '3578011205990001',
            'nama_lengkap'         => 'Andi Pratama',
            'no_hp'                => '081234567890',
            'alamat'               => 'Jl. Dharmawangsa No. 12, Surabaya',
            'tgl_checkin_rencana'  => $tglCheckIn,
            'tgl_checkout_rencana' => $tglCheckOut,
            'kamar_ids'            => [$kamar->id_kamar],
        ]);

        $reservasi = Reservasi::latest('id_reservasi')->firstOrFail();
        $resBooking->assertRedirect(route('booking.bayar', $reservasi->kode_booking));

        $this->assertDatabaseHas('reservasi', [
            'id_reservasi'       => $reservasi->id_reservasi,
            'total_harga_kamar'  => 900000,
            'nominal_bayar_awal' => 270000,
            'sisa_tagihan_kamar' => 630000,
            'status_bayar_kamar' => 'Belum Bayar',
            'status_reservasi'   => 'Pending',
        ]);
        $this->assertDatabaseHas('detail_reservasi', [
            'id_reservasi'     => $reservasi->id_reservasi,
            'id_kamar'         => $kamar->id_kamar,
            'harga_saat_pesan' => 450000,
            'subtotal'         => 900000,
        ]);

        // =========================================================================
        // TAHAP 2: Tamu mengunggah Bukti Bayar DP 30% -> Otomatis Confirmed
        // =========================================================================
        $buktiFile = UploadedFile::fake()->create('bukti-dp.pdf', 100, 'application/pdf');

        $resBayar = $this->actingAs($tamuUser)->post(
            route('booking.bayar.store', $reservasi->kode_booking),
            [
                'id_metode_bayar_awal' => $metodeTransfer->id_metode,
                'bukti_bayar'          => $buktiFile,
            ]
        );

        $resBayar->assertRedirect(route('booking.sukses', $reservasi->kode_booking));
        $reservasi->refresh();

        $this->assertTrue(Storage::disk('public')->exists($reservasi->bukti_bayar));
        $this->assertDatabaseHas('reservasi', [
            'id_reservasi'       => $reservasi->id_reservasi,
            'status_bayar_kamar' => 'DP Lunas',
            'status_reservasi'   => 'Confirmed',
        ]);
        $this->assertDatabaseHas('kamar', [
            'id_kamar'     => $kamar->id_kamar,
            'status_kamar' => 'Dipesan',
        ]);

        // =========================================================================
        // TAHAP 3: Resepsionis memproses Check-In (Pelunasan 70% + Jaminan KTP + Buka Folio)
        // =========================================================================
        $this->flushSession();

        $resCheckIn = $this->actingAs($resepsionis)->post(
            route('check-in.store', $reservasi->id_reservasi),
            [
                'id_metode_pelunasan'     => $metodeTunai->id_metode,
                'nominal_pelunasan_kamar' => 630000,
                'jenis_dokumen_jaminan'   => 'KTP',
                'nomor_dokumen_jaminan'   => '3578011205990001',
            ]
        );

        $resCheckIn->assertRedirect(route('check-in.index'));

        $checkIn = CheckIn::where('id_reservasi', $reservasi->id_reservasi)->firstOrFail();
        $this->assertDatabaseHas('check_in', [
            'id_checkin'              => $checkIn->id_checkin,
            'nominal_pelunasan_kamar' => 630000,
            'status_jaminan'          => 'Ditahan',
        ]);
        $this->assertDatabaseHas('reservasi', [
            'id_reservasi'       => $reservasi->id_reservasi,
            'sisa_tagihan_kamar' => 0,
            'status_bayar_kamar' => 'Lunas',
            'status_reservasi'   => 'Checked-In',
        ]);
        $this->assertDatabaseHas('kamar', [
            'id_kamar'     => $kamar->id_kamar,
            'status_kamar' => 'Terisi',
        ]);

        $folio = Folio::where('id_checkin', $checkIn->id_checkin)->firstOrFail();
        $this->assertDatabaseHas('folio', [
            'id_folio'          => $folio->id_folio,
            'total_biaya_kamar' => 900000,
            'total_biaya_denda' => 0,
            'sisa_tagihan'      => 0,
            'status_folio'      => 'Aktif',
        ]);

        // =========================================================================
        // TAHAP 4: Pencatatan Denda pada Folio (2x Gelas Pecah = Rp 100.000)
        // =========================================================================
        $resDenda = $this->actingAs($resepsionis)->post(
            route('folio.details.store', $folio->id_folio),
            [
                'id_jenis_denda'   => $jenisDenda->id_jenis_denda,
                'waktu_kejadian'   => now()->format('Y-m-d H:i:s'),
                'jumlah'           => 2,
                'catatan_kejadian' => '2 gelas minum pecah di meja kamar',
            ]
        );

        $resDenda->assertRedirect(route('folio.show', $folio->id_folio));
        $this->assertDatabaseHas('detail_folio', [
            'id_folio'       => $folio->id_folio,
            'id_jenis_denda' => $jenisDenda->id_jenis_denda,
            'jumlah'         => 2,
            'subtotal'       => 100000,
        ]);
        $this->assertDatabaseHas('folio', [
            'id_folio'          => $folio->id_folio,
            'total_biaya_denda' => 100000,
            'sisa_tagihan'      => 100000,
            'status_folio'      => 'Aktif',
        ]);

        // =========================================================================
        // TAHAP 5: Resepsionis memproses Check-Out -> Jaminan Kembali & Antrean Cleaning
        // =========================================================================
        $resCheckOut = $this->actingAs($resepsionis)->post(
            route('checkout.store', $folio->id_folio),
            [
                'id_metode_bayar_akhir' => $metodeTunai->id_metode,
                'catatan_checkout'      => 'Denda gelas pecah dibayar tunai saat check-out',
            ]
        );

        $resCheckOut->assertRedirect(route('dashboard'));

        $checkOut = CheckOut::where('id_checkin', $checkIn->id_checkin)->firstOrFail();
        $this->assertDatabaseHas('check_out', [
            'id_checkout'          => $checkOut->id_checkout,
            'total_biaya_kamar'    => 900000,
            'total_denda_folio'    => 100000,
            'total_keseluruhan'    => 1000000,
            'nominal_bayar_akhir'  => 100000,
            'jaminan_dikembalikan' => true,
        ]);
        $this->assertDatabaseHas('folio', [
            'id_folio'            => $folio->id_folio,
            'total_sudah_dibayar' => 1000000,
            'sisa_tagihan'        => 0,
            'status_folio'        => 'Lunas',
        ]);
        $this->assertDatabaseHas('check_in', [
            'id_checkin'     => $checkIn->id_checkin,
            'status_jaminan' => 'Dikembalikan',
        ]);
        $this->assertDatabaseHas('reservasi', [
            'id_reservasi'     => $reservasi->id_reservasi,
            'status_reservasi' => 'Selesai',
        ]);
        $this->assertDatabaseHas('kamar', [
            'id_kamar'     => $kamar->id_kamar,
            'status_kamar' => 'Kotor',
        ]);

        $cleaning = CleaningKamar::where('id_checkout', $checkOut->id_checkout)->firstOrFail();
        $this->assertDatabaseHas('cleaning_kamar', [
            'id_cleaning'     => $cleaning->id_cleaning,
            'id_kamar'        => $kamar->id_kamar,
            'status_cleaning' => 'Menunggu',
        ]);

        // =========================================================================
        // TAHAP 6: Housekeeper mengerjakan & menyelesaikan Pembersihan Kamar -> Tersedia
        // =========================================================================
        $this->flushSession();

        $this->actingAs($housekeeper)
            ->patch(route('cleaning.mulai', $cleaning->id_cleaning))
            ->assertRedirect(route('cleaning.index'));

        $this->assertDatabaseHas('cleaning_kamar', [
            'id_cleaning'     => $cleaning->id_cleaning,
            'id_pegawai_hk'   => $housekeeper->id,
            'status_cleaning' => 'Sedang Dikerjakan',
        ]);
        $this->assertDatabaseHas('kamar', [
            'id_kamar'     => $kamar->id_kamar,
            'status_kamar' => 'Sedang Dibersihkan',
        ]);

        $this->actingAs($housekeeper)
            ->patch(route('cleaning.selesai', $cleaning->id_cleaning), [
                'catatan_kondisi_kamar' => 'Kamar sudah dibersihkan, sprei dan gelas diganti baru.',
            ])
            ->assertRedirect(route('cleaning.index'));

        $this->assertDatabaseHas('cleaning_kamar', [
            'id_cleaning'     => $cleaning->id_cleaning,
            'status_cleaning' => 'Selesai',
        ]);
        $this->assertDatabaseHas('kamar', [
            'id_kamar'     => $kamar->id_kamar,
            'status_kamar' => 'Tersedia',
        ]);
    }

    public function test_sistem_menolak_double_booking_pada_tanggal_yang_beririsan(): void
    {
        $tamu1 = User::where('email', 'tamu@hotel.test')->firstOrFail();
        $tamu2 = User::where('email', 'rina@hotel.test')->firstOrFail();
        $kamar = Kamar::where('nomor_kamar', '301')->firstOrFail();

        $checkIn  = now()->addDays(5)->toDateString();
        $checkOut = now()->addDays(8)->toDateString();

        // Tamu 1 mengunci kamar 301 pada H+5 s.d. H+8
        $this->actingAs($tamu1)->post(route('booking.store'), [
            'nik_ktp'              => '3578011205990001',
            'nama_lengkap'         => 'Andi Pratama',
            'no_hp'                => '081234567890',
            'tgl_checkin_rencana'  => $checkIn,
            'tgl_checkout_rencana' => $checkOut,
            'kamar_ids'            => [$kamar->id_kamar],
        ]);

        // Tamu 2 mencoba memesan kamar 301 pada tanggal yang beririsan (H+6 s.d. H+9)
        $resBentrok = $this->actingAs($tamu2)->post(route('booking.store'), [
            'nik_ktp'              => '3578022408000002',
            'nama_lengkap'         => 'Rina Kusuma',
            'no_hp'                => '081298765432',
            'tgl_checkin_rencana'  => now()->addDays(6)->toDateString(),
            'tgl_checkout_rencana' => now()->addDays(9)->toDateString(),
            'kamar_ids'            => [$kamar->id_kamar],
        ]);

        $resBentrok->assertSessionHas('error');
        $this->assertSame(1, Reservasi::count());
    }

    public function test_reservasi_walk_in_oleh_resepsionis_langsung_lunas_dan_confirmed(): void
    {
        $resepsionis = User::where('email', 'resepsionis@hotel.test')->firstOrFail();
        $tamuWalkIn  = Tamu::where('nik_ktp', '3578031504950003')->firstOrFail();
        $kamar       = Kamar::where('nomor_kamar', '401')->firstOrFail(); // Executive Suite: Rp 950.000/malam
        $metodeTunai = MetodePembayaran::where('nama_metode', 'Tunai')->firstOrFail();

        $resWalkIn = $this->actingAs($resepsionis)->post(route('reservasi.walkin.store'), [
            'id_tamu'              => $tamuWalkIn->id_tamu,
            'tgl_checkin_rencana'  => now()->toDateString(),
            'tgl_checkout_rencana' => now()->addDay()->toDateString(),
            'id_metode_bayar_awal' => $metodeTunai->id_metode,
            'kamar_ids'            => [$kamar->id_kamar],
        ]);

        $resWalkIn->assertRedirect(route('reservasi.index'));

        $this->assertDatabaseHas('reservasi', [
            'id_tamu'            => $tamuWalkIn->id_tamu,
            'total_harga_kamar'  => 950000,
            'nominal_bayar_awal' => 950000,
            'sisa_tagihan_kamar' => 0,
            'status_bayar_kamar' => 'Lunas',
            'status_reservasi'   => 'Confirmed',
        ]);
        $this->assertDatabaseHas('kamar', [
            'id_kamar'     => $kamar->id_kamar,
            'status_kamar' => 'Dipesan',
        ]);
    }
}
