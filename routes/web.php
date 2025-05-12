<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PembeliController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\BarangController;

Route::get('/', function () {
    return view('profilePenitip');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/homeAdmin', function () {
    return view('homeAdmin');
})->name('homeAdmin');

Route::get('/homeCs', function () {
    return view('homeCs');
})->name('homeCs');

Route::get('/home', function () {
    return view('home');
})->name('home');


Route::get('/register', function () {
    return view('register'); // pastikan ada resources/views/login.blade.php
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

Route::get('/home', function () {
    return view('home');
})->name('home');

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

Route::get('/homeAdmin', function () {
    return view('homeAdmin');
})->name('homeAdmin');

Route::get('/diskusi', function () {
    return view('diskusi'); // pastikan ada resources/views/login.blade.php
});

Route::post('/register', function () {
    return view('register'); // pastikan ada resources/views/login.blade.php
});

Route::post('/pembeli/register', [PembeliController::class, 'register']);

Route::get('/kelolaPenitip', function () {
    return view('kelolaPenitip'); // pastikan ada resources/views/login.blade.php
});

Route::post('/pembeli/login', [PembeliController::class, 'login']);
Route::post('/pegawai/login', [PegawaiController::class, 'login']);

Route::get('/laporan', function () {
    return view('laporan');
})->name('laporan');

Route::get('/request', function () {
    return view('request');
})->name('request');

Route::get('/donasi', function () {
    return view('donasi');
})->name('donasi');

Route::get('/umum', [BarangController::class, 'index'])->name('umum');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/Terms', function () {
    return view('Terms');
})->name('Terms');

Route::get('/homeOrganisasi', function () {
    return view('homeOrganisasi');
})->name('homeOrganisasi');

Route::get('/requestDonasi', function () {
    return view('requestDonasi');
})->name('requestDonasi');

Route::get('/homeOwner', function () {
    return view('homeOwner');
})->name('homeOwner');

