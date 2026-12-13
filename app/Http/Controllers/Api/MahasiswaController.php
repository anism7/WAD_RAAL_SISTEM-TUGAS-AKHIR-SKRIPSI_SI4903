<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = Mahasiswa::orderBy('nama', 'asc')->get();

        return response()->json([
            'message' => 'Daftar mahasiswa berhasil diambil.',
            'data'    => $mahasiswa,
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        $mahasiswa = Mahasiswa::create($validated);

        return response()->json([
            'message' => 'Data mahasiswa berhasil ditambahkan.',
            'data'    => $mahasiswa,
        ], 201);
    }

    public function show(Mahasiswa $mahasiswa)
    {
        return response()->json([
            'message' => 'Detail data mahasiswa.',
            'data'    => $mahasiswa,
        ], 200);
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validate($this->rules($mahasiswa->nim));
        $mahasiswa->update($validated);

        return response()->json([
            'message' => 'Data mahasiswa berhasil diperbarui.',
            'data'    => $mahasiswa,
        ], 200);
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return response()->json([
            'message' => 'Data mahasiswa berhasil dihapus.',
        ], 200);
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