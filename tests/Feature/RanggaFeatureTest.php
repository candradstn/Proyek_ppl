<?php

namespace Tests\Feature;

use App\Models\ChannelReservasi;
use App\Models\Role;
use App\Models\User;
use App\Models\UserRole;
use Database\Seeders\MasterHotelSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RanggaFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function buatUserDenganRole(string $namaRole): User
    {
        $role = Role::firstOrCreate(['nama_role' => $namaRole]);
        $user = User::factory()->create();

        UserRole::create([
            'user_id' => $user->id,
            'role_id' => $role->id_role ?? $role->id,
        ]);

        return $user;
    }

    private function siapkanDataCleaning(User $resepsionis): array
    {
        $this->seed(MasterHotelSeeder::class);

        $idKamar   = DB::table('kamar')->where('status_kamar', 'Kotor')->value('id_kamar');
        $idTamu    = DB::table('tamu')->value('id_tamu');
        $idChannel = DB::table('channel_reservasi')->value('id_channel');

        $idReservasi = DB::table('reservasi')->insertGetId([
            'kode_booking'         => 'RSV-TEST-001',
            'id_tamu'              => $idTamu,
            'id_channel'           => $idChannel,
            'id_pegawai'           => $resepsionis->id,
            'tgl_pesan'            => now(),
            'tgl_checkin_rencana'  => now()->toDateString(),
            'tgl_checkout_rencana' => now()->addDay()->toDateString(),
            'total_harga_kamar'    => 350000,
            'nominal_bayar_awal'   => 350000,
            'sisa_tagihan_kamar'   => 0,
            'status_bayar_kamar'   => 'Lunas',
            'status_reservasi'     => 'Selesai',
            'created_at'           => now(),
            'updated_at'           => now(),
        ], 'id_reservasi');

        $idCheckin = DB::table('check_in')->insertGetId([
            'id_reservasi'          => $idReservasi,
            'id_pegawai'            => $resepsionis->id,
            'waktu_checkin_aktual'  => now(),
            'nomor_dokumen_jaminan' => '3578031504950003',
            'status_jaminan'        => 'Dikembalikan',
            'created_at'            => now(),
            'updated_at'            => now(),
        ], 'id_checkin');

        $idFolio = DB::table('folio')->insertGetId([
            'id_checkin'          => $idCheckin,
            'total_biaya_kamar'   => 350000,
            'total_sudah_dibayar' => 350000,
            'status_folio'        => 'Lunas',
            'created_at'          => now(),
            'updated_at'          => now(),
        ], 'id_folio');

        $idCheckout = DB::table('check_out')->insertGetId([
            'id_checkin'            => $idCheckin,
            'id_folio'              => $idFolio,
            'id_pegawai'            => $resepsionis->id,
            'waktu_checkout_aktual' => now(),
            'total_biaya_kamar'     => 350000,
            'total_keseluruhan'     => 350000,
            'jaminan_dikembalikan'  => true,
            'created_at'            => now(),
            'updated_at'            => now(),
        ], 'id_checkout');

        $idCleaning = DB::table('cleaning_kamar')->insertGetId([
            'id_checkout'     => $idCheckout,
            'id_kamar'        => $idKamar,
            'status_cleaning' => 'Menunggu',
            'created_at'      => now(),
            'updated_at'      => now(),
        ], 'id_cleaning');

        return [
            'id_cleaning' => $idCleaning,
            'id_kamar'    => $idKamar,
        ];
    }

    public function test_guest_dialihkan_ke_login_pada_semua_rute_internal(): void
    {
        $this->get('/jenis-denda')->assertRedirect('/login');
        $this->get('/channel-reservasi')->assertRedirect('/login');
        $this->get('/cleaning')->assertRedirect('/login');
        $this->get('/laporan')->assertRedirect('/login');
    }

    public function test_non_admin_ditolak_403_pada_rute_khusus_admin(): void
    {
        $housekeeper = $this->buatUserDenganRole('housekeeper');
        $resepsionis = $this->buatUserDenganRole('resepsionis');

        $this->actingAs($housekeeper)->get('/jenis-denda')->assertStatus(403);
        $this->actingAs($housekeeper)->get('/channel-reservasi')->assertStatus(403);
        $this->actingAs($housekeeper)->get('/laporan')->assertStatus(403);

        $this->actingAs($resepsionis)->get('/jenis-denda')->assertStatus(403);
        $this->actingAs($resepsionis)->get('/channel-reservasi')->assertStatus(403);
        $this->actingAs($resepsionis)->get('/laporan')->assertStatus(403);
    }

    public function test_admin_dapat_mengelola_master_jenis_denda_dan_channel(): void
    {
        $admin = $this->buatUserDenganRole('admin');

        $this->actingAs($admin)->post('/jenis-denda', [
            'nama_item'     => 'Kunci Kamar Hilang',
            'kategori'      => 'Kerusakan',
            'nominal_denda' => 150000,
        ])->assertRedirect('/jenis-denda');

        $this->assertDatabaseHas('jenis_denda', ['nama_item' => 'Kunci Kamar Hilang']);

        $this->actingAs($admin)->post('/channel-reservasi', [
            'nama_channel'      => 'Traveloka',
            'skema_bayar_awal'  => 'DP',
            'persen_bayar_awal' => 30,
        ])->assertRedirect('/channel-reservasi');

        $this->assertDatabaseHas('channel_reservasi', ['nama_channel' => 'Traveloka']);
    }

    public function test_admin_dapat_membuka_laporan_dan_filter_tanggal(): void
    {
        $admin = $this->buatUserDenganRole('admin');

        $this->actingAs($admin)
            ->get('/laporan?tanggal_mulai=2026-12-01&tanggal_selesai=2026-12-31')
            ->assertStatus(200)
            ->assertSee('Laporan Operasional');
    }

    public function test_resepsionis_ditolak_403_pada_rute_khusus_housekeeper(): void
    {
        $resepsionis = $this->buatUserDenganRole('resepsionis');
        $data        = $this->siapkanDataCleaning($resepsionis);

        $this->actingAs($resepsionis)
            ->get('/cleaning')
            ->assertStatus(403);

        $this->actingAs($resepsionis)
            ->get('/cleaning/inspection')
            ->assertStatus(403);

        $this->actingAs($resepsionis)
            ->patch("/cleaning/{$data['id_cleaning']}/mulai")
            ->assertStatus(403);
    }

    public function test_housekeeper_dapat_menyelesaikan_alur_cleaning_kamar(): void
    {
        $resepsionis = $this->buatUserDenganRole('resepsionis');
        $housekeeper = $this->buatUserDenganRole('housekeeper');
        $data        = $this->siapkanDataCleaning($resepsionis);

        // Tahap 1: Housekeeper mulai membersihkan
        $this->actingAs($housekeeper)
            ->patch("/cleaning/{$data['id_cleaning']}/mulai")
            ->assertRedirect('/cleaning');

        $this->assertDatabaseHas('cleaning_kamar', [
            'id_cleaning'     => $data['id_cleaning'],
            'id_pegawai_hk'   => $housekeeper->id,
            'status_cleaning' => 'Sedang Dikerjakan',
        ]);
        $this->assertDatabaseHas('kamar', [
            'id_kamar'     => $data['id_kamar'],
            'status_kamar' => 'Sedang Dibersihkan',
        ]);

        // Tahap 2: Housekeeper menyelesaikan pembersihan
        $this->actingAs($housekeeper)
            ->patch("/cleaning/{$data['id_cleaning']}/selesai", [
                'catatan_kondisi_kamar' => 'Kamar bersih dan rapi.',
            ])
            ->assertRedirect('/cleaning');

        $this->assertDatabaseHas('cleaning_kamar', [
            'id_cleaning'           => $data['id_cleaning'],
            'status_cleaning'       => 'Selesai',
            'catatan_kondisi_kamar' => 'Kamar bersih dan rapi.',
        ]);
        $this->assertDatabaseHas('kamar', [
            'id_kamar'     => $data['id_kamar'],
            'status_kamar' => 'Tersedia',
        ]);
    }
}
