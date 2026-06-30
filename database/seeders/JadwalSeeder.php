<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Jadwal;

class JadwalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Jadwal::create(['kode_matakuliah' => 'IF101', 'nidn' => '19850101', 'kelas' => 'A', 'hari' => 'Senin', 'jam' => '2026-06-29 08:00:00']);
        Jadwal::create(['kode_matakuliah' => 'IF102', 'nidn' => '19900202', 'kelas' => 'A', 'hari' => 'Selasa', 'jam' => '2026-06-30 10:00:00']);
        Jadwal::create(['kode_matakuliah' => 'IF103', 'nidn' => '19880303', 'kelas' => 'B', 'hari' => 'Rabu', 'jam' => '2026-07-01 13:00:00']);
        Jadwal::create(['kode_matakuliah' => 'IF104', 'nidn' => '19920404', 'kelas' => 'A', 'hari' => 'Kamis', 'jam' => '2026-07-02 08:00:00']);
        Jadwal::create(['kode_matakuliah' => 'IF105', 'nidn' => '19870505', 'kelas' => 'B', 'hari' => 'Jumat', 'jam' => '2026-07-03 10:00:00']);
        Jadwal::create(['kode_matakuliah' => 'IF106', 'nidn' => '19850101', 'kelas' => 'A', 'hari' => 'Jumat', 'jam' => '2026-07-03 13:00:00']);
    }
}
