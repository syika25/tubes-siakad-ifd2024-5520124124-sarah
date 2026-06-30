<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\MataKuliah;
use App\Models\Dosen;
use Carbon\Carbon;

class JadwalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Jadwal::with(['mataKuliah', 'dosen']);
    
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('mataKuliah', function($q) use ($search) {
                    $q->where('nama_matakuliah', 'like', "%{$search}%");
                })
                ->orWhereHas('dosen', function($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%");
                })
                ->orWhere('kelas', 'like', "%{$search}%")
                ->orWhere('hari', 'like', "%{$search}%");
        }
        
        $jadwal = $query->latest()->paginate(10)->withQueryString();
        return view('admin.jadwal.index', compact('jadwal'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $mataKuliahs = MataKuliah::all();
        $dosens = Dosen::all();
        return view('admin.jadwal.create', compact('mataKuliahs', 'dosens'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_matakuliah' => 'required|exists:matakuliah,kode_matakuliah',
            'nidn'            => 'required|exists:dosen,nidn',
            'kelas'           => 'required|size:1',
            'hari'            => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam'             => 'required|date_format:H:i',
        ]);

        // KONVERSI: Gabung jam input (13:00) dengan tanggal hari ini → jadi datetime
        $data = $request->all();
        $data['jam'] = Carbon::today()->setTimeFromTimeString($request->jam)->format('Y-m-d H:i:s');

        Jadwal::create($data);
        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $jadwal = Jadwal::with(['mataKuliah', 'dosen'])->findOrFail($id);
        return view('admin.jadwal.show', compact('jadwal'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $mataKuliahs = MataKuliah::all();
        $dosens = Dosen::all();
        return view('admin.jadwal.edit', compact('jadwal', 'mataKuliahs', 'dosens'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'kode_matakuliah' => 'required|exists:matakuliah,kode_matakuliah',
            'nidn'            => 'required|exists:dosen,nidn',
            'kelas'           => 'required|size:1',
            'hari'            => 'required',
            'jam'             => 'required|date_format:H:i',
        ]);

        // KONVERSI: Gabung jam input dengan tanggal hari ini → jadi datetime
        $data = $request->all();
        $data['jam'] = Carbon::today()->setTimeFromTimeString($request->jam)->format('Y-m-d H:i:s');

        $jadwal = Jadwal::findOrFail($id);
        $jadwal->update($data);
        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $jadwal->delete();
        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil dihapus!');
    }

    public function indexMahasiswa()
    {
        $jadwal = Jadwal::with(['mataKuliah', 'dosen'])->orderBy('hari')->get();
        return view('mahasiswa.jadwal', compact('jadwal'));
    }
}
