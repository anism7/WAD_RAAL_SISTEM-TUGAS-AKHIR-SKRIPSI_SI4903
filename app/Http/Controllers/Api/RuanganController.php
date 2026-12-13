<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ruangan;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    public function index()
    {
        $ruangan = Ruangan::all();

        return response()->json([
            'message' => 'Daftar ruangan berhasil diambil.',
            'stats'   => [
                'total'     => Ruangan::count(),
                'aktif'     => Ruangan::where('status', 'Aktif')->count(),
                'proyektor' => Ruangan::where('proyektor', 'Tersedia')->count(),
                'pc'        => Ruangan::where('pc', 'Tersedia')->count(),
            ],
            'data'    => $ruangan,
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'gedung'      => ['required', 'string', 'max:50'],
            'nomor_ruang' => ['required', 'string', 'max:20'],
            'kapasitas'   => ['required', 'integer', 'min:1'],
            'proyektor'   => ['required', 'in:Tersedia,Tidak Ada'],
            'pc'          => ['required', 'in:Tersedia,Tidak Ada'],
            'status'      => ['required', 'in:Aktif,Nonaktif'],
        ]);

        $ruangan = Ruangan::create($validated);

        return response()->json([
            'message' => 'Data ruangan berhasil ditambahkan.',
            'data'    => $ruangan,
        ], 201);
    }

    public function show($id)
    {
        $ruangan = Ruangan::findOrFail($id);

        return response()->json([
            'message' => 'Detail data ruangan.',
            'data'    => $ruangan,
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $ruangan = Ruangan::findOrFail($id);

        $validated = $request->validate([
            'gedung'      => ['required', 'string', 'max:50'],
            'nomor_ruang' => ['required', 'string', 'max:20'],
            'kapasitas'   => ['required', 'integer', 'min:1'],
            'proyektor'   => ['required', 'in:Tersedia,Tidak Ada'],
            'pc'          => ['required', 'in:Tersedia,Tidak Ada'],
            'status'      => ['required', 'in:Aktif,Nonaktif'],
        ]);

        $ruangan->update($validated);

        return response()->json([
            'message' => 'Data ruangan berhasil diperbarui.',
            'data'    => $ruangan,
        ], 200);
    }

    public function destroy($id)
    {
        $ruangan = Ruangan::findOrFail($id);
        $ruangan->delete();

        return response()->json([
            'message' => 'Data ruangan berhasil dihapus.',
        ], 200);
    }
}