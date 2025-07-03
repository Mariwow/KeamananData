<?php

namespace App\Http\Controllers;

use App\Models\Detail_transaksi;
use Illuminate\Http\Request;
use App\Models\Barang;

class DetailTransaksiController extends Controller
{
    // Display a listing of the resource
    public function index()
    {
        $details = Detail_transaksi::with(['barang', 'transaksi'])->get();
        return response()->json($details);
    }

    // Store a newly created resource in storage
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nota_transaksi' => 'required|string|unique:detail_transaksi,nota_transaksi',
            'id_transaksi' => 'required|exists:transaksi_penjualan,id_transaksi',
            'id_barang' => 'required|exists:barang,id_barang',
        ]);

        $detail = Detail_transaksi::create($validated);

        return response()->json($detail, 201);
    }

    // Display the specified resource
    public function show($id)
    {
        $detail = Detail_transaksi::with(['barang', 'transaksi'])->findOrFail($id);
        return response()->json($detail);
    }

    // Update the specified resource in storage
    public function update(Request $request, $id)
    {
        $detail = Detail_transaksi::findOrFail($id);

        $validated = $request->validate([
            'id_transaksi' => 'sometimes|required|exists:transaksi_penjualan,id_transaksi',
            'id_barang' => 'sometimes|required|exists:barang,id_barang',
        ]);

        $detail->update($validated);

        return response()->json($detail);
    }

    // Remove the specified resource from storage
    public function destroy($id)
    {
        $detail = Detail_transaksi::findOrFail($id);
        $detail->delete();

        return response()->json(['message' => 'Detail transaksi deleted successfully']);
    }
}
