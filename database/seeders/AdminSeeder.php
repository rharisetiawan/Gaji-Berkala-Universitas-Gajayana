<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'nip' => 'ADM001',
            'name' => 'HR Administrator',
            'email' => 'admin@uniga.ac.id',
            'password' => Hash::make('password'),
            'unit_kerja' => 'Biro SDM',
            'role' => 'admin_hr',
            'email_verified_at' => now(),
        ]);

        // Create some sample employees for testing
        $units = ['Fakultas Ekonomi', 'Fakultas Teknik', 'Fakultas Ilmu Sosial', 'Biro Administrasi Umum'];

        foreach (range(1, 10) as $i) {
            User::create([
                'nip' => '19900123201504100' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'name' => 'Pegawai Test ' . $i,
                'email' => 'pegawai' . $i . '@uniga.ac.id',
                'password' => Hash::make('password'),
                'unit_kerja' => $units[array_rand($units)],
                'role' => $i <= 5 ? 'dosen' : 'tendik',
                'last_tmt_date' => now()->subYears(rand(2, 6)),
                'next_tmt_date' => now()->subYears(rand(0, 4)),
                'email_verified_at' => now(),
            ]);
        }
    }
}
