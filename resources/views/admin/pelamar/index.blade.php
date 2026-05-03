@extends('admin.layout')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-xl font-semibold">Data Pelamar</h1>

    <a href="{{ route('admin.pelamar.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
       + Tambah Pelamar
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-sm border-collapse">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-3 text-left">Nama</th>
                <th class="px-4 py-3 text-center">Umur</th>
                <th class="px-4 py-3">Jabatan</th>
                <th class="px-4 py-3 text-center">Estate</th>
                <th class="px-4 py-3 text-center">Status</th>
                <th class="px-4 py-3 text-center">Aksi</th>
            </tr>
        </thead>

        <tbody>
        @forelse($pelamar as $p)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-4 py-3">{{ $p->nama }}</td>

                <td class="px-4 py-3 text-center">
                    {{ $p->umur ?? '-' }}
                </td>

                <td class="px-4 py-3">
                    {{ $p->jabatan ?? '-' }}
                </td>

                <td class="px-4 py-3 text-center">
                    <span class="px-2 py-1 rounded bg-blue-100 text-blue-700 text-xs">
                        {{ $p->estate ?? '-' }}
                    </span>
                </td>

                <td class="px-4 py-3 text-center">
                    <span class="px-2 py-1 rounded text-white text-xs
                        {{ $p->status === 'Lolos' ? 'bg-green-600' :
                           ($p->status === 'Ditolak' ? 'bg-red-600' : 'bg-yellow-500') }}">
                        {{ $p->status }}
                    </span>
                </td>

                <td class="px-4 py-3 text-center space-x-2">

                    {{-- Edit --}}
                    <a href="{{ route('admin.pelamar.edit', $p->id) }}"
                       class="text-blue-600 hover:underline">
                        Edit
                    </a>

                    {{-- MCU --}}
                    @if($p->status === 'Lolos')
                        @if($p->mcu)
                            <span class="text-gray-400 text-xs italic">
                                MCU sudah dibuat
                            </span>
                        @else
                            <a href="{{ route('admin.mcu.create', $p->id) }}"
                               class="text-green-600 hover:underline font-semibold">
                                Buat MCU
                            </a>
                        @endif
                    @endif

                    {{-- Hapus --}}
                    <form action="{{ route('admin.pelamar.destroy', $p->id) }}"
                          method="POST"
                          class="inline"
                          onsubmit="return confirm('Yakin ingin menghapus pelamar ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 hover:underline">
                            Hapus
                        </button>
                    </form>

                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center py-6 text-gray-500">
                    Data pelamar belum tersedia
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

@endsection
