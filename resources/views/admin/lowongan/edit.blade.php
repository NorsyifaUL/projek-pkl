@extends('admin.layout')

@section('content')

<h1 class="text-2xl font-bold mb-6 text-gray-700">Edit Lowongan</h1>

<div class="bg-white p-6 rounded shadow">

    <form action="{{ route('admin.lowongan.update', $lowongan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1">Judul Lowongan</label>
            <input type="text" name="judul_lowongan" 
                   value="{{ $lowongan->judul_lowongan }}"
                   class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="4" 
                      class="w-full border px-3 py-2 rounded" required>{{ $lowongan->deskripsi }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Departemen</label>
            <input type="text" name="departemen" 
                   value="{{ $lowongan->departemen }}"
                   class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Tanggal Dibuka</label>
            <input type="date" name="tanggal_dibuka" 
                   value="{{ $lowongan->tanggal_dibuka }}"
                   class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Tanggal Ditutup</label>
            <input type="date" name="tanggal_ditutup" 
                   value="{{ $lowongan->tanggal_ditutup }}"
                   class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Status</label>
            <select name="status" class="w-full border px-3 py-2 rounded" required>
                <option value="Dibuka" {{ $lowongan->status == 'Dibuka' ? 'selected' : '' }}>Dibuka</option>
                <option value="Ditutup" {{ $lowongan->status == 'Ditutup' ? 'selected' : '' }}>Ditutup</option>
            </select>
        </div>

        <button type="submit" 
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Update
        </button>

        <a href="{{ route('admin.lowongan.index') }}" 
           class="ml-3 text-gray-600 hover:underline">
           Kembali
        </a>

    </form>

</div>

@endsection
