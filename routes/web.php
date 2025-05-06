<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('homeAdmin');
});

Route::get('/login', function () {
    return view('login'); // pastikan ada resources/views/login.blade.php
});

Route::get('/register', function () {
    return view('register'); // pastikan ada resources/views/login.blade.php
});

Route::get('/kelolaOrganisasi', function () {
    return view('kelolaOrganisasi'); // pastikan ada resources/views/login.blade.php
});

Route::get('/kelolaPegawai', function () {
    return view('kelolaPegawai'); // pastikan ada resources/views/login.blade.php
});

Route::get('/kelolaMerchandise', function () {
    return view('kelolaMerchandise'); // pastikan ada resources/views/login.blade.php
});
