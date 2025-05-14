<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use Illuminate\Http\Request;

class JabatanController extends Controller
{
    // Menampilkan semua data jabatan
    public function index()
    {
        $jabatan = Jabatan::all();
        return response()->json($jabatan);
    }

    // Menyimpan data jabatan baru
    public function store(Request $request)
    {
        $request->validate([
            'role' => 'required|string|max:255',
        ]);

        $jabatan = Jabatan::create([
            'role' => $request->role,
        ]);

        return response()->json([
            'message' => 'Jabatan berhasil ditambahkan.',
            'data' => $jabatan,
        ], 201);
    }

    // Menampilkan detail jabatan berdasarkan ID
    public function show($id)
    {
        $jabatan = Jabatan::find($id);

        if (!$jabatan) {
            return response()->json(['message' => 'Jabatan tidak ditemukan.'], 404);
        }

        return response()->json($jabatan);
    }

    // Memperbarui data jabatan
    public function update(Request $request, $id)
    {
        $jabatan = Jabatan::find($id);

        if (!$jabatan) {
            return response()->json(['message' => 'Jabatan tidak ditemukan.'], 404);
        }

        $request->validate([
            'role' => 'required|string|max:255',
        ]);

        $jabatan->update([
            'role' => $request->role,
        ]);

        return response()->json([
            'message' => 'Jabatan berhasil diperbarui.',
            'data' => $jabatan,
        ]);
    }

    // Menghapus data jabatan
    public function destroy($id)
    {
        $jabatan = Jabatan::find($id);

        if (!$jabatan) {
            return response()->json(['message' => 'Jabatan tidak ditemukan.'], 404);
        }

        $jabatan->delete();

        return response()->json(['message' => 'Jabatan berhasil dihapus.']);
    }
}
