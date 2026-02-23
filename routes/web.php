<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\BukuController;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use Illuminate\Support\Facades\Route;

// Rute Halaman Depan
Route::get('/', function () {
    return view('welcome');
});

// RESOURCE KOLEKSI (Dikeluarkan dari group agar bisa diakses tanpa login sementara)
Route::resource('koleksi', BukuController::class); // Jawaban Soal 1

// ROUTE DASHBOARD
Route::get('/dashboard', function () {
    $total_mahasiswa = Mahasiswa::count();
    $total_matakuliah = Matakuliah::count();
    return view('dashboard', compact('total_mahasiswa', 'total_matakuliah'));
})->name('dashboard');

// MENGAMANKAN ROUTE (Hanya untuk rute yang sudah stabil)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Rute Khusus Delete Mahasiswa
    Route::delete('mahasiswa/{mahasiswa}', [MahasiswaController::class, 'destroy'])
         ->middleware(\App\Http\Middleware\CekEmailIkmi::class)
         ->name('mahasiswa.destroy');

    // Resource Routes
    Route::resource('mahasiswa', MahasiswaController::class)->except(['destroy']);
    Route::resource('matakuliah', MatakuliahController::class);
});

// Route bawaan Breeze untuk Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Dimatikan karena file auth.php tidak ditemukan/error
// require __DIR__.'/auth.php';