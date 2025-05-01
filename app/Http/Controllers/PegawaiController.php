<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    // Display a listing of the resource
    public function index()
    {
        $pegawai = Pegawai::with('jabatan')->get();
        return response()->json($pegawai);
    }

    // Store a newly created resource in storage
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pegawai' => 'required|unique:pegawai,id_pegawai',
            'id_jabatan' => 'required|exists:jabatan,id_jabatan',
            'nama_pegawai' => 'required|string|max:255',
            'email_pegawai' => 'required|email|max:255',
            'password_pegawai' => 'required|string|min:6',
            'telp_pegawai' => 'required|string|max:20',
        ]);

        $pegawai = Pegawai::create($validated);

        return response()->json($pegawai, 201);
    }

    // Display the specified resource
    public function show($id)
    {
        $pegawai = Pegawai::with('jabatan')->findOrFail($id);
        return response()->json($pegawai);
    }

    // Update the specified resource in storage
    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::findOrFail($id);

        $validated = $request->validate([
            'id_jabatan' => 'sometimes|required|exists:jabatan,id_jabatan',
            'nama_pegawai' => 'sometimes|required|string|max:255',
            'email_pegawai' => 'sometimes|required|email|max:255',
            'password_pegawai' => 'sometimes|required|string|min:6',
            'telp_pegawai' => 'sometimes|required|string|max:20',
        ]);

        $pegawai->update($validated);

        return response()->json($pegawai);
    }

    // Remove the specified resource from storage
    public function destroy($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $pegawai->delete();

        return response()->json(['message' => 'Pegawai deleted successfully']);
    }
}
