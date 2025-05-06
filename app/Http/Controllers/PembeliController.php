<?php

namespace App\Http\Controllers;

use App\Models\Pembeli;
use Illuminate\Http\Request;

class PembeliController extends Controller
{
    // Display a listing of the resource
    public function index()
    {
        $pembeli = Pembeli::all();
        return response()->json($pembeli);
    }

    // Store a newly created resource in storage
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pembeli' => 'required|unique:pembeli,id_pembeli',
            'nama_pembeli' => 'required|string|max:255',
            'email_pembeli' => 'required|email|max:255',
            'password_pembeli' => 'required|string|min:6',
            'telp_pembeli' => 'required|string|max:20',
            'poin_pembeli' => 'nullable|integer',
        ]);

        $pembeli = Pembeli::create($validated);

        return response()->json($pembeli, 201);
    }

    // Display the specified resource
    public function show($id)
    {
        $pembeli = Pembeli::findOrFail($id);
        return response()->json($pembeli);
    }

    // Update the specified resource in storage
    public function update(Request $request, $id)
    {
        $pembeli = Pembeli::findOrFail($id);

        $validated = $request->validate([
            'nama_pembeli' => 'sometimes|required|string|max:255',
            'email_pembeli' => 'sometimes|required|email|max:255',
            'password_pembeli' => 'sometimes|required|string|min:6',
            'telp_pembeli' => 'sometimes|required|string|max:20',
            'poin_pembeli' => 'nullable|integer',
        ]);

        $pembeli->update($validated);

        return response()->json($pembeli);
    }

    // Remove the specified resource from storage
    public function destroy($id)
    {
        $pembeli = Pembeli::findOrFail($id);
        $pembeli->delete();

        return response()->json(['message' => 'Pembeli deleted successfully']);
    }
}
