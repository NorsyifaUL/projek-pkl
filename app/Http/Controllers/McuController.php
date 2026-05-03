<?php

namespace App\Http\Controllers;

use App\Models\Mcu;
use App\Models\Pelamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class McuController extends Controller
{
    /* ======================
     * INDEX
     * ====================== */
    public function index()
    {
        $mcus = Mcu::with('pelamar')->latest()->get();
        return view('admin.mcu.index', compact('mcus'));
    }

    /* ======================
     * CREATE
     * ====================== */
    public function create(Pelamar $pelamar)
    {
        return view('admin.mcu.create', compact('pelamar'));
    }

    /* ======================
     * STORE
     * ====================== */
    public function store(Request $request)
{
    $data = $request->validate([
        'pelamar_id'  => 'required|exists:pelamars,id|unique:mcus,pelamar_id',
        'tanggal_mcu' => 'required|date',
        'afdeling'    => 'nullable|string',
        'kemandoran'  => 'nullable|string',
    ]);

    $data['nomor_surat']      = $this->generateNomorSurat();
    $data['status_kesehatan'] = 'Menunggu';
    $data['hasil']            = 'Menunggu';

    Mcu::create($data);

    return redirect()
        ->route('admin.mcu.index')
        ->with('success', 'Surat MCU berhasil dibuat');
}

    /* ======================
     * EDIT
     * ====================== */
    public function edit(Mcu $mcu)
    {
        $mcu->load('pelamar');
        return view('admin.mcu.edit', compact('mcu'));
    }

    /* ======================
     * UPDATE
     * ====================== */
    public function update(Request $request, Mcu $mcu)
    {
        $data = $request->validate([
            'status_kesehatan' => 'required|in:Mampu,Tidak',
            'hasil'            => 'required|in:Lulus,Tidak',
            'catatan'          => 'nullable|string',
            'file_hasil_mcu'   => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'afdeling'         => 'nullable|string',
            'kemandoran'       => 'nullable|string',
        ]);

        if ($request->hasFile('file_hasil_mcu')) {
            if ($mcu->file_hasil_mcu) {
                Storage::disk('public')->delete($mcu->file_hasil_mcu);
            }

            $data['file_hasil_mcu'] = $request
                ->file('file_hasil_mcu')
                ->store('mcu', 'public');
        }

        $mcu->update($data);

        return redirect()
            ->route('admin.mcu.index')
            ->with('success', 'Hasil MCU berhasil diperbarui');
    }

    /* ======================
     * CETAK PDF (FINAL & AMAN)
     * ====================== */
    public function cetak(Mcu $mcu)
    {
        $mcu->load('pelamar');

        $pdf = Pdf::loadView('admin.mcu.cetak', compact('mcu'))
            ->setPaper('A4', 'portrait');

        // Nama file TIDAK boleh mengandung "/" atau "\"
        $filename = 'Surat_MCU_' .
            str_replace('/', '-', $mcu->nomor_surat ?? 'MCU') .
            '.pdf';

        return $pdf->stream($filename);
    }

    /* ======================
     * DELETE
     * ====================== */
    public function destroy(Mcu $mcu)
    {
        if ($mcu->file_hasil_mcu) {
            Storage::disk('public')->delete($mcu->file_hasil_mcu);
        }

        $mcu->delete();

        return back()->with('success', 'Data MCU berhasil dihapus');
    }

    /* ======================
     * GENERATE NOMOR SURAT (FINAL)
     * ====================== */
    private function generateNomorSurat()
    {
        $tahun = now()->year;
        $bulan = now()->month;

        $bulanRomawi = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
            5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
            9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];

        $lastMcu = Mcu::whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulan)
            ->orderBy('id', 'desc')
            ->first();

        $urut = 1;

        if ($lastMcu && $lastMcu->nomor_surat) {
            $lastNumber = explode('/', $lastMcu->nomor_surat)[0];
            $urut = ((int) $lastNumber) + 1;
        }

        $nomorUrut = str_pad($urut, 3, '0', STR_PAD_LEFT);

        return sprintf(
            '%s/PBB/HRD/SPPK/%s/%s',
            $nomorUrut,
            $bulanRomawi[$bulan],
            $tahun
        );
    }
}
