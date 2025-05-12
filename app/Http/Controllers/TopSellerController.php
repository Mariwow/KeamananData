<?php

namespace App\Http\Controllers;

use App\Models\Top_seller;
use Illuminate\Http\Request;

class TopSellerController extends Controller
{
    // Display a listing of the top sellers
    public function index()
    {
        $topSellers = Top_seller::with('penitip')->get();
        return response()->json($topSellers);
    }

    // Store a newly created top seller
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_top_seller' => 'required|string|unique:top_seller,id_top_seller',
            'nama_seller' => 'required|string|max:255',
            'periode' => 'required|string|max:255',
            'id_penitip' => 'required|exists:penitip,id_penitip',
        ]);

        $topSeller = Top_seller::create($validated);

        return response()->json($topSeller, 201);
    }

    // Display a specific top seller
    public function show($id)
    {
        $topSeller = Top_seller::with('penitip')->findOrFail($id);
        return response()->json($topSeller);
    }

    // Update a specific top seller
    public function update(Request $request, $id)
    {
        $topSeller = Top_seller::findOrFail($id);

        $validated = $request->validate([
            'nama_seller' => 'sometimes|required|string|max:255',
            'periode' => 'sometimes|required|string|max:255',
            'id_penitip' => 'sometimes|required|exists:penitip,id_penitip',
        ]);

        $topSeller->update($validated);

        return response()->json($topSeller);
    }

    // Delete a top seller
    public function destroy($id)
    {
        $topSeller = Top_seller::findOrFail($id);
        $topSeller->delete();

        return response()->json(['message' => 'Top seller deleted successfully']);
    }
}
