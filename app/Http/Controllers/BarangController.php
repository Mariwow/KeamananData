<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::with(['pegawai', 'penitip', 'kategori', 'image'])->get();
        return view('umum', compact('barang'));
    }
   
   
    // Store a newly created resource in storage
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_barang' => 'required|string|unique:barang,id_barang',
            'id_pegawai' => 'required|exists:pegawai,id_pegawai',
            'id_penitip' => 'required|exists:penitip,id_penitip',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'nama_barang' => 'required|string|max:255',
            'berat_barang' => 'required|numeric',
            'deskripsi_barang' => 'nullable|string',
            'harga_barang' => 'required|numeric',
            'garansi' => 'nullable|string|max:100',
            'foto_barang.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if (!$request->hasFile('foto_barang') || count($request->file('foto_barang')) < 2) {
            return response()->json(['error' => 'Minimal 2 foto harus diunggah'], 422);
        }

        $barang = Barang::create($validated);

        foreach ($request->file('foto_barang') as $foto) {
            // Pakai nama asli tanpa timestamp (bisa menimpa file yang sudah ada)
            $imageName = $foto->getClientOriginalName();
            $foto->move(public_path('gambarBarang'), $imageName);

            BarangPhoto::create([
                'barang_id' => $barang->id_barang,
                'directory' => 'gambarBarang/' . $imageName,
            ]);
        }

        return response()->json($barang, 201);
    }

    // Display the specified resource
    public function show($id)
    {
        $barang = Barang::with(['pegawai', 'penitip', 'kategori'])->findOrFail($id);
        return response()->json($barang);
    }

    // Update the specified resource in storage
    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $validated = $request->validate([
            'id_pegawai' => 'sometimes|required|exists:pegawai,id_pegawai',
            'id_penitip' => 'sometimes|required|exists:penitip,id_penitip',
            'id_kategori' => 'sometimes|required|exists:kategori,id_kategori',
            'nama_barang' => 'sometimes|required|string|max:255',
            'berat_barang' => 'sometimes|required|numeric',
            'deskripsi_barang' => 'nullable|string',
            'harga_barang' => 'sometimes|required|numeric',
            'garansi' => 'nullable|string|max:100',
        ]);

        $barang->update($validated);

        return response()->json($barang);
    }

    // Remove the specified resource from storage
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return response()->json(['message' => 'Barang deleted successfully']);
    }
}
