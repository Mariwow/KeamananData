<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\MobileLoginController;
use App\Http\Controllers\PenitipController;
use App\Http\Controllers\PembeliController;
use App\Http\Controllers\PegawaiController;
use App\Models\Transaksi_penjualan;
use App\Models\Pegawai;
use App\Models\Penitip;
use App\Models\pembeli;
use App\Models\Barang;
use App\Models\Kategori;
use App\Http\Controllers\TopSellerController;
use App\Models\Top_seller;

// Endpoint untuk login
Route::post('/login', [MobileLoginController::class, 'loginMobile']);

// Middleware untuk mendapatkan informasi pengguna yang terautentikasi
Route::middleware('auth:sanctum')->get('/me', function (Request $request) {
    $user = $request->user();

    // Jika pembeli, ambil juga alamat
    if ($user instanceof \App\Models\Pembeli) {
        $user->load('alamat');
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

    $transaksis = Transaksi_penjualan::with(['Detail_transaksi.barang', 'pembeli'])
        ->where('id_pegawai', $kurir->id_pegawai)
        ->whereIn('status_transaksi', ['disiapkan', 'dikirim', 'selesai'])
        ->orderByDesc('tanggal_pesan')
        ->get();

    return response()->json($transaksis);
});

Route::middleware('auth:sanctum')->patch('/kurir/pengiriman/{id}/status', function ($id, Request $request) {
    $request->validate(['status' => 'required|string']);
     $transaksi = \App\Models\Transaksi_penjualan::findOrFail($id);
    $transaksi->status_transaksi = $request->status;
    $transaksi->save();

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
    return Barang::with('images')->orderByDesc('id_barang')->get();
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


// Endpoint untuk menyimpan token FCM
// Route::middleware('auth:sanctum')->post('/simpan-token', [PenitipController::class, 'saveFcmToken']);