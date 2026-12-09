<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Tamu;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $roleResepsionis = Role::where('nama_role', 'resepsionis')->first();
        $roleHousekeeper = Role::where('nama_role', 'housekeeper')->first();
        $roleTamu = Role::where('nama_role', 'tamu')->first();
        $roleAdmin = Role::where('nama_role', 'admin')->first();

        // 1. Akun Resepsionis
        $resepsionis = User::firstOrCreate(
            ['email' => 'resepsionis@hotel.test'],
            [
                'name' => 'Budi Resepsionis',
                'password' => Hash::make('password'),
            ]
        );
        UserRole::where('user_id', $resepsionis->id)->delete();
        UserRole::create([
            'user_id' => $resepsionis->id,
            'role_id' => $roleResepsionis->id,
        ]);
        // 2. Akun Housekeeper
        $housekeeper = User::firstOrCreate(
            ['email' => 'housekeeper@hotel.test'],
            [
                'name' => 'Siti Housekeeper',
                'password' => Hash::make('password'),
            ]
        );
        UserRole::where('user_id', $housekeeper->id)->delete();
        UserRole::firstOrCreate([
            'user_id' => $housekeeper->id,
            'role_id' => $roleHousekeeper->id,
        ]);

        // 3. Akun Tamu Online 1 (+ profil tabel tamu)
        $tamuUser1 = User::firstOrCreate(
            ['email' => 'tamu@hotel.test'],
            [
                'name' => 'Andi Pratama',
                'password' => Hash::make('password'),
            ]
        );
        UserRole::firstOrCreate([
            'user_id' => $tamuUser1->id,
            'role_id' => $roleTamu->id,
        ]);
        Tamu::firstOrCreate(
            ['nik_ktp' => '3578011205990001'],
            [
                'user_id' => $tamuUser1->id,
                'nama_lengkap' => 'Andi Pratama',
                'no_hp' => '081234567890',
                'email' => 'tamu@hotel.test',
                'alamat' => 'Jl. Dharmawangsa No. 12, Surabaya',
            ]
        );

        // 4. Akun Tamu Online 2 (+ profil tabel tamu)
        $tamuUser2 = User::firstOrCreate(
            ['email' => 'rina@hotel.test'],
            [
                'name' => 'Rina Kusuma',
                'password' => Hash::make('password'),
            ]
        );
        UserRole::firstOrCreate([
            'user_id' => $tamuUser2->id,
            'role_id' => $roleTamu->id,
        ]);
        Tamu::firstOrCreate(
            ['nik_ktp' => '3578022408000002'],
            [
                'user_id' => $tamuUser2->id,
                'nama_lengkap' => 'Rina Kusuma',
                'no_hp' => '081298765432',
                'email' => 'rina@hotel.test',
                'alamat' => 'Jl. Gubeng Kertajaya No. 45, Surabaya',
            ]
        );

        // 5. Akun Admin (akses CRUD Master)
        $admin = User::firstOrCreate(
            ['email' => 'admin@hotel.test'],
            [
                'name' => 'Admin Hotel',
                'password' => Hash::make('password'),
            ]
        );
        if ($roleAdmin) {
            UserRole::where('user_id', $admin->id)->delete();
            UserRole::create([
                'user_id' => $admin->id,
                'role_id' => $roleAdmin->id,
            ]);
        }
    }
}
