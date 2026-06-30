@extends('layouts.app')
@section('title', 'Detail Mahasiswa')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-6 border-b pb-4">Detail Mahasiswa</h3>
        <div class="space-y-4">
            <div class="grid grid-cols-3 gap-4">
                <p class="text-sm font-bold text-gray-500">NPM</p>
                <p class="col-span-2 text-gray-800">{{ $mahasiswa->npm }}</p>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <p class="text-sm font-bold text-gray-500">Nama</p>
                <p class="col-span-2 text-gray-800">{{ $mahasiswa->nama }}</p>
            </div>
            <div class="grid grid-cols-3 gap-4 bg-gray-50 p-4 rounded-lg">
                <p class="text-sm font-bold text-gray-500">Dosen Wali</p>
                <p class="col-span-2 text-gray-800 font-semibold">{{ $mahasiswa->dosenWali->nama ?? 'Belum ditentukan' }}</p>
            </div>
        </div>
        <div class="mt-8 flex justify-end space-x-3 border-t pt-6">
            <a href="{{ route('mahasiswa.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg">Kembali</a>
            <a href="{{ route('mahasiswa.edit', $mahasiswa->npm) }}" class="bg-amber-500 text-white px-6 py-2 rounded-lg">Edit</a>
        </div>
    </div>
</div>
@endsection