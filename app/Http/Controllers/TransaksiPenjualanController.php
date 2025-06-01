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
        $this->autoUpdateHangusStatus();
        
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

        $jadwal = Transaksi_penjualan::with(['detail_transaksi.barang', 'pembeli'])->findOrFail($id_transaksi);
        $jadwal->tanggal_kirim_ambil = $request->tanggal_kirim_ambil;
        $jadwal->save();

        // Jalankan perhitungan komisi jika metode pengiriman adalah antar kurir
        if (strtolower($jadwal->metode_pengiriman) === 'antar kurir') {
            $this->hitungKomisiDanPoin($jadwal->fresh(['detail_transaksi.barang', 'pembeli']));
        }

        return back()->with('success', 'Jadwal berhasil disimpan dan komisi telah dihitung.');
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
        $transaksi = Transaksi_penjualan::with('detail_transaksi.barang')->findOrFail($id_transaksi);
        $transaksi->status_transaksi = $request->status_transaksi;

        if ($request->status_transaksi === 'Selesai') {
            if (!$transaksi->tanggal_kirim_ambil || $transaksi->tanggal_kirim_ambil === '0000-00-00 00:00:00') {
                $transaksi->tanggal_kirim_ambil = now();
            }

            $transaksi->save();

            // Ubah status_barang menjadi "Terjual"
            foreach ($transaksi->detail_transaksi as $detail) {
                if ($detail->barang) {
                    $detail->barang->status_barang = 'Terjual';
                    $detail->barang->save();
                }
            }

            $this->hitungKomisiDanPoin($transaksi->fresh(['detail_transaksi.barang', 'pembeli']));
        } else {
            $transaksi->save();
        }

        return redirect()->back()->with('success', 'Status transaksi berhasil diperbarui.');
    }

    public function autoUpdateHangusStatus()
    {
         $batasWaktu = Carbon::now()->subDays(3);

        $transaksiHangus = Transaksi_penjualan::where('status_transaksi', '!=', 'Selesai')
            ->where('metode_pengiriman', 'ambil sendiri')
            ->whereNotNull('tanggal_lunas')
            ->whereDate('tanggal_lunas', '<=', $batasWaktu->toDateString())
            ->get();

        foreach ($transaksiHangus as $transaksi) {
            // Update status transaksi
            $transaksi->status_transaksi = 'HANGUS';
            $transaksi->save();

            // Ubah status barang menjadi "Barang Untuk Donasi"
            foreach ($transaksi->detail_transaksi as $detail) {
                $barang = $detail->barang;
                if ($barang) {
                    $barang->status_barang = 'Barang Untuk Donasi';
                    $barang->save();
                }
            }
        }
    }

    public function hitungKomisiAntarKurir($id_transaksi)
    {
        $transaksi = Transaksi_penjualan::with(['detail_transaksi.barang', 'pembeli'])->findOrFail($id_transaksi);

        // Validasi metode pengiriman dan tanggal kirim ambil
        if (
            strtolower($transaksi->metode_pengiriman) !== 'antar kurir' || 
            empty($transaksi->tanggal_kirim_ambil) || 
            $transaksi->tanggal_kirim_ambil == '0000-00-00 00:00:00'
        ) {
            return redirect()->back()->with('error', 'Transaksi harus menggunakan metode antar kurir dan memiliki tanggal kirim ambil yang valid.');
        }

        // Jalankan perhitungan komisi dan poin
        $this->hitungKomisiDanPoin($transaksi->fresh(['detail_transaksi.barang', 'pembeli']));

        return redirect()->back()->with('success', 'Komisi dan poin berhasil dihitung untuk transaksi antar kurir.');
    }

    private function hitungKomisiDanPoin($transaksi)
    {
        foreach ($transaksi->detail_transaksi as $detail) {
            $barang = $detail->barang;
            if (!$barang || !$barang->tanggal_masuk) continue;

            $harga = $barang->harga_barang;
            $id_penitip = $barang->id_penitip;
            $id_pegawai = $barang->id_pegawai;
            $statusPerpanjangan = strtolower($barang->status_perpanjangan ?? 'tidak');

            $komisi_penitip = 0;
            $komisi_reusemart = 0;
            $komisi_pegawai = 0;

            if ($statusPerpanjangan === 'ya') {
                if ($id_pegawai) {
                    $komisi_penitip = round(0.70 * $harga, 2);
                    $komisi_reusemart = round(0.25 * $harga, 2);
                    $komisi_pegawai = round(0.05 * $harga, 2);
                } else {
                    $komisi_penitip = round(0.70 * $harga, 2);
                    $komisi_reusemart = round(0.30 * $harga, 2);
                }
            } else {
                if ($id_pegawai) {
                    $komisi_penitip = round(0.80 * $harga, 2);
                    $komisi_reusemart = round(0.15 * $harga, 2);
                    $komisi_pegawai = round(0.05 * $harga, 2);
                } else {
                    $komisi_penitip = round(0.80 * $harga, 2);
                    $komisi_reusemart = round(0.20 * $harga, 2);
                }
            }

            // Cek tanggal lunas
            if (!$transaksi->tanggal_lunas) continue;

            $tanggalLunas = \Carbon\Carbon::parse($transaksi->tanggal_lunas);
            $tanggalMasuk = \Carbon\Carbon::parse($barang->tanggal_masuk);
            $selisihHari = $tanggalLunas->diffInDays($tanggalMasuk, false);

            if ($selisihHari < 7) {
                $tambahanKomisi = round(0.10 * $komisi_reusemart, 2);
                $komisi_penitip += $tambahanKomisi;
                $komisi_reusemart -= $tambahanKomisi;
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

                // Tambahkan ke saldo penitip
                $penitip = \App\Models\Penitip::find($id_penitip);
                if ($penitip) {
                    $penitip->saldo = ($penitip->saldo ?? 0) + $komisi_penitip;
                    $penitip->save();
                }
            }
        }

        // Hitung poin pembeli
        $potonganPoin = $transaksi->potongan_poin ?? 0;
        $nilaiPotongan = $potonganPoin * 100;
        $totalHargaBarang = $transaksi->total_setelah_poin ?? 0;

        $poinPesanan = $nilaiPotongan > 0 ? round($totalHargaBarang / $nilaiPotongan, 2) : 0;
        $transaksi->poin_pesanan = $poinPesanan;

        $pembeli = $transaksi->pembeli;
        if ($pembeli) {
            $poinPembeliLama = $pembeli->poin_pembeli ?? 0;
            $totalPoinBaru = ($poinPembeliLama - $potonganPoin) + $poinPesanan;

            $transaksi->total_poin = $totalPoinBaru;
            $pembeli->poin_pembeli = $totalPoinBaru;
            $pembeli->save();
        }

        $transaksi->save();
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
