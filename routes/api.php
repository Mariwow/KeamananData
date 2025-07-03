<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\MobileLoginController;
use App\Http\Controllers\PenitipController;
use App\Http\Controllers\PembeliController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\MerchandiseController;
use App\Http\Controllers\KomisiController;
use App\Models\Transaksi_penjualan;
use App\Models\Pegawai;
use App\Models\Penitip;
use App\Models\pembeli;
use App\Models\Barang;
use App\Models\Kategori;
use App\Http\Controllers\TopSellerController;
use App\Models\Top_seller;
use App\Models\Merchandise;

// Endpoint untuk login
Route::post('/login', [MobileLoginController::class, 'loginMobile']);

// Middleware untuk mendapatkan informasi pengguna yang terautentikasi
Route::middleware('auth:sanctum')->get('/me', function (Request $request) {
    $user = $request->user();

    // Jika pembeli, ambil juga alamat
    if ($user instanceof \App\Models\Pembeli) {
        $user->load('alamat');
    }

    if ($user instanceof \App\Models\Pegawai) {
        $user->load('jabatan'); // 
    }

    return response()->json([
        'user' => $user,
        'role' => class_basename(get_class($user))
    ]);
});

// Endpoint untuk mendapatkan notifikasi
Route::prefix('penitip')->middleware('auth:sanctum')->group(function () {
    Route::get('/notifikasi', function (Request $request) {
        $penitip = $request->user();
        $notifikasi = [];

        foreach ($penitip->barang as $barang) {
            if (!$barang->tanggal_akhir) continue;

            $tanggalAkhir = \Carbon\Carbon::parse($barang->tanggal_akhir);
            $hariIni = now();

            if ($hariIni->isSameDay($tanggalAkhir)) {
                $notifikasi[] = "Masa titip untuk barang '{$barang->nama_barang}' berakhir hari ini.";
            } elseif ($hariIni->isSameDay($tanggalAkhir->copy()->subDays(3))) {
                $notifikasi[] = "Masa titip untuk barang '{$barang->nama_barang}' akan berakhir dalam 3 hari.";
            }
        }

        return response()->json($notifikasi);
    });

    Route::get('/transaksi', function (Request $request) {
        $penitip = $request->user();
        
        // Ambil transaksi penitipan milik penitip yang sedang login
        // Eager load relasi yang dibutuhkan di frontend
        $transaksi = \App\Models\Transaksi_penitipan::with([
                'detailPenitipan.barang.images' // detail -> barang -> images
            ])
            ->where('id_penitip', $penitip->id_penitip)
            ->orderBy('id_transaksi_penitipan', 'desc') // Urutkan berdasarkan terbaru
            ->get();

        // Tambahkan atribut custom ke setiap transaksi
        $transaksi->each(function ($item) {
            $item->append('tanggal_transaksi', 'status', 'total_harga');
        });

        return response()->json($transaksi);
    });


    Route::post('/simpan-token', function (Request $request) {
        $request->validate(['fcm_token' => 'required|string']);
        $user = $request->user();
        if ($user instanceof \App\Models\Penitip) {
            $user->update(['fcm_token' => $request->fcm_token]);
            return response()->json(['message' => 'Token FCM penitip disimpan']);
        }

        return response()->json(['message' => 'Bukan user penitip'], 403);
    });

    Route::post('/logout-mobile', function (Request $request) {
        $user = $request->user();
        $user->update(['fcm_token' => null]);
        $user->currentAccessToken()->delete();
        return response()->json(['message' => 'Logout penitip berhasil']);
    });
});

Route::prefix('pembeli')->middleware('auth:sanctum')->group(function () {
    Route::post('/simpan-token', function (Request $request) {
        $request->validate(['fcm_token' => 'required|string']);
        $user = $request->user();

        if ($user instanceof Pembeli) {
            $user->update(['fcm_pembeli' => $request->fcm_token]);
            return response()->json(['message' => 'Token FCM pembeli disimpan']);
        }

        return response()->json(['message' => 'Bukan user pembeli'], 403);
    });

    Route::post('/logout-mobile', function (Request $request) {
        $user = $request->user();
        $user->update(['fcm_pembeli' => null]);
        $user->currentAccessToken()->delete();
        return response()->json(['message' => 'Logout pembeli berhasil']);
    });
});

Route::middleware('auth:sanctum')->get('/kurir/me', function (Request $request) {
    return response()->json($request->user());
});

Route::middleware('auth:sanctum')->get('/kurir/pengiriman', function (Request $request) {
    $kurir = $request->user();
    if (!$kurir || $kurir->id_jabatan != 6) {
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    $transaksis = Transaksi_penjualan::with(['Detail_transaksi.barang.images', 'pembeli']) // ✅ tambahkan images
        ->where('id_kurir', $kurir->id_pegawai)
        ->whereIn('status_transaksi', ['disiapkan', 'dikirim', 'Selesai'])
        ->orderByDesc('tanggal_pesan')
        ->get();

    return response()->json($transaksis);
});

Route::middleware('auth:sanctum')->patch('/kurir/pengiriman/{id}/status', function ($id, Request $request) {
    $request->validate(['status' => 'required|string']);
    $transaksi = Transaksi_penjualan::findOrFail($id);

    // Dapatkan status transaksi sebelumnya
    $oldStatus = $transaksi->status_transaksi;
    $newStatus = $request->status;

    $transaksi->status_transaksi = $newStatus;
    $transaksi->save();

    // Logika pengiriman notifikasi FCM
    if ($oldStatus != $newStatus && $newStatus == 'Selesai') {
        try {
            $pembeli = Pembeli::find($transaksi->id_pembeli);

            if ($pembeli && $pembeli->fcm_pembeli) {
                $factory = (new Factory)
                    ->withServiceAccount(storage_path('app/firebase-service-account.json')); // Menggunakan path dari GOOGLE_APPLICATION_CREDENTIALS

                $messaging = $factory->createMessaging();

                $message = CloudMessage::withTarget('token', $pembeli->fcm_pembeli)
                    ->withNotification(
                        \Kreait\Firebase\Messaging\Notification::create(
                            'Pesanan Anda Telah Tiba!',
                            'Barang pesanan Anda (No. Transaksi: ' . $transaksi->id_transaksi . ') telah berhasil dikirim.'
                        )
                    )
                    ->withData([
                        'transaction_id' => (string)$transaksi->id_transaksi,
                        'status' => $newStatus,
                        'title' => 'Pesanan Anda Telah Tiba!',
                        'body' => 'Barang pesanan Anda telah berhasil dikirim.'
                    ]);

                $messaging->send($message);
                \Log::info('FCM notification sent successfully for transaction: ' . $transaksi->id_transaksi);
            } else {
                \Log::warning('FCM token not found or pembeli not found for transaction: ' . $transaksi->id_transaksi);
            }
        } catch (FirebaseException $e) {
            \Log::error('Firebase FCM Error for transaction ' . $transaksi->id_transaksi . ': ' . $e->getMessage());
        } catch (\Exception $e) {
            \Log::error('General error sending notification for transaction ' . $transaksi->id_transaksi . ': ' . $e->getMessage());
        }
    }

    return response()->json(['message' => 'Status transaksi diperbarui']);
});

Route::prefix('hunter')->middleware('auth:sanctum')->group(function () {
    Route::post('/simpan-token', function (Request $request) {
        $request->validate(['fcm_token' => 'required|string']); // ✅ PERBAIKI DI SINI

        $user = $request->user();

        if ($user instanceof \App\Models\Pegawai) { // ✅ ganti dari Pembeli ke Pegawai
            $user->update(['fcm_pegawai' => $request->fcm_token]);
            return response()->json(['message' => 'Token FCM pegawai disimpan']);
        }

        return response()->json(['message' => 'Bukan user pegawai'], 403);
    });

    Route::post('/logout-mobile', function (Request $request) {
        $user = $request->user();
        $user->update(['fcm_pegawai' => null]);
        $user->currentAccessToken()->delete();
        return response()->json(['message' => 'Logout pegawai berhasil']);
    });
});

Route::prefix('kurir')->middleware('auth:sanctum')->group(function () {
    Route::post('/simpan-token', function (Request $request) {
        $request->validate(['fcm_token' => 'required|string']); // ✅ PERBAIKI DI SINI

        $user = $request->user();

        if ($user instanceof \App\Models\Pegawai) { // ✅ ganti dari Pembeli ke Pegawai
            $user->update(['fcm_pegawai' => $request->fcm_token]);
            return response()->json(['message' => 'Token FCM pegawai disimpan']);
        }

        return response()->json(['message' => 'Bukan user pegawai'], 403);
    });

    Route::post('/logout-mobile', function (Request $request) {
        $user = $request->user();
        $user->update(['fcm_pegawai' => null]);
        $user->currentAccessToken()->delete();
        return response()->json(['message' => 'Logout pegawai berhasil']);
    });
});

Route::get('/barang', function () {
    return Barang::with(['images', 'penitip'])->where('status_barang', 'Tersedia')->orderByDesc('id_barang')->get();
});

Route::get('/kategori', function () {
    return Kategori::all();
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/pembeli/transaksi', function (Request $request) {
        // PERBAIKAN: Tambahkan .images untuk memuat relasi gambar dari barang
        return \App\Models\Transaksi_penjualan::with('detail_transaksi.barang.images') 
            ->where('id_pembeli', $request->user()->id_pembeli)
            ->orderByDesc('tanggal_pesan')
            ->get();
    });
});

Route::get('/top-sellers', [TopSellerController::class, 'index']);

Route::middleware('auth:sanctum')->get('/me/komisi', function (Request $request) {
    $pegawai = $request->user();
    $komisi = \App\Models\Komisi::where('id_pegawai', $pegawai->id_pegawai)->sum('komisi_pegawai');
    return response()->json(['komisi_pegawai' => $komisi]);
});

Route::get('/merchandise', [MerchandiseController::class, 'index']);
Route::middleware('auth:sanctum')->group(function () {
    // ... (route lainnya)

    // Route untuk daftar komisi hunter
    Route::get('/komisi-hunter', [KomisiController::class, 'getKomisiHunterList']);
    // Route untuk detail komisi hunter
    Route::get('/komisi-hunter/{id_komisi}', [KomisiController::class, 'getKomisiHunterDetail']);

    // Jika Anda ingin mempertahankan route KomisiController lainnya, biarkan saja
    // Route::apiResource('komisi', KomisiController::class); // Contoh route resource jika Anda menggunakannya
    // Route::get('/komisi-pegawai/{id_pegawai}', [KomisiController::class, 'getKomisiPegawai']);
});

Route::middleware('auth:sanctum')->post('/tukar-poin', [MerchandiseController::class, 'tukarPoin']);


// Endpoint untuk menyimpan token FCM
// Route::middleware('auth:sanctum')->post('/simpan-token', [PenitipController::class, 'saveFcmToken']);