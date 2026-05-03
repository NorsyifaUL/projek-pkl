<?php

namespace App\Http\Controllers;

use App\Models\Spk;
use App\Models\Pelamar;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class SpkController extends Controller
{
    public function index()
    {
        // Menggunakan eager loading 'pelamar' agar performa ringan
        $spks = Spk::with('pelamar')->latest()->get();
        return view('admin.spk.index', compact('spks'));
    }

    public function create()
    {
        $pelamars = Pelamar::all();
        return view('admin.spk.create', compact('pelamars'));
    }

    /**
     * AJAX: Mengambil data pelamar untuk otomatisasi form
     */
    public function getPelamar($id)
    {
        $pelamar = Pelamar::find($id);
        if (!$pelamar) {
            return response()->json(['error' => 'Data tidak ditemukan'], 404);
        }
        return response()->json($pelamar);
    }

    public function store(Request $request)
    {
        // 1. Validasi Input dari Form
        $request->validate([
            'pelamar_id'          => 'required|exists:pelamars,id',
            'tanggal_spk'         => 'required|date',
            'afdeling'            => 'required|string',
            'tanggal_masuk_kerja' => 'required|date',
        ]);

        // 2. Ambil data asli pelamar
        $pelamar = Pelamar::findOrFail($request->pelamar_id);

        // 3. Simpan secara Manual
        $spk = new Spk();
        $spk->pelamar_id          = $request->pelamar_id;
        $spk->nomor_spk           = 'PENDING'; 
        $spk->tanggal_spk         = $request->tanggal_spk;
        
        // PENGAMAN: Menggunakan ?? '-' agar jika data di tabel pelamar NULL, 
        // tidak menyebabkan error SQL 1048.
        $spk->nik_ktp             = $pelamar->nik_ktp ?? '-';
        $spk->jenis_kelamin       = $pelamar->jenis_kelamin ?? 'Laki-laki'; 
        $spk->tempat_lahir        = $pelamar->tempat_lahir ?? '-';
        $spk->tanggal_lahir       = $pelamar->tanggal_lahir ?? $request->tanggal_spk; // Default ke tgl spk jika kosong
        $spk->pendidikan          = $pelamar->pendidikan ?? '-';
        $spk->agama               = $pelamar->agama ?? '-';
        $spk->status_perkawinan   = $pelamar->status_perkawinan ?? '-';
        $spk->ibu_kandung         = $pelamar->ibu_kandung ?? '-';
        $spk->email               = $pelamar->email ?? '-';
        
        // Data dari input form SPK (Request)
        $spk->afdeling            = $request->afdeling;
        $spk->tanggal_masuk_kerja = $request->tanggal_masuk_kerja;
        $spk->rekening_bni        = $request->rekening_bni;
        
        // Simpan data
        $spk->save(); 

        // 4. Generate Nomor SPK (Format: 001/SPK-HRD/I/2026)
        $romawi = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $date = Carbon::parse($spk->tanggal_spk);
        $bulanRomawi = $romawi[$date->format('n')];
        $noUrut = str_pad($spk->id, 3, '0', STR_PAD_LEFT);
        $nomorFinal = "$noUrut/SPK-HRD/$bulanRomawi/" . $date->format('Y');

        // 5. Update Nomor SPK dengan yang sudah di-generate
        $spk->update(['nomor_spk' => $nomorFinal]);

        return redirect()->route('admin.spk.index')->with('success', 'SPK Berhasil Disimpan dengan Nomor: ' . $nomorFinal);
    }

    public function edit($id)
    {
        $spk = Spk::findOrFail($id);
        $pelamars = Pelamar::all();
        return view('admin.spk.edit', compact('spk', 'pelamars'));
    }

    public function update(Request $request, $id)
    {
        $spk = Spk::findOrFail($id);

        $request->validate([
            'pelamar_id'          => 'required|exists:pelamars,id',
            'tanggal_spk'         => 'required|date',
            'afdeling'            => 'required|string',
            'tanggal_masuk_kerja' => 'required|date',
            'rekening_bni'        => 'nullable|string',
        ]);

        // Filter: Hanya kolom yang ada di database tabel spks
        $dataUpdate = $request->only([
            'pelamar_id', 
            'tanggal_spk', 
            'afdeling', 
            'tanggal_masuk_kerja', 
            'rekening_bni'
        ]);

        $spk->update($dataUpdate);

        return redirect()->route('admin.spk.index')->with('success', 'SPK berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Spk::findOrFail($id)->delete();
        return back()->with('success', 'SPK berhasil dihapus!');
    }

    public function cetak($id)
    {
        $spk = Spk::with('pelamar')->findOrFail($id);
        $pdf = Pdf::loadView('admin.spk.cetak', compact('spk'))
                  ->setPaper('A4', 'portrait');

        return $pdf->stream('SPK_' . str_replace('/', '-', $spk->nomor_spk) . '.pdf');
    }

    /**
     * MONITORING TERSTRUKTUR
     */
    public function monitoring(Request $request)
    {
        $query = Pelamar::with(['mcu', 'spk']);

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('nik_ktp', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('estate')) {
            $query->where('estate', $request->estate);
        }

        $pelamars = $query->latest()->get();
        $list_estate = Pelamar::whereNotNull('estate')->distinct()->pluck('estate');

        return view('admin.monitoring.index', compact('pelamars', 'list_estate'));
    }

    /**
     * UPLOAD DOKUMEN TAMBAHAN
     */
    public function uploadDokumenTambahan(Request $request, $id)
    {
        $pelamar = Pelamar::findOrFail($id);
        
        $request->validate([
            'file_dokumen' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'jenis_dokumen' => 'required|in:ss_edabu,ktp_tambahan,foto_serah_terima'
        ]);

        if ($request->hasFile('file_dokumen')) {
            $jenis = $request->jenis_dokumen;
            $path = $request->file('file_dokumen')->store('rekrutmen/tambahan', 'public');
            
            $pelamar->update([$jenis => $path]);
        }

        return back()->with('success', 'Dokumen Berhasil Diunggah!');
    }
}