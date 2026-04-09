<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // Tambahkan import ini
use Illuminate\Support\Facades\Hash; // Lebih aman pakai Hash::make

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Gunakan truncate untuk membersihkan data lama sebelum mengisi (Opsional)
        // User::truncate(); 

        User::create([
            'name' => 'Luthfy Staf',
            'email' => 'luthfy@admin.com',
            'password' => Hash::make('password'),
            'role' => 'staf',
        ]);

        User::create([
            'name' => 'Anggota Keren',
            'email' => 'anggota@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'anggota',
        ]);
    }
}