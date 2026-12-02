<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Proposal; // <-- Tambahkan ini
use Illuminate\Database\Seeder;
use Illuminate\Support\Str; // <-- Tambahkan ini

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Gunakan updateOrCreate agar seeder aman dijalankan berkali-kali
        Admin::updateOrCreate(
            ['email' => 'pusat@example.com'],
            [
                'nama' => 'Admin Pusat',
                'password' => bcrypt('password'),
                'role' => 'Pusat',
            ]
        );
        
        Admin::updateOrCreate(
            ['email' => 'pimpinan@example.com'],
            [
                'nama' => 'Pimpinan',
                'password' => bcrypt('password'),
                'role' => 'Pimpinan',
            ]
        );

        Admin::updateOrCreate(
            ['email' => 'admin.jabar@example.com'],
            [
                'nama' => 'Admin Provinsi Jawa Barat',
                'password' => bcrypt('password'),
                'role' => 'Provinsi',
                'provinsi' => 'Jawa Barat'
            ]
        );

        // --- Loop untuk membuat semua akun Verifikator ---
        $subdits = Proposal::SEMUA_SUBDIT;

        foreach ($subdits as $subdit) {
            $emailFriendlySubdit = Str::slug($subdit, '.'); // Mengubah "Kelembagaan" -> "kelembagaan"
            Admin::updateOrCreate(
                ['email' => 'verif.' . $emailFriendlySubdit . '@example.com'],
                [
                    'nama' => 'Verifikator ' . $subdit,
                    'password' => bcrypt('password'),
                    'role' => 'Verifikator',
                    'subdit' => $subdit
                ]
            );
        }
    }
}