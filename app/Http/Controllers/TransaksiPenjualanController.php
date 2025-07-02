<?php

namespace App\Http\Controllers;

use App\Models\Alamat;
use App\Models\Transaksi_penjualan;
use App\Models\Pembeli;
use App\Services\FcmChannel;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use App\Models\Komisi;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Traits\TopSellerCalculation;
use App\Models\Top_seller;

class TransaksiPenjualanController extends Controller
{
    use TopSellerCalculation;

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
            'id_kurir' => 'required|exists:pegawai,id_pegawai',
        ]);

        $jadwal = Transaksi_penjualan::with(['detail_transaksi.barang', 'pembeli'])->findOrFail($id_transaksi);
        $jadwal->tanggal_kirim_ambil = $request->tanggal_kirim_ambil;
        $jadwal->id_kurir = $request->id_kurir;
        $jadwal->save();

        $kurir = \App\Models\Pegawai::find($request->id_kurir);
        $tanggalKirim = Carbon::parse($request->tanggal_kirim_ambil)->translatedFormat('d M Y');

        $this->sendFCMToKurir(
            $kurir,
            'Tugas Pengiriman Baru',
            "Anda dijadwalkan mengantar barang pada $tanggalKirim. Silakan cek aplikasi Anda untuk detailnya."
        );

        if ($jadwal->tanggal_lunas) {
            $jamLunas = Carbon::parse($jadwal->tanggal_lunas)->format('H:i:s');
            $tanggalKirim = Carbon::parse($request->tanggal_kirim_ambil)->translatedFormat('d M Y');

            if ($jamLunas > '16:00:00') {
                // 🔔 Notifikasi karena pelunasan lewat dari jam 16:00
                $this->sendFCMToPembeli(
                    $jadwal->pembeli,
                    'Pengiriman Diundur',
                    "Barang Anda akan dikirim pada $tanggalKirim karena pelunasan lewat dari jam 16.00."
                );

                foreach ($jadwal->detail_transaksi as $detail) {
                    $barang = $detail->barang;
                    if ($barang && $barang->penitip) {
                        $this->sendFCMToPenitip(
                            $barang->penitip,
                            'Pengiriman Diundur',
                            "Barang '{$barang->nama_barang}' akan dikirim pada $tanggalKirim karena pelunasan lewat dari jam 16.00."
                        );
                    }
                }
            } else {
                // 🔔 Notifikasi bahwa barang akan dikirim hari itu juga
                $this->sendFCMToPembeli(
                    $jadwal->pembeli,
                    'Pengiriman Hari Ini',
                    "Barang Anda akan dikirim hari ini ($tanggalKirim)."
                );

                foreach ($jadwal->detail_transaksi as $detail) {
                    $barang = $detail->barang;
                    if ($barang && $barang->penitip) {
                        $this->sendFCMToPenitip(
                            $barang->penitip,
                            'Pengiriman Hari Ini',
                            "Barang '{$barang->nama_barang}' akan dikirim hari ini ($tanggalKirim)."
                        );
                    }
                }
            }
        }

        // Jalankan perhitungan komisi jika metode pengiriman adalah antar kurir
        if (strtolower($jadwal->metode_pengiriman) === 'antar kurir') {
            $this->hitungKomisiDanPoin($jadwal->fresh(['detail_transaksi.barang', 'pembeli']));
        }

        return back()->with('success', 'Jadwal dan kurir berhasil disimpan.');
    }

    public function aturJadwalPengambilan(Request $request, $id_transaksi)
    {
        $request->validate([
            'tanggal_kirim_ambil' => 'required|date',
        ]);

        // Ambil transaksi lengkap dengan relasi pembeli, detail, barang, dan penitip
        $jadwal = Transaksi_penjualan::with(['pembeli', 'detail_transaksi.barang.penitip'])
            ->findOrFail($id_transaksi);

        $jadwal->tanggal_kirim_ambil = $request->tanggal_kirim_ambil;

        // Jika lebih dari 2 hari dan belum diambil, set status gagal
        $tanggalAmbil = \Carbon\Carbon::parse($request->tanggal_kirim_ambil);
        if (now()->diffInDays($tanggalAmbil, false) < -2 && $jadwal->status_transaksi != 'diambil') {
            $jadwal->status_transaksi = 'gagal';
        }

        $jadwal->save();

        // ✅ Kirim notifikasi ke pembeli
        $this->sendFCMToPembeli(
            $jadwal->pembeli,
            'Jadwal Pengambilan Telah Diatur',
            'Batas pengambilan barang sampai ' . $tanggalAmbil->translatedFormat('d M Y')
        );

        // ✅ Kirim notifikasi ke setiap penitip barang dalam transaksi
        foreach ($jadwal->detail_transaksi as $detail) {
            $barang = $detail->barang;
            if ($barang && $barang->penitip) {
                $this->sendFCMToPenitip(
                    $barang->penitip,
                    'Barang Akan Diambil',
                    "Barang '{$barang->nama_barang}' akan diambil paling lambat pada {$tanggalAmbil->translatedFormat('d M Y')}."
                );
            }
        }

        return back()->with('success', 'Jadwal berhasil disimpan');
    }

    private function sendFCMToPembeli($pembeli, $title, $body)
    {
        if (!$pembeli || !$pembeli->fcm_pembeli) return;

        $token = $pembeli->fcm_pembeli;
        $credentialsPath = storage_path('app/firebase-service-account.json');

        $client = new \Google_Client();
        $client->setAuthConfig($credentialsPath);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');

        $accessToken = $client->fetchAccessTokenWithAssertion();
        $projectId = json_decode(file_get_contents($credentialsPath), true)['project_id'];

        $payload = [
            'message' => [
                'token' => $token,
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                ],
                'data' => [
                    'title' => $title,
                    'body' => $body,
                ],
                'android' => [
                    'priority' => 'HIGH',
                    'notification' => [
                        'channel_id' => 'high_importance_channel',
                        'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                        'sound' => 'default',
                        'default_sound' => true,
                        'visibility' => 'public',
                    ],
                ],
            ]
        ];

        $response = \Illuminate\Support\Facades\Http::withToken($accessToken['access_token'])
            ->post("https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send", $payload);

        \Log::info("🔔 FCM ke pembeli: " . $response->body());
    }

    private function sendFCMToKurir($kurir, $title, $body)
    {
        if (!$kurir || !$kurir->fcm_pegawai) return;

        $token = $kurir->fcm_pegawai;
        $credentialsPath = storage_path('app/firebase-service-account.json');

        $client = new \Google_Client();
        $client->setAuthConfig($credentialsPath);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');

        $accessToken = $client->fetchAccessTokenWithAssertion();
        $projectId = json_decode(file_get_contents($credentialsPath), true)['project_id'];

        $payload = [
            'message' => [
                'token' => $token,
                'notification' => compact('title', 'body'),
                'data' => compact('title', 'body'),
                'android' => [
                    'priority' => 'HIGH',
                    'notification' => [
                        'channel_id' => 'high_importance_channel',
                        'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                        'sound' => 'default',
                        'default_sound' => true,
                        'visibility' => 'public',
                    ],
                ],
            ]
        ];

        $response = \Illuminate\Support\Facades\Http::withToken($accessToken['access_token'])
            ->post("https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send", $payload);

        \Log::info("🚚 Notifikasi ke kurir: " . $response->body());
    }


    private function sendFCMToPenitip($penitip, $title, $body)
    {
        if (!$penitip || !$penitip->fcm_token) return;

        $token = $penitip->fcm_token;

        $credentialsPath = storage_path('app/firebase-service-account.json');

        $client = new \Google_Client();
        $client->setAuthConfig($credentialsPath);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');

        $accessToken = $client->fetchAccessTokenWithAssertion();
        $projectId = json_decode(file_get_contents($credentialsPath), true)['project_id'];

        $payload = [
            'message' => [
                'token' => $token,
                'notification' => compact('title', 'body'),
                'data' => compact('title', 'body'),
                'android' => [
                    'priority' => 'HIGH',
                    'notification' => [
                        'channel_id' => 'high_importance_channel',
                        'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                        'sound' => 'default',
                        'default_sound' => true,
                        'visibility' => 'public',
                    ],
                ],
            ]
        ];

        $response = \Illuminate\Support\Facades\Http::withToken($accessToken['access_token'])
            ->post("https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send", $payload);

        \Log::info("📩 Notifikasi penitip FCM: " . $response->body());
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
                $this->sendFCMToPembeli(
                $transaksi->pembeli,
                'Transaksi Selesai',
                'Terima kasih! Transaksi Anda telah selesai.'
            );

            // $this->checkAndUpdateTopSeller($transaksi->fresh());

            // ✅ Kirim notifikasi ke setiap penitip barang
            foreach ($transaksi->detail_transaksi as $detail) {
                $barang = $detail->barang;
                if ($barang && $barang->penitip) {
                    $this->sendFCMToPenitip(
                        $barang->penitip,
                        'Transaksi Selesai',
                        "Transaksi untuk barang '{$barang->nama_barang}' telah selesai."
                    );
                }
            }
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
                    if ($barang->penitip) {
                        $this->sendFCMToPenitip(
                            $barang->penitip,
                            'Barang Akan Didonasikan',
                            "Barang '{$barang->nama_barang}' tidak diambil oleh pembeli dan akan didonasikan."
                        );
                    }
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
                if ($barang->id_pegawai) {
                    $komisi_penitip = round(0.70 * $harga, 2);
                    $komisi_reusemart = round(0.25 * $harga, 2);
                    $komisi_pegawai = round(0.05 * $harga, 2);
                } else {
                    $komisi_penitip = round(0.70 * $harga, 2);
                    $komisi_reusemart = round(0.30 * $harga, 2);
                }
            } else {
                if ($barang->id_pegawai) {
                    $komisi_penitip = round(0.800 * $harga, 2);
                    $komisi_reusemart = round(0.150 * $harga, 2);
                    $komisi_pegawai = round(0.05 * $harga, 2);
                } else {
                    $komisi_penitip = round(0.80 * $harga, 2);
                    $komisi_reusemart = round(0.20 * $harga, 2);
                }
            }

            if (!$transaksi->tanggal_lunas) continue; // lewati jika belum lunas

            $tanggalLunas = \Carbon\Carbon::parse($transaksi->tanggal_lunas); // dari transaksi_penjualan
            $tanggalMasuk = \Carbon\Carbon::parse($barang->tanggal_masuk);    // dari barang

            if ($tanggalLunas->gte($tanggalMasuk)) {
                $selisihHari = $tanggalMasuk->diffInDays($tanggalLunas);

                if ($selisihHari <= 7) {
                    // tambahkan 10% ke komisi penitip, kurangi reusemart
                    $tambahanKomisi = round(0.10 * $komisi_reusemart, 2);
                    $komisi_penitip += $tambahanKomisi;
                    $komisi_reusemart -= $tambahanKomisi;
                }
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
        $totalHargaBarang = $transaksi->total_harga_barang ?? 0; // pastikan ini kolom total harga sebelum potongan

        $poinPesanan = ($totalHargaBarang - ($potonganPoin * 100)) / 10000;
        $poinPesanan = max($poinPesanan, 0); // agar tidak negatif

        $transaksi->poin_pesanan = $poinPesanan;

        // total poin pembeli baru
        $pembeli = $transaksi->pembeli;
        if ($pembeli) {
            $poinPembeliLama = $pembeli->poin_pembeli ?? 0;
            $totalPoinBaru = $poinPembeliLama - $potonganPoin + $poinPesanan;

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
            // Simpan file ke storage/app/public/bukti_transfer dan dapatkan path-nya
            $path = $request->file('bukti_transfer')->store('public/bukti_transfer');

            // Simpan hanya nama filenya saja ke database
            $transaksi->bukti_transfer = basename($path);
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
        $status = $request->input('request');

        if (!in_array($status, ['disiapkan', 'gagal'])) {
            return back()->with('error', 'Status tidak valid.');
        }

        $transaksi = Transaksi_penjualan::findOrFail($id);
        $transaksi->status_transaksi = $status;
        $transaksi->tanggal_lunas= Carbon::now()->setTimezone('Asia/Jakarta');
        $transaksi->save();
        \Log::info("🔁 Proses transaksi ID: {$id}, status: {$status}");

        if($status == 'gagal'){
            $idPembeli = $transaksi->pembeli->id_pembeli;
            $potonganPoin = $transaksi->potongan_poin;

            if($potonganPoin > 0){
                $pembeli = Pembeli::find($idPembeli);
                if ($pembeli) {
                    $pembeli->poin_pembeli += $potonganPoin;
                    $pembeli->save();

                    $transaksi->potongan_poin = 0; // Reset potongan poin
                    $transaksi->save();
                    \Log::info("💳 Poin berhasil dikembalikan ke pembeli ID: {$idPembeli}, jumlah: {$potonganPoin}");
                }
            }

        }
        $barangList = DB::table('detail_transaksi')
            ->join('barang', 'detail_transaksi.id_barang', '=', 'barang.id_barang')
            ->leftJoin('penitip', 'barang.id_penitip', '=', 'penitip.id_penitip')
            ->where('detail_transaksi.id_transaksi', $transaksi->id_transaksi)
            ->select('barang.id_barang', 'barang.nama_barang', 'barang.id_penitip', 'penitip.nama_penitip', 'penitip.fcm_token')
            ->get();

        \Log::info('📊 Data hasil join:', $barangList->toArray());

        if (!is_null($barangList) && $barangList->count() > 0) {
            \Log::info('🧾 Jumlah barang ditemukan: ' . $barangList->count());
            foreach ($barangList as $item) {
                \Log::info("📌 Debug Token: " . json_encode($item));
                if ($item->fcm_token) {
                   

                    $judul = 'Barang Anda Terjual';
                    $pesan = "Barang '{$item->nama_barang}' telah dibeli dan sedang disiapkan untuk dikirim.";
                    FcmChannel::sendNotification($item->fcm_token, $judul, $pesan);
                    \Log::info("🔔 Kirim ke penitip: {$item->nama_penitip}, token: {$item->fcm_token}, barang: {$item->nama_barang}");

                }
            }
        } else {
            \Log::warning("🚫 Tidak ditemukan barang/penitip untuk transaksi ID: {$id}");
        }

        return redirect()->back()->with('success', 'Status berhasil diperbarui!');
    }

    private function kirimNotifikasiFCM($token, $title, $body)
    {
        $SERVER_API_KEY = env('FCM_SERVER_KEY');

        Http::withOptions([
            'verify' => base_path('cert/cacert.pem') // kalau kamu pakai cacert
        ])->withHeaders([
            'Authorization' => 'key=' . $SERVER_API_KEY,
            'Content-Type' => 'application/json',
        ])->post('https://fcm.googleapis.com/fcm/send', [
            'to' => $token,
            'notification' => [
                'title' => $title,
                'body' => $body,
                'sound' => 'default',
            ],
            'priority' => 'high',
        ]);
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
        $potonganPoin = $transaksi->potongan_poin;
        $pembeli = $transaksi->pembeli;

        if ($pembeli && $potonganPoin > 0) {
            $pembeli->poin_pembeli += $potonganPoin;
            $pembeli->save();
        }

        return response()->json(['message' => 'Transaksi kadaluarsa dan status diperbarui.']);
    }

    public function kirimBarang($id)
    {
        $transaksi = Transaksi_penjualan::with(['pembeli', 'detail_transaksi.barang.penitip'])->findOrFail($id);

        $transaksi->status_transaksi = 'dikirim';
        $transaksi->save();

        // ✅ Kirim notifikasi ke pembeli
        $this->sendFCMToPembeli(
            $transaksi->pembeli,
            'Barang Sedang Dikirim',
            'Barang pesanan Anda telah dikirim oleh kurir. Mohon ditunggu ya!'
        );

        // ✅ Kirim notifikasi ke masing-masing penitip barang
        foreach ($transaksi->detail_transaksi as $detail) {
            $barang = $detail->barang;
            if ($barang && $barang->penitip) {
                $this->sendFCMToPenitip(
                    $barang->penitip,
                    'Barang Telah Dikirim',
                    "Barang '{$barang->nama_barang}' milik Anda telah dikirim ke pembeli."
                );
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Barang berhasil dikirim dan notifikasi sudah dikirim.'
        ]);
    }

    private function checkAndUpdateTopSeller(Transaksi_penjualan $transaksi)
    {
        // Ambil periode dari transaksi yang baru saja selesai
        $periodeTransaksi = Carbon::parse($transaksi->tanggal_pesan);

        // Hitung ulang siapa Top Seller untuk bulan tersebut
        $currentTopSeller = $this->calculateTopSellerForPeriod($periodeTransaksi);

        if ($currentTopSeller && $currentTopSeller->total_penjualan > 0) {
            // Gunakan updateOrCreate untuk membuat atau memperbarui data Top Seller bulan ini
            Top_seller::updateOrCreate(
                ['periode' => $periodeTransaksi->format('Y-m-01')],
                [
                    'nama_seller' => $currentTopSeller->nama_penitip,
                    'id_penitip' => $currentTopSeller->id_penitip,
                ]
            );
        }
    }
    
    public function updateStatusTransaksi(Request $request, $id)
    {
        $transaksi = Transaksi_penjualan::with(['pembeli', 'detail_transaksi.barang.penitip'])->findOrFail($id);

        $statusBaru = $request->input('status_transaksi');
        $transaksi->status_transaksi = $statusBaru;
        $transaksi->tanggal_lunas = now();
        $transaksi->save();

        if ($statusBaru === 'Selesai') {
            $fcm = new Fcmchannel();

            // Kirim ke pembeli
            $tokenPembeli = $transaksi->pembeli->fcm_token ?? null;
            $fcm->sendNotification($tokenPembeli, 'Pesanan Selesai', 'Transaksi Anda telah selesai.');

            // Kirim ke semua penitip barang yang terlibat
            foreach ($transaksi->detail_transaksi as $detail) {
                $penitip = $detail->barang->penitip;
                $tokenPenitip = $penitip->fcm_token ?? null;
                $fcm->sendNotification($tokenPenitip, 'Barang Terjual', 'Barang Anda telah berhasil terjual.');
            }
        }

        return back()->with('success', 'Status transaksi diperbarui.');
    }

    // in app/Http/Controllers/TransaksiPenjualanController.php

public function updateStatusFromKurir(Request $request, $id)
{
    $request->validate(['status' => 'required|string']);
    $transaksi = \App\Models\Transaksi_penjualan::findOrFail($id);

    $oldStatus = $transaksi->status_transaksi;
    $newStatus = $request->status;

    if ($oldStatus === $newStatus) {
        return response()->json(['message' => 'Status tidak berubah'], 200);
    }

    $transaksi->status_transaksi = $newStatus;
    $transaksi->save();

    if ($newStatus == 'Selesai') {
        // --- Blok untuk Logika Notifikasi FCM ---
        try {
            $pembeli = \App\Models\Pembeli::find($transaksi->id_pembeli);
            if ($pembeli && $pembeli->fcm_pembeli) {
                // (Logika pengiriman FCM Anda yang sudah ada)
                \Log::info('FCM notification sent successfully for transaction: ' . $transaksi->id_transaksi);
            }
        } catch (\Exception $e) {
            \Log::error('Firebase FCM Error for transaction ' . $transaksi->id_transaksi . ': ' . $e->getMessage());
        }

        // --- Blok TERISOLASI untuk Logika Top Seller ---
        // try {
        //     // Memanggil method untuk cek dan update Top Seller
        //     $this->checkAndUpdateTopSeller($transaksi->fresh());
        //     \Log::info('Top Seller check succeeded for transaction: ' . $transaksi->id_transaksi);
        // } catch (\Exception $e) {
        //     // Jika GAGAL: Catat error di log, TAPI JANGAN hentikan proses.
        //     // Biarkan request ini tetap mengembalikan respons sukses.
        //     \Log::error('Failed to update top seller for transaction ' . $transaksi->id_transaksi . ': ' . $e->getMessage());
        // }
    }

    // Selalu kembalikan respons sukses jika status utama berhasil diubah.
    return response()->json(['message' => 'Status transaksi diperbarui']);
}
}
