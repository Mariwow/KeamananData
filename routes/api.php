<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\MobileLoginController;
use App\Http\Controllers\PenitipController;
use App\Http\Controllers\PembeliController;
use App\Http\Controllers\PegawaiController;
use App\Models\Pegawai;
use App\Models\Penitip;
use App\Models\pembeli;

// Endpoint untuk login
Route::post('/login', [MobileLoginController::class, 'loginMobile']);

// Middleware untuk mendapatkan informasi pengguna yang terautentikasi
Route::middleware('auth:sanctum')->get('/me', function (Request $request) {
    return response()->json([
        'user' => $request->user(),
        'role' => class_basename(get_class($request->user()))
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

Route::prefix('pegawai')->middleware('auth:sanctum')->group(function () {
    // ✅ Simpan token FCM pegawai
    Route::post('/simpan-token', function (Request $request) {
        $request->validate([
            'fcm_token' => 'required|string',
        ]);

        $user = $request->user(); // otomatis sesuai bearer token

        if ($user instanceof Pegawai) {
            $user->update(['fcm_pegawai' => $request->fcm_token]);
            return response()->json(['message' => 'Token FCM pegawai disimpan']);
        }

        return response()->json(['message' => 'User bukan pegawai'], 403);
    });

    // ✅ Logout pegawai dan hapus token
    Route::post('/logout-mobile', function (Request $request) {
        $user = $request->user();

        if ($user instanceof Pegawai) {
            $user->update(['fcm_pegawai' => null]);
            $user->currentAccessToken()->delete();
            return response()->json(['message' => 'Logout pegawai berhasil']);
        }

        return response()->json(['message' => 'User bukan pegawai'], 403);
    });
});

Route::middleware('auth:sanctum')->post('/penitip/simpan-token', function (Request $request) {
    $request->validate(['fcm_token' => 'required|string']);
    $request->user()->update(['fcm_token' => $request->fcm_token]);
    return response()->json(['message' => 'Token disimpan']);
});


// Endpoint untuk menyimpan token FCM
// Route::middleware('auth:sanctum')->post('/simpan-token', [PenitipController::class, 'saveFcmToken']);