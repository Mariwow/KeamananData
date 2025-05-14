<?php

namespace App\Http\Controllers;

use App\Models\Request_donasi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RequestDonasiController extends Controller
{
    // Display a listing of the resource
    public function index(Request $request)
    {
        $idOrganisasi = session('id_organisasi');

        // Cek apakah sudah login sebagai organisasi
        if (!$idOrganisasi) {
            return redirect()->route('login')->with('error', 'Silakan login sebagai organisasi.');
        }

        $searchTerm = $request->input('search');

        if ($searchTerm) {
        $requestList = Request_donasi::where('id_organisasi', $idOrganisasi)
            ->where(function ($query) use ($searchTerm) {
                $query->where('id_request', 'like', '%' . $searchTerm . '%')
                    ->orWhere('barang_request', 'like', '%' . $searchTerm . '%')
                    ->orWhere('tgl_request', 'like', '%' . $searchTerm . '%')
                    ->orWhere('status_request', 'like', '%' . $searchTerm . '%');
            })
            ->orderBy('tgl_request', 'desc')
            ->get();
        } else {
            $requestList = Request_donasi::where('id_organisasi', $idOrganisasi)
                ->orderBy('tgl_request', 'desc')
                ->get();
        }

        // Kirim data ke view
        return view('requestDonasi', compact('requestList'));
    }

    public function store(Request $request)
    {
        $idOrganisasi = session('id_organisasi');
        if (!$idOrganisasi) {
            return response()->json(['error' => 'Unauthorized'], 401); // Jika tidak login sebagai organisasi, kembalikan unauthorized
        }

        $validated = $request->validate([
            'barang_request' => 'required|string|max:255',
        ]);

        $validated['id_organisasi'] = $idOrganisasi;
        $validated['tgl_request'] = Carbon::now(); // Menetapkan tanggal request saat ini
        $validated['status_request'] = 'pending';

        $requestDonasi = Request_donasi::create($validated);

        return redirect()->back()->with('success', 'Request Donasi berhasil Ditambahkan!');
    }

    public function delete($id)
    {
        $requestDonasi = Request_donasi::findOrFail($id);

        $requestDonasi->delete();

        return redirect()->back()->with('success', 'Request berhasil dihapus.');
    }

    public function update(Request $request, $id)
    {
        $requestDonasi = Request_donasi::findOrFail($id);

        $validated = $request->validate([
            'barang_request' => 'required|string|max:255',
        ]);

        $requestDonasi->update([
            'barang_request' => $validated['barang_request'],
        ]);

        return redirect()->back()->with('success', 'Request Donasi berhasil diupdate!');
    }

}
