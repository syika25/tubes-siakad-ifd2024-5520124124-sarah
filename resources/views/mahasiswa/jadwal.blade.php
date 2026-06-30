@extends('layouts.app')
@section('title', 'Jadwal Kuliah')

@section('content')
<div class="bg-white rounded-lg shadow-sm p-6">
    <div class="mb-6 border-b pb-4">
        <h3 class="text-lg font-bold text-gray-800">Jadwal Perkuliahan</h3>
        <p class="text-sm text-gray-500">Daftar jadwal kuliah yang tersedia untuk semester ini.</p>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Mata Kuliah</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Dosen Pengajar</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Kelas</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Hari & Jam</th>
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
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-10 text-center text-gray-500">Belum ada jadwal yang dibuat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection