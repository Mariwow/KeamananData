<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\MobileLoginController;
use App\Http\Controllers\PenitipController;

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
Route::middleware('auth:sanctum')->get('/penitip/notifikasi', function (Request $request) {
    $penitip = $request->user();
    $notifikasi = [];

    foreach ($penitip->barang as $barang) {
        $tanggalMasuk = \Carbon\Carbon::parse($barang->tanggal_masuk);
        $durasi = $barang->status_perpanjangan === 'ya' ? 60 : 30;
        $tanggalAkhir = $tanggalMasuk->copy()->addDays($durasi);
        $hariIni = now()->startOfDay();

        if ($hariIni->eq($tanggalAkhir)) {
            $notifikasi[] = "Masa titip untuk barang '{$barang->nama_barang}' berakhir hari ini.";
        } elseif ($hariIni->eq($tanggalAkhir->copy()->subDays(3))) {
            $notifikasi[] = "Masa titip untuk barang '{$barang->nama_barang}' akan berakhir dalam 3 hari.";
        }
    }

    return response()->json($notifikasi);
});

// Endpoint untuk menyimpan token FCM
Route::middleware('auth:sanctum')->post('/simpan-token', function (Request $request) {
    // Validasi token FCM
    $request->validate([
        'fcm_token' => 'required|string',
    ]);

    // Simpan token FCM ke pengguna yang terautentikasi
    $request->user()->update(['fcm_token' => $request->fcm_token]);

    return response()->json(['message' => 'Token FCM disimpan']);
});

// Endpoint untuk menyimpan token FCM
Route::middleware('auth:sanctum')->post('/simpan-token', [PenitipController::class, 'saveFcmToken']);