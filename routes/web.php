<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/login', function () {
    return view('login'); // pastikan ada resources/views/login.blade.php
});

Route::get('/register', function () {
    return view('register'); // pastikan ada resources/views/login.blade.php
});

Route::get('/profile', function () {
    return view('profile');
})->name('profile');

Route::get('/alamat', function () {
    return view('alamat');
})->name('alamat');

Route::get('/pesanan', function () {
    return view('pesanan');
})->name('pesanan');

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/laporan', function () {
    return view('laporan');
})->name('laporan');

Route::get('/request', function () {
    return view('request');
})->name('request');

Route::get('/donasi', function () {
    return view('donasi');
})->name('donasi');