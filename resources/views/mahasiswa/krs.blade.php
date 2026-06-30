@extends('layouts.app')
@section('title', 'Kartu Rencana Studi (KRS)')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow-sm p-6 md:col-span-2 border-l-4 border-blue-500">
            <div class="flex items-center space-x-4">
                <div class="bg-blue-100 rounded-full p-4">
                    <i class="fas fa-user-graduate text-blue-600 text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800">{{ auth()->user()->name }}</h3>
                    <p class="text-sm text-gray-500">NPM: <span class="font-semibold text-gray-700">{{ auth()->user()->npm }}</span></p>
                    <p class="text-xs text-blue-600 font-semibold uppercase bg-blue-50 px-2 py-0.5 rounded-full inline-block mt-1">Mahasiswa Aktif</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-emerald-500">
            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Total SKS Diambil</p>
            <p class="text-3xl font-extrabold text-emerald-900 mt-1">{{ $totalSks }} <span class="text-sm font-bold text-gray-500">SKS</span></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 bg-white rounded-lg shadow-sm p-6">
 
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 border-b pb-4 gap-4">
                <h3 class="text-lg font-bold text-gray-800 flex items-center">
                    <i class="fas fa-list-alt text-blue-500 mr-2"></i> Daftar KRS Saya
                </h3>
                
                <div class="flex flex-wrap items-center gap-3">
                    <span class="text-sm bg-gray-100 text-gray-600 px-3 py-1.5 rounded-full font-semibold">
                        {{ $krsSaya->count() }} Mata Kuliah | {{ $totalSks }} SKS
                    </span>

                    <a href="{{ route('krs.pdf') }}" class="bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition flex items-center">
                        <i class="fas fa-file-pdf mr-2"></i> Cetak KRS (PDF)
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase">No</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase">Kode MK</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase">Mata Kuliah</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-gray-500 uppercase">SKS</th>
                            <th class="px-4 py-3 text-center text-xs font-bold text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($krsSaya as $i => $k)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-4 text-sm text-gray-500">{{ $i + 1 }}</td>
                            <td class="px-4 py-4 text-sm font-medium text-gray-900">{{ $k->kode_matakuliah }}</td>
                            <td class="px-4 py-4 text-sm text-gray-700">{{ $k->mataKuliah->nama_matakuliah }}</td>
                            <td class="px-4 py-4 text-sm text-center">
                                <span class="bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-0.5 rounded">{{ $k->mataKuliah->sks }} SKS</span>
                            </td>
                            <td class="px-4 py-4 text-center">
                                <form action="{{ route('krs.drop', $k->id) }}" method="POST" onsubmit="return confirm('Yakin ingin drop mata kuliah ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 p-2 rounded-lg transition" title="Drop MK">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-gray-500">
                                <i class="fas fa-folder-open text-4xl text-gray-300 mb-3 block"></i>
                                Kamu belum mengambil mata kuliah apapun.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6 h-fit">
            <h3 class="text-lg font-bold text-gray-800 mb-6 border-b pb-4 flex items-center">
                <i class="fas fa-plus-circle text-emerald-500 mr-2"></i> Ambil Mata Kuliah
            </h3>

            @if($mkTersedia->isEmpty())
                <div class="text-center py-8">
                    <i class="fas fa-check-circle text-4xl text-emerald-300 mb-3 block"></i>
                    <p class="text-sm text-gray-600 font-medium">Selamat! Semua mata kuliah sudah kamu ambil.</p>
                </div>
            @else
                <form action="{{ route('krs.ambil') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Mata Kuliah</label>
                        <select name="kode_matakuliah" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition @error('kode_matakuliah') border-red-500 @enderror">
                            <option value="">-- Pilih Mata Kuliah --</option>
                            @foreach($mkTersedia as $mk)
                                <option value="{{ $mk->kode_matakuliah }}">
                                    {{ $mk->kode_matakuliah }} - {{ $mk->nama_matakuliah }} ({{ $mk->sks }} SKS)
                                </option>
                            @endforeach
                        </select>
                        @error('kode_matakuliah') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 rounded-lg shadow transition flex items-center justify-center">
                        <i class="fas fa-plus mr-2"></i> Ambil Mata Kuliah
                    </button>
                </form>
            @endif
        </div>

    </div>
@endsection