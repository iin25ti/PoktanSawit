<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@poktansawit.test'],
            [
                'nama_user' => 'Super Admin',
                'password' => 'password',
                'role' => User::ROLE_SUPER_ADMIN,
                'no_telepon' => '081200000000',
                'status_akun' => 'aktif',
            ]
        );
    }
}
