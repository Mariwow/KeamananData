<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $kategori = Kategori::all();
        $barang = Barang::with(['pegawai', 'penitip', 'kategori', 'image'])->get();
        return view('home', compact('barang', 'kategori'));

    }
    
    public function filterByKategori($id_kategori)
    {
        $barang = Barang::with('image')
                    ->where('id_kategori', $id_kategori)
                    ->get();

        return response()->json($barang);
    }

    public function image()
    {
        return $this->hasOne(Image::class, 'barang_id');
    }

    public function umum(Request $request)
    {
        $query = $request->input('q'); // keyword dari input search

        $barang = Barang::with('image');

        if ($query) {
            $barang->where('nama_barang', 'like', '%' . $query . '%');
        }

        $barang = $barang->get();
        $kategori = Kategori::all();

        return view('umum', compact('barang', 'kategori'));
    }

    public function home(Request $request)
    {
        $query = $request->input('q'); // keyword dari input search

        $barang = Barang::with('image');

        if ($query) {
            $barang->where('nama_barang', 'like', '%' . $query . '%');
        }

        $barang = $barang->get();
        $kategori = Kategori::all();

        return view('home', compact('barang', 'kategori'));
    }

    public function index2()
    {
        $kategori = Kategori::all();
        $barang = Barang::with('image')->get(); // Pastikan relasi image ada

        return view('umum', compact('kategori', 'barang'));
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
        $barang = Barang::with(['image', 'penitip'])->findOrFail($id);

        // Ambil barang lain dari kategori yang sama, kecuali barang ini sendiri
        $barangLain = Barang::with('image')
            ->where('id_kategori', $barang->id_kategori)
            ->where('id_barang', '!=', $barang->id_barang)
            ->take(5)
            ->get();

        return view('detailBarang', compact('barang', 'barangLain'));
    }

    public function showDiskusi($id)
    {
        $barang = Barang::with(['diskusiProduk.pembeli'])->findOrFail($id);
        return view('detailBarang', compact('barang'));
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

    public function diskusiShow($id)
    {
        $barang = Barang::with(['diskusiProduk.pembeli', 'diskusiProduk.pegawai'])->findOrFail($id);
        return view('detailBarang', compact('barang'));
    }
}
