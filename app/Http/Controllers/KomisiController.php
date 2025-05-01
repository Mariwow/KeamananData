<?php

namespace App\Http\Controllers;

use App\Models\Komisi;
use Illuminate\Http\Request;

class KomisiController extends Controller
{
    // List all komisi entries with related data
    public function index()
    {
        $komisi = Komisi::with(['barang', 'pegawai', 'penitip'])->get();
        return response()->json($komisi);
    }

    // Create a new komisi entry
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_komisi' => 'required|string|unique:komisi,id_komisi',
            'komisi_pegawai' => 'required|numeric|min:0',
            'komisi_penitip' => 'required|numeric|min:0',
            'komisi_reusemart' => 'required|numeric|min:0',
            'id_barang' => 'required|exists:barang,id_barang',
            'id_pegawai' => 'required|exists:pegawai,id_pegawai',
            'id_penitip' => 'required|exists:penitip,id_penitip',
        ]);

        $komisi = Komisi::create($validated);
        return response()->json($komisi, 201);
    }

    // Show a specific komisi entry
    public function show($id)
    {
        $komisi = Komisi::with(['barang', 'pegawai', 'penitip'])->findOrFail($id);
        return response()->json($komisi);
    }

    // Update a specific komisi entry
    public function update(Request $request, $id)
    {
        $komisi = Komisi::findOrFail($id);

        $validated = $request->validate([
            'komisi_pegawai' => 'sometimes|required|numeric|min:0',
            'komisi_penitip' => 'sometimes|required|numeric|min:0',
            'komisi_reusemart' => 'sometimes|required|numeric|min:0',
            'id_barang' => 'sometimes|required|exists:barang,id_barang',
            'id_pegawai' => 'sometimes|required|exists:pegawai,id_pegawai',
            'id_penitip' => 'sometimes|required|exists:penitip,id_penitip',
        ]);

        $komisi->update($validated);
        return response()->json($komisi);
    }

    // Delete a komisi entry
    public function destroy($id)
    {
        $komisi = Komisi::findOrFail($id);
        $komisi->delete();
        return response()->json(['message' => 'Komisi deleted successfully']);
    }
}
