<?php

namespace App\Http\Controllers;

use App\Models\Alamat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlamatController extends Controller
{
    // Display a listing of the resource
    public function index(){
        if (session('id_jabatan') !== 8) {
        return redirect('/home'); // Jika bukan pegawai dengan jabatan 2, arahkan ke halaman lain
        }

        // Mendapatkan semua data penitip
        $alamatList = Alamat::all();

        // Kirim data penitip ke view kelolaPenitip
        return view('alamat', compact('alamatList'));
    }
    // Store a newly created resource in storage
   public function store(Request $request)
    {
        $idPembeli = session('id_pembeli');
        if (!$idPembeli) {
            return response()->json(['message' => 'Pembeli belum login'], 401);
        }

        // Validasi alamat saja, karena id_pembeli dari session
        $validated = $request->validate([
            'alamat' => 'required|string',
        ]);

        // Buat alamat baru
        $alamat = Alamat::create([
            'id_pembeli' => $idPembeli,
            'alamat' => $validated['alamat'],
        ]);

        return redirect()->back()->with('success', 'Berhasil menambahkan alamat!');
    }

    // Display the specified resource
    public function show($id)
    {
        $alamat = Alamat::with('pembeli')->findOrFail($id);
        return response()->json($alamat);
    }

    // Update the specified resource in storage
    public function update(Request $request, $id)
    {
        $request->validate([
            'alamat' => 'required|string|max:255',
        ]);

        $alamat = Alamat::findOrFail($id);
        $alamat->alamat = $request->alamat;
        $alamat->save();

        return redirect()->back()->with('success', 'Alamat berhasil diperbarui!');
    }

    // Remove the specified resource from storage
    public function destroy($id)
    {
        $alamat = Alamat::findOrFail($id);
        $alamat->delete();

        return redirect()->back()->with('success', 'Alamat dihapus!');
    }
    public function search(Request $request)
    {
        $idPembeli = session('id_pembeli');

        $query = Alamat::where('id_pembeli', $idPembeli);

        if ($request->has('search') && $request->search != '') {
            $query->where('alamat', 'LIKE', '%' . $request->search . '%');
        }

        $alamatList = $query->get();

        return view('alamat', compact('alamatList'));
    }
}
