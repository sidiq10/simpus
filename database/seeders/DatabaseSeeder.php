<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Puskesmas',
            'email' => 'admin@puskesmas.test',
            'password' => Hash::make('123456'),
            'role' => 'admin',
        ]);

        // Dokter
        User::create([
            'name' => 'dr. Siti',
            'email' => 'dokter@puskesmas.test',
            'password' => Hash::make('123456'),
            'role' => 'dokter',
        ]);

        // Petugas Laboratorium
        User::create([
            'name' => 'Petugas Lab',
            'email' => 'lab@puskesmas.test',
            'password' => Hash::make('123456'),
            'role' => 'laboratorium',
        ]);
    }
}
