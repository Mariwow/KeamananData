<?php

namespace App\Http\Controllers;

use App\Models\Request_donasi;
use Illuminate\Http\Request;

class RequestDonasiController extends Controller
{
    // Display a listing of the resource
    public function index()
    {
        $requests = Request_donasi::with('organisasi')->get();
        return response()->json($requests);
    }

    // Store a newly created resource in storage
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_request' => 'required|unique:request_donasi,id_request',
            'tgl_request' => 'required|date',
            'id_organisasi' => 'required|exists:organisasi,id_organisasi',
            'barang_request' => 'required|string|max:255',
            'status_request' => 'required|string|max:50',
        ]);

        $requestDonasi = Request_donasi::create($validated);

        return response()->json($requestDonasi, 201);
    }

    // Display the specified resource
    public function show($id)
    {
        $requestDonasi = Request_donasi::with('organisasi')->findOrFail($id);
        return response()->json($requestDonasi);
    }

    // Update the specified resource in storage
    public function update(Request $request, $id)
    {
        $requestDonasi = Request_donasi::findOrFail($id);

        $validated = $request->validate([
            'tgl_request' => 'sometimes|required|date',
            'id_organisasi' => 'sometimes|required|exists:organisasi,id_organisasi',
            'barang_request' => 'sometimes|required|string|max:255',
            'status_request' => 'sometimes|required|string|max:50',
        ]);

        $requestDonasi->update($validated);

        return response()->json($requestDonasi);
    }

    // Remove the specified resource from storage
    public function destroy($id)
    {
        $requestDonasi = Request_donasi::findOrFail($id);
        $requestDonasi->delete();

        return response()->json(['message' => 'Request donasi deleted successfully']);
    }
}
