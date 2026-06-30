<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KrsController;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware('role:admin')->group(function () {
        Route::resource('dosen', DosenController::class);
        Route::resource('mahasiswa', MahasiswaController::class);
        Route::resource('mata-kuliah', MataKuliahController::class);
        Route::resource('jadwal', JadwalController::class);

        Route::get('/admin/krs', [KrsController::class, 'indexAdmin'])->name('admin.krs');
        Route::get('/admin/krs/{npm}/pdf', [KrsController::class, 'exportPdf'])->name('admin.krs.pdf');
    });

    Route::middleware('role:mahasiswa')->group(function () {
        Route::get('/lihat-jadwal', [JadwalController::class, 'indexMahasiswa'])->name('mahasiswa.jadwal');
        Route::get('/krs', [KrsController::class, 'index'])->name('krs.index');
        Route::post('/krs/ambil', [KrsController::class, 'ambil'])->name('krs.ambil');
        Route::delete('/krs/drop/{id}', [KrsController::class, 'drop'])->name('krs.drop');
        Route::get('/krs/cetak-pdf', [KrsController::class, 'exportPdfMahasiswa'])->name('krs.pdf');
    });
});

require __DIR__.'/auth.php';
