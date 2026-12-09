<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['nama_role' => 'resepsionis'], // ID 1
            ['nama_role' => 'housekeeper'], // ID 2
            ['nama_role' => 'tamu'],        // ID 3
            ['nama_role' => 'admin'],       // ID 4
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate($role);
        }
    }
}
