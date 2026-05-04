<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin Perpustakaan',
            'email' => 'admin@perpustakaan.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create 90 siswa (3 kelas × 30)
        $kelas = ['X', 'XI', 'XII'];
        $jenisKelamin = ['L', 'P'];
        $counter = 1;

        foreach ($kelas as $k) {
            for ($i = 1; $i <= 30; $i++) {
                User::create([
                    'name' => 'Siswa ' . $k . ' - ' . str_pad($i, 2, '0', STR_PAD_LEFT),
                    'email' => 'siswa' . $counter . '@perpustakaan.com',
                    'password' => Hash::make('password'),
                    'role' => 'siswa',
                    'kelas' => $k,
                    'jenis_kelamin' => $jenisKelamin[array_rand($jenisKelamin)],
                    'email_verified_at' => now(),
                ]);
                $counter++;
            }
        }
    }
}
