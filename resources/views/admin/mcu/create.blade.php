@extends('admin.layout')

@section('content')

<h1 class="text-xl font-semibold mb-6">Buat Surat MCU</h1>

@if ($errors->any())
    <div class="mb-4 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST"
      action="{{ route('admin.mcu.store') }}"
      class="bg-white p-6 rounded-lg shadow max-w-xl">
    @csrf

    {{-- ID Pelamar --}}
    <input type="hidden" name="pelamar_id" value="{{ $pelamar->id }}">

    {{-- Hidden hasil (AMAN untuk validasi) --}}
    <input type="hidden" name="hasil" value="Menunggu">

    <div class="mb-4">
        <label class="block mb-1 font-medium">Nama Pelamar</label>
        <input type="text"
               value="{{ $pelamar->nama }}"
               class="w-full border rounded px-3 py-2 bg-gray-100"
               readonly>
    </div>

    <div class="mb-4">
        <label class="block mb-1 font-medium">Jabatan</label>
        <input type="text"
               value="{{ $pelamar->jabatan ?? '-' }}"
               class="w-full border rounded px-3 py-2 bg-gray-100"
               readonly>
    </div>

        <div class="mb-3">
        <label>Afdeling</label>
        <input type="text" name="afdeling"
            value="{{ old('afdeling') }}"
            class="form-control">
    </div>

    <div class="mb-4">
        <label class="block mb-1 font-medium">Estate</label>
        <input type="text"
               value="{{ $pelamar->estate ?? '-' }}"
               class="w-full border rounded px-3 py-2 bg-gray-100"
               readonly>
    </div>

    <div class="mb-6">
        <label class="block mb-1 font-medium">
            Tanggal MCU <span class="text-red-500">*</span>
        </label>
        <input type="date"
               name="tanggal_mcu"
               value="{{ old('tanggal_mcu') }}"
               class="w-full border rounded px-3 py-2"
               required>

        <div class="mb-3">
        <label>Kemandoran</label>
        <input type="text" name="kemandoran"
            value="{{ old('kemandoran') }}"
            class="form-control">
    </div>

    <div class="flex gap-3">
        <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded">
            Simpan & Buat Surat
        </button>

        <a href="{{ route('admin.mcu.index') }}"
           class="px-5 py-2 rounded border">
            Batal
        </a>
    </div>
</form>

@endsection
