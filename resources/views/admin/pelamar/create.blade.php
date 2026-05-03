@extends('admin.layout')

@section('content')

<h1 class="text-xl font-semibold mb-6">Tambah Pelamar</h1>

<form action="{{ route('admin.pelamar.store') }}"
      method="POST"
      enctype="multipart/form-data"
      class="bg-white p-6 rounded-lg shadow max-w-xl">

    @csrf

    {{-- Nama --}}
    <div class="mb-4">
        <label class="block mb-1 font-medium">Nama Pelamar</label>
        <input type="text" name="nama"
               class="w-full border rounded px-3 py-2"
               required>
    </div>

    {{-- Email --}}
    <div class="mb-4">
        <label class="block mb-1 font-medium">Email</label>
        <input type="email" name="email"
               class="w-full border rounded px-3 py-2"
               required>
    </div>

    {{-- No HP --}}
    <div class="mb-4">
        <label class="block mb-1 font-medium">No. HP</label>
        <input type="text" name="no_hp"
               class="w-full border rounded px-3 py-2"
               required>
    </div>

    {{-- Alamat --}}
    <div class="mb-4">
        <label class="block mb-1 font-medium">Alamat</label>
        <textarea name="alamat"
                  class="w-full border rounded px-3 py-2"
                  rows="3"
                  required></textarea>
    </div>

    {{-- Umur --}}
    <div class="mb-4">
        <label class="block mb-1 font-medium">Umur</label>
        <input type="number" name="umur"
               class="w-full border rounded px-3 py-2"
               min="17">
    </div>

    {{-- Jabatan --}}
    <div class="mb-4">
        <label class="block mb-1 font-medium">Jabatan</label>
        <input type="text" name="jabatan"
               class="w-full border rounded px-3 py-2">
    </div>

    {{-- Estate --}}
    <div class="mb-4">
        <label class="block mb-1 font-medium">Estate</label>
        <select name="estate"
                class="w-full border rounded px-3 py-2"
                required>
            <option value="">-- Pilih Estate --</option>
            <option value="Nungki">Estate Nungki</option>
            <option value="Tapin">Estate Tapin</option>
            <option value="Cindi">Estate Cindi</option>
            <option value="Plasma">Estate Plasma</option>
        </select>
    </div>

    {{-- Lowongan --}}
    <div class="mb-4">
        <label class="block mb-1 font-medium">Lowongan</label>
        <select name="lowongan_id"
                class="w-full border rounded px-3 py-2"
                required>
            <option value="">-- Pilih Lowongan --</option>
            @foreach($lowongans as $l)
                <option value="{{ $l->id }}">
                    {{ $l->judul }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Status --}}
    <div class="mb-4">
        <label class="block mb-1 font-medium">Status</label>
        <select name="status"
                class="w-full border rounded px-3 py-2"
                required>
            <option value="Diproses">Diproses</option>
            <option value="Lolos">Lolos</option>
            <option value="Ditolak">Ditolak</option>
        </select>
    </div>

    {{-- Berkas --}}
    <div class="mb-6">
        <label class="block mb-1 font-medium">Berkas (PDF)</label>
        <input type="file" name="berkas"
               class="w-full border rounded px-3 py-2"
               accept=".pdf">
    </div>

    {{-- Tombol --}}
    <div class="flex gap-3">
        <button type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded">
            Simpan
        </button>

        <a href="{{ route('admin.pelamar.index') }}"
           class="px-5 py-2 rounded border">
            Batal
        </a>
    </div>

</form>

@endsection
