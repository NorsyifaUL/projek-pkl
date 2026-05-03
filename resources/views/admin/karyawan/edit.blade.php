@extends('admin.layout')

@section('content')

<h1 class="text-2xl font-bold mb-6 text-gray-700">Edit Karyawan</h1>

<div class="bg-white p-6 rounded shadow">

    <form action="{{ route('admin.karyawan.update', $karyawan->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- NAMA --}}
        <div class="mb-4">
            <label class="block mb-1">Nama</label>
            <input type="text" name="nama" value="{{ $karyawan->nama }}"
                class="w-full border rounded px-3 py-2" required>
        </div>

        {{-- NIK --}}
        <div class="mb-4">
            <label class="block mb-1">NIK</label>
            <input type="text" name="nik" value="{{ $karyawan->nik }}"
                class="w-full border rounded px-3 py-2" required>
        </div>

        {{-- JABATAN --}}
        <div class="mb-4">
            <label class="block mb-1">Jabatan</label>
            <input type="text" name="jabatan" value="{{ $karyawan->jabatan }}"
                class="w-full border rounded px-3 py-2" required>
        </div>

        {{-- DEPARTEMEN --}}
        <div class="mb-4">
            <label class="block mb-1">Departemen</label>
            <input type="text" name="departemen" value="{{ $karyawan->departemen }}"
                class="w-full border rounded px-3 py-2" required>
        </div>

        {{-- TANGGAL MASUK --}}
        <div class="mb-4">
            <label class="block mb-1">Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" value="{{ $karyawan->tanggal_masuk }}"
                class="w-full border rounded px-3 py-2" required>
        </div>

        {{-- STATUS --}}
        <div class="mb-4">
            <label class="block mb-1">Status</label>
            <select name="status" class="w-full border rounded px-3 py-2" required>
                <option value="Aktif" {{ $karyawan->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Tidak Aktif" {{ $karyawan->status == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
        </div>

        <button type="submit" 
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Update
        </button>

        <a href="{{ route('admin.karyawan.index') }}" 
           class="ml-3 text-gray-600 hover:underline">
           Kembali
        </a>

    </form>

</div>

@endsection
