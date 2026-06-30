<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Dosen;

class DosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Dosen::create(['nidn' => '19850101', 'nama' => 'Dr. Ahmad Fauzi, M.Kom']);
        Dosen::create(['nidn' => '19900202', 'nama' => 'Dr. Siti Aminah, M.T']);
        Dosen::create(['nidn' => '19880303', 'nama' => 'Budi Santoso, M.Cs']);
        Dosen::create(['nidn' => '19920404', 'nama' => 'Rina Wijaya, M.Kom']);
        Dosen::create(['nidn' => '19870505', 'nama' => 'Joko Susilo, M.T']);
    }
}
