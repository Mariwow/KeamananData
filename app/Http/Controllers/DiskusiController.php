<?php

namespace App\Http\Controllers;

use App\Models\Diskusi;
use Illuminate\Http\Request;

class DiskusiController extends Controller
{
    // Display a listing of the resource
    public function index()
    {
        $diskusi = Diskusi::with(['barang', 'penitip', 'pembeli', 'pegawai'])->get();
        return response()->json($diskusi);
    }

    // Store a newly created resource in storage
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_diskusi' => 'required|string|unique:diskusi,id_diskusi',
            'id_barang' => 'required|exists:barang,id_barang',
            'id_penitip' => 'nullable|exists:penitip,id_penitip',
            'id_pembeli' => 'nullable|exists:pembeli,id_pembeli',
            'id_pegawai' => 'nullable|exists:pegawai,id_pegawai',
            'chat_diskusi' => 'required|string',
        ]);

        $diskusi = Diskusi::create($validated);

        return response()->json($diskusi, 201);
    }

    // Display the specified resource
    public function show($id)
    {
        $diskusi = Diskusi::with(['barang', 'penitip', 'pembeli', 'pegawai'])->findOrFail($id);
        return response()->json($diskusi);
    }

    // Update the specified resource in storage
    public function update(Request $request, $id)
    {
        $diskusi = Diskusi::findOrFail($id);

        $validated = $request->validate([
            'id_barang' => 'sometimes|required|exists:barang,id_barang',
            'id_penitip' => 'nullable|exists:penitip,id_penitip',
            'id_pembeli' => 'nullable|exists:pembeli,id_pembeli',
            'id_pegawai' => 'nullable|exists:pegawai,id_pegawai',
            'chat_diskusi' => 'sometimes|required|string',
        ]);

        $diskusi->update($validated);

        return response()->json($diskusi);
    }

    // Remove the specified resource from storage
    public function destroy($id)
    {
        $diskusi = Diskusi::findOrFail($id);
        $diskusi->delete();

        return response()->json(['message' => 'Diskusi deleted successfully']);
    }
}
