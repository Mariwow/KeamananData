<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\AlamatController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DetailPenitipanController;
use App\Http\Controllers\DetailTransaksiController;
use App\Http\Controllers\DiskusiController;
use App\Http\Controllers\DonasiController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KlaimMerchandiseController;
use App\Http\Controllers\KomisiController;
use App\Http\Controllers\MerchandiseController;
use App\Http\Controllers\OrganisasiController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PembeliController;
use App\Http\Controllers\PenitipController;
use App\Http\Controllers\RequestDonasiController;
use App\Http\Controllers\TopSellerController;
use App\Http\Controllers\TransaksiPenitipanController;
use App\Http\Controllers\TransaksiPenjualanController;
use App\Http\Controllers\Auth\MobileLoginController;

Route::post('/login', [MobileLoginController::class, 'loginMobile']);

Route::middleware('auth:sanctum')->get('/me', function (Request $request) {
    return response()->json([
        'user' => $request->user(),
        'role' => class_basename(get_class($request->user()))
    ]);
});

// routes/api.php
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
