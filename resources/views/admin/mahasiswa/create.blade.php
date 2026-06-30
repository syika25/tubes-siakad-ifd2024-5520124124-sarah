@extends('layouts.app')
@section('title', 'Tambah Mahasiswa')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-6 border-b pb-4">Form Tambah Mahasiswa</h3>
        <form action="{{ route('mahasiswa.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">NPM <span class="text-red-500">*</span></label>
                    <input type="text" name="npm" value="{{ old('npm') }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:border-blue-500 focus:outline-none @error('npm') border-red-500 @enderror" placeholder="Contoh: 2021110001">
                    @error('npm') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" value="{{ old('nama') }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:border-blue-500 focus:outline-none @error('nama') border-red-500 @enderror" placeholder="Nama Lengkap">
                    @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Dosen Wali <span class="text-red-500">*</span></label>
                    <select name="nidn" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:border-blue-500 focus:outline-none @error('nidn') border-red-500 @enderror">
                        <option value="">-- Pilih Dosen Wali --</option>
                        @foreach($dosens as $d)
                            <option value="{{ $d->nidn }}" {{ old('nidn') == $d->nidn ? 'selected' : '' }}>{{ $d->nidn }} - {{ $d->nama }}</option>
                        @endforeach
                    </select>
                    @error('nidn') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="mt-8 flex justify-end space-x-3 border-t pt-6">
                <a href="{{ route('mahasiswa.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg">Batal</a>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection