<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Detail_transaksi;
use App\Models\Barang;
use App\Models\Komisi;
use App\Models\Transaksi_penjualan; // Pastikan ini diimport
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class KomisiController extends Controller
{
    // List all komisi entries with related data (for admin/general view)
    public function index()
    {
        $komisi = Komisi::with(['barang', 'pegawai', 'penitip'])->get();
        return response()->json($komisi);
    }

    // Create a new komisi entry
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_komisi' => 'required|string|unique:komisi,id_komisi',
            'komisi_pegawai' => 'required|numeric|min:0',
            'komisi_penitip' => 'required|numeric|min:0',
            'komisi_reusemart' => 'required|numeric|min:0',
            'id_barang' => 'required|exists:barang,id_barang',
            'id_pegawai' => 'required|exists:pegawai,id_pegawai',
            'id_penitip' => 'required|exists:penitip,id_penitip',
        ]);

        $komisi = Komisi::create($validated);
        return response()->json($komisi, 201);
    }

    // Show a specific komisi entry (for admin/general view)
    public function show($id)
    {
        $komisi = Komisi::with(['barang', 'pegawai', 'penitip'])->findOrFail($id);
        return response()->json($komisi);
    }

    // Update a specific komisi entry
    public function update(Request $request, $id)
    {
        $komisi = Komisi::findOrFail($id);

        $validated = $request->validate([
            'komisi_pegawai' => 'sometimes|required|numeric|min:0',
            'komisi_penitip' => 'sometimes|required|numeric|min:0',
            'komisi_reusemart' => 'sometimes|required|numeric|min:0',
            'id_barang' => 'sometimes|required|exists:barang,id_barang',
            'id_pegawai' => 'sometimes|required|exists:pegawai,id_pegawai',
            'id_penitip' => 'sometimes|required|exists:penitip,id_penitip',
        ]);

        $komisi->update($validated);
        return response()->json($komisi);
    }

    // Delete a komisi entry
    public function destroy($id)
    {
        $komisi = Komisi::findOrFail($id);
        $komisi->delete();
        return response()->json(['message' => 'Komisi deleted successfully']);
    }

    // Existing: Get total commission for a specific employee (for profile)
    public function getKomisiPegawai($id_pegawai)
    {
        $totalKomisi = Komisi::where('id_pegawai', $id_pegawai)->sum('komisi_pegawai');

        return response()->json([
            'komisi_pegawai' => $totalKomisi,
        ]);
    }

    public function getKomisiHunterList()
    {
        $user = Auth::user();

        // Keamanan: Pastikan user adalah Pegawai dan memiliki role 'Hunter'
        // Pengecekan ini sangat penting untuk otorisasi.
        if (!$user instanceof \App\Models\Pegawai || ($user->jabatan->role ?? null) !== 'Hunter') {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        // Ambil data komisi milik user yang login
        $komisiList = Komisi::where('id_pegawai', $user->id_pegawai)
            ->with('barang:id_barang,nama_barang') // Optimasi: Hanya ambil kolom yg perlu dari relasi barang
            ->orderBy('id_komisi', 'desc') // Urutkan dari yang terbaru
            ->get()
            ->map(function ($komisi) {
                // Transformasi data agar sesuai dengan yang dibutuhkan di Flutter
                return [
                    'id_komisi' => $komisi->id_komisi,
                    // PERBAIKAN: Menggunakan optional() untuk mencegah error jika barang tidak ditemukan (null)
                    'nama_barang' => optional($komisi->barang)->nama_barang ?? 'Barang Tidak Ditemukan',
                    'komisi_pegawai' => $komisi->komisi_pegawai,
                ];
            });

        return response()->json($komisiList);
    }

    /**
     * Mengambil detail spesifik dari sebuah komisi untuk Hunter yang login.
     * Endpoint: GET /api/komisi-hunter/{id_komisi}
     */
    public function getKomisiHunterDetail($id_komisi)
    {
        $user = Auth::user();

        // Keamanan: Verifikasi role user
        if (!$user instanceof \App\Models\Pegawai || ($user->jabatan->role ?? null) !== 'Hunter') {
             return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        // Keamanan: Ambil komisi berdasarkan ID DAN id_pegawai user yang login.
        // Ini mencegah seorang hunter melihat detail komisi milik hunter lain.
        $komisi = Komisi::where('id_komisi', $id_komisi)
                        ->where('id_pegawai', $user->id_pegawai)
                        ->with('barang.penitip') // Eager load relasi yang dibutuhkan untuk detail
                        ->first();
        
        // Jika komisi tidak ditemukan atau bukan milik user ini
        if (!$komisi) {
            return response()->json(['message' => 'Komisi tidak ditemukan.'], 404);
        }

        // Siapkan data detail untuk dikirim ke Flutter
        $data = [
            'id_komisi' => $komisi->id_komisi,
            'nama_barang' => optional($komisi->barang)->nama_barang ?? 'N/A',
            'nama_penitip' => optional($komisi->barang->penitip)->nama_penitip ?? 'N/A',
            'tanggal_masuk' => optional($komisi->barang)->tanggal_masuk ?? 'N/A',
            'komisi_pegawai' => $komisi->komisi_pegawai,
        ];

        return response()->json($data);
    }

    public function showKomisiHunterView()
    {
        $idHunter = 'P';
        $oneMonthAgo = Carbon::now()->subMonth();

        $komisiList = Komisi::where('id_pegawai', $idHunter)
            ->whereHas('barang', function ($query) use ($oneMonthAgo) {
                $query->where('tanggal_masuk', '>=', $oneMonthAgo);
            })
            ->with(['barang:id_barang,nama_barang,tanggal_masuk,status_barang', 'pegawai:id_pegawai,nama_pegawai'])
            ->orderByDesc('id_komisi')
            ->get();

        return view('liveMinggu3', [
            'komisiList' => $komisiList,
            'hunterName' => optional($komisiList->first()->pegawai)->nama_pegawai ?? 'Hunter'
        ]);
    }
}