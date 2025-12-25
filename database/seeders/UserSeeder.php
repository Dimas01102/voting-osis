<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin OSIS',
            'email' => 'admin@osis.sch.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'has_voted' => false,
        ]);

        // Create sample siswa users
        User::create([
            'nis' => '2024001',
            'name' => 'Budi Santoso',
            'class' => 'XII IPA 1',
            'email' => 'budi@siswa.sch.id',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
            'has_voted' => false,
        ]);

        User::create([
            'nis' => '2024002',
            'name' => 'Siti Nurhaliza',
            'class' => 'XII IPA 2',
            'email' => 'siti@siswa.sch.id',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
            'has_voted' => false,
        ]);

        User::create([
            'nis' => '2024003',
            'name' => 'Ahmad Fauzi',
            'class' => 'XII IPS 1',
            'email' => 'ahmad@siswa.sch.id',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
            'has_voted' => false,
        ]);
    }
}
