<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home'); // file: resources/views/home.blade.php
});

Route::get('/tentang', function () {
    return view('tentang'); // file: resources/views/tentang.blade.php
});
