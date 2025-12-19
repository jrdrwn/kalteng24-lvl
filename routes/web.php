<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/berita-all', [App\Http\Controllers\BeritaAll::class, 'index'])->name('berita.all');

Route::get('/berita-kategori', [App\Http\Controllers\BeritaKategori::class, 'index'])->name('berita.kategori');