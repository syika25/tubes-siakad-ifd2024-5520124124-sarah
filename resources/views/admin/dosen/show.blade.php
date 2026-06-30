@extends('layouts.app')
@section('title', 'Detail Dosen')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="mb-6 border-b border-gray-200 pb-4 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Detail Dosen</h3>
                <p class="text-sm text-gray-500">Informasi lengkap data dosen.</p>
            </div>
            <div class="bg-blue-100 text-blue-700 p-3 rounded-full">
                <i class="fas fa-user-tie text-xl"></i>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="md:col-span-1">
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">NIDN</p>
                <p class="text-lg font-bold text-gray-800">{{ $dosen->nidn }}</p>
            </div>
            <div class="md:col-span-2">
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Nama Lengkap</p>
                <p class="text-lg font-bold text-gray-800">{{ $dosen->nama }}</p>
            </div>
        </div>

        <div class="border-t border-gray-200 pt-6 flex justify-end space-x-3">
            <a href="{{ route('dosen.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-6 rounded-lg shadow transition flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
            <a href="{{ route('dosen.edit', $dosen->nidn) }}" class="bg-amber-500 hover:bg-amber-600 text-white font-semibold py-2 px-6 rounded-lg shadow transition flex items-center">
                <i class="fas fa-edit mr-2"></i> Edit Data
            </a>
        </div>
    </div>
</div>
@endsection