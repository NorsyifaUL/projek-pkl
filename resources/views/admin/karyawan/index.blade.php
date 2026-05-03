@extends('admin.layout')

@section('content')

<h1 class="text-2xl font-bold mb-6 text-gray-700">Data Karyawan</h1>

<a href="{{ route('admin.karyawan.create') }}" 
   class="bg-blue-600 text-white px-4 py-2 rounded-md mb-4 inline-block hover:bg-blue-700">
    + Tambah Karyawan
</a>

@if(session('success'))
    <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white shadow rounded-lg p-6">
    <table class="w-full border-collapse">
        <thead>
            <tr class="bg-gray-100 border-b">
                <th class="px-4 py-2 text-left">Nama</th>
                <th class="px-4 py-2 text-left">NIK</th>
                <th class="px-4 py-2 text-left">Jabatan</th>
                <th class="px-4 py-2 text-left">Departemen</th>
                <th class="px-4 py-2 text-left">Tanggal Masuk</th>
                <th class="px-4 py-2 text-left">Status</th>
                <th class="px-4 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($karyawan as $k)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-4 py-2">{{ $k->nama }}</td>
                <td class="px-4 py-2">{{ $k->nik }}</td>
                <td class="px-4 py-2">{{ $k->jabatan }}</td>
                <td class="px-4 py-2">{{ $k->departemen }}</td>
                <td class="px-4 py-2">{{ $k->tanggal_masuk }}</td>
                <td class="px-4 py-2">{{ $k->status }}</td>

                <td class="px-4 py-2 text-center">
                    <a href="{{ route('admin.karyawan.edit', $k->id) }}" 
                       class="text-blue-600 hover:underline">Edit</a>

                    <form action="{{ route('admin.karyawan.destroy', $k->id) }}" 
                          method="POST" class="inline-block"
                          onsubmit="return confirm('Yakin ingin menghapus?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="text-red-600 hover:underline ml-3">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach

        </tbody>
    </table>
</div>

@endsection
