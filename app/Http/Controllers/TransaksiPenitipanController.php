<?php

namespace App\Http\Controllers;

use App\Models\Transaksi_penitipan;
use Illuminate\Http\Request;

class TransaksiPenitipanController extends Controller
{
    // Display a listing of all transaksi penitipan
    public function index()
    {
        $transaksiPenitipan = Transaksi_penitipan::with(['penitip', 'pegawai'])->get();
        return response()->json($transaksiPenitipan);
    }

    // Store a newly created transaksi penitipan
    public function store(Request $request)
    {
        $transaksi = Transaksi_penitipan::create([
            'id_transaksi_penitipan' => (string) now()->timestamp . rand(10, 99),
            'id_penitip' => $request->id_penitip,
            'id_pegawai' => $request->id_qc
        ]);

        return response()->json($transaksiPenitipan, 201);
    }

    // Display a specific transaksi penitipan
    public function show($id)
    {
        $transaksiPenitipan = Transaksi_penitipan::with(['penitip', 'pegawai'])->findOrFail($id);
        return response()->json($transaksiPenitipan);
    }

    // Update an existing transaksi penitipan
    public function update(Request $request, $id)
    {
        $transaksiPenitipan = Transaksi_penitipan::findOrFail($id);

        $validated = $request->validate([
            'id_penitip' => 'sometimes|required|exists:penitip,id_penitip',
            'id_pegawai' => 'sometimes|required|exists:pegawai,id_pegawai',
        ]);

        $transaksiPenitipan->update($validated);

        return response()->json($transaksiPenitipan);
    }

    // Delete a transaksi penitipan
    public function destroy($id)
    {
        $transaksiPenitipan = Transaksi_penitipan::findOrFail($id);
        $transaksiPenitipan->delete();

        return response()->json(['message' => 'Transaksi penitipan deleted successfully']);
    }
}
