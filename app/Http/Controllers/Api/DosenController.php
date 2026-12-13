<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        $dosen = Dosen::orderBy('nama')->get();

        return response()->json([
            'message' => 'Daftar dosen berhasil diambil.',
            'data'    => $dosen,
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nidn'      => ['required', 'string', 'max:20', 'unique:dosen,nidn'],
            'nama'      => ['required', 'string', 'max:100'],
            'jabatan'   => ['required', 'string', 'max:50'],
            'kepakaran' => ['required', 'string', 'max:100'],
        ]);

        $dosen = Dosen::create($validated);

        return response()->json([
            'message' => 'Data dosen berhasil ditambahkan.',
            'data'    => $dosen,
        ], 201);
    }

    public function show($nidn)
    {
        $dosen = Dosen::findOrFail($nidn);

        return response()->json([
            'message' => 'Detail data dosen.',
            'data'    => $dosen,
        ], 200);
    }

    public function update(Request $request, $nidn)
    {
        $dosen = Dosen::findOrFail($nidn);

        $validated = $request->validate([
            'nama'      => ['required', 'string', 'max:100'],
            'jabatan'   => ['required', 'string', 'max:50'],
            'kepakaran' => ['required', 'string', 'max:100'],
        ]);

        $dosen->update($validated);

        return response()->json([
            'message' => 'Data dosen berhasil diperbarui.',
            'data'    => $dosen,
        ], 200);
    }

    public function destroy($nidn)
    {
        $dosen = Dosen::findOrFail($nidn);
        $dosen->delete();

        return response()->json([
            'message' => 'Data dosen berhasil dihapus.',
        ], 200);
    }
}