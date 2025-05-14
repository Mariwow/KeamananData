<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    // Display a listing of all categories
    public function index() {
        $kategori = Kategori::all();
        return view('umum', compact('kategori'));
    }

    public function index2() {
        $kategori = Kategori::all();
        return view('home', compact('kategori'));
    }

    // Store a newly created category
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kategori' => 'required|string|unique:kategori,id_kategori',
            'kategori' => 'required|string|max:255',
        ]);

        $kategori = Kategori::create($validated);

        return response()->json($kategori, 201);
    }

    // Display a specific category
    public function show($id)
    {
        $kategori = Kategori::findOrFail($id);
        return response()->json($kategori);
    }

    // Update a specific category
    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);

        $validated = $request->validate([
            'kategori' => 'required|string|max:255',
        ]);

        $kategori->update($validated);

        return response()->json($kategori);
    }

    // Delete a category
    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();

        return response()->json(['message' => 'Kategori deleted successfully']);
    }
}
