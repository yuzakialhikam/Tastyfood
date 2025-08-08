<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home'); // file: resources/views/home.blade.php
});

Route::get('/tentang', function () {
    return view('tentang'); // file: resources/views/tentang.blade.php
});

Route::get('/berita', function () {
    return view('berita'); // file: resources/views/berita.blade.php
});
Route::get('/Galeri', function () {
    return view('Galeri'); // file: resources/views/Galeri.blade.php
});
