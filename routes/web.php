<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;

// Halaman Beranda
Route::get('/', [BerandaController::class, 'index'])->name('beranda');

// Resource untuk arsip
Route::resource('arsips', BerandaController::class);

// Halaman Upload SPJ
Route::get('/upload-spj', function () {
    return view('uploadspj'); // file: resources/views/upload-spj.blade.php
})->name('upload.spj');
// Halaman riwayat upload SPJ
Route::get('/riwayat-upload', function () {
    return view('riwayatupload'); // file: resources/views/riwayat-upload.blade.php
})->name('riwayat.upload');
// Halaman Profil
Route::get('/profil', function () {
    return view('profil'); // file: resources/views/profil.blade.php
})->name('profil');
