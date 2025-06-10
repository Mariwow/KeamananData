<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Detail_transaksi;
use App\Models\Barang;
use App\Models\Komisi; // Import model Komisi
use Illuminate\Support\Facades\Auth; 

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

    public function getKomisiPegawai($id_pegawai)
    {
        $totalKomisi = Komisi::where('id_pegawai', $id_pegawai)->sum('komisi_pegawai');

        return response()->json([
            'komisi_pegawai' => $totalKomisi,
        ]);
    }

    public function transaksiUntukHunter(Request $request)
    {
        $user = $request->user();
        // Cek apakah user berhasil diambil
        if (!$user) {
            return response()->json(['error' => 'User not authenticated or not found'], 401);
        }
        \Log::info('Logged in user ID: ' . $user->id_pegawai);

        $detailTransaksis = \App\Models\Detail_transaksi::whereHas('barang', function ($query) use ($user) {
            $query->where('id_pegawai', $user->id_pegawai);
        })
        ->with([
            'barang' => function ($query) use ($user) {
                $query->with(['komisi' => function ($queryKomisi) use ($user) {
                    $queryKomisi->where('id_pegawai', $user->id_pegawai);
                }]);
            },
            'transaksi'
        ])
        ->get();

        // Cek hasil query detailTransaksis
        // dd($detailTransaksis->toArray()); // Uncomment ini untuk melihat data mentah

        $histori = [];
        foreach ($detailTransaksis as $detail) {
            $barang = $detail->barang;
            $transaksi = $detail->transaksi;

            // Cek apakah kondisi ini terpenuhi
            // \Log::info('Processing detail: ' . $detail->id_detail_transaksi . ' - Barang: ' . ($barang ? $barang->nama_barang : 'N/A') . ' - Komisi: ' . ($barang && $barang->komisi ? $barang->komisi->id_komisi : 'N/A'));

            if ($barang && $barang->komisi && $barang->komisi->id_pegawai == $user->id_pegawai) {
                $histori[] = [
                    'id_transaksi' => $transaksi->id_transaksi ?? null,
                    'tanggal_lunas' => $transaksi->tanggal_lunas ?? 'Belum lunas',
                    'nama_barang' => $barang->nama_barang,
                    'id_komisi' => $barang->komisi->id_komisi,
                    'komisi_pegawai' => $barang->komisi->komisi_pegawai,
                ];
            }
        }
        // Cek array histori sebelum dikembalikan
        dd($histori); // Uncomment ini untuk melihat data final

        return response()->json($histori);
    }

}
