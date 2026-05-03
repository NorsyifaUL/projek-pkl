@extends('admin.layout')

@section('content')

<h1 class="text-2xl font-bold mb-6 text-gray-700">Tambah Lowongan</h1>

<div class="bg-white p-6 rounded shadow max-w-xl">

    <form action="{{ route('admin.lowongan.store') }}" method="POST">
        @csrf

        {{-- Judul --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium">Judul</label>
            <input type="text" name="judul"
                   class="w-full border px-3 py-2 rounded"
                   required>
        </div>

        {{-- Departemen --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium">Departemen</label>
            <input type="text" name="departemen"
                   class="w-full border px-3 py-2 rounded"
                   required>
        </div>

        {{-- Deskripsi --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium">Deskripsi</label>
            <textarea name="deskripsi" rows="4"
                      class="w-full border px-3 py-2 rounded"
                      required></textarea>
        </div>

        {{-- Tanggal Dibuka --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium">Tanggal Dibuka</label>
            <input type="date" name="tanggal_dibuka"
                   class="w-full border px-3 py-2 rounded"
                   required>
        </div>

        {{-- Tanggal Ditutup --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium">Tanggal Ditutup</label>
            <input type="date" name="tanggal_ditutup"
                   class="w-full border px-3 py-2 rounded"
                   required>
        </div>

        {{-- Status --}}
        <div class="mb-6">
            <label class="block mb-1 font-medium">Status</label>
            <select name="status"
                    class="w-full border px-3 py-2 rounded"
                    required>
                <option value="Dibuka">Dibuka</option>
                <option value="Ditutup">Ditutup</option>
            </select>
        </div>

        <div class="flex gap-3">
            <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                Simpan
            </button>

            <a href="{{ route('admin.lowongan.index') }}"
               class="px-5 py-2 rounded border">
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection
