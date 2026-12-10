<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\User;
use Database\Seeders\MasterHotelSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IntegrasiSistemInformasiHotelTest extends TestCase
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

    public function test_publik_dapat_melihat_katalog_dan_detail_kamar(): void
    {
        $kamar = Kamar::where('status_kamar', 'Tersedia')->firstOrFail();

        $this->get(route('katalog'))
            ->assertStatus(200)
            ->assertSee($kamar->nomor_kamar);

        $this->get(route('kamar.detail', $kamar->id_kamar))
            ->assertStatus(200)
            ->assertSee($kamar->nomor_kamar);
    }

    public function test_tamu_dapat_mengakses_halaman_booking_dan_ditolak_di_halaman_pegawai(): void
    {
        $tamu = User::where('email', 'tamu@hotel.test')->firstOrFail();

        $this->actingAs($tamu)->get(route('booking.index'))->assertStatus(200);
        $this->actingAs($tamu)->get(route('reservasi.saya'))->assertStatus(200);

        // Tamu harus ditolak pada rute operasional pegawai & admin
        $this->actingAs($tamu)->get(route('dashboard'))->assertStatus(403);
        $this->actingAs($tamu)->get(route('check-in.index'))->assertStatus(403);
        $this->actingAs($tamu)->get(route('folio.index'))->assertStatus(403);
        $this->actingAs($tamu)->get(route('tipe-kamar.index'))->assertStatus(403);
    }

    public function test_resepsionis_dapat_mengakses_modul_reservasi_checkin_dan_folio(): void
    {
        $resepsionis = User::where('email', 'resepsionis@hotel.test')->firstOrFail();

        $this->actingAs($resepsionis)->get(route('dashboard'))->assertStatus(200);
        $this->actingAs($resepsionis)->get(route('reservasi.index'))->assertStatus(200);
        $this->actingAs($resepsionis)->get(route('check-in.index'))->assertStatus(200);
        $this->actingAs($resepsionis)->get(route('folio.index'))->assertStatus(200);
        $this->actingAs($resepsionis)->get(route('laporan.index'))->assertStatus(200);

        // Master Tipe Kamar khusus Admin
        $this->actingAs($resepsionis)->get(route('tipe-kamar.index'))->assertStatus(403);
    }

    public function test_admin_dapat_mengakses_master_data_hotel(): void
    {
        $admin = User::where('email', 'admin@hotel.test')->firstOrFail();

        $this->actingAs($admin)->get(route('dashboard'))->assertStatus(200);
        $this->actingAs($admin)->get(route('tipe-kamar.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('kamar.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('tamu.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('jenis-denda.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('metode-pembayaran.index'))->assertStatus(200);
    }
}
