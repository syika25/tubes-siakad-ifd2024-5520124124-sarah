<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin SIAKAD',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'nidn' => null, 
            'npm' => null,  
        ]);

        //Akun MAHASISWA 1 (Andi)
        User::create([
            'name' => 'Andi Pratama',
            'email' => 'andi@gmail.com',
            'password' => Hash::make('andi123'),
            'role' => 'mahasiswa',
            'npm' => '2021110001', 
            'nidn' => null,
        ]);

        //Akun MAHASISWA 2 (Dewi)
        User::create([
            'name' => 'Dewi Lestari',
            'email' => 'dewi@gmail.com',
            'password' => Hash::make('dewi123'),
            'role' => 'mahasiswa',
            'npm' => '2021110002', 
            'nidn' => null,
        ]);

        //Akun MAHASISWA 3 (Rizki)
        User::create([
            'name' => 'Rizki Ramadhan',
            'email' => 'rizki@gmail.com',
            'password' => Hash::make('rizki123'),
            'role' => 'mahasiswa',
            'npm' => '2021110003', 
            'nidn' => null,
        ]);
    }
}
