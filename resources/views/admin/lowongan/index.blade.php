@extends('admin.layout')

@section('content')
<div class="bg-white p-6 rounded-lg shadow">

    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold text-blue-700">Data Lowongan</h2>

        <a href="{{ route('admin.lowongan.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md shadow">
           + Tambah Lowongan
        </a>
    </div>

    <table class="w-full border border-collapse">
        <thead>
            <tr class="bg-blue-600 text-white">
                <th class="p-2 border">No</th>
                <th class="p-2 border">Judul</th>
                <th class="p-2 border">Departemen</th>
                <th class="p-2 border">Deskripsi</th>
                <th class="p-2 border">Periode</th>
                <th class="p-2 border">Status</th>
                <th class="p-2 border">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($lowongans as $row)
            <tr>
                <td class="p-2 border text-center">{{ $loop->iteration }}</td>
                <td class="p-2 border">{{ $row->judul }}</td>
                <td class="p-2 border">{{ $row->departemen }}</td>
                <td class="p-2 border">{{ Str::limit($row->deskripsi, 50) }}</td>
                <td class="p-2 border">
                    {{ $row->tanggal_dibuka }} <br>
                    <span class="text-gray-500">s/d</span><br>
                    {{ $row->tanggal_ditutup }}
                </td>
                <td class="p-2 border text-center">
                    <span class="px-2 py-1 rounded text-white
                        {{ $row->status == 'Dibuka' ? 'bg-green-600' : 'bg-red-600' }}">
                        {{ $row->status }}
                    </span>
                </td>
                <td class="p-2 border flex gap-2 justify-center">
                    <a href="{{ route('admin.lowongan.edit', $row->id) }}"
                       class="text-blue-600 font-semibold">
                        Edit
                    </a>

                    <form action="{{ route('admin.lowongan.destroy', $row->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin hapus lowongan ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 font-semibold">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center p-4 text-gray-500">
                    Belum ada lowongan
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection
