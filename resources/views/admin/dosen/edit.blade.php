@extends('layouts.app')
@section('title', 'Edit Dosen')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="mb-6 border-b border-gray-200 pb-4">
            <h3 class="text-lg font-bold text-gray-800">Form Edit Dosen</h3>
            <p class="text-sm text-gray-500">Ubah data dosen sesuai kebutuhan.</p>
        </div>

        <form action="{{ route('dosen.update', $dosen->nidn) }}" method="POST">
            @csrf @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Input NIDN -->
                <div>
                    <label for="nidn" class="block text-sm font-semibold text-gray-700 mb-2">NIDN <span class="text-red-500">*</span></label>
                    <input type="text" id="nidn" name="nidn" value="{{ old('nidn', $dosen->nidn) }}" maxlength="10"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition @error('nidn') border-red-500 @enderror"
                        placeholder="Contoh: 19850101">
                    @error('nidn') <p class="text-red-500 text-xs mt-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p> @enderror
                </div>

                <!-- Input Nama -->
                <div>
                    <label for="nama" class="block text-sm font-semibold text-gray-700 mb-2">Nama Dosen <span class="text-red-500">*</span></label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $dosen->nama) }}" maxlength="50"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition @error('nama') border-red-500 @enderror"
                        placeholder="Contoh: Dr. Ahmad Fauzi, M.Kom">
                    @error('nama') <p class="text-red-500 text-xs mt-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="mt-8 flex justify-end space-x-3 border-t border-gray-200 pt-6">
                <a href="{{ route('dosen.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-6 rounded-lg shadow transition">
                    Batal
                </a>
                <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white font-semibold py-2 px-6 rounded-lg shadow transition flex items-center">
                    <i class="fas fa-save mr-2"></i> Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection