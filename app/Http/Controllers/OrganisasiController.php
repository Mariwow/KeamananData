<?php

namespace App\Http\Controllers;

use App\Models\Organisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OrganisasiController extends Controller
{
    // Display a listing of the resource
    public function index(Request $request)
    {
        $query = Organisasi::query();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id_organisasi', 'LIKE', "%$search%")
                ->orWhere('nama_organisasi', 'LIKE', "%$search%")
                ->orWhere('alamat_organisasi', 'LIKE', "%$search%")
                ->orWhere('email_organisasi', 'LIKE', "%$search%");
            });
        }

        $organisasi = $query->get();
        return view('kelolaOrganisasi', compact('organisasi'));
    }

    // Store a newly created resource in storage
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_organisasi' => 'required|unique:organisasi,id_organisasi',
            'nama_organisasi' => 'required|string|max:255',
            'alamat_organisasi' => 'required|string|max:255',
            'email_organisasi' => 'required|email|max:255',
            'password_organisasi' => 'required|string|min:6',
            'telp_organisasi' => 'required|string|max:20',
        ]);

        $organisasi = Organisasi::create($validated);

        return response()->json($organisasi, 201);
    }

    // Display the specified resource
    public function show($id)
    {
        $organisasi = Organisasi::findOrFail($id);
        return response()->json($organisasi);
    }

    // Update the specified resource in storage
    public function update(Request $request, $id)
    {
        $organisasi = Organisasi::findOrFail($id);

        $validated = $request->validate([
            'nama_organisasi' => 'sometimes|required|string|max:255',
            'alamat_organisasi' => 'sometimes|required|string|max:255',
            'email_organisasi' => 'sometimes|required|email|max:255',
            'telp_organisasi' => 'sometimes|required|string|max:20',
        ]);

        $organisasi->update($validated);

            return redirect()->back()->with('success', 'Organisasi berhasil diperbarui!');
    }

    // Remove the specified resource from storage
    public function destroy($id)
    {
        $organisasi = Organisasi::findOrFail($id);
        $organisasi->delete();

        return redirect()->back()->with('success', 'Organisasi dihapus!');
    }

    public function penilaian1A()
    {
        $sebulanLalu = Carbon::now()->subMonth();

        $organisasiList = Organisasi::whereNotIn('id_organisasi', function ($query) use ($sebulanLalu) {
            $query->select('id_organisasi')
                ->from('request_donasi')
                ->where('tgl_request', '>=', $sebulanLalu);
        })->get();

        return view('Penilaian1', compact('organisasiList'));
    }
}
