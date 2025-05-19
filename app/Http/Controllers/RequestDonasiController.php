<?php

namespace App\Http\Controllers;

use App\Models\Request_donasi;
use App\Models\Organisasi;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Barang;
use App\Models\Donasi;

class RequestDonasiController extends Controller
{
    public function index(Request $request)
    {
        $idOrganisasi = session('id_organisasi');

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

        return view('requestDonasi', compact('requestList'));
    }

    public function store(Request $request)
    {
        $idOrganisasi = session('id_organisasi');

        if (!$idOrganisasi) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'barang_request' => 'required|string|max:255',
        ]);

        $validated['id_organisasi'] = $idOrganisasi;
        $validated['tgl_request'] = Carbon::now();
        $validated['status_request'] = 'pending';

        Request_donasi::create($validated);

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

        public function listAllv2(Request $request)
{
    $search = $request->query('q');
    $oneMonthAgo = Carbon::now()->subMonth();

    $query = Request_donasi::with('organisasi')
        ->where('status_request', 'pending')
        ->where('tgl_request', '>=', $oneMonthAgo);

    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('barang_request', 'like', "%{$search}%")
                ->orWhere('tgl_request', 'like', "%{$search}%")
                ->orWhere('status_request', 'like', "%{$search}%")
                ->orWhereHas('organisasi', function ($sub) use ($search) {
                    $sub->where('nama_organisasi', 'like', "%{$search}%")
                        ->orWhere('email_organisasi', 'like', "%{$search}%");
                });
        });
    }

    $requestList = $query->orderBy('tgl_request', 'desc')->get();

    return view('requestdonasi1bulan', compact('requestList')); 
}

    public function listAll(Request $request)
    {
        $search = $request->query('q');

        // Query request donasi dengan status pending
        $query = Request_donasi::with('organisasi')
            ->where('status_request', 'pending');

        // Jika ada pencarian
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('barang_request', 'like', "%{$search}%")
                    ->orWhere('tgl_request', 'like', "%{$search}%")
                    ->orWhere('status_request', 'like', "%{$search}%")
                    ->orWhereHas('organisasi', function ($sub) use ($search) {
                        $sub->where('nama_organisasi', 'like', "%{$search}%")
                            ->orWhere('email_organisasi', 'like', "%{$search}%");
                    });
            });
        }

        $requestList = $query->orderBy('tgl_request', 'desc')->get();

        // Ambil organisasi yang belum request dalam 1 bulan terakhir
        $oneMonthAgo = Carbon::now()->subMonth();
        $orgSudahRequest = Request_donasi::where('tgl_request', '>=', $oneMonthAgo)
            ->pluck('id_organisasi')->unique();

        $orgBelumRequest1Bulan = Organisasi::whereNotIn('id_organisasi', $orgSudahRequest)->get();

        $barangDonasi = Barang::with('images')
            ->where('status_barang', 'didonasikan')
            ->get();

        $historiDonasi = Request_donasi::with('organisasi')
            ->where('status_request', 'didonasikan')
            ->latest('tgl_request')->get();

        return view('request', compact(
            'requestList',
            'historiDonasi',
            'barangDonasi',
            'orgBelumRequest1Bulan' 
        ));
    }

}
