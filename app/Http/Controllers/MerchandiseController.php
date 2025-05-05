<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Merchandise;

class MerchandiseController extends Controller
{
    // Display all merchandises
    public function index()
    {
        $merchandises = Merchandise::all();
        return response()->json($merchandises);
    }

    // Show a specific merchandise
    public function show($id)
    {
        $merchandise = Merchandise::findOrFail($id);
        return response()->json($merchandise);
    }

    // Store a new merchandise item
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kategori' => 'required|integer',
            'nama_barang' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
        ]);

        $merchandise = Merchandise::create($validated);

        return response()->json($merchandise, 201);
    }

    // Update an existing merchandise
    public function update(Request $request, $id)
    {
        $merchandise = Merchandise::findOrFail($id);

        $validated = $request->validate([
            'id_kategori' => 'sometimes|required|integer',
            'nama_barang' => 'sometimes|required|string|max:255',
            'harga' => 'sometimes|required|numeric',
            'stok' => 'sometimes|required|integer',
        ]);

        $merchandise->update($validated);

        return response()->json($merchandise);
    }

    // Delete a merchandise
    public function destroy($id)
    {
        $merchandise = Merchandise::findOrFail($id);
        $merchandise->delete();

        return response()->json(['message' => 'Deleted successfully']);
    }
}
