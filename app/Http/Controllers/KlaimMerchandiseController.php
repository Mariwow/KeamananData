<?php

namespace App\Http\Controllers;

use App\Models\Klaim_merchandise;
use Illuminate\Http\Request;

class KlaimMerchandiseController extends Controller
{
    // Display a listing of klaim merchandise
    public function index()
    {
        $klaim = Klaim_merchandise::with(['pembeli', 'merchandise'])->get();
        return response()->json($klaim);
    }

    public function viewKlaim()
    {
        $klaim = Klaim_merchandise::with(['pembeli', 'merchandise'])->get();
        return view('klaimMerchandise', compact('klaim'));
    }

    public function isiTanggalAmbil(Request $request, $id)
    {
        $request->validate([
            'tanggal_ambil' => 'required|date',
        ]);

        $klaim = Klaim_merchandise::findOrFail($id);
        $klaim->tanggal_ambil = $request->tanggal_ambil;
        $klaim->status_klaim = 'diambil';
        $klaim->save();

        return redirect()->route('klaimMerchandise.index')->with('success', 'Tanggal ambil berhasil disimpan');
    }


    // Store a newly created klaim merchandise
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_klaim' => 'required|string|unique:klaim_merchandise,id_klaim',
            'id_pembeli' => 'required|exists:pembeli,id_pembeli',
            'id_merchandise' => 'required|exists:merchandise,id_merchandise',
            'tanggal_klaim' => 'required|date',
            'jumlah_klaim' => 'required|integer|min:1',
            'tanggal_ambil' => 'nullable|date',
        ]);

        $klaim = Klaim_merchandise::create($validated);

        return response()->json($klaim, 201);
    }

    // Display a specific klaim merchandise
    public function show($id)
    {
        $klaim = Klaim_merchandise::with(['pembeli', 'merchandise'])->findOrFail($id);
        return response()->json($klaim);
    }

    // Update a klaim merchandise
    public function update(Request $request, $id)
    {
        $klaim = Klaim_merchandise::findOrFail($id);

        $validated = $request->validate([
            'id_pembeli' => 'sometimes|required|exists:pembeli,id_pembeli',
            'id_merchandise' => 'sometimes|required|exists:merchandise,id_merchandise',
            'tanggal_klaim' => 'sometimes|required|date',
            'jumlah_klaim' => 'sometimes|required|integer|min:1',
            'tanggal_ambil' => 'nullable|date',
        ]);

        $klaim->update($validated);

        return response()->json($klaim);
    }

    // Delete a klaim merchandise
    public function destroy($id)
    {
        $klaim = Klaim_merchandise::findOrFail($id);
        $klaim->delete();

        return response()->json(['message' => 'Klaim merchandise deleted successfully']);
    }
}
