<?php

namespace App\Http\Controllers;

use App\Models\DetailPenitipan;
use Illuminate\Http\Request;

class DetailPenitipanController extends Controller
{
    // Display a listing of the resource
    public function index()
    {
        $details = DetailPenitipan::with(['barang', 'transaksiPenitipan'])->get();
        return response()->json($details);
    }

    // Store a newly created resource in storage
    public function store(Request $request)
    {
        DetailPenitipan::create([
            'nota_penitipan' => $formattedNota,
            'id_transaksi_penitipan' => $transaksi->id_transaksi_penitipan,
            'id_barang' => $barang->id_barang
        ]);

        return response()->json($detail, 201);
    }

    // Display the specified resource
    public function show($id)
    {
        $detail = DetailPenitipan::with(['barang', 'transaksiPenitipan'])->findOrFail($id);
        return response()->json($detail);
    }

    // Update the specified resource in storage
    public function update(Request $request, $id)
    {
        $detail = DetailPenitipan::findOrFail($id);

        $validated = $request->validate([
            'id_transaksi_penitipan' => 'sometimes|required|exists:transaksi_penitipan,id_transaksi_penitipan',
            'id_barang' => 'sometimes|required|exists:barang,id_barang',
        ]);

        $detail->update($validated);

        return response()->json($detail);
    }

    // Remove the specified resource from storage
    public function destroy($id)
    {
        $detail = DetailPenitipan::findOrFail($id);
        $detail->delete();

        return response()->json(['message' => 'Detail penitipan deleted successfully']);
    }
}
