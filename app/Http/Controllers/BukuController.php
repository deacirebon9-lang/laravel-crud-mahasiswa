<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource. (Soal 2 - Skor 40)
     */
    public function index()
    {
        // 1. Menyiapkan variabel $data_buku berisi judul buku (minimal 3)
        $data_buku = [
            'Simfoni di ruang Hampa',
            'Rahasia di Balik Kedai Pukul Tiga Pagi',
            'Algoritma Nasib',
            'Negeri di Atas Awan Karat'
        ];

        // 2. Mengirim data ke file view perpus_index.blade.php
        return view('perpus_index', compact('data_buku'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource. (Soal 3 - Skor 20)
     */
    public function show(string $id)
    {
        // 3. Menangkap parameter $id dan mengembalikan teks detail buku
        return "Anda sedang melihat detail buku dengan Kode: [" . $id . "]";
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}