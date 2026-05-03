@extends('admin.layout')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Tambah SPK Baru</h1>
        <span class="text-sm text-gray-500">PT. Putra Bangun Bersama</span>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 shadow-sm">
            <p class="font-bold">Gagal Menyimpan:</p>
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.spk.store') }}" method="POST">
        @csrf

        <div class="mb-8 p-4 bg-blue-50 rounded-lg border border-blue-100 shadow-sm">
            <label class="block font-bold text-blue-900 mb-2">1. Pilih Nama Pelamar</label>
            <select name="pelamar_id" id="select_pelamar" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2.5" required>
                <option value="">-- Cari Nama Pelamar --</option>
                @foreach($pelamars as $p)
                    <option value="{{ $p->id }}">{{ $p->nama }}</option>
                @endforeach
            </select>
            <p class="text-xs text-blue-600 mt-2 font-medium italic">* Data akan terisi otomatis setelah nama dipilih.</p>
        </div>

        <div class="grid grid-cols-2 gap-6 mb-8">
            <div>
                <label class="block font-semibold text-gray-700 mb-1 text-sm">Nomor SPK</label>
                <input type="text" value="Otomatis" class="w-full border rounded p-2.5 bg-gray-50 italic text-gray-400 cursor-not-allowed" readonly>
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1 text-sm">Tanggal Perjanjian (SPK)</label>
                <input type="date" name="tanggal_spk" class="w-full border rounded p-2.5 focus:ring-blue-500" value="{{ date('Y-m-d') }}" required>
            </div>
        </div>

        <h2 class="text-lg font-bold mb-4 border-b pb-2 text-gray-800 flex items-center">
            <span class="bg-gray-800 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs mr-2">2</span>
            Data Pribadi Pekerja
        </h2>
        <div class="grid grid-cols-2 gap-4 mb-8">
            <div>
                <label class="text-xs font-bold text-gray-500 uppercase">NIK KTP</label>
                <input type="text" name="nik_ktp" id="nik_ktp" class="w-full border rounded p-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="text-xs font-bold text-gray-500 uppercase">Jenis Kelamin</label>
                <select name="jenis_kelamin" id="jenis_kelamin" class="w-full border rounded p-2 focus:ring-blue-500">
                    <option value="">- Pilih -</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <div>
                <label class="text-xs font-bold text-gray-500 uppercase">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" id="tempat_lahir" class="w-full border rounded p-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="text-xs font-bold text-gray-500 uppercase">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="w-full border rounded p-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="text-xs font-bold text-gray-500 uppercase">Pendidikan</label>
                <input type="text" name="pendidikan" id="pendidikan" class="w-full border rounded p-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="text-xs font-bold text-gray-500 uppercase">Agama</label>
                <input type="text" name="agama" id="agama" class="w-full border rounded p-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="text-xs font-bold text-gray-500 uppercase">Status Perkawinan</label>
                <input type="text" name="status_perkawinan" id="status_perkawinan" class="w-full border rounded p-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="text-xs font-bold text-gray-500 uppercase">Nama Ibu Kandung</label>
                <input type="text" name="ibu_kandung" id="ibu_kandung" class="w-full border rounded p-2 focus:ring-blue-500">
            </div>
        </div>

        <h2 class="text-lg font-bold mb-4 border-b pb-2 text-gray-800 flex items-center">
            <span class="bg-gray-800 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs mr-2">3</span>
            Informasi Tambahan Pelamar
        </h2>
        <div class="grid grid-cols-2 gap-4 mb-8">
            <div>
                <label class="text-xs font-bold text-gray-500 uppercase">Email</label>
                <input type="email" name="email" id="email" class="w-full border rounded p-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="text-xs font-bold text-gray-500 uppercase">No. HP</label>
                <input type="text" name="no_hp" id="no_hp" class="w-full border rounded p-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="text-xs font-bold text-gray-500 uppercase">Umur</label>
                <input type="text" name="umur" id="umur" class="w-full border rounded p-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="text-xs font-bold text-gray-500 uppercase">Jabatan</label>
                <input type="text" name="jabatan" id="jabatan" class="w-full border rounded p-2 focus:ring-blue-500">
            </div>
            <div class="col-span-2">
                <label class="text-xs font-bold text-gray-500 uppercase">Estate</label>
                <input type="text" name="estate" id="estate" class="w-full border rounded p-2 focus:ring-blue-500">
            </div>
            <div class="col-span-2">
                <label class="text-xs font-bold text-gray-500 uppercase">Alamat</label>
                <textarea name="alamat" id="alamat" rows="2" class="w-full border rounded p-2 focus:ring-blue-500"></textarea>
            </div>
        </div>

        <h2 class="text-lg font-bold mb-4 border-b pb-2 text-gray-800 flex items-center">
            <span class="bg-gray-800 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs mr-2">4</span>
            Detail Penempatan
        </h2>
        <div class="grid grid-cols-3 gap-4 mb-8">
            <div>
                <label class="text-xs font-bold text-gray-500 uppercase">Afdeling</label>
                <input type="text" name="afdeling" placeholder="Afdeling 01" class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500" required>
            </div>
            <div>
                <label class="text-xs font-bold text-gray-500 uppercase">Tanggal Masuk Kerja</label>
                <input type="date" name="tanggal_masuk_kerja" class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500" required>
            </div>
            <div>
                <label class="text-xs font-bold text-gray-500 uppercase">No. Rekening BNI</label>
                <input type="text" name="rekening_bni" placeholder="Contoh: 12345678" class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-6 border-t">
            <a href="{{ route('admin.spk.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded hover:bg-gray-200 transition">Batal</a>
            <button type="submit" class="bg-blue-600 text-white px-8 py-2.5 rounded font-bold shadow-lg hover:bg-blue-700 transition">Simpan Data SPK</button>
        </div>
    </form>
</div>



<script>
document.getElementById('select_pelamar').addEventListener('change', function() {
    const pelamarId = this.value;
    
    if (pelamarId) {
        fetch(`/admin/spk/get-pelamar/${pelamarId}`)
            .then(response => {
                if (!response.ok) throw new Error('Data gagal diambil');
                return response.json();
            })
            .then(data => {
                // DATA PRIBADI
                document.getElementById('nik_ktp').value = data.nik_ktp || '';
                document.getElementById('jenis_kelamin').value = data.jenis_kelamin || '';
                document.getElementById('tempat_lahir').value = data.tempat_lahir || '';
                document.getElementById('tanggal_lahir').value = data.tanggal_lahir || '';
                document.getElementById('pendidikan').value = data.pendidikan || '';
                document.getElementById('agama').value = data.agama || '';
                document.getElementById('status_perkawinan').value = data.status_perkawinan || '';
                document.getElementById('ibu_kandung').value = data.ibu_kandung || '';

                // DATA KONTAK & LOWONGAN (TAMBAHAN)
                document.getElementById('email').value = data.email || '';
                document.getElementById('no_hp').value = data.no_hp || '';
                document.getElementById('alamat').value = data.alamat || '';
                document.getElementById('umur').value = data.umur || '';
                document.getElementById('jabatan').value = data.jabatan || '';
                document.getElementById('estate').value = data.estate || '';
            })
            .catch(error => {
                console.error("Error fetching pelamar:", error);
            });
    } else {
        // Reset form jika pilihan dikosongkan
        const fields = [
            'nik_ktp', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 
            'pendidikan', 'agama', 'status_perkawinan', 'ibu_kandung',
            'email', 'no_hp', 'alamat', 'umur', 'jabatan', 'estate'
        ];
        fields.forEach(id => {
            const el = document.getElementById(id);
            if(el) el.value = '';
        });
    }
});
</script>
@endsection