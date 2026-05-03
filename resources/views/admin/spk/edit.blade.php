@extends('admin.layout')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-xl font-semibold mb-6">Edit Surat Perjanjian Kerja (SPK)</h1>

    <form action="{{ route('admin.spk.update', $spk->id) }}" method="POST" class="bg-white p-8 rounded-lg shadow-md">
        @csrf
        @method('PUT')

        {{-- 1. BAGIAN NOMOR OTOMATIS (READ-ONLY) --}}
        <div class="mb-6 p-4 bg-blue-50 rounded-md border border-blue-200">
            <label class="block mb-1 font-bold text-blue-800">Nomor SPK (Sistem)</label>
            @php
                $romawi = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
                $date = \Carbon\Carbon::parse($spk->tanggal_spk);
                $bulanRomawi = $romawi[$date->format('n')];
                $tahun = $date->format('Y');
                $noUrut = str_pad($spk->id, 3, '0', STR_PAD_LEFT);
                $nomorOtomatis = "$noUrut/SPK-HRD/$bulanRomawi/$tahun";
            @endphp
            {{-- Input ini dikirim ke controller agar validasi 'nomor_spk' => 'required' terpenuhi --}}
            <input type="text" name="nomor_spk" value="{{ $nomorOtomatis }}" 
                   class="w-full border rounded px-3 py-2 bg-gray-100 font-mono font-bold" readonly>
            <p class="text-xs text-blue-600 mt-1 italic">* Nomor ini dibuat otomatis berdasarkan ID data.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- DATA PELAMAR --}}
            <div>
                <label class="block mb-1 font-medium">Nama Pelamar (Tetap)</label>
                <input type="hidden" name="pelamar_id" value="{{ $spk->pelamar_id }}">
                <input type="text" value="{{ $spk->pelamar->nama ?? '-' }}" class="w-full border rounded px-3 py-2 bg-gray-50" disabled>
            </div>

            <div>
                <label class="block mb-1 font-medium">NIK KTP</label>
                <input type="text" name="nik_ktp" value="{{ old('nik_ktp', $spk->nik_ktp) }}" class="w-full border rounded px-3 py-2" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $spk->tempat_lahir) }}" class="w-full border rounded px-3 py-2" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ \Carbon\Carbon::parse($spk->tanggal_lahir)->format('Y-m-d') }}" class="w-full border rounded px-3 py-2" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="w-full border rounded px-3 py-2" required>
                    <option value="Laki-laki" {{ $spk->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ $spk->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium">Agama</label>
                <input type="text" name="agama" value="{{ old('agama', $spk->agama) }}" class="w-full border rounded px-3 py-2" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Pendidikan</label>
                <input type="text" name="pendidikan" value="{{ old('pendidikan', $spk->pendidikan) }}" class="w-full border rounded px-3 py-2" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Status Perkawinan</label>
                <input type="text" name="status_perkawinan" value="{{ old('status_perkawinan', $spk->status_perkawinan) }}" class="w-full border rounded px-3 py-2" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Ibu Kandung</label>
                <input type="text" name="ibu_kandung" value="{{ old('ibu_kandung', $spk->ibu_kandung) }}" class="w-full border rounded px-3 py-2" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Rekening BNI</label>
                <input type="text" name="rekening_bni" value="{{ old('rekening_bni', $spk->rekening_bni) }}" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block mb-1 font-medium">Afdeling</label>
                <input type="text" name="afdeling" value="{{ old('afdeling', $spk->afdeling) }}" class="w-full border rounded px-3 py-2" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Tanggal SPK</label>
                <input type="date" name="tanggal_spk" value="{{ \Carbon\Carbon::parse($spk->tanggal_spk)->format('Y-m-d') }}" class="w-full border rounded px-3 py-2" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Tanggal Masuk Kerja</label>
                <input type="date" name="tanggal_masuk_kerja" value="{{ \Carbon\Carbon::parse($spk->tanggal_masuk_kerja)->format('Y-m-d') }}" class="w-full border rounded px-3 py-2" required>
            </div>
        </div>

        <div class="flex gap-4 mt-8">
            <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white px-8 py-2 rounded font-semibold transition">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.spk.index') }}" class="px-8 py-2 rounded border border-gray-300 hover:bg-gray-50 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection