<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use Illuminate\Http\Request;

class DonasiController extends Controller
{
    // Display a listing of the resource
    public function index()
    {
        $donasi = Donasi::with(['request', 'pegawai', 'barang', 'penitip'])->get();
        return response()->json($donasi);
    }

    // Store a newly created resource in storage
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_donasi' => 'required|string|unique:donasi,id_donasi',
            'tanggal_donasi' => 'required|date',
            'nama_penerima' => 'required|string|max:255',
            'id_request' => 'nullable|exists:request_donasi,id_request',
            'id_pegawai' => 'required|exists:pegawai,id_pegawai',
            'id_barang' => 'required|exists:barang,id_barang',
            'id_penitip' => 'required|exists:penitip,id_penitip',
        ]);

        $donasi = Donasi::create($validated);

        return response()->json($donasi, 201);
    }

    // Display the specified resource
    public function show($id)
    {
        $donasi = Donasi::with(['request', 'pegawai', 'barang', 'penitip'])->findOrFail($id);
        return response()->json($donasi);
    }

    // Update the specified resource in storage
    public function update(Request $request, $id)
    {
        $donasi = Donasi::findOrFail($id);

        $validated = $request->validate([
            'tanggal_donasi' => 'sometimes|required|date',
            'nama_penerima' => 'sometimes|required|string|max:255',
            'id_request' => 'nullable|exists:request_donasi,id_request',
            'id_pegawai' => 'sometimes|required|exists:pegawai,id_pegawai',
            'id_barang' => 'sometimes|required|exists:barang,id_barang',
            'id_penitip' => 'sometimes|required|exists:penitip,id_penitip',
        ]);

        $donasi->update($validated);

        return response()->json($donasi);
    }

    // Remove the specified resource from storage
    public function destroy($id)
    {
        $donasi = Donasi::findOrFail($id);
        $donasi->delete();

        return response()->json(['message' => 'Donasi deleted successfully']);
    }
}
