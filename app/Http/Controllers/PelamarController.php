<?php

namespace App\Http\Controllers;

use App\Models\Pelamar;
use App\Models\Lowongan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PelamarController extends Controller
{
    public function index()
    {
        $pelamar = Pelamar::with('lowongan')->latest()->get();
        return view('admin.pelamar.index', compact('pelamar'));
    }

    public function create()
    {
        
        $lowongans = Lowongan::latest()->get();

        return view('admin.pelamar.create', compact('lowongans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'lowongan_id' => 'required|exists:lowongans,id',
            'nama'        => 'required|string',
            'email'       => 'required|email',
            'no_hp'       => 'required|string',
            'alamat'      => 'required|string',
            'umur'        => 'nullable|integer',
            'jabatan'     => 'nullable|string',
            'estate'      => 'nullable|string',
            'status'      => 'required|string',
            'berkas'      => 'nullable|file|mimes:pdf|max:2048',
        ]);

        if ($request->hasFile('berkas')) {
            $data['berkas'] = $request->file('berkas')
                                      ->store('pelamar', 'public');
        }

        Pelamar::create($data);

        return redirect()
            ->route('admin.pelamar.index')
            ->with('success', 'Pelamar berhasil disimpan');
    }

    public function edit(Pelamar $pelamar)
    {
        $lowongans = Lowongan::latest()->get();

        return view('admin.pelamar.edit', compact('pelamar', 'lowongans'));
    }

    public function update(Request $request, Pelamar $pelamar)
    {
        $data = $request->validate([
            'lowongan_id' => 'required|exists:lowongans,id',
            'nama'        => 'required|string',
            'email'       => 'required|email',
            'no_hp'       => 'required|string',
            'alamat'      => 'required|string',
            'umur'        => 'nullable|integer',
            'jabatan'     => 'nullable|string',
            'estate'      => 'nullable|string',
            'status'      => 'required|string',
            'berkas'      => 'nullable|file|mimes:pdf|max:2048',
        ]);

        if ($request->hasFile('berkas')) {
            if ($pelamar->berkas) {
                Storage::disk('public')->delete($pelamar->berkas);
            }

            $data['berkas'] = $request->file('berkas')
                                      ->store('pelamar', 'public');
        }

        $pelamar->update($data);

        return redirect()
            ->route('admin.pelamar.index')
            ->with('success', 'Data pelamar berhasil diperbarui');
    }

    public function destroy(Pelamar $pelamar)
    {
        if ($pelamar->berkas) {
            Storage::disk('public')->delete($pelamar->berkas);
        }

        $pelamar->delete();

        return back()->with('success', 'Pelamar berhasil dihapus');
    }
}
