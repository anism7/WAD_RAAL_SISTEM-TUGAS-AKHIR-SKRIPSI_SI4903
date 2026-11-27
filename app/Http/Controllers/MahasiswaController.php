<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = Mahasiswa::orderBy('nama', 'asc')->get();

        return view('mahasiswa.index', compact('mahasiswa'));
    }

    public function create()
    {
        return view('mahasiswa.form', ['mahasiswa' => new Mahasiswa()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        Mahasiswa::create($data);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit(Mahasiswa $mahasiswa)
    {

        return view('mahasiswa.form', compact('mahasiswa'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $data = $request->validate($this->rules($mahasiswa->nim));

        $mahasiswa->update($data);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data berhasil dihapus!');
    }

    private function rules(?string $nim = null): array
    {
        return [
            'nama'     => ['required', 'string', 'max:100'],
            'nim'      => ['required', 'digits_between:1,20', Rule::unique('mahasiswa', 'nim')->ignore($nim, 'nim')],
            'angkatan' => ['required', 'integer', 'between:2000,2100'],
            'sks'      => ['required', 'integer', 'between:0,200'],
            'status'   => ['required', Rule::in(['Aktif', 'Non-Aktif', 'Cuti'])],
        ];
    }
}