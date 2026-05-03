@extends('admin.layout')

@section('content')

<h1 class="text-xl font-semibold mb-6">Edit Pelamar</h1>

@if ($errors->any())
    <div class="mb-4 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.pelamar.update', $pelamar->id) }}"
      method="POST"
      enctype="multipart/form-data"
      class="bg-white p-6 rounded-lg shadow max-w-xl">

    @csrf
    @method('PUT')

    {{-- LOWONGAN (WAJIB) --}}
    <div class="mb-4">
        <label class="block mb-1 font-medium">Lowongan</label>
        <select name="lowongan_id"
                class="w-full border rounded px-3 py-2"
                required>
            <option value="">-- Pilih Lowongan --</option>
            @foreach($lowongans as $l)
                <option value="{{ $l->id }}"
                    {{ $pelamar->lowongan_id == $l->id ? 'selected' : '' }}>
                    {{ $l->judul }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- NAMA --}}
    <div class="mb-4">
        <label class="block mb-1 font-medium">Nama</label>
        <input type="text" name="nama"
               value="{{ old('nama', $pelamar->nama) }}"
               class="w-full border rounded px-3 py-2"
               required>
    </div>

    {{-- EMAIL --}}
    <div class="mb-4">
        <label class="block mb-1 font-medium">Email</label>
        <input type="email" name="email"
               value="{{ old('email', $pelamar->email) }}"
               class="w-full border rounded px-3 py-2"
               required>
    </div>

    {{-- NO HP (WAJIB) --}}
    <div class="mb-4">
        <label class="block mb-1 font-medium">No. HP</label>
        <input type="text" name="no_hp"
               value="{{ old('no_hp', $pelamar->no_hp) }}"
               class="w-full border rounded px-3 py-2"
               required>
    </div>

    {{-- ALAMAT (WAJIB) --}}
    <div class="mb-4">
        <label class="block mb-1 font-medium">Alamat</label>
        <textarea name="alamat"
                  class="w-full border rounded px-3 py-2"
                  rows="3"
                  required>{{ old('alamat', $pelamar->alamat) }}</textarea>
    </div>

    {{-- UMUR --}}
    <div class="mb-4">
        <label class="block mb-1 font-medium">Umur</label>
        <input type="number" name="umur"
               value="{{ old('umur', $pelamar->umur) }}"
               class="w-full border rounded px-3 py-2">
    </div>

    {{-- JABATAN --}}
    <div class="mb-4">
        <label class="block mb-1 font-medium">Jabatan</label>
        <input type="text" name="jabatan"
               value="{{ old('jabatan', $pelamar->jabatan) }}"
               class="w-full border rounded px-3 py-2">
    </div>

    {{-- ESTATE --}}
    <div class="mb-4">
        <label class="block mb-1 font-medium">Estate</label>
        <select name="estate"
                class="w-full border rounded px-3 py-2">
            <option value="">-- Pilih Estate --</option>
            @foreach(['Nungki','Tapin','Cindi','Plasma'] as $e)
                <option value="{{ $e }}"
                    {{ old('estate', $pelamar->estate) == $e ? 'selected' : '' }}>
                    Estate {{ $e }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- STATUS --}}
    <div class="mb-6">
        <label class="block mb-1 font-medium">Status</label>
        <select name="status"
                class="w-full border rounded px-3 py-2"
                required>
            <option value="Diproses" {{ $pelamar->status == 'Diproses' ? 'selected' : '' }}>
                Diproses
            </option>
            <option value="Lolos" {{ $pelamar->status == 'Lolos' ? 'selected' : '' }}>
                Lolos
            </option>
            <option value="Ditolak" {{ $pelamar->status == 'Ditolak' ? 'selected' : '' }}>
                Ditolak
            </option>
        </select>
    </div>

    {{-- BERKAS --}}
    @if($pelamar->berkas)
        <div class="mb-2">
            <a href="{{ asset('storage/'.$pelamar->berkas) }}"
               target="_blank"
               class="text-blue-600 underline">
                Lihat Berkas Lama
            </a>
        </div>
    @endif

    <div class="mb-6">
        <label class="block mb-1 font-medium">Upload Berkas (PDF)</label>
        <input type="file" name="berkas"
               class="w-full border rounded px-3 py-2"
               accept=".pdf">
        <small class="text-gray-500">
            Kosongkan jika tidak ingin mengganti berkas
        </small>
    </div>

    {{-- TOMBOL --}}
    <div class="flex gap-3">
        <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded">
            Update
        </button>

        <a href="{{ route('admin.pelamar.index') }}"
           class="px-5 py-2 rounded border">
            Batal
        </a>
    </div>

</form>

@endsection
