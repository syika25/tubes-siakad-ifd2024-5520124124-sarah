@extends('layouts.app')
@section('title', 'Detail Mata Kuliah')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-6 border-b pb-4">Detail Mata Kuliah</h3>
        <div class="space-y-4">
            <div class="grid grid-cols-3 gap-4">
                <p class="text-sm font-bold text-gray-500">Kode MK</p>
                <p class="col-span-2 text-gray-800 font-semibold">{{ $mataKuliah->kode_matakuliah }}</p>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <p class="text-sm font-bold text-gray-500">Nama Mata Kuliah</p>
                <p class="col-span-2 text-gray-800">{{ $mataKuliah->nama_matakuliah }}</p>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <p class="text-sm font-bold text-gray-500">Jumlah SKS</p>
                <p class="col-span-2 text-gray-800"><span class="bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-0.5 rounded">{{ $mataKuliah->sks }} SKS</span></p>
            </div>
        </div>
        <div class="mt-8 flex justify-end space-x-3 border-t pt-6">
            <a href="{{ route('mata-kuliah.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg">Kembali</a>
            <a href="{{ route('mata-kuliah.edit', $mataKuliah->kode_matakuliah) }}" class="bg-amber-500 text-white px-6 py-2 rounded-lg">Edit</a>
        </div>
    </div>
</div>
@endsection