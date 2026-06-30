@extends('layouts.app')
@section('title', 'Edit Mata Kuliah')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-6 border-b pb-4">Form Edit Mata Kuliah</h3>
        <form action="{{ route('mata-kuliah.update', $mataKuliah->kode_matakuliah) }}" method="POST">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kode Mata Kuliah <span class="text-red-500">*</span></label>
                    <input type="text" name="kode_matakuliah" value="{{ old('kode_matakuliah', $mataKuliah->kode_matakuliah) }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:border-blue-500 focus:outline-none @error('kode_matakuliah') border-red-500 @enderror">
                    @error('kode_matakuliah') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">SKS <span class="text-red-500">*</span></label>
                    <input type="number" name="sks" value="{{ old('sks', $mataKuliah->sks) }}" min="1" max="6" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:border-blue-500 focus:outline-none @error('sks') border-red-500 @enderror">
                    @error('sks') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Mata Kuliah <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_matakuliah" value="{{ old('nama_matakuliah', $mataKuliah->nama_matakuliah) }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:border-blue-500 focus:outline-none @error('nama_matakuliah') border-red-500 @enderror">
                    @error('nama_matakuliah') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="mt-8 flex justify-end space-x-3 border-t pt-6">
                <a href="{{ route('mata-kuliah.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg">Batal</a>
                <button type="submit" class="bg-amber-500 text-white px-6 py-2 rounded-lg">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection