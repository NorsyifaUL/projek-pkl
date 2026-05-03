<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawan = Karyawan::latest()->get();
        return view('admin.karyawan.index', compact('karyawan'));
    }

    public function create()
    {
        return view('admin.karyawan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'           => 'required',
            'nik'            => 'required',
            'jabatan'        => 'required',
            'departemen'     => 'required',
            'tanggal_masuk'  => 'required|date',
            'status'         => 'required',
        ]);

        Karyawan::create($validated);

        return redirect()->route('admin.karyawan.index')
                         ->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        return view('admin.karyawan.edit', compact('karyawan'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama'           => 'required',
            'nik'            => 'required',
            'jabatan'        => 'required',
            'departemen'     => 'required',
            'tanggal_masuk'  => 'required|date',
            'status'         => 'required',
        ]);

        $karyawan = Karyawan::findOrFail($id);
        $karyawan->update($validated);

        return redirect()->route('admin.karyawan.index')
                         ->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Karyawan::findOrFail($id)->delete();

        return redirect()->route('admin.karyawan.index')
                         ->with('success', 'Data berhasil dihapus!');
    }
}
