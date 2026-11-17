<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    // READ (Tampil Data)
    public function index()
    {
        $dosen = Dosen::orderBy('nama')->get();

        return view('dosen.index', compact('dosen'));
    }

    // FORM TAMBAH
    public function create()
    {
        return view('dosen.form', ['dosen' => null]);
    }

    // SIMPAN DATA BARU
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nidn'      => 'required|string|max:20|unique:dosen,nidn',
            'nama'      => 'required|string|max:100',
            'jabatan'   => 'required|string|max:50',
            'kepakaran' => 'required|string|max:100',
        ], [
            'nidn.required'      => 'NIDN wajib diisi!!!',
            'nidn.max'           => 'NIDN maksimal 20 karakter!!!',
            'nidn.unique'        => 'NIDN sudah terdaftar!!!',
            'nama.required'      => 'Nama Lengkap wajib diisi!!!',
            'jabatan.required'   => 'Jabatan wajib diisi!!!',
            'kepakaran.required' => 'Kepakaran Riset wajib diisi!!!',
        ]);

        Dosen::create($validated);

        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil ditambahkan.');
    }

    // FORM EDIT
    public function edit($nidn)
    {
        $dosen = Dosen::findOrFail($nidn);
        return view('dosen.form', compact('dosen'));
    }

    // UPDATE DATA (NIDN tidak bisa diubah)
    public function update(Request $request, $nidn)
    {
        $validated = $request->validate([
            'nama'      => 'required|string|max:100',
            'jabatan'   => 'required|string|max:50',
            'kepakaran' => 'required|string|max:100',
        ], [
            'nama.required'      => 'Nama Lengkap wajib diisi!!!',
            'jabatan.required'   => 'Jabatan wajib diisi!!!',
            'kepakaran.required' => 'Kepakaran Riset wajib diisi!!!',
        ]);

        $dosen = Dosen::findOrFail($nidn);
        $dosen->update($validated);

        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil diperbarui.');
    }

    // DELETE DATA
    public function destroy($nidn)
    {
        $dosen = Dosen::findOrFail($nidn);
        $dosen->delete();

        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil dihapus.');
    }
}
