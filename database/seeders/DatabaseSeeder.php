<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name'     => 'Staf Perpustakaan',
            'email'    => 'staf@perpus.com', // Ini email barunya
            'password' => Hash::make('staf123'), // Ini password barunya
            'role'     => 'staf',
        ]);
    }
}