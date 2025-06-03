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

Route::middleware('auth:sanctum')->post('/logout-mobile', function (Request $request) {
    $request->user()->update(['fcm_token' => null]);
    return response()->json(['message' => 'Berhasil logout dan hapus token']);
});


// Endpoint untuk menyimpan token FCM
// Route::middleware('auth:sanctum')->post('/simpan-token', [PenitipController::class, 'saveFcmToken']);