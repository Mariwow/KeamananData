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

Route::post('/pembeli/register', [PembeliController::class, 'register']);

Route::post('/pembeli/login', [PembeliController::class, 'login']);

Route::post('/pembeli/register-form', [PembeliController::class, 'registerFromForm']);

Route::post('/penitip/register', [PenitipController::class, 'register']);

Route::post('/pegawai/register', [PegawaiController::class, 'register']);

Route::post('/penitip/login', [PenitipController::class, 'login']);
Route::get('/penitip', [PenitipController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::get('/alamat', [AlamatController::class, 'index']);
    Route::post('/alamat/create', [AlamatController::class, 'store']);
    Route::post('/alamat/update/{id}', [AlamatController::class, 'update']);
    Route::delete('/alamat/delete/{id}', [AlamatController::class, 'destroy']);

    Route::get('/barang', [BarangController::class, 'index']);
    Route::post('/barang/create', [BarangController::class, 'store']);
    Route::post('/barang/update/{id}', [BarangController::class, 'update']);
    Route::delete('/barang/delete/{id}', [BarangController::class, 'destroy']);

    Route::get('/detail-penitipan', [DetailPenitipanController::class, 'index']);
    Route::post('/detail-penitipan/create', [DetailPenitipanController::class, 'store']);
    Route::post('/detail-penitipan/update/{id}', [DetailPenitipanController::class, 'update']);
    Route::delete('/detail-penitipan/delete/{id}', [DetailPenitipanController::class, 'destroy']);

    Route::get('/detail-transaksi', [DetailTransaksiController::class, 'index']);
    Route::post('/detail-transaksi/create', [DetailTransaksiController::class, 'store']);
    Route::post('/detail-transaksi/update/{id}', [DetailTransaksiController::class, 'update']);
    Route::delete('/detail-transaksi/delete/{id}', [DetailTransaksiController::class, 'destroy']);

    Route::get('/diskusi', [DiskusiController::class, 'index']);
    Route::post('/diskusi/create', [DiskusiController::class, 'store']);
    Route::post('/diskusi/update/{id}', [DiskusiController::class, 'update']);
    Route::delete('/diskusi/delete/{id}', [DiskusiController::class, 'destroy']);

    Route::get('/donasi', [DonasiController::class, 'index']);
    Route::post('/donasi/create', [DonasiController::class, 'store']);
    Route::post('/donasi/update/{id}', [DonasiController::class, 'update']);
    Route::delete('/donasi/delete/{id}', [DonasiController::class, 'destroy']);

    Route::get('/kategori', [KategoriController::class, 'index']);
    Route::post('/kategori/create', [KategoriController::class, 'store']);
    Route::post('/kategori/update/{id}', [KategoriController::class, 'update']);
    Route::delete('/kategori/delete/{id}', [KategoriController::class, 'destroy']);

    Route::get('/klaim-merchandise', [KlaimMerchandiseController::class, 'index']);
    Route::post('/klaim-merchandise/create', [KlaimMerchandiseController::class, 'store']);
    Route::post('/klaim-merchandise/update/{id}', [KlaimMerchandiseController::class, 'update']);
    Route::delete('/klaim-merchandise/delete/{id}', [KlaimMerchandiseController::class, 'destroy']);

    Route::get('/komisi', [KomisiController::class, 'index']);
    Route::post('/komisi/create', [KomisiController::class, 'store']);
    Route::post('/komisi/update/{id}', [KomisiController::class, 'update']);
    Route::delete('/komisi/delete/{id}', [KomisiController::class, 'destroy']);

    Route::get('/merchandise', [MerchandiseController::class, 'index']);
    Route::post('/merchandise/create', [MerchandiseController::class, 'store']);
    Route::post('/merchandise/update/{id}', [MerchandiseController::class, 'update']);
    Route::delete('/merchandise/delete/{id}', [MerchandiseController::class, 'destroy']);

    Route::get('/organisasi', [OrganisasiController::class, 'index']);
    Route::post('/organisasi/create', [OrganisasiController::class, 'store']);
    Route::post('/organisasi/update/{id}', [OrganisasiController::class, 'update']);
    Route::delete('/organisasi/delete/{id}', [OrganisasiController::class, 'destroy']);

    Route::get('/pegawai', [PegawaiController::class, 'index']);
    Route::post('/pegawai/create', [PegawaiController::class, 'store']);
    Route::post('/pegawai/update/{id}', [PegawaiController::class, 'update']);
    Route::delete('/pegawai/delete/{id}', [PegawaiController::class, 'destroy']);

    Route::get('/pembeli', [PembeliController::class, 'index']);
    Route::get('/pembeli/show/{id}', [PembeliController::class, 'show']);
    Route::post('/pembeli/update/{id}', [PembeliController::class, 'update']);
    Route::delete('/pembeli/delete/{id}', [PembeliController::class, 'destroy']);

    Route::get('/penitip', [PenitipController::class, 'index']);
    Route::get('/penitip/show/{id}', [PembeliController::class, 'show']);
    Route::post('/penitip/update/{id}', [PenitipController::class, 'update']);
    Route::delete('/penitip/delete/{id}', [PenitipController::class, 'destroy']);

    Route::get('/request-donasi', [RequestDonasiController::class, 'index']);
    Route::post('/request-donasi/create', [RequestDonasiController::class, 'store']);
    Route::post('/request-donasi/update/{id}', [RequestDonasiController::class, 'update']);
    Route::delete('/request-donasi/delete/{id}', [RequestDonasiController::class, 'destroy']);

    Route::get('/top-sellers', [TopSellerController::class, 'index']);
    Route::post('/top-sellers/create', [TopSellerController::class, 'store']);
    Route::post('/top-sellers/update/{id}', [TopSellerController::class, 'update']);
    Route::delete('/top-sellers/delete/{id}', [TopSellerController::class, 'destroy']);

    Route::get('/transaksi-penitipan', [TransaksiPenitipanController::class, 'index']);
    Route::post('/transaksi-penitipan/create', [TransaksiPenitipanController::class, 'store']);
    Route::post('/transaksi-penitipan/update/{id}', [TransaksiPenitipanController::class, 'update']);
    Route::delete('/transaksi-penitipan/delete/{id}', [TransaksiPenitipanController::class, 'destroy']);

    Route::get('/transaksi-penjualan', [TransaksiPenjualanController::class, 'index']);
    Route::post('/transaksi-penjualan/create', [TransaksiPenjualanController::class, 'store']);
    Route::post('/transaksi-penjualan/update/{id}', [TransaksiPenjualanController::class, 'update']);
    Route::delete('/transaksi-penjualan/delete/{id}', [TransaksiPenjualanController::class, 'destroy']);
});     