@extends('admin.layout')

@section('content')
<div class="bg-white p-6 rounded shadow">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-xl font-semibold">Data SPK</h1>

        <a href="{{ route('admin.spk.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
            + Tambah SPK
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-3 py-2">No</th>
                    <th class="border px-3 py-2">Nomor SPK</th>
                    <th class="border px-3 py-2">Nama Pelamar</th>
                    <th class="border px-3 py-2">Tanggal SPK</th>
                    <th class="border px-3 py-2">Afdeling</th>
                    <th class="border px-3 py-2">Tanggal Masuk</th>
                    <th class="border px-3 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($spks as $spk)
                <tr class="hover:bg-gray-50">
                    <td class="border px-3 py-2 text-center">
                        {{ $loop->iteration }}
                    </td>
                    
                    <td class="border px-3 py-2 font-medium text-blue-800">
                        @php
                            // Logika pembuatan nomor otomatis
                            $romawi = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
                            
                            // Ambil dari tanggal_spk, jika kosong ambil dari created_at
                            $tgl = $spk->tanggal_spk ? \Carbon\Carbon::parse($spk->tanggal_spk) : $spk->created_at;
                            
                            $bulanRomawi = $romawi[$tgl->format('n')];
                            $tahun = $tgl->format('Y');
                            
                            // Gunakan ID database sebagai nomor urut
                            $noUrut = str_pad($spk->id, 3, '0', STR_PAD_LEFT);
                        @endphp
                        {{ $noUrut }}/SPK-HRD/{{ $bulanRomawi }}/{{ $tahun }}
                    </td>

                    <td class="border px-3 py-2">
                        {{ $spk->pelamar->nama ?? '-' }}
                    </td>

                    <td class="border px-3 py-2 text-center">
                        {{ $spk->tanggal_spk ? \Carbon\Carbon::parse($spk->tanggal_spk)->format('d-m-Y') : '-' }}
                    </td>

                    <td class="border px-3 py-2 text-center">
                        {{ $spk->afdeling }}
                    </td>

                    <td class="border px-3 py-2 text-center">
                        {{ $spk->tanggal_masuk_kerja ? \Carbon\Carbon::parse($spk->tanggal_masuk_kerja)->format('d-m-Y') : '-' }}
                    </td>

                    <td class="border px-3 py-2 text-center">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('admin.spk.edit', $spk->id) }}"
                               class="bg-yellow-500 text-white px-3 py-1 rounded text-xs hover:bg-yellow-600 transition">
                                Edit
                            </a>

                            <a href="{{ route('admin.spk.cetak', $spk->id) }}" 
                               target="_blank" 
                               class="bg-blue-600 text-white px-3 py-1 rounded text-xs hover:bg-blue-700 transition">
                                Cetak SPK
                            </a>

                            <form action="{{ route('admin.spk.destroy', $spk->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin hapus SPK ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="bg-red-600 text-white px-3 py-1 rounded text-xs hover:bg-red-700 transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-gray-500 italic">
                        Data SPK belum tersedia
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection