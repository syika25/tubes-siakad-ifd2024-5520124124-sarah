<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Krs;

class KrsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Krs::create(['npm' => '2021110001', 'kode_matakuliah' => 'IF101']);
        Krs::create(['npm' => '2021110001', 'kode_matakuliah' => 'IF102']);
        Krs::create(['npm' => '2021110001', 'kode_matakuliah' => 'IF104']);
    }
}
