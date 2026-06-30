@extends('layouts.app')
@section('title', 'Data KRS Mahasiswa')

@section('content')
<div class="bg-white rounded-lg shadow-sm p-6">
    
    <!-- HEADER -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
        <div>
            <h3 class="text-lg font-bold text-gray-800">Daftar KRS Mahasiswa</h3>
            <p class="text-sm text-gray-500">Klik tombol detail untuk melihat rincian mata kuliah.</p>
        </div>
        
        <form action="{{ route('admin.krs') }}" method="GET" class="flex items-center">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari mahasiswa..." 
                class="w-full sm:w-48 px-3 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:border-blue-500 text-sm">
            <button type="submit" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-2 rounded-r-lg text-sm font-medium border border-l-0 border-gray-300">
                Cari
            </button>
            @if(request('search'))
                <a href="{{ route('admin.krs') }}" class="ml-2 text-gray-400 hover:text-red-500">
                    <i class="fas fa-times"></i>
                </a>
            @endif
        </form>
    </div>

    <!-- Tabel Mahasiswa (Grouped) -->
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Nama Mahasiswa</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">NPM</th>
                    <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase">Total MK</th>
                    <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase">Total SKS</th>
                    <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($mahasiswaList as $i => $mhs)
                <!-- Row Mahasiswa -->
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $i + 1 }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $mhs->nama }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">{{ $mhs->npm }}</td>
                    <td class="px-6 py-4 text-sm text-center">
                        <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-1 rounded">
                            {{ $mhs->total_mk }} MK
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-center">
                        <span class="bg-emerald-100 text-emerald-800 text-xs font-semibold px-2.5 py-1 rounded">
                            {{ $mhs->total_sks }} SKS
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center text-sm space-x-2">
                        <!-- Tombol Detail (Toggle Accordion) -->
                        <button onclick="toggleDetail('{{ $mhs->npm }}')" 
                            class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition text-xs font-semibold">
                            <i class="fas fa-eye mr-1"></i> Detail
                        </button>
                        
                        <!-- Tombol PDF -->
                        <a href="{{ route('admin.krs.pdf', $mhs->npm) }}" 
                            class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition text-xs font-semibold">
                            <i class="fas fa-file-pdf mr-1"></i> PDF
                        </a>
                    </td>
                </tr>
                
                <!-- Row Detail (Hidden by default) -->
                <tr id="detail-{{ $mhs->npm }}" class="hidden bg-blue-50/50">
                    <td colspan="6" class="px-6 py-4">
                        <div class="ml-8">
                            <h4 class="text-sm font-bold text-gray-700 mb-3 flex items-center">
                                <i class="fas fa-graduation-cap text-blue-500 mr-2"></i>
                                Rincian KRS: {{ $mhs->nama }} ({{ $mhs->npm }})
                            </h4>
                            
                            @if($mhs->krs->isEmpty())
                                <p class="text-sm text-gray-500 italic py-4 text-center">Mahasiswa ini belum mengambil mata kuliah.</p>
                            @else
                                <table class="min-w-full bg-white rounded-lg overflow-hidden border border-gray-200">
                                    <thead class="bg-blue-100">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-bold text-blue-900">No</th>
                                            <th class="px-4 py-2 text-left text-xs font-bold text-blue-900">Kode MK</th>
                                            <th class="px-4 py-2 text-left text-xs font-bold text-blue-900">Mata Kuliah</th>
                                            <th class="px-4 py-2 text-center text-xs font-bold text-blue-900">SKS</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @foreach($mhs->krs as $j => $k)
                                        <tr>
                                            <td class="px-4 py-2 text-sm text-gray-600">{{ $j + 1 }}</td>
                                            <td class="px-4 py-2 text-sm font-medium text-gray-900">{{ $k->kode_matakuliah }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-700">{{ $k->mataKuliah->nama_matakuliah }}</td>
                                            <td class="px-4 py-2 text-sm text-center">
                                                <span class="bg-amber-100 text-amber-800 text-xs font-semibold px-2 py-0.5 rounded">
                                                    {{ $k->mataKuliah->sks }} SKS
                                                </span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="bg-gray-100">
                                        <tr>
                                            <td colspan="3" class="px-4 py-2 text-sm font-bold text-gray-700 text-right">Total SKS:</td>
                                            <td class="px-4 py-2 text-sm font-bold text-emerald-700 text-center">{{ $mhs->total_sks }} SKS</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                        @if(request('search'))
                            <i class="fas fa-search text-4xl text-gray-300 mb-3 block"></i>
                            <p class="font-medium text-gray-700">Data tidak ditemukan.</p>
                        @else
                            <i class="fas fa-folder-open text-4xl text-gray-300 mb-3 block"></i>
                            <p class="font-medium text-gray-700">Belum ada data mahasiswa.</p>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<!-- JavaScript untuk Toggle Detail -->
<script>
    function toggleDetail(npm) {
        const detailRow = document.getElementById('detail-' + npm);
        detailRow.classList.toggle('hidden');
    }
</script>
@endsection