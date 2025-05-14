<?php

use App\Http\Controllers\AlamatController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PembeliController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\loginController;
use App\Http\Controllers\PenitipController;

Route::get('/', function () {
    return view('profilePenitip');
});

Route::get('/login', function () {
    return view('login');
});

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

Route::get('/pesanan', function () {
    return view('pesanan');
})->name('pesanan');

Route::get('/homeCs', function () {
    return view('homeCs');
})->name('homeCs');

Route::get('/kelolaOrganisasi', function () {
    return view('kelolaOrganisasi'); // pastikan ada resources/views/login.blade.php
});

Route::get('/kelolaPegawai', function () {
    return view('kelolaPegawai'); // pastikan ada resources/views/login.blade.php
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

Route::post('/register', function () {
    return view('register'); // pastikan ada resources/views/login.blade.php
});

Route::post('/pembeli/register', [loginController::class, 'register']);

Route::post('/penitip/register', [PenitipController::class, 'register']);

Route::get('/kelolaPenitip', function () {
    return view('kelolaPenitip'); // pastikan ada resources/views/login.blade.php
});

Route::post('/login/login', [loginController::class, 'login']);

Route::get('/laporan', function () {
    return view('laporan');
})->name('laporan');

Route::get('/request', function () {
    return view('request');
})->name('request');

Route::get('/donasi', function () {
    return view('donasi');
})->name('donasi');

Route::get('/home', [BarangController::class, 'index'])->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/Terms', function () {
    return view('Terms');
})->name('Terms');

Route::get('/requestDonasi', function () {
    return view('requestDonasi');
})->name('requestDonasi');

Route::get('/alamat', [LoginController::class, 'alamat'])->name('alamat');

Route::post('/pembeli/alamat', [AlamatController::class, 'store']);

Route::put('/pembeli/alamat/{id}', [AlamatController::class, 'update']);
Route::delete('/pembeli/alamat/{id}', [AlamatController::class, 'destroy']);
Route::get('/pembeli/alamat', [AlamatController::class, 'search'])->name('alamat.index');

