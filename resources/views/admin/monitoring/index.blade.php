@extends('admin.layout')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md" style="border-top: 4px solid #2563eb;">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-800 tracking-tight uppercase">Monitoring Progres Rekrutmen</h1>
            <p class="text-sm italic font-semibold" style="color: #2563eb;">PT. Putra Bangun Bersama</p>
        </div>
        <div class="text-right">
            <span class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Pelamar</span>
            <span class="text-3xl font-black" style="color: #2563eb;">{{ $pelamars->count() }}</span>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-gray-200">
            <thead>
                <tr style="background-color: #1f2937; color: #ffffff;" class="text-left text-[10px] font-black uppercase tracking-widest">
                    <th class="p-4 w-12 text-center">INFO</th>
                    <th class="p-4">Pelamar & Posisi</th>
                    <th class="p-4 text-center">Status MCU</th>
                    <th class="p-4 text-center">Nomor SPK</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @forelse($pelamars as $p)
                <tr class="hover:bg-blue-50 transition cursor-pointer" onclick="toggleDetail('detail-{{ $p->id }}')">
                    <td class="p-4 text-center">
                        <i id="icon-{{ $p->id }}" class="fas fa-chevron-right text-gray-300 transition-all duration-200"></i>
                    </td>
                    <td class="p-4">
                        <div class="font-bold text-gray-900 uppercase tracking-tight">{{ $p->nama }}</div>
                        <div class="text-[10px] font-black italic uppercase leading-none" style="color: #2563eb;">{{ $p->jabatan ?? '-' }} | {{ $p->estate ?? '-' }}</div>
                    </td>
                    <td class="p-4 text-center">
                        @if($p->mcu)
                            <span class="px-2 py-1 rounded text-[9px] font-black border uppercase italic" style="background-color: #dcfce7; color: #15803d; border-color: #86efac;">
                                {{ $p->mcu->kesimpulan }}
                            </span>
                        @else
                            <span class="text-gray-300 text-[10px] font-bold italic uppercase tracking-tighter">WAITING</span>
                        @endif
                    </td>
                    <td class="p-4 text-center">
                        @if($p->spk)
                            <div class="flex flex-col">
                                <span class="font-black text-[9px] uppercase italic" style="color: #1d4ed8;">ISSUED</span>
                                <span class="text-[8px] font-mono text-gray-400 tracking-tighter">{{ $p->spk->nomor_spk }}</span>
                            </div>
                        @else
                            <span class="text-gray-300 text-[10px] font-bold italic uppercase">PENDING</span>
                        @endif
                    </td>
                    <td class="p-4 text-center">
                        <button onclick="event.stopPropagation(); openModal('{{ $p->id }}', '{{ $p->nama }}')" 
                                style="background-color: #4f46e5 !important; color: #ffffff !important; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-weight: 900; font-size: 10px; display: inline-block;">
                            <i class="fas fa-upload" style="color: #ffffff !important;"></i> UPDATE
                        </button>
                    </td>
                </tr>

                <tr id="detail-{{ $p->id }}" class="hidden shadow-inner" style="background-color: #f9fafb; border-left: 5px solid #2563eb;">
                    <td colspan="5" class="p-6 text-gray-800">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="bg-white p-4 rounded shadow-sm border border-gray-200">
                                <h4 class="font-black text-[10px] uppercase border-b pb-2 mb-3 tracking-widest italic" style="color: #1e40af;">Informasi Personal</h4>
                                <div class="space-y-2 text-[11px]">
                                    <p class="flex justify-between border-b border-gray-50 pb-1"><span class="font-bold text-gray-400 uppercase tracking-tighter">NIK KTP:</span> <span class="text-gray-800 font-mono font-bold">{{ $p->nik_ktp }}</span></p>
                                    <p class="flex justify-between border-b border-gray-50 pb-1"><span class="font-bold text-gray-400 uppercase tracking-tighter">TTL:</span> <span class="text-gray-800 uppercase font-bold text-right">{{ $p->tempat_lahir }}, {{ $p->tanggal_lahir ? \Carbon\Carbon::parse($p->tanggal_lahir)->format('d/m/Y') : '-' }}</span></p>
                                    <p class="flex justify-between border-b border-gray-50 pb-1"><span class="font-bold text-gray-400 uppercase tracking-tighter">Ibu Kandung:</span> <span class="text-gray-800 uppercase font-bold">{{ $p->ibu_kandung }}</span></p>
                                    <p class="flex justify-between border-b border-gray-50 pb-1"><span class="font-bold text-gray-400 uppercase tracking-tighter">Pendidikan:</span> <span class="text-gray-800 uppercase font-bold">{{ $p->pendidikan }}</span></p>
                                </div>
                            </div>
                            <div class="bg-white p-4 rounded shadow-sm border border-gray-200">
                                <h4 class="font-black text-[10px] uppercase border-b pb-2 mb-3 tracking-widest italic text-center" style="color: #1e40af;">Arsip Berkas Pendaftaran</h4>
                                <div class="space-y-2">
                                    @if($p->file_ktp) <a href="{{ asset('storage/'.$p->file_ktp) }}" target="_blank" style="display: block; width: 100%; text-align: center; padding: 8px 0; background-color: #f3f4f6; color: #374151; font-size: 9px; font-weight: 900; border-radius: 4px; border: 1px solid #d1d5db; text-decoration: none;">LIHAT KTP ASLI</a> @endif
                                    @if($p->file_ijazah) <a href="{{ asset('storage/'.$p->file_ijazah) }}" target="_blank" style="display: block; width: 100%; text-align: center; padding: 8px 0; background-color: #f3f4f6; color: #374151; font-size: 9px; font-weight: 900; border-radius: 4px; border: 1px solid #d1d5db; text-decoration: none;">LIHAT IJAZAH</a> @endif
                                    @if(!$p->file_ktp && !$p->file_ijazah) <p class="text-center text-gray-300 italic text-[10px] py-4">Tidak ada berkas awal.</p> @endif
                                </div>
                            </div>
                            <div class="bg-white p-4 rounded shadow-sm border border-gray-200">
                                <h4 class="font-black text-[10px] uppercase border-b pb-2 mb-3 tracking-widest italic text-center" style="color: #1e40af;">Dokumen Susulan HRD</h4>
                                <div class="space-y-2">
                                    @if($p->ss_edabu) <a href="{{ asset('storage/'.$p->ss_edabu) }}" target="_blank" style="display: block; width: 100%; text-align: center; padding: 8px 0; background-color: #2563eb; color: #ffffff; font-size: 9px; font-weight: 900; border-radius: 4px; text-decoration: none; border: none;">LIHAT SS EDABU</a> @endif
                                    @if($p->ktp_tambahan) <a href="{{ asset('storage/'.$p->ktp_tambahan) }}" target="_blank" style="display: block; width: 100%; text-align: center; padding: 8px 0; background-color: #16a34a; color: #ffffff; font-size: 9px; font-weight: 900; border-radius: 4px; text-decoration: none; border: none;">LIHAT KTP SUSULAN</a> @endif
                                    @if($p->foto_serah_terima) <a href="{{ asset('storage/'.$p->foto_serah_terima) }}" target="_blank" style="display: block; width: 100%; text-align: center; padding: 8px 0; background-color: #ea580c; color: #ffffff; font-size: 9px; font-weight: 900; border-radius: 4px; text-decoration: none; border: none;">FOTO SERAH TERIMA</a> @endif
                                    @if(!$p->ss_edabu && !$p->ktp_tambahan && !$p->foto_serah_terima) <p class="text-center text-gray-300 italic text-[10px] py-4">Belum ada berkas susulan.</p> @endif
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-20 text-center text-gray-300 italic font-black uppercase">Database Kosong</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div id="uploadModal" class="hidden fixed inset-0 flex items-center justify-center p-4" style="background-color: rgba(0,0,0,0.8); z-index: 99999;">
    <div class="bg-white rounded-lg shadow-2xl w-full max-w-md overflow-hidden">
        <div style="background-color: #4338ca; padding: 16px; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="color: #ffffff; margin: 0; font-weight: 900; font-style: italic; text-transform: uppercase; font-size: 14px;">Update Dokumen Pelamar</h3>
            <button onclick="closeModal()" style="background: none; border: none; color: #ffffff; font-size: 24px; cursor: pointer; font-weight: bold;">&times;</button>
        </div>
        
        <form id="uploadForm" action="" method="POST" enctype="multipart/form-data" style="padding: 24px;">
            @csrf
            <div style="background-color: #eef2ff; padding: 16px; border-left: 4px solid #4338ca; margin-bottom: 20px; border-radius: 4px;">
                <label style="display: block; font-size: 10px; font-weight: 900; color: #818cf8; text-transform: uppercase; margin-bottom: 4px;">Upload Untuk:</label>
                <div id="modal_nama" style="color: #1e1b4b; font-weight: 900; font-size: 16px; text-transform: uppercase;"></div>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-weight: 900; color: #374151; text-transform: uppercase; font-size: 10px; margin-bottom: 8px;">1. Pilih Kategori</label>
                <select name="jenis_dokumen" required style="width: 100%; border: 1px solid #d1d5db; padding: 10px; border-radius: 4px; font-size: 14px; background-color: #ffffff; color: #111827;">
                    <option value="ss_edabu">Screenshot Edabu (BPJS)</option>
                    <option value="ktp_tambahan">KTP Jelas (Susulan)</option>
                    <option value="foto_serah_terima">Foto Serah Terima SPK</option>
                </select>
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; font-weight: 900; color: #374151; text-transform: uppercase; font-size: 10px; margin-bottom: 8px;">2. Pilih File Gambar</label>
                <input type="file" name="file_dokumen" required accept="image/*" style="width: 100%; font-size: 12px; color: #4b5563;">
            </div>

            <div style="display: flex; gap: 12px;">
                <button type="button" onclick="closeModal()" 
                        style="flex: 1; background-color: #e5e7eb; border: none; padding: 12px; border-radius: 4px; color: #4b5563; font-weight: 900; cursor: pointer; font-size: 10px; text-transform: uppercase;">
                    BATAL
                </button>
                <button type="submit" 
                        style="flex: 2; background-color: #4338ca !important; color: #ffffff !important; border: none; padding: 12px; border-radius: 4px; font-weight: 900; cursor: pointer; font-size: 10px; text-transform: uppercase; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    SIMPAN DOKUMEN
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleDetail(id) {
        const detailRow = document.getElementById(id);
        const iconId = id.replace('detail-', 'icon-');
        const icon = document.getElementById(iconId);
        
        if (detailRow.classList.contains('hidden')) {
            detailRow.classList.remove('hidden');
            icon.style.transform = 'rotate(90deg)';
            icon.style.color = '#2563eb';
        } else {
            detailRow.classList.add('hidden');
            icon.style.transform = 'rotate(0deg)';
            icon.style.color = '#d1d5db';
        }
    }

    function openModal(id, nama) {
        const modal = document.getElementById('uploadModal');
        const form = document.getElementById('uploadForm');
        const namaContainer = document.getElementById('modal_nama');
        form.action = `/admin/spk/upload-dokumen-tambahan/${id}`;
        namaContainer.innerText = nama;
        modal.classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('uploadModal').classList.add('hidden');
    }

    window.onclick = function(event) {
        const modal = document.getElementById('uploadModal');
        if (event.target == modal) { closeModal(); }
    }
</script>

<style>
    .hidden { display: none !important; }
    i.fas { pointer-events: none; }
    button:hover { opacity: 0.9; }
</style>
@endsection