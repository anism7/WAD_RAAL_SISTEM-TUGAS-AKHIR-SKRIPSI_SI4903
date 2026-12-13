<?php

namespace App\Http\Controllers;

use App\Models\TopikRiset;
use Illuminate\Http\Request;

class TopikRisetController extends Controller
{
    // READ (Tampil Data + Fitur Search)
    public function index(Request $request)
    {
        $query = TopikRiset::query();

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('namaTopik', 'like', "%{$search}%")
                  ->orWhere('kataKunci', 'like', "%{$search}%")
                  ->orWhere('rumpunIlmu', 'like', "%{$search}%");
            });
        }

        $topik = $query->orderBy('id', 'desc')->get();

        return view('topik.index', compact('topik'));
    }

    // FORM TAMBAH
    public function create()
    {
        return view('topik.form', ['topik' => null]);
    }

    // SIMPAN DATA BARU
    public function store(Request $request)
    {
        $validated = $request->validate([
            'namaTopik'  => 'required',
            'rumpunIlmu' => 'required',
            'kataKunci'  => 'required',
            'deskripsi'  => 'required',
        ], [
            'namaTopik.required'  => 'Nama Topik wajib diisi!!!',
            'rumpunIlmu.required' => 'Rumpun Ilmu wajib diisi!!!',
            'kataKunci.required'  => 'Kata Kunci wajib diisi!!!',
            'deskripsi.required'  => 'Deskripsi wajib diisi!!!',
        ]);

        TopikRiset::create($validated);

        return redirect()->route('topik.index');
    }

    // FORM EDIT
    public function edit($id)
    {
        $topik = TopikRiset::findOrFail($id);
        return view('topik.form', compact('topik'));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'namaTopik'  => 'required',
            'rumpunIlmu' => 'required',
            'kataKunci'  => 'required',
            'deskripsi'  => 'required',
        ], [
            'namaTopik.required'  => 'Nama Topik wajib diisi!!!',
            'rumpunIlmu.required' => 'Rumpun Ilmu wajib diisi!!!',
            'kataKunci.required'  => 'Kata Kunci wajib diisi!!!',
            'deskripsi.required'  => 'Deskripsi wajib diisi!!!',
        ]);

        $topik = TopikRiset::findOrFail($id);
        $topik->update($validated);

        return redirect()->route('topik.index');
    }

    // DELETE DATA
    public function destroy($id)
    {
        $topik = TopikRiset::findOrFail($id);
        $topik->delete();

        return redirect()->route('topik.index');
    }
}
