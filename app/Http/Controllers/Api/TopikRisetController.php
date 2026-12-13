<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TopikRiset;
use Illuminate\Http\Request;

class TopikRisetController extends Controller
{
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

        return response()->json([
            'message' => 'Daftar topik riset berhasil diambil.',
            'data'    => $topik,
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'namaTopik'  => ['required', 'string'],
            'rumpunIlmu' => ['required', 'string'],
            'kataKunci'  => ['required', 'string'],
            'deskripsi'  => ['required', 'string'],
        ]);

        $topik = TopikRiset::create($validated);

        return response()->json([
            'message' => 'Topik riset berhasil ditambahkan.',
            'data'    => $topik,
        ], 201);
    }

    public function show($id)
    {
        $topik = TopikRiset::findOrFail($id);

        return response()->json([
            'message' => 'Detail topik riset.',
            'data'    => $topik,
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $topik = TopikRiset::findOrFail($id);

        $validated = $request->validate([
            'namaTopik'  => ['required', 'string'],
            'rumpunIlmu' => ['required', 'string'],
            'kataKunci'  => ['required', 'string'],
            'deskripsi'  => ['required', 'string'],
        ]);

        $topik->update($validated);

        return response()->json([
            'message' => 'Topik riset berhasil diperbarui.',
            'data'    => $topik,
        ], 200);
    }

    public function destroy($id)
    {
        $topik = TopikRiset::findOrFail($id);
        $topik->delete();

        return response()->json([
            'message' => 'Topik riset berhasil dihapus.',
        ], 200);
    }
}