@extends('admin.layout')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-xl font-semibold text-gray-800">Data MCU</h1>

    <span class="text-sm text-gray-500 italic">
        MCU dibuat melalui menu Pelamar
    </span>
</div>

<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-blue-600 text-white">
            <tr>
                <th class="px-4 py-3">No Surat</th>
                <th class="px-4 py-3">Nama Pelamar</th>
                <th class="px-4 py-3">Tanggal MCU</th>
                <th class="px-4 py-3">Status Kesehatan</th>
                <th class="px-4 py-3">Hasil</th>
                <th class="px-4 py-3">File MCU</th>
                <th class="px-4 py-3 text-center">Aksi</th>
            </tr>
        </thead>

        <tbody>
        @forelse ($mcus as $mcu)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-4 py-3 font-semibold">
                    {{ $mcu->nomor_surat ?? '-' }}
                </td>

                <td class="px-4 py-3">
                    {{ $mcu->pelamar->nama ?? '-' }}
                </td>

                <td class="px-4 py-3">
                    {{ \Carbon\Carbon::parse($mcu->tanggal_mcu)->format('d-m-Y') }}
                </td>

                <td class="px-4 py-3">
                    <span class="px-2 py-1 rounded text-white text-xs
                        {{ $mcu->status_kesehatan == 'Mampu' ? 'bg-green-600' :
                           ($mcu->status_kesehatan == 'Tidak' ? 'bg-red-600' : 'bg-gray-500') }}">
                        {{ $mcu->status_kesehatan }}
                    </span>
                </td>

                <td class="px-4 py-3">
                    <span class="px-2 py-1 rounded text-white text-xs
                        {{ $mcu->hasil == 'Lulus' ? 'bg-green-600' :
                           ($mcu->hasil == 'Tidak' ? 'bg-red-600' : 'bg-gray-500') }}">
                        {{ $mcu->hasil }}
                    </span>
                </td>

                <td class="px-4 py-3">
                    @if($mcu->file_hasil_mcu)
                        <a href="{{ asset('storage/'.$mcu->file_hasil_mcu) }}"
                           target="_blank"
                           class="text-blue-600 hover:underline">
                            Lihat
                        </a>
                    @else
                        <span class="text-gray-400 text-xs">Belum ada</span>
                    @endif
                </td>

                <td class="px-4 py-3 text-center space-x-2">
                    <a href="{{ route('admin.mcu.edit', $mcu->id) }}"
                       class="text-blue-600 hover:underline">
                        Edit
                    </a>

                    <a href="{{ route('admin.mcu.cetak', $mcu->id) }}"
                       target="_blank"
                       class="text-green-600 hover:underline">
                        Cetak
                    </a>

                    @if($mcu->status_kesehatan === 'Mampu' && $mcu->hasil === 'Lulus')
                        <a href="{{ route('admin.spk.create', ['pelamar' => $mcu->pelamar_id]) }}"
                           class="text-indigo-600 font-semibold hover:underline">
                            Buat SPK
                        </a>
                    @endif

                    <form action="{{ route('admin.mcu.destroy', $mcu->id) }}"
                          method="POST"
                          class="inline"
                          onsubmit="return confirm('Hapus data MCU?')">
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
                <td colspan="7" class="text-center py-6 text-gray-500">
                    Data MCU belum tersedia
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

@endsection
