<?php

namespace App\Http\Controllers;

use App\Models\Penitip;
use Illuminate\Http\Request;

class PenitipController extends Controller
{
    // Display a listing of the resource
    public function index()
    {
        $penitip = Penitip::all();
        return response()->json($penitip);
    }

    // Store a newly created resource in storage
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_penitip' => 'required|unique:penitip,id_penitip',
            'nama_penitip' => 'required|string|max:255',
            'email_penitip' => 'required|email|max:255',
            'password_penitip' => 'required|string|min:6',
            'telp_penitip' => 'required|string|max:20',
            'rating_penitip' => 'nullable|numeric|min:0|max:5',
            'poin_penitip' => 'nullable|integer',
            'badge_penitip' => 'nullable|string|max:100',
        ]);

        $penitip = Penitip::create($validated);

        return response()->json($penitip, 201);
    }

    // Display the specified resource
    public function show($id)
    {
        $penitip = Penitip::findOrFail($id);
        return response()->json($penitip);
    }

    // Update the specified resource in storage
    public function update(Request $request, $id)
    {
        $penitip = Penitip::findOrFail($id);

        $validated = $request->validate([
            'nama_penitip' => 'sometimes|required|string|max:255',
            'email_penitip' => 'sometimes|required|email|max:255',
            'password_penitip' => 'sometimes|required|string|min:6',
            'telp_penitip' => 'sometimes|required|string|max:20',
            'rating_penitip' => 'nullable|numeric|min:0|max:5',
            'poin_penitip' => 'nullable|integer',
            'badge_penitip' => 'nullable|string|max:100',
        ]);

        $penitip->update($validated);

        return response()->json($penitip);
    }

    // Remove the specified resource from storage
    public function destroy($id)
    {
        $penitip = Penitip::findOrFail($id);
        $penitip->delete();

        return response()->json(['message' => 'Penitip deleted successfully']);
    }
}
