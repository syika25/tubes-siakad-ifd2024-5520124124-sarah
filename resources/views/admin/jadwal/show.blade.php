@extends('layouts.app')
@section('title', 'Detail Jadwal')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-6 border-b pb-4">Detail Jadwal Perkuliahan</h3>
        <div class="space-y-4">
            <div class="grid grid-cols-3 gap-4">
                <p class="text-sm font-bold text-gray-500">Mata Kuliah</p>
                <p class="col-span-2 text-gray-800 font-semibold">{{ $jadwal->mataKuliah->nama_matakuliah }} ({{ $jadwal->mataKuliah->kode_matakuliah }})</p>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <p class="text-sm font-bold text-gray-500">Dosen Pengajar</p>
                <p class="col-span-2 text-gray-800">{{ $jadwal->dosen->nama }}</p>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <p class="text-sm font-bold text-gray-500">Kelas</p>
                <p class="col-span-2 text-gray-800"><span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">Kelas {{ $jadwal->kelas }}</span></p>
            </div>
            <div class="grid grid-cols-3 gap-4 bg-gray-50 p-4 rounded-lg">
                <p class="text-sm font-bold text-gray-500">Waktu Pelaksanaan</p>
                <p class="col-span-2 text-gray-800 font-semibold">{{ $jadwal->hari }}, {{ \Carbon\Carbon::parse($jadwal->jam)->format('H:i') }} WIB</p>
            </div>
        </div>
        <div class="mt-8 flex justify-end space-x-3 border-t pt-6">
            <a href="{{ route('jadwal.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg">Kembali</a>
            <a href="{{ route('jadwal.edit', $jadwal->id) }}" class="bg-amber-500 text-white px-6 py-2 rounded-lg">Edit</a>
        </div>
    </div>
</div>
@endsection