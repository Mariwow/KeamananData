<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Donasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Request_donasi;

class DonasiController extends Controller
{
    // Display a listing of the resource
    public function index(Request $request)
    {
        $search = $request->query('search');

        $donasiQuery = Donasi::with(['request.organisasi', 'pegawai', 'barang', 'penitip']);

        if ($search) {
            $donasiQuery->where(function ($q) use ($search) {
                $q->whereHas('request', function ($qr) use ($search) {
                    $qr->where('barang_request', 'like', "%$search%")
                    ->orWhereHas('organisasi', function ($qo) use ($search) {
                        $qo->where('nama_organisasi', 'like', "%$search%");
                    });
                })
                ->orWhereHas('barang', function ($qb) use ($search) {
                    $qb->where('nama_barang', 'like', "%$search%");
                })
                ->orWhereHas('penitip', function ($qp) use ($search) {
                    $qp->where('nama_penitip', 'like', "%$search%");
                })
                ->orWhereHas('pegawai', function ($qpeg) use ($search) {
                    $qpeg->where('nama_pegawai', 'like', "%$search%");
                })
                ->orWhere('nama_penerima', 'like', "%$search%")
                ->orWhere('tanggal_donasi', 'like', "%$search%");
            });
        }

        $historiDonasi = Request_donasi::with('organisasi')
            ->where('status_request', 'didonasikan')
            ->orderByDesc('tgl_request')
            ->get();

        $barangDonasi = \App\Models\Barang::with('images')
            ->where('status_barang', 'didonasikan')
            ->get();

        $donasiList = $donasiQuery->get();

        return view('donasi', compact('donasiList', 'barangDonasi', 'historiDonasi'));
    }



    // Store a newly created resource in storage
    public function store(Request $request)
    {
        $request->validate([
            'tanggal_donasi' => 'required|date',
            'nama_penerima' => 'required|string|max:255',
            'id_request' => 'required|exists:request_donasi,id_request',
            'id_pegawai' => 'required|exists:pegawai,id_pegawai',
            'id_barang' => 'required|exists:barang,id_barang',
        ]);

        DB::beginTransaction();

        try {
            $barang = Barang::findOrFail($request->id_barang);
            $requestDonasi = Request_donasi::findOrFail($request->id_request);
            $penitip = $barang->penitip;

            if (!$penitip) {
                return redirect()->back()->with('error', 'Penitip tidak ditemukan untuk barang ini.');
            }

            // Tambah poin: 10.000 = 1 poin
            $poinTambahan = floor($barang->harga_barang / 10000);
            $penitip->poin_penitip += $poinTambahan;
            $penitip->save();

            // Update status barang
            $barang->status_barang = 'terdonasikan';
            $barang->save();

            // Update status request
            $requestDonasi->status_request = 'didonasikan';
            $requestDonasi->save();

            // Simpan donasi
            Donasi::create([
                'tanggal_donasi' => $request->tanggal_donasi,
                'nama_penerima' => $request->nama_penerima,
                'id_request' => $request->id_request,
                'id_pegawai' => $request->id_pegawai,
                'id_barang' => $request->id_barang,
                'id_penitip' => $penitip->id_penitip,
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Donasi berhasil disimpan.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan donasi: ' . $e->getMessage());
        }
    }

    // Display the specified resource
    public function show($id)
    {
        $donasi = Donasi::with(['request', 'pegawai', 'barang', 'penitip'])->findOrFail($id);
        return response()->json($donasi);
    }

    // Update the specified resource in storage
    public function update(Request $request, $id)
    {
        $donasi = Donasi::findOrFail($id);

        $validated = $request->validate([
            'tanggal_donasi' => 'required|date',
            'nama_penerima' => 'required|string|max:255',
            'id_request' => 'required|exists:request_donasi,id_request',
            'id_pegawai' => 'required|exists:pegawai,id_pegawai',
            'id_barang' => 'required|exists:barang,id_barang',
        ]);

        // Update donasi
        $donasi->update($validated);

        // Update status barang
        if ($request->has('status_barang')) {
            $barang = Barang::findOrFail($request->id_barang);
            $barang->status_barang = $request->status_barang;
            $barang->save();
        }

        return redirect()->route('donasi')->with('success', 'Donasi berhasil diperbarui.');
    }


    // Remove the specified resource from storage
    public function destroy($id)
    {
        $donasi = Donasi::findOrFail($id);
        $donasi->delete();

        return response()->json(['message' => 'Donasi deleted successfully']);
    }
}
