<?php

namespace Database\Seeders;

use App\Enums\AccountType;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'email' => 'siswa@chitravidya.sch.id',
                'name' => 'Made Arta Wijaya',
                'password' => Hash::make('password123'),
                'role' => UserRole::Kontributor,
                'tipe_akun' => AccountType::Siswa,
                'kelas_atau_mapel' => 'XII Perhotelan 1',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'email' => 'guru@chitravidya.sch.id',
                'name' => 'Drs. I Wayan Sudarsana, M.Pd.',
                'password' => Hash::make('password123'),
                'role' => UserRole::Kontributor,
                'tipe_akun' => AccountType::Guru,
                'kelas_atau_mapel' => 'Bahasa Indonesia',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'email' => 'editor@chitravidya.sch.id',
                'name' => 'Ni Kadek Ayu Lestari',
                'password' => Hash::make('password123'),
                'role' => UserRole::Editor,
                'tipe_akun' => AccountType::Siswa,
                'kelas_atau_mapel' => 'XI Kuliner 2',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $userData) {
            User::firstOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }
}
