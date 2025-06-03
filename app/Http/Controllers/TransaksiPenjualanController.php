<?php

namespace App\Http\Controllers;

use App\Models\Alamat;
use App\Models\Transaksi_penjualan;
use App\Models\Pembeli;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use App\Models\Komisi;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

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
                return optional($transaksi->detail_transaksi->first())->nota_transaksi;
            });

        return view('pesanan', compact('transaksis'));
    }

    public function store(Request $request)
    {
        $id_pembeli = session('id_pembeli');

        // Ambil pegawai terakhir dari transaksi penitipan (sesuai asumsi kamu)
        $id_pegawai = DB::table('transaksi_penitipan')
            ->orderByDesc('id_transaksi_penitipan')
            ->value('id_pegawai');

        // Ambil ID terakhir dari transaksi penjualan dan tambahkan 1
        $lastId = DB::table('transaksi_penjualan')->max('id_transaksi');
        $nextId = $lastId + 1;

        // Simpan transaksi baru
        $transaksi = new Transaksi_penjualan();
        $transaksi->id_transaksi = $nextId;
        $transaksi->id_pembeli = $id_pembeli;
        $transaksi->id_pegawai = $id_pegawai;
        $transaksi->tanggal_pesan = Carbon::now()->setTimezone('Asia/Jakarta');
        $transaksi->tanggal_lunas = null;
        $transaksi->tanggal_kirim_ambil = null;
        $transaksi->metode_pengiriman = $request->input('pengiriman');
        $transaksi->metode_pengiriman = $request->input('pengiriman');

        $id_alamat = $request->input('id_alamat');
        $alamat_pengiriman = DB::table('alamat')
            ->where('id_alamat', $id_alamat)
            ->value('alamat');
        $transaksi->alamat_pengiriman = $alamat_pengiriman;

        $transaksi->total_harga_barang = $request->input('total_barang'); // sebelum diskon
        $transaksi->ongkos_kirim = $request->input('ongkir'); // 100000 jika < 1.5jt dan pakai kurir
        $transaksi->total_harga = $request->input('total_harga'); // barang + ongkir
        $transaksi->potongan_poin = $request->input('poin');
        $transaksi->total_setelah_poin = $request->input('total_setelah_poin');
        $transaksi->bukti_transfer = null;
        $transaksi->poin_pesanan = null;
        $transaksi->total_poin = null;
        $transaksi->status_transaksi = 'belum dibayar'; 
        $transaksi->save();

        // Ambil nota_transaksi terakhir (dari detail_transaksi)
        $lastNota = DB::table('detail_transaksi')
            ->orderByDesc('nota_transaksi')
            ->value('nota_transaksi');

        $lastNumber = 0;

        // Kalau ada, ambil angka setelah 'yy.mm.'
        if ($lastNota && preg_match('/\d{2}\.\d{2}\.(\d+)/', $lastNota, $matches)) {
            $lastNumber = (int)$matches[1];
        }

        $nextNumber = str_pad($lastNumber + 1, 2, '0', STR_PAD_LEFT); // jadikan dua digit, contoh: 01, 02
        $prefix = date('y.m.'); // contoh: 24.01.
        $notaTransaksi = $prefix . $nextNumber;

        $cart = session('cart', []);
        $selectedItems = session('checkout_items', []);
        $checkoutItems = [];

        foreach ($selectedItems as $id_barang) {
            if (isset($cart[$id_barang])) {
                $checkoutItems[$id_barang] = $cart[$id_barang];
            }
        }

        // Sekarang $checkoutItems sudah berisi
        foreach ($checkoutItems as $id_barang => $item) {
            DB::table('detail_transaksi')->insert([
                'nota_transaksi' => $notaTransaksi,
                'id_transaksi' => $transaksi->id_transaksi,
                'id_barang' => $id_barang,
            ]);
            DB::table('barang')
                ->where('id_barang', $id_barang)
                ->update(['status_barang' => 'terjual']);
            if ($transaksi->potongan_poin > 0) {
                DB::table('pembeli')
                    ->where('id_pembeli', $id_pembeli)
                    ->decrement('poin_pembeli', $transaksi->potongan_poin);
            }
        }

        session()->forget(['cart', 'checkout_items']);

        return redirect()->route('pesanan')
            ->with('success', 'Transaksi berhasil dibuat. Silakan lanjutkan pembayaran dalam 1 menit.');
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
    public function indexCheckout()
{
       $id_pembeli = session('id_pembeli');
    if (!$id_pembeli) {
        return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
    }

    // Ambil poin & alamat pembeli
    $pembeli = Pembeli::find($id_pembeli);
    $alamatList = Alamat::where('id_pembeli', $id_pembeli)->get();

    // Ambil data barang yang dipilih dari session cart
    $cart = session('cart', []);
    $selectedItems = session('checkout_items', []);
    $checkoutItems = [];

    foreach ($selectedItems as $id) {
        if (isset($cart[$id])) {
            $checkoutItems[$id] = $cart[$id];
        }
    }

    return view('checkout', compact('checkoutItems', 'alamatList', 'pembeli'));
    }


    public function checkout(Request $request)
    {
        $selectedItems = $request->input('checkout_items');

        if (!$selectedItems) {
            return back()->with('error', 'Silakan pilih setidaknya satu barang sebelum checkout.');
        }

        session(['checkout_items' => $selectedItems]);

        return redirect()->route('Transaksi_penjualan.indexCheckout')->with('success', 'Berhasil menambahkan checkout');
    }

    public function checkoutMenu()
    {
       $id_pembeli = session('id_pembeli');
    if (!$id_pembeli) {
        return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
    }

    // Ambil poin & alamat pembeli
    $pembeli = Pembeli::find($id_pembeli);
    $alamatList = Alamat::where('id_pembeli', $id_pembeli)->where('alamat', 'LIKE' , '%yogyakarta%')->get();
    

    // Ambil data barang yang dipilih dari session cart
    $cart = session('cart', []);
    $selectedItems = session('checkout_items', []);
    $checkoutItems = [];

    foreach ($selectedItems as $id) {
        if (isset($cart[$id])) {
            $checkoutItems[$id] = $cart[$id];
        }
    }

    return view('checkout', compact('checkoutItems', 'alamatList', 'pembeli'));
    }

    public function uploadBukti(Request $request, $id_transaksi)
    {
        $request->validate([
            'bukti_transfer' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $transaksi = Transaksi_penjualan::findOrFail($id_transaksi);
        if ($request->hasFile('bukti_transfer')) {
            $file = $request->file('bukti_transfer');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('bukti_transfer'), $filename);
            $transaksi->bukti_transfer = $filename;
            $transaksi->status_transaksi = 'diproses';
            $transaksi->save();
        }
        return redirect()->back()->with('success', 'Bukti transfer berhasil dikirim!');
    }

    public function indexBelumDibayar()
    {
        if (session('id_jabatan') !== 2) {
            return redirect('/home');
        }

        $transaksis = Transaksi_penjualan::with(['pembeli', 'detail_transaksi.barang'])
        ->where('status_transaksi', 'diproses')
        ->orderByDesc('tanggal_pesan')
        ->get();

    return view('pembayaran', compact('transaksis'));
    }
    public function indexSudahDibayar(Request $request, $id)
    {
        $status = $request->input('request'); // Ambil nilai 'request' dari input hidden

        if (!in_array($status, ['disiapkan', 'gagal'])) {
            return back()->with('error', 'Status tidak valid.');
        }

        $transaksi = Transaksi_penjualan::findOrFail($id);
        $transaksi->status_transaksi = $status;
        $transaksi->save();

        return redirect()->back()->with('success', 'Status berhasil diperbarui!');
    }
    // app/Http/Controllers/TransaksiController.php
    public function expire($id)
    {
        $transaksi = Transaksi_penjualan::with('detail_transaksi.barang')->find($id);

        if (!$transaksi || $transaksi->status_transaksi !== 'belum dibayar') {
            return response()->json(['message' => 'Transaksi tidak valid'], 400);
        }

        $transaksi->status_transaksi = 'gagal';
        $transaksi->save();

        foreach ($transaksi->detail_transaksi as $detail) {
            $barang = $detail->barang;
            if ($barang) {
                $barang->status_barang = 'tersedia';
                $barang->save();
            }
        }

        return response()->json(['message' => 'Transaksi kadaluarsa dan status diperbarui.']);
    }

}
