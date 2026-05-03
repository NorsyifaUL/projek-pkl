<?php

namespace App\Http\Controllers;

use App\Models\Lowongan;
use Illuminate\Http\Request;

class LowonganController extends Controller
{
    public function index()
    {
        $lowongans = Lowongan::latest()->get();
        return view('admin.lowongan.index', compact('lowongans'));
    }

    public function create()
    {
        return view('admin.lowongan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'           => 'required|string',
            'departemen'      => 'required|string',
            'deskripsi'       => 'required|string',
            'tanggal_dibuka'  => 'required|date',
            'tanggal_ditutup' => 'required|date|after_or_equal:tanggal_dibuka',
            'status'          => 'required|string',
        ]);

        Lowongan::create($validated);

        return redirect()
            ->route('admin.lowongan.index')
            ->with('success', 'Lowongan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $lowongan = Lowongan::findOrFail($id);
        return view('admin.lowongan.edit', compact('lowongan'));
    }

    public function update(Request $request, $id)
    {
        $lowongan = Lowongan::findOrFail($id);

        $validated = $request->validate([
            'judul'           => 'required|string',
            'departemen'      => 'required|string',
            'deskripsi'       => 'required|string',
            'tanggal_dibuka'  => 'required|date',
            'tanggal_ditutup' => 'required|date|after_or_equal:tanggal_dibuka',
            'status'          => 'required|string',
        ]);

        $lowongan->update($validated);

        return redirect()
            ->route('admin.lowongan.index')
            ->with('success', 'Lowongan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Lowongan::findOrFail($id)->delete();

        return redirect()
            ->route('admin.lowongan.index')
            ->with('success', 'Lowongan berhasil dihapus!');
    }
}
