<?php

namespace App\Http\Controllers;

use App\Models\Transaksi_penjualan;
use Illuminate\Http\Request;

class TransaksiPenjualanController extends Controller
{
    // Display a listing of the resource
    public function index()
    {
        $idPembeli = session('id_pembeli');

        // Ambil transaksi dan urutkan berdasarkan nota_transaksi dari detail_transaksi yang terakhir
        $transaksis = Transaksi_penjualan::with(['detail_transaksi' => function($query) {
            $query->orderBy('nota_transaksi', 'desc'); // Urutkan detail transaksi berdasarkan nota_transaksi terbaru
        }, 'detail_transaksi.barang.penitip'])
            ->where('id_pembeli', $idPembeli)
            ->get()
            ->sortByDesc(function($transaksi) {
                // Urutkan transaksi berdasarkan nota_transaksi terakhir pada detail transaksi
                return $transaksi->detail_transaksi->first()->nota_transaksi;
            });

        return view('pesanan', compact('transaksis'));
    }

    // Store a newly created resource in storage
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pembeli' => 'required|exists:pembeli,id_pembeli',
            'id_pegawai' => 'required|exists:pegawai,id_pegawai',
            'tanggal_pesan' => 'required|date',
            'tanggal_lunas' => 'nullable|date',
            'tanggal_kirim_ambil' => 'nullable|date',
            'metode_pengiriman' => 'required|string|max:255',
            'alamat_pengiriman' => 'required|string|max:255',
            'total_harga_barang' => 'required|numeric',
            'ongkos_kirim' => 'required|numeric',
            'total_harga' => 'required|numeric',
            'potongan_poin' => 'nullable|numeric',
            'total_setelah_poin' => 'required|numeric',
            'bukti_transfer' => 'nullable|string|max:255',
            'poin_pesanan' => 'nullable|integer',
            'total_poin' => 'nullable|integer',
            'status_transaksi' => 'required|string|max:255',
        ]);

        $transaksi = TransaksiPenjualan::create($validated);

        return response()->json($transaksi, 201);
    }

    // Display the specified resource
    public function show($id)
    {
        $transaksi = TransaksiPenjualan::with(['pembeli', 'pegawai'])->findOrFail($id);
        return response()->json($transaksi);
    }

    // Update the specified resource in storage
    public function update(Request $request, $id)
    {
        $transaksi = TransaksiPenjualan::findOrFail($id);

        $validated = $request->validate([
            'id_pembeli' => 'sometimes|required|exists:pembeli,id_pembeli',
            'id_pegawai' => 'sometimes|required|exists:pegawai,id_pegawai',
            'tanggal_pesan' => 'sometimes|required|date',
            'tanggal_lunas' => 'nullable|date',
            'tanggal_kirim_ambil' => 'nullable|date',
            'metode_pengiriman' => 'sometimes|required|string|max:255',
            'alamat_pengiriman' => 'sometimes|required|string|max:255',
            'total_harga_barang' => 'sometimes|required|numeric',
            'ongkos_kirim' => 'sometimes|required|numeric',
            'total_harga' => 'sometimes|required|numeric',
            'potongan_poin' => 'nullable|numeric',
            'total_setelah_poin' => 'sometimes|required|numeric',
            'bukti_transfer' => 'nullable|string|max:255',
            'poin_pesanan' => 'nullable|integer',
            'total_poin' => 'nullable|integer',
            'status_transaksi' => 'sometimes|required|string|max:255',
        ]);

        $transaksi->update($validated);

        return response()->json($transaksi);
    }

    // Remove the specified resource from storage
    public function destroy($id)
    {
        $transaksi = TransaksiPenjualan::findOrFail($id);
        $transaksi->delete();

        return response()->json(['message' => 'Transaksi penjualan deleted successfully']);
    }
}
