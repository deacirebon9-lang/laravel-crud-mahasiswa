<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Menghubungkan semua fungsi CRUD Mahasiswa sekaligus
Route::resource('mahasiswa', MahasiswaController::class);