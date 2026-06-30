@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')

    @if(auth()->user()->role === 'admin')
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-6">
            <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Total Dosen</p>
                        <p class="text-2xl font-extrabold text-blue-900 mt-1">{{ $totalDosen }}</p>
                    </div>
                    <div class="bg-blue-100 rounded-full p-2">
                        <i class="fas fa-chalkboard-teacher text-blue-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-emerald-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Total Mahasiswa</p>
                        <p class="text-2xl font-extrabold text-emerald-900 mt-1">{{ $totalMahasiswa }}</p>
                    </div>
                    <div class="bg-emerald-100 rounded-full p-2">
                        <i class="fas fa-user-graduate text-emerald-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-amber-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Total Mata Kuliah</p>
                        <p class="text-2xl font-extrabold text-amber-900 mt-1">{{ $totalMataKuliah }}</p>
                    </div>
                    <div class="bg-amber-100 rounded-full p-2">
                        <i class="fas fa-book text-amber-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-rose-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Total Jadwal</p>
                        <p class="text-2xl font-extrabold text-rose-900 mt-1">{{ $totalJadwal }}</p>
                    </div>
                    <div class="bg-rose-100 rounded-full p-2">
                        <i class="fas fa-calendar-alt text-rose-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-indigo-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Tahun Akademik</p>
                        <p class="text-lg font-extrabold text-indigo-900 mt-1">2025/2026</p>
                        <p class="text-[10px] text-indigo-600 font-semibold">Ganjil</p>
                    </div>
                    <div class="bg-indigo-100 rounded-full p-2">
                        <i class="fas fa-calendar-check text-indigo-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-cyan-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Mhs. Aktif</p>
                        <p class="text-2xl font-extrabold text-cyan-900 mt-1">{{ $totalMahasiswa }}</p>
                    </div>
                    <div class="bg-cyan-100 rounded-full p-2">
                        <i class="fas fa-user-check text-cyan-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. DUA KOLOM -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-history text-blue-500 mr-2"></i> Log Aktivitas Terbaru
                </h3>
                <div class="space-y-3">
                    <div class="flex items-start space-x-3 p-3 bg-gray-50 rounded-lg border-l-4 border-blue-500">
                        <div class="bg-blue-100 rounded-full p-2 flex-shrink-0"><i class="fas fa-user-plus text-blue-600 text-sm"></i></div>
                        <div class="flex-1">
                            <p class="text-sm text-gray-800 font-medium">Admin menambahkan data dosen baru</p>
                            <p class="text-xs text-gray-500 mt-1">Dr. Ahmad Fauzi, M.Kom - NIDN: 19850101</p>
                            <p class="text-xs text-gray-400 mt-1"><i class="far fa-clock"></i> 2 jam yang lalu</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3 p-3 bg-gray-50 rounded-lg border-l-4 border-emerald-500">
                        <div class="bg-emerald-100 rounded-full p-2 flex-shrink-0"><i class="fas fa-calendar-plus text-emerald-600 text-sm"></i></div>
                        <div class="flex-1">
                            <p class="text-sm text-gray-800 font-medium">Jadwal kuliah baru ditambahkan</p>
                            <p class="text-xs text-gray-500 mt-1">Pemrograman Web - Kelas A - Senin 08:00</p>
                            <p class="text-xs text-gray-400 mt-1"><i class="far fa-clock"></i> 5 jam yang lalu</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3 p-3 bg-gray-50 rounded-lg border-l-4 border-rose-500">
                        <div class="bg-rose-100 rounded-full p-2 flex-shrink-0"><i class="fas fa-user-graduate text-rose-600 text-sm"></i></div>
                        <div class="flex-1">
                            <p class="text-sm text-gray-800 font-medium">Mahasiswa baru terdaftar</p>
                            <p class="text-xs text-gray-500 mt-1">Andi Pratama - NPM: 2021110001</p>
                            <p class="text-xs text-gray-400 mt-1"><i class="far fa-clock"></i> 2 hari yang lalu</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-bolt text-yellow-500 mr-2"></i> Aksi Cepat
                    </h3>
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('dosen.create') }}" class="flex flex-col items-center justify-center p-3 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg transition border border-blue-100 group cursor-pointer">
                            <i class="fas fa-user-plus text-xl mb-1 group-hover:scale-110 transition"></i>
                            <span class="text-xs font-semibold text-center">Tambah Dosen</span>
                        </a>
                        <a href="{{ route('mahasiswa.create') }}" class="flex flex-col items-center justify-center p-3 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-lg transition border border-emerald-100 group cursor-pointer">
                            <i class="fas fa-user-graduate text-xl mb-1 group-hover:scale-110 transition"></i>
                            <span class="text-xs font-semibold text-center">Tambah Mhs</span>
                        </a>
                        <a href="{{ route('mata-kuliah.create') }}" class="flex flex-col items-center justify-center p-3 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg transition border border-amber-100 group cursor-pointer">
                            <i class="fas fa-book-open text-xl mb-1 group-hover:scale-110 transition"></i>
                            <span class="text-xs font-semibold text-center">Tambah MK</span>
                        </a>
                        <a href="{{ route('jadwal.create') }}" class="flex flex-col items-center justify-center p-3 bg-purple-50 hover:bg-purple-100 text-purple-700 rounded-lg transition border border-purple-100 group cursor-pointer">
                            <i class="fas fa-calendar-plus text-xl mb-1 group-hover:scale-110 transition"></i>
                            <span class="text-xs font-semibold text-center">Tambah Jadwal</span>
                        </a>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-shield-alt text-orange-500 mr-2"></i> Sistem Alert
                    </h3>
                    <div class="space-y-3">
                        <div class="p-3 bg-green-50 rounded-lg border-l-4 border-green-500">
                            <p class="text-xs font-bold text-green-700 mb-1">SUKSES</p>
                            <p class="text-sm text-gray-800 font-medium">Database Backup Otomatis</p>
                            <p class="text-xs text-gray-600 mt-1">Terakhir: Hari ini, 03:00 WIB</p>
                        </div>
                        <div class="p-3 bg-amber-50 rounded-lg border-l-4 border-amber-500">
                            <p class="text-xs font-bold text-amber-700 mb-1">PERINGATAN</p>
                            <p class="text-sm text-gray-800 font-medium">3 Mahasiswa Belum Validasi</p>
                            <p class="text-xs text-gray-600 mt-1">Perlu tindak lanjut admin</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-bullhorn text-blue-500 mr-2"></i> Info Akademik
                        <span class="ml-auto text-[10px] bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full">Auto-Sync</span>
                    </h3>
                    <div class="space-y-3">
                        <div class="p-3 bg-blue-50 rounded-lg border-l-4 border-blue-500">
                            <p class="text-xs font-bold text-blue-700 mb-1">INFO</p>
                            <p class="text-sm text-gray-800 font-medium">Periode KRS Dibuka</p>
                            <p class="text-xs text-gray-600 mt-1">15 - 30 Juni 2026</p>
                        </div>
                        <div class="p-3 bg-rose-50 rounded-lg border-l-4 border-rose-500">
                            <p class="text-xs font-bold text-rose-700 mb-1">LIBUR</p>
                            <p class="text-sm text-gray-800 font-medium">Libur Nasional (Idul Adha)</p>
                            <p class="text-xs text-gray-600 mt-1">7 Juli 2026</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @else  
        @php
            $dataMahasiswa = \App\Models\Mahasiswa::with(['dosenWali', 'krs.mataKuliah'])
                                                  ->where('npm', auth()->user()->npm)
                                                  ->first();
            
            $krsSaya = $dataMahasiswa ? $dataMahasiswa->krs : collect();
            $totalMkSaya = $krsSaya->count();
            $totalSksSaya = $krsSaya->sum(fn($k) => $k->mataKuliah->sks ?? 0);
            $dosenWali = ($dataMahasiswa && $dataMahasiswa->dosenWali) ? $dataMahasiswa->dosenWali->nama : 'Belum ditentukan';
        @endphp

        <!-- 1. Welcome Banner -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-lg shadow-sm p-6 mb-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold">Selamat Datang, {{ auth()->user()->name }}! 👋</h2>
                    <p class="text-blue-100 mt-1">NPM: {{ auth()->user()->npm }} | Program Studi: Teknik Informatika</p>
                    <p class="text-xs text-blue-200 mt-2 bg-blue-900/30 inline-block px-3 py-1 rounded-full border border-blue-400/30">
                        <i class="fas fa-user-check mr-1"></i> Status: Mahasiswa Aktif
                    </p>
                </div>
                <div class="hidden md:block text-right">
                    <p class="text-xs text-blue-200 uppercase tracking-wider">Tahun Akademik</p>
                    <p class="text-lg font-bold">2025/2026 (Ganjil)</p>
                </div>
            </div>
        </div>

        <!-- 2. Kartu Statistik Mahasiswa -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">MK Diambil</p>
                        <p class="text-2xl font-extrabold text-blue-900 mt-1">{{ $totalMkSaya }}</p>
                    </div>
                    <div class="bg-blue-100 rounded-full p-3">
                        <i class="fas fa-book text-blue-600 text-lg"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-emerald-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Total SKS</p>
                        <p class="text-2xl font-extrabold text-emerald-900 mt-1">{{ $totalSksSaya }}</p>
                    </div>
                    <div class="bg-emerald-100 rounded-full p-3">
                        <i class="fas fa-award text-emerald-600 text-lg"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-amber-500">
                <div class="flex items-center justify-between">
                    <div class="overflow-hidden">
                        <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Dosen Wali</p>
                        <p class="text-sm font-extrabold text-amber-900 mt-1 truncate" title="{{ $dosenWali }}">{{ $dosenWali }}</p>
                    </div>
                    <div class="bg-amber-100 rounded-full p-3 flex-shrink-0">
                        <i class="fas fa-user-tie text-amber-600 text-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Pengumuman Akademik (Full Width) -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-bullhorn text-blue-500 mr-2"></i> Pengumuman Akademik
            </h3>
            <div class="space-y-4">
                <div class="p-4 bg-blue-50 rounded-lg border-l-4 border-blue-500">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-bold text-blue-800">Periode Pengisian KRS Dibuka</p>
                            <p class="text-xs text-blue-600 mt-1">Segera lakukan pengisian KRS sebelum batas waktu berakhir melalui menu KRS Saya.</p>
                        </div>
                        <span class="text-[10px] bg-blue-200 text-blue-800 px-2 py-1 rounded font-bold">BARU</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-2"><i class="far fa-clock"></i> Berlaku: 15 - 30 Juni 2026</p>
                </div>
                <div class="p-4 bg-rose-50 rounded-lg border-l-4 border-rose-500">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-bold text-rose-800">Libur Nasional (Idul Adha)</p>
                            <p class="text-xs text-rose-600 mt-1">Tidak ada perkuliahan pada tanggal tersebut.</p>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2"><i class="far fa-clock"></i> Tanggal: 7 Juli 2026</p>
                </div>
                <div class="p-4 bg-emerald-50 rounded-lg border-l-4 border-emerald-500">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-bold text-emerald-800">Pembayaran UKT Semester Depan</p>
                            <p class="text-xs text-emerald-600 mt-1">Batas akhir pembayaran UKT untuk semester depan adalah 15 Agustus 2026.</p>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2"><i class="far fa-clock"></i> Berlaku: 1 - 15 Agustus 2026</p>
                </div>
            </div>
        </div>
    @endif

@endsection