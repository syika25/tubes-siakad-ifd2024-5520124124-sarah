@extends('layouts.app')
@section('title', 'Data Dosen')

@section('content')
<div class="bg-white rounded-lg shadow-sm p-6">
    <!-- HEADER: Judul Kiri, Search & Tombol Kanan -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
        <!-- Tombol Tambah -->
        <a href="{{ route('dosen.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow transition flex items-center whitespace-nowrap">
            <i class="fas fa-plus mr-2"></i> Tambah Dosen
        </a>

        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 w-full md:w-auto">
            <!-- Form Search (Compact) -->
            <form action="{{ route('dosen.index') }}" method="GET" class="flex items-center">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari data..." 
                    class="w-48 px-3 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:border-blue-500 text-sm">
                <button type="submit" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-2 rounded-r-lg text-sm font-medium border border-l-0 border-gray-300">
                    Cari
                </button>
                @if(request('search'))
                    <a href="{{ route('dosen.index') }}" class="ml-2 text-gray-400 hover:text-red-500">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </form>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">NIDN</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Dosen</th>
                    <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($dosen as $i => $d)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $i + 1 }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $d->nidn }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $d->nama }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium space-x-2">
                        <a href="{{ route('dosen.show', $d->nidn) }}" class="text-blue-600 hover:text-blue-900 bg-blue-50 p-2 rounded-lg transition" title="Lihat">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('dosen.edit', $d->nidn) }}" class="text-amber-600 hover:text-amber-900 bg-amber-50 p-2 rounded-lg transition" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('dosen.destroy', $d->nidn) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 p-2 rounded-lg transition" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                        @if(request('search'))
                            <i class="fas fa-search text-4xl text-gray-300 mb-3 block"></i>
                            <p class="font-medium text-gray-700">Data tidak ditemukan.</p>
                            <p class="text-sm text-gray-400 mt-1">Coba gunakan kata kunci lain atau klik tombol <b>Reset</b>.</p>
                        @else
                            <i class="fas fa-folder-open text-4xl text-gray-300 mb-3 block"></i>
                            <p class="font-medium text-gray-700">Belum ada data dosen.</p>
                            <p class="text-sm text-gray-400 mt-1">Silakan tambahkan data baru.</p>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $dosen->links() }}
    </div>
</div>
@endsection