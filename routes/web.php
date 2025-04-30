<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('register');
});

Route::get('/login', function () {
    return view('login'); // pastikan ada resources/views/login.blade.php
});

Route::get('/register', function () {
    return view('register'); // pastikan ada resources/views/login.blade.php
});
