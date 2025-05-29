<?php

namespace App\Http\Controllers;

use App\Models\Transaksi_penjualan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use App\Models\Komisi;
use Illuminate\Support\Str;


class TransaksiPenjualanController extends Controller
{
    public function index()
    {
        $idPembeli = session('id_pembeli');

        $transaksis = Transaksi_penjualan::with(['detail_transaksi' => function($query) {
            $query->orderBy('nota_transaksi', 'desc');
        }, 'detail_transaksi.barang.penitip'])
            ->where('id_pembeli', $idPembeli)
            ->get()
            ->sortByDesc(function($transaksi) {
                return $transaksi->detail_transaksi->first()->nota_transaksi;
            });

        return view('pesanan', compact('transaksis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pembeli' => 'required|exists:pembeli,id_pembeli',
            'id_pegawai' => 'required|exists:pegawai,id_pegawai',
            'tanggal_pesan' => 'required|date',
            'tanggal_lunas' => 'nullable|date',
            'tanggal_kirim_ambil' => 'nullable|date',
            'metode_pengiriman' => 'required|string|max:255',
            'alamat_pengiriman' => 'required|string|max:255',
            'total_harga_barang' => 'required|numeric',
            'ongkos_kirim' => 'required|numeric',
            'total_harga' => 'required|numeric',
            'potongan_poin' => 'nullable|numeric',
            'total_setelah_poin' => 'required|numeric',
            'bukti_transfer' => 'nullable|string|max:255',
            'poin_pesanan' => 'nullable|integer',
            'total_poin' => 'nullable|integer',
            'status_transaksi' => 'required|string|max:255',
        ]);

        $transaksi = TransaksiPenjualan::create($validated);

        return response()->json($transaksi, 201);
    }

    public function show($id)
    {
        $transaksi = TransaksiPenjualan::with(['pembeli', 'pegawai'])->findOrFail($id);
        return response()->json($transaksi);
    }

    public function hunter(Request $request, $id)
    {
        $transaksi = TransaksiPenjualan::findOrFail($id);

        $validated = $request->validate([
            'id_pembeli' => 'sometimes|required|exists:pembeli,id_pembeli',
            'id_pegawai' => 'sometimes|required|exists:pegawai,id_pegawai',
            'tanggal_pesan' => 'sometimes|required|date',
            'tanggal_lunas' => 'nullable|date',
            'tanggal_kirim_ambil' => 'nullable|date',
            'metode_pengiriman' => 'sometimes|required|string|max:255',
            'alamat_pengiriman' => 'sometimes|required|string|max:255',
            'total_harga_barang' => 'sometimes|required|numeric',
            'ongkos_kirim' => 'sometimes|required|numeric',
            'total_harga' => 'sometimes|required|numeric',
            'potongan_poin' => 'nullable|numeric',
            'total_setelah_poin' => 'sometimes|required|numeric',
            'bukti_transfer' => 'nullable|string|max:255',
            'poin_pesanan' => 'nullable|integer',
            'total_poin' => 'nullable|integer',
            'status_transaksi' => 'sometimes|required|string|max:255',
        ]);

        $transaksi->hunter($validated);

        return response()->json($transaksi);
    }

    public function showPengirimanBarang()
    {
        $transaksi = Transaksi_penjualan::with('detail_transaksi')
            ->where('metode_pengiriman', 'antar kurir')
            ->orderBy('id_transaksi', 'desc')
            ->get();

        return view('pengirimanBarang', compact('transaksi'));
    }

    public function showPengambilanBarang()
    {
        $transaksi = Transaksi_penjualan::with('detail_transaksi')
            ->where('metode_pengiriman', 'ambil sendiri')
            ->orderBy('id_transaksi', 'desc')
            ->get();

        return view('pengambilanBarang', compact('transaksi'));
    }

    public function detailPengiriman($id_transaksi)
    {
        $transaksiPengiriman = Transaksi_penjualan::with([
            'pembeli',
            'detail_transaksi.barang.images',
            'detail_transaksi.barang.penitip'
        ])->findOrFail($id_transaksi);

        return view('detailPengiriman', compact('transaksiPengiriman'));
    }

    public function detailPengambilan($id_transaksi)
    {
        $transaksiPengambilan = Transaksi_penjualan::with([
            'detail_transaksi.barang.images',
            'detail_transaksi.barang.penitip'
        ])->findOrFail($id_transaksi);

        return view('detailPengambilan', compact('transaksiPengambilan'));
    }

    public function aturJadwal(Request $request, $id_transaksi)
    {
        $request->validate([
            'tanggal_kirim_ambil' => 'required|date',
        ]);

        $jadwal = Transaksi_penjualan::findOrFail($id_transaksi);
        $jadwal->tanggal_kirim_ambil = $request->tanggal_kirim_ambil;
        $jadwal->save();

        return back()->with('success', 'Jadwal berhasil disimpan');
    }

    public function aturJadwalPengambilan(Request $request, $id_transaksi)
    {
        $request->validate([
            'tanggal_kirim_ambil' => 'required|date',
        ]);

        $jadwal = Transaksi_penjualan::findOrFail($id_transaksi);
        $jadwal->tanggal_kirim_ambil = $request->tanggal_kirim_ambil;

        // Cek jika sudah lewat 2 hari dari tanggal_kirim_ambil dan status belum berubah
        $tanggalAmbil = Carbon::parse($request->tanggal_kirim_ambil);
        $sekarang = Carbon::now();

        if ($sekarang->diffInDays($tanggalAmbil, false) < -2 && $jadwal->status_transaksi != 'diambil') {
            $jadwal->status_transaksi = 'gagal';
        }

        $jadwal->save();

        return back()->with('success', 'Jadwal berhasil disimpan');
    }

    public function updateStatus(Request $request, $id_transaksi)
    {
        $transaksi = Transaksi_penjualan::findOrFail($id_transaksi);
        $transaksi->status_transaksi = $request->status_transaksi;

        if ($request->status_transaksi == 'Selesai') {
            $transaksi->tanggal_kirim_ambil = now();
            $transaksi->save();

            foreach ($transaksi->detail_transaksi as $detail) {
                $barang = $detail->barang;
                if (!$barang) continue;

                $harga = $barang->harga_barang;
                $id_penitip = $barang->id_penitip;
                $id_pegawai = $barang->id_pegawai; // hunter disimpan di id_pegawai
                $statusPerpanjangan = strtolower($barang->status_perpanjangan ?? 'tidak');

                // Inisialisasi komisi
                $komisi_penitip = 0;
                $komisi_reusemart = 0;
                $komisi_pegawai = 0;

                if ($statusPerpanjangan === 'ya') {
                    if ($id_pegawai) {
                        // Hunter ada
                        $komisi_penitip = round(0.70 * $harga, 2);
                        $komisi_reusemart = round(0.25 * $harga, 2);
                        $komisi_pegawai = round(0.05 * $harga, 2);
                    } else {
                        // Tanpa hunter
                        $komisi_penitip = round(0.70 * $harga, 2);
                        $komisi_reusemart = round(0.30 * $harga, 2);
                    }
                } else {
                    // Barang tidak diperpanjang
                    $komisi_penitip = round(0.80 * $harga, 2);
                    $komisi_reusemart = round(0.20 * $harga, 2);
                }

                $komisiSudahAda = Komisi::where('id_barang', $barang->id_barang)->exists();

                if (!$komisiSudahAda) {
                    Komisi::create([
                        'komisi_pegawai' => $komisi_pegawai,
                        'komisi_penitip' => $komisi_penitip,
                        'komisi_reusemart' => $komisi_reusemart,
                        'id_barang' => $barang->id_barang,
                        'id_pegawai' => $id_pegawai,
                        'id_penitip' => $id_penitip,
                    ]);
                }
            }
        } else {
            $transaksi->save();
        }

        return redirect()->back();
    }

    // public function cetakNotaKurir($id_transaksi)
    // {
    //     $notaKurir = Transaksi_penjualan::with([
    //         'pembeli.alamat',
    //         'pegawai',
    //         'detail_transaksi.barang'
    //     ])->findOrFail($id_transaksi);

    //     return view('pdfKurir', compact('notaKurir'));
    // }

    public function cetakNotaKurir($id_transaksi)
    {
        $notaKurir = Transaksi_penjualan::with([
            'pembeli.alamat',
            'pegawai',
            'detail_transaksi.barang'
        ])->findOrFail($id_transaksi);

        $pdf = PDF::loadView('pdfKurir', compact('notaKurir'))
                ->setPaper('A4', 'portrait');

        $filename = 'nota_transaksi_' . $id_transaksi . '.pdf';

        return $pdf->download($filename); // agar langsung terunduh
    }

    public function cetakNotaPembeli($id_transaksi)
    {
        $notaPembeli = Transaksi_penjualan::with([
            'pembeli.alamat',
            'pegawai',
            'detail_transaksi.barang'
        ])->findOrFail($id_transaksi);

        $pdf = PDF::loadView('pdfPembeli', compact('notaPembeli'))
                ->setPaper('A4', 'portrait');

        $filename = 'nota_transaksi_' . $id_transaksi . '.pdf';

        return $pdf->download($filename); // agar langsung terunduh
    }

    public function destroy($id)
    {
        $transaksi = TransaksiPenjualan::findOrFail($id);
        $transaksi->delete();

        return response()->json(['message' => 'Transaksi penjualan deleted successfully']);
    }
}
