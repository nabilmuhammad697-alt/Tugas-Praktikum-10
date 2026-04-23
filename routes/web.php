<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/beranda', function () {
    return view('user.beranda');
})->name('beranda');

Route::get('/tentang', function () {
    return view('user.tentang');
})->name('tentang');

Route::get('/keahlian', function () {
    return view('user.keahlian');
})->name('keahlian');

Route::get('/proyek', function () {
    return view('user.proyek');
})->name('proyek');

Route::get('/kontak', function () {
    return view('user.kontak');
})->name('kontak');
