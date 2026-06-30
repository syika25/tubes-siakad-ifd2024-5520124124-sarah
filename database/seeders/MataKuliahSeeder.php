<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MataKuliah;

class MataKuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MataKuliah::create(['kode_matakuliah' => 'IF101', 'nama_matakuliah' => 'Pemrograman Web', 'sks' => 3]);
        MataKuliah::create(['kode_matakuliah' => 'IF102', 'nama_matakuliah' => 'Basis Data', 'sks' => 3]);
        MataKuliah::create(['kode_matakuliah' => 'IF103', 'nama_matakuliah' => 'Jaringan Komputer', 'sks' => 3]);
        MataKuliah::create(['kode_matakuliah' => 'IF104', 'nama_matakuliah' => 'Algoritma & Pemrograman', 'sks' => 4]);
        MataKuliah::create(['kode_matakuliah' => 'IF105', 'nama_matakuliah' => 'Kalkulus', 'sks' => 3]);
        MataKuliah::create(['kode_matakuliah' => 'IF106', 'nama_matakuliah' => 'Sistem Operasi', 'sks' => 3]);
    }
}
