@extends('admin.layout')

@section('content')

<h1 class="text-xl font-semibold mb-6">Edit MCU</h1>

<form action="{{ route('admin.mcu.update', $mcu->id) }}"
      method="POST"
      enctype="multipart/form-data"
      class="bg-white p-6 rounded-lg shadow max-w-xl">

    @csrf
    @method('PUT')

    {{-- Nama Pelamar --}}
    <div class="mb-4">
        <label class="block mb-1 font-medium">Nama Pelamar</label>
        <input type="text"
               value="{{ $mcu->pelamar->nama }}"
               class="w-full border rounded px-3 py-2 bg-gray-100"
               readonly>
    </div>

    {{-- Tanggal MCU --}}
    <div class="mb-4">
        <label class="block mb-1 font-medium">Tanggal MCU</label>
        <input type="date"
               name="tanggal_mcu"
               value="{{ old('tanggal_mcu', $mcu->tanggal_mcu) }}"
               class="w-full border rounded px-3 py-2"
               required>
    </div>

    {{-- Afdeling --}}
    <div class="mb-4">
        <label class="block mb-1 font-medium">Afdeling</label>
        <input type="text"
               name="afdeling"
               value="{{ old('afdeling', $mcu->afdeling) }}"
               class="w-full border rounded px-3 py-2">
    </div>

    {{-- Kemandoran --}}
    <div class="mb-4">
        <label class="block mb-1 font-medium">Kemandoran</label>
        <input type="text"
               name="kemandoran"
               value="{{ old('kemandoran', $mcu->kemandoran) }}"
               class="w-full border rounded px-3 py-2">
    </div>

    {{-- Status Kesehatan --}}
    <div class="mb-4">
        <label class="block mb-1 font-medium">Status Kesehatan</label>
        <select name="status_kesehatan"
                class="w-full border rounded px-3 py-2"
                required>
            <option value="Menunggu" {{ $mcu->status_kesehatan == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
            <option value="Mampu" {{ $mcu->status_kesehatan == 'Mampu' ? 'selected' : '' }}>Mampu</option>
            <option value="Tidak" {{ $mcu->status_kesehatan == 'Tidak' ? 'selected' : '' }}>Tidak</option>
        </select>
    </div>

    {{-- Hasil MCU --}}
    <div class="mb-4">
        <label class="block mb-1 font-medium">Hasil MCU</label>
        <select name="hasil"
                class="w-full border rounded px-3 py-2"
                required>
            <option value="Menunggu" {{ $mcu->hasil == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
            <option value="Lulus" {{ $mcu->hasil == 'Lulus' ? 'selected' : '' }}>Lulus</option>
            <option value="Tidak" {{ $mcu->hasil == 'Tidak' ? 'selected' : '' }}>Tidak</option>
        </select>
    </div>

    {{-- Upload File MCU --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium">File Hasil MCU</label>
            <input type="file"
                name="file_hasil_mcu"
                class="w-full border rounded px-3 py-2">

    @if ($mcu->file_hasil_mcu)
        <div class="mt-2">
            <img src="{{ asset('storage/' . $mcu->file_hasil_mcu) }}"
                class="w-48 border rounded">
        </div>
    @endif

    </div>

    {{-- Tombol --}}
    <div class="flex gap-3">
        <button class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded">
            Update
        </button>

        <a href="{{ route('admin.mcu.index') }}"
           class="px-5 py-2 rounded border">
            Batal
        </a>
    </div>

</form>

@endsection
