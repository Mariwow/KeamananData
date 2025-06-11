<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Merchandise;
use App\Models\Klaim_merchandise;
use App\Models\Pembeli;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log; 

class MerchandiseController extends Controller
{
    // Display all merchandises
    public function index()
    {
        $merchandises = Merchandise::all()->map(function ($merchandise) {
            // Ubah path menjadi URL lengkap
            if ($merchandise->foto_merchandise) {
                $merchandise->foto_merchandise = asset($merchandise->foto_merchandise); // misal: merchandise/payung.jpg → http://localhost:8000/merchandise/payung.jpg
            }
            return $merchandise;
        });

        return response()->json($merchandises);
    }

    // Show a specific merchandise
    public function show($id)
    {
        $merchandise = Merchandise::findOrFail($id);
        if ($merchandise->foto_merchandise) {
            $merchandise->foto_merchandise = asset($merchandise->foto_merchandise);
        }
        return response()->json($merchandise);
    }

    // Store a new merchandise item
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kategori' => 'required|integer',
            'nama_barang' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'foto_merchandise' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Simpan foto jika ada
        if ($request->hasFile('foto_merchandise')) {
            $file = $request->file('foto_merchandise');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('merchandise'), $filename);
            $validated['foto_merchandise'] = 'merchandise/' . $filename;
        }

        $merchandise = Merchandise::create($validated);

        return response()->json($merchandise, 201);
    }

    // Update an existing merchandise
    public function update(Request $request, $id)
    {
        $merchandise = Merchandise::findOrFail($id);

        $validated = $request->validate([
            'id_kategori' => 'sometimes|required|integer',
            'nama_barang' => 'sometimes|required|string|max:255',
            'harga' => 'sometimes|required|numeric',
            'stok' => 'sometimes|required|integer',
            'foto_merchandise' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Update foto jika dikirim
        if ($request->hasFile('foto_merchandise')) {
            $file = $request->file('foto_merchandise');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('merchandise'), $filename);
            $validated['foto_merchandise'] = 'merchandise/' . $filename;
        }

        $merchandise->update($validated);

        return response()->json($merchandise);
    }

    // Delete a merchandise
    public function destroy($id)
    {
        $merchandise = Merchandise::findOrFail($id);

        // (Optional) hapus file gambar dari public
        if ($merchandise->foto_merchandise) {
            $path = public_path($merchandise->foto_merchandise);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $merchandise->delete();

        return response()->json(['message' => 'Deleted successfully']);
    }

    public function tukarPoin(Request $request)
    {
        $validated = $request->validate([
            'id_pembeli' => 'required|integer',
            'id_merchandise' => 'required|integer',
            'jumlah_klaim' => 'required|integer|min:1',
        ]);

        $pembeli = Pembeli::findOrFail($validated['id_pembeli']);
        $merchandise = Merchandise::findOrFail($validated['id_merchandise']);
        $jumlahKlaim = $validated['jumlah_klaim'];

        $totalPoinDiperlukan = $merchandise->poin_merchandise * $jumlahKlaim;

        if ($pembeli->poin_pembeli < $totalPoinDiperlukan) {
            return response()->json(['message' => 'Poin Anda belum cukup untuk ditukarkan'], 400);
        }

        if ($merchandise->stock_merchandise < $jumlahKlaim) {
            return response()->json(['message' => 'Stok merchandise tidak cukup'], 400);
        }

        // Kurangi poin & stok
        $pembeli->poin_pembeli -= $totalPoinDiperlukan;
        $merchandise->stock_merchandise -= $jumlahKlaim;
        $pembeli->save();
        $merchandise->save();

        // Simpan klaim
        $inserted = DB::table('klaim_merchandise')->insert([
            'id_pembeli' => $pembeli->id_pembeli,
            'id_merchandise' => $merchandise->id_merchandise,
            'tanggal_klaim' => now()->format('Y-m-d'),
            'jumlah_klaim' => $jumlahKlaim,
            'tanggal_ambil' => null,
            'status_klaim' => 'Berhasil Tukar Poin',
        ]);

        if (!$inserted) {
            Log::error('GAGAL buat klaim!');
            return response()->json(['message' => 'Gagal menyimpan klaim'], 500);
        } else {
            Log::info('BERHASIL buat klaim!');
        }

        return response()->json([
            'message' => 'Penukaran berhasil',
            'klaim_disimpan' => $inserted
        ]);
    }
}