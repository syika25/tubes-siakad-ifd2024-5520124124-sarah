<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Mahasiswa::create(['npm' => '2021110001', 'nidn' => '19850101', 'nama' => 'Andi Pratama']);
        Mahasiswa::create(['npm' => '2021110002', 'nidn' => '19900202', 'nama' => 'Dewi Lestari']);
        Mahasiswa::create(['npm' => '2021110003', 'nidn' => '19880303', 'nama' => 'Rizki Ramadhan']);
    }
}
