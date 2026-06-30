<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Jadwal;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'totalDosen' => Dosen::count(),
            'totalMahasiswa' => Mahasiswa::count(),
            'totalMataKuliah' => MataKuliah::count(),
            'totalJadwal' => Jadwal::count(),
        ];

        return view('dashboard', $data);
    }
}
