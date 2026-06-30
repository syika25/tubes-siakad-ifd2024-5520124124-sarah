<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Krs;
use App\Models\MataKuliah;
use App\Models\Mahasiswa;
use Barryvdh\DomPDF\Facade\Pdf;

class KrsController extends Controller
{
    public function index()
    {
        $npm = auth()->user()->npm;
        $krsSaya = Krs::where('npm', $npm)->with('mataKuliah')->get();
        $mkSudahDiambil = $krsSaya->pluck('kode_matakuliah')->toArray();
        $mkTersedia = MataKuliah::whereNotIn('kode_matakuliah', $mkSudahDiambil)->get();
        $totalSks = $krsSaya->sum(fn($k) => $k->mataKuliah->sks);

        return view('mahasiswa.krs', compact('krsSaya', 'mkTersedia', 'totalSks'));
    }

    public function ambil(Request $request)
    {
        $request->validate([
            'kode_matakuliah' => 'required|exists:matakuliah,kode_matakuliah',
        ]);

        Krs::create([
            'npm' => auth()->user()->npm,
            'kode_matakuliah' => $request->kode_matakuliah,
        ]);

        return redirect()->route('krs.index')->with('success', 'Mata Kuliah berhasil diambil!');
    }

    public function drop($id)
    {
        $krs = Krs::findOrFail($id);
        if ($krs->npm !== auth()->user()->npm) {
            abort(403, 'Akses Ditolak');
        }
        $krs->delete();
        return redirect()->route('krs.index')->with('success', 'Mata Kuliah berhasil di-drop!');
    }

    public function indexAdmin(Request $request)
    {
        $query = Mahasiswa::withCount(['krs as total_mk' => function($q) {
                // hitung jumlah MK
            }])
            ->with(['krs.mataKuliah']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('npm', 'like', "%{$search}%");
        }

        $mahasiswaList = $query->get()->map(function($mhs) {
            $mhs->total_mk = $mhs->krs->count();
            $mhs->total_sks = $mhs->krs->sum(fn($k) => $k->mataKuliah->sks);
            return $mhs;
        });

        return view('admin.krs.index', compact('mahasiswaList'));
    }

    public function exportPdf($npm)
    {
        $mahasiswa = Mahasiswa::with(['dosenWali', 'krs.mataKuliah'])->where('npm', $npm)->firstOrFail();
        $krsList = $mahasiswa->krs;
        $totalSks = $krsList->sum(fn($k) => $k->mataKuliah->sks);

        $pdf = Pdf::loadView('admin.krs.pdf', compact('mahasiswa', 'krsList', 'totalSks'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download("KRS_{$mahasiswa->nama}_{$npm}.pdf");
    }

    public function exportPdfMahasiswa()
    {
        $npm = auth()->user()->npm;
        
        $mahasiswa = Mahasiswa::with(['dosenWali', 'krs.mataKuliah'])->where('npm', $npm)->firstOrFail();
        $krsList = $mahasiswa->krs;
        $totalSks = $krsList->sum(fn($k) => $k->mataKuliah->sks);

        $pdf = Pdf::loadView('admin.krs.pdf', compact('mahasiswa', 'krsList', 'totalSks'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download("KRS_{$mahasiswa->nama}_{$npm}.pdf");
    }
}
