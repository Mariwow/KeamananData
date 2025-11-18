<?php

use App\Http\Controllers\AlamatController;
use App\Models\Transaksi_penjualan;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DiskusiController;
use App\Http\Controllers\PenitipController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\loginController;
use App\Http\Controllers\OrganisasiController;
use App\Http\Controllers\PembeliController;
use App\Http\Controllers\KomisiController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\RequestDonasiController;
use App\Http\Controllers\TransaksiPenjualanController;
use App\Http\Controllers\DonasiController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\DetailPenitipanController;
use App\Http\Controllers\KlaimMerchandiseController;
use App\Http\Controllers\LaporanPenjualanController;
use App\Http\Controllers\AuthOtpController;

Route::get('/showKomisiHunterView', [KomisiController::class, 'showKomisiHunterView']);
Route::post('/donasikanBarang', [RequestDonasiController::class, 'donasikanBarang'])->name('donasikanBarang.store');

Route::get('/laporan-penjualan', [LaporanPenjualanController::class, 'showDropdownTahun'])->name('laporan.penjualan');
Route::post('/laporan-penjualan/bulanan', [LaporanPenjualanController::class, 'tampilLaporanBulanan'])->name('laporan.penjualan.bulanan');

Route::get('/laporan/stok-gudang/tampilkan', [LaporanController::class, 'tampilkanStokGudang'])->name('laporan.stok.tampilkan');
Route::get('/laporan/stok-gudang/download', [LaporanController::class, 'downloadStokGudangPdf'])->name('laporan.stok.download');

Route::post('/laporan/komisi', [LaporanController::class, 'generateLaporanKomisi'])->name('laporan.komisi.generate');

Route::post('/tampilPdfKategori', [LaporanPenjualanController::class, 'tampilPdfKategori'])->name('tampilPdfKategori');
Route::post('/cetakPdfKategori', [LaporanPenjualanController::class, 'cetakPdfKategori'])->name('cetakPdfKategori');

Route::get('/tampilPdfPenitipanHabis', [LaporanPenjualanController::class, 'tampilPdfPenitipanHabis'])->name('tampilPdfPenitipanHabis');
Route::get('/downloadPdfPenitipanHabis', [LaporanPenjualanController::class, 'downloadPdfPenitipanHabis'])->name('downloadPdfPenitipanHabis');

Route::get('/', [BarangController::class, 'index2'])->name('umum');
Route::get('/filter-barang/{id_kategori}', [BarangController::class, 'filterByKategori']);
Route::get('/detail-barang/{id}', [BarangController::class, 'show'])->name('detail.barang');
Route::get('/umum', [BarangController::class, 'umum'])->name('umum.search');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/send-otp', [AuthOtpController::class, 'sendOtp']);
Route::post('/verify-login', [AuthOtpController::class, 'verifyLogin']);

Route::get('/lupaPassword', function () {
    return view('lupaPassword');
})->name('lupaPassword');
Route::get('/lupa-password', [ForgotPasswordController::class, 'showForm'])->name('password.request');
Route::post('/lupa-password', [ForgotPasswordController::class, 'sendReset'])->name('password.email');

Route::get('/klaimMerchandise', function () {
    return view('klaimMerchandise'); // ✅ Benar
});

Route::post('/donasikanBarang', [RequestDonasiController::class, 'donasikanBarang'])->name('donasikanBarang.store');

Route::get('/klaimMerchandise', [KlaimMerchandiseController::class, 'viewKlaim'])->name('klaimMerchandise.index');

Route::put('/klaimMerchandise/{id}/isi-tanggal-ambil', [KlaimMerchandiseController::class, 'isiTanggalAmbil'])->name('klaimMerchandise.updateTanggal');

Route::get('/register', function () {
    return view('register');
});

Route::get('/profile', function () {
    return view('profile');
})->name('profile');

Route::get('/alamat', function () {
    return view('alamat');
})->name('alamat');

Route::get('/profilePenitip', function () {
    return view('profilePenitip');
})->name('profilePenitip');

Route::get('/daftarBarang', function () {
    return view('daftarBarang');
})->name('daftarBarang');

Route::get('/penjualan', function () {
    return view('penjualan');
})->name('penjualan');

Route::get('/penarikan', function () {
    return view('penarikan');
})->name('penarikan');

Route::get('/pesanan', [TransaksiPenjualanController::class, 'index'])->name('pesanan');

Route::get('/homeCs', function () {
    return view('homeCs');
})->name('homeCs');

Route::get('/kelolaOrganisasi', function () {
    return view('kelolaOrganisasi'); // pastikan ada resources/views/login.blade.php
});

Route::get('/kelolaMerchandise', function () {
    return view('kelolaMerchandise'); // pastikan ada resources/views/login.blade.php
});

Route::get('/detailBarang', function () {
    return view('detailBarang'); // pastikan ada resources/views/login.blade.php
});

Route::get('/diskusi', function () {
    return view('diskusi'); // pastikan ada resources/views/login.blade.php
});

Route::post('/pembeli/register', [loginController::class, 'register']);

Route::post('/penitip/register', [PenitipController::class, 'register']);

Route::get('/kelolaPenitip', function () {
    return view('kelolaPenitip'); // pastikan ada resources/views/login.blade.php
});

Route::post('/login/login', [loginController::class, 'login']);

// Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
Route::get('/laporan', [LaporanController::class, 'formLaporanPenitip'])->name('laporan');

Route::get('/logmonitor', [LaporanController::class, 'index'])->name('logmonitor');



Route::get('/request', function () {
    return view('request');
})->name('request');

Route::get('/donasi', [DonasiController::class, 'index'])->name('donasi');
Route::get('/request', [RequestDonasiController::class, 'listAll'])->name('request');
Route::get('/requestdonasi1bulan', [RequestDonasiController::class, 'listAllv2'])->name('requestdonasi1bulan'); // ✅
Route::get('/home', [BarangController::class, 'index'])->name('home');
Route::get('/home/search', [BarangController::class, 'home'])->name('home.search');
Route::get('/kelolaPegawai', [PegawaiController::class, 'index'])->name('kelolaPegawai');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/Terms', function () {
    return view('Terms');
})->name('Terms');

Route::post('/pegawai/{id}/reset-password', [PegawaiController::class, 'resetPassword'])->name('pegawai.resetPassword');
Route::put('/pegawai/{id}', [PegawaiController::class, 'update'])->name('pegawai.update');
Route::delete('/pegawai/{id}', [PegawaiController::class, 'destroy'])->name('pegawai.destroy');
Route::delete('/pegawai/delete-multiple', [PegawaiController::class, 'destroyMultiple'])->name('pegawai.destroyMultiple');
Route::post('/pegawai/register', [PegawaiController::class, 'register'])->name('pegawai.register');
Route::post('/penitip/register', [PenitipController::class, 'register'])->name('penitip.register');
Route::get('/kelolaPenitip', [PenitipController::class, 'index'])->name('penitip.index');
Route::get('/profilePenitip', [PenitipController::class, 'showProfile'])->name('penitip.profile');
Route::get('/penarikan', [PenitipController::class, 'showProfile2'])->name('penitip.profile');
Route::get('/daftarBarang', [PenitipController::class, 'daftarBarang'])->name('daftarBarang');
Route::put('/penitip/{id}', [PenitipController::class, 'update'])->name('penitip.update');
Route::get('/penitip/search', [PenitipController::class, 'search'])->name('penitip.search');
Route::post('/penitip/update/{id}', [PenitipController::class, 'update'])->name('penitip.update');
Route::delete('/penitip/{id}', [PenitipController::class, 'delete'])->name('penitip.delete');
Route::post('/penitip/{id}/tarik', [PenitipController::class, 'tarik'])->name('penarikan.tarik');

Route::get('/alamat', [LoginController::class, 'alamat'])->name('alamat');

Route::post('/pembeli/alamat', [AlamatController::class, 'store']);

Route::put('/pembeli/alamat/{id}', [AlamatController::class, 'update']);
Route::delete('/pembeli/alamat/{id}', [AlamatController::class, 'destroy']);
Route::get('/pembeli/alamat', [AlamatController::class, 'search'])->name('alamat.index');

Route::post('/request-donasi', [RequestDonasiController::class, 'store'])->name('request.store');
Route::get('/requestDonasi', [RequestDonasiController::class, 'index'])->name('requestDonasi');
Route::delete('/requestDonasi/delete/{id}', [RequestDonasiController::class, 'delete'])->name('request.delete');
Route::put('/request-donasi/{id}', [RequestDonasiController::class, 'update'])->name('request_donasi.update');

Route::get('/kelolaOrganisasi', [OrganisasiController::class, 'index'])->name('kelolaOrganisasi.index');
Route::delete('/kelolaOrganisasi/{id}', [OrganisasiController::class, 'destroy'])->name('organisasi.destroy');
Route::put('/kelolaOrganisasi/{id}', [OrganisasiController::class, 'update'])->name('update');

Route::post('/donasi/store', [DonasiController::class, 'store'])->name('donasi.store');

Route::get('/request', [RequestDonasiController::class, 'listAll'])->name('request');
Route::delete('/donasi/{id}', [DonasiController::class, 'destroy'])->name('donasi.destroy');

Route::post('/logout', function () {
    Auth::guard('pembeli')->logout();
    Auth::guard('penitip')->logout();
    Auth::guard('pegawai')->logout();
    Auth::guard('organisasi')->logout();
    session()->flush(); // clear semua session
    return redirect()->route('umum');
})->name('logout');

Route::get('/Penilaian1', [OrganisasiController::class, 'penilaian1A'])->name('Penilaian1');

Route::put('/donasi/{id}', [DonasiController::class, 'update'])->name('donasi.update');
Route::get('/Penilaian1', [OrganisasiController::class, 'penilaian1A'])->name('Penilaian1');

Route::get('/penitipanBarang', function () {
    return view('penitipanBarang');
})->name('penitipanBarang');

Route::get('/penitipanBarang', [BarangController::class, 'viewPenitipanBarang'])->name('penitipanBarang');

Route::get('/tambahBarang', [BarangController::class, 'create'])->name('tambah.barang');

Route::post('/barang/store', [BarangController::class, 'store'])->name('barang.store');

Route::post('/diskusi', [DiskusiController::class, 'store'])->name('diskusi.store');

Route::get('/profile', [PembeliController::class, 'showProfil'])->name('profile');

Route::post('/perpanjang-penitipan/{id_barang}', [PenitipController::class, 'perpanjangMasaPenitipan'])
    ->name('penitipan.perpanjang');

Route::get('/penitip/barang', [PenitipController::class, 'daftarBarang'])->name('penitip.daftarBarang');

Route::put('/barang/{id}', [BarangController::class, 'update'])->name('barang.update');
Route::get('/barang/{id}/edit', [BarangController::class, 'edit'])->name('barang.edit');

Route::post('/ambilBarang/{id_barang}', [PenitipController::class, 'ambilBarang'])
    ->name('penitipan.ambilBarang');

Route::get('/pengirimanBarang', function () {
    return view('pengirimanBarang'); 
});

Route::get('/pengambilanBarang', function () {
    return view('pengambilanBarang'); 
});

Route::get('/pengirimanBarang', [TransaksiPenjualanController::class, 'showPengirimanBarang'])->name('transaksi.pengirimanBarang');
Route::get('/pengambilanBarang', [TransaksiPenjualanController::class, 'showPengambilanBarang'])->name('transaksi.pengambilanBarang');

Route::get('/detailPengiriman', function () {
    return view('detailPengiriman'); // pastikan ada resources/views/login.blade.php
});

Route::get('/detailPengambilan', function () {
    return view('detailPengambilan');
});

Route::get('/detailPengiriman/{id_transaksi}', [TransaksiPenjualanController::class, 'detailPengiriman'])->name('detailPengiriman');
Route::get('/detailPengambilan/{id_transaksi}', [TransaksiPenjualanController::class, 'detailPengambilan'])->name('detailPengambilan');

Route::get('/cetakNotaKurir/{id_transaksi}', [TransaksiPenjualanController::class, 'cetakNotaKurir'])->name('cetakNotaKurir');
Route::put('/transaksi/kirim/{id}', [TransaksiPenjualanController::class, 'kirimBarang'])->name('transaksi.kirim');
Route::get('/cetakNotaPembeli/{id_transaksi}', [TransaksiPenjualanController::class, 'cetakNotaPembeli'])->name('cetakNotaPembeli');

Route::post('/aturJadwal/{id_transaksi}/atur-jadwal', [TransaksiPenjualanController::class, 'aturJadwal'])->name('atur.jadwal');

Route::post('/update-status/{id_transaksi}', [TransaksiPenjualanController::class, 'updateStatus'])->name('update.status');
Route::post('/aturJadwalPengambilan/{id_transaksi}/atur-jadwalPengambilan', [TransaksiPenjualanController::class, 'aturJadwalPengambilan'])->name('atur.jadwalPengambilan');
Route::get('/cek-status-hangus', function () {
    $transaksis = \App\Models\Transaksi_penjualan::whereNotNull('tanggal_kirim_ambil')
        ->whereDate('tanggal_kirim_ambil', '<', now()->toDateString())
        ->whereNotIn('status_transaksi', ['Selesai', 'Hangus'])
        ->get();

    foreach ($transaksis as $t) {
        $t->status_transaksi = 'Hangus';
        $t->status_barang = 'Barang Untuk Donasi';
        $t->save();
    }

    return 'Status hangus diperbarui (' . $transaksis->count() . ' data)';
});

Route::get('/pengambilanBarang-Hangus', [TransaksiPenjualanController::class, 'index2'])->name('pengambilan.hangus');

Route::get('/nota-penitipan/{nota}', [BarangController::class, 'cetakNota'])->name('penitipan.nota');

Route::get('/cart', [barangController::class, 'indexCart'])->name('barang.indexCart');
Route::post('/cart/add', [barangController::class, 'addCart'])->name('barang.addCart');
Route::delete('/cart/{id}', [barangController::class, 'remove'])->name('barang.remove');

Route::get('/laporan/penitip-tertentu/tampilkan', [LaporanController::class, 'generateLaporanPenitipTertentu'])
     ->name('laporan.penitip.tertentu.tampilkan');
     
Route::get('/laporan/penitip-tertentu/download', [LaporanController::class, 'generateLaporanPenitipTertentu'])
     ->name('laporan.penitip.tertentu.download');

Route::post('/checkout', [TransaksiPenjualanController::class, 'checkout'])->name('Transaksi_penjualan.checkout');

Route::get('/checkout', [TransaksiPenjualanController::class, 'indexCheckout'] )->name('Transaksi_penjualan.indexCheckout');

Route::post('chcekout/store', [TransaksiPenjualanController::class, 'store'])->name('Transaksi_penjualan.store');

Route::post('/transaksi/{id}/upload-bukti', [TransaksiPenjualanController::class, 'uploadBukti'])->name('transaksi.uploadBukti');


Route::get('/pembayaran', [TransaksiPenjualanController::class, 'indexBelumDibayar'])->name('transaksi.indexBelumDibayar');

Route::put('/pembayaran/{id}', [TransaksiPenjualanController::class, 'indexSudahDibayar'])->name('transaksi.indexSudahDibayar');

Route::put('/barang/{id}/rating', [BarangController::class, 'updateRating'])->name('barang.updateRating');

Route::post('/cart/mass-remove', [BarangController::class, 'massRemove'])->name('cart.massRemove');

Route::patch('/transaksi/expire/{id}', [TransaksiPenjualanController::class, 'expire'])->name('transaksi.expire');


Route::get('/laporan-donasi-pdf', [LaporanController::class, 'donasiPDF'])->name('laporan.donasi');

Route::get('/laporan-donasi-preview', [LaporanController::class, 'previewPDFDonasi'])->name('laporan.donasi.preview');

Route::get('/laporan-request-pdf', [LaporanController::class, 'requestPDF'])->name('laporan.request');

Route::get('/laporan-request-preview', [LaporanController::class, 'previewPDFRequest'])->name('laporan.request.preview');

Route::get('/laporan-transaksi-penitip/{id}', [LaporanController::class, 'cetakLaporanPenitip'])->name('laporan.penitip.pdf');

Route::get('/laporan-kurir', [LaporanController::class, 'cetakLaporanKurir'])->name('laporan.kurir');


Route::get('/penjualan/{id}', [BarangController::class, 'showPenjualan']);

Route::get('/test-log', function () {
    \Illuminate\Support\Facades\Log::info('🔧 Ini log test manual.');
    return 'Log berhasil';
});

Route::post('/donasikanBarang', [RequestDonasiController::class, 'donasikanBarang'])->name('donasikanBarang.store');

Route::any('{any}', function () {
    Log::info('Fallback route triggered', ['url' => request()->url(), 'method' => request()->method()]);
    abort(404, 'Route fallback triggered');
})->where('any', '.*');
