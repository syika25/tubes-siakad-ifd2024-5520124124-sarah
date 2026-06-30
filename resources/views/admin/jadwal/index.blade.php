@extends('layouts.app')
@section('title', 'Data Jadwal')

@section('content')
<div class="bg-white rounded-lg shadow-sm p-6">
    <!-- HEADER: Tombol Kiri, Search Kanan -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
        <!-- Tombol Tambah -->
        <a href="{{ route('jadwal.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow transition flex items-center whitespace-nowrap">
            <i class="fas fa-plus mr-2"></i> Tambah Jadwal
        </a>

        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 w-full md:w-auto">
            <!-- Form Search (Compact) -->
            <form action="{{ route('jadwal.index') }}" method="GET" class="flex items-center">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari data..." 
                    class="w-48 px-3 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:border-blue-500 text-sm">
                <button type="submit" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-2 rounded-r-lg text-sm font-medium border border-l-0 border-gray-300">
                    Cari
                </button>
                @if(request('search'))
                    <a href="{{ route('jadwal.index') }}" class="ml-2 text-gray-400 hover:text-red-500">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </form>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Mata Kuliah</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Dosen</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Kelas</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Hari & Jam</th>
                    <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($jadwal as $i => $j)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $i + 1 }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $j->mataKuliah->nama_matakuliah }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">{{ $j->dosen->nama }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">
                        <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">Kelas {{ $j->kelas }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-700">
                        <div class="font-semibold">{{ $j->hari }}</div>
                        <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($j->jam)->format('H:i') }} WIB</div>
                    </td>
                    <td class="px-6 py-4 text-center text-sm space-x-2">
                        <a href="{{ route('jadwal.show', $j->id) }}" class="text-blue-600 bg-blue-50 p-2 rounded-lg"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('jadwal.edit', $j->id) }}" class="text-amber-600 bg-amber-50 p-2 rounded-lg"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('jadwal.destroy', $j->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 bg-red-50 p-2 rounded-lg"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-10 text-center text-gray-500">Belum ada data jadwal.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection