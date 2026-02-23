<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        // Mengambil data mahasiswa beserta relasi matakuliahnya [cite: 36, 60]
        $data_mhs = Mahasiswa::with('matakuliah')->get(); 
        return view('mahasiswa.index', compact('data_mhs'));
    }

    public function create() 
    {     
        // Mengambil data untuk dropdown di form [cite: 50, 51]
        $data_mk = Matakuliah::all();
        return view('mahasiswa.create', compact('data_mk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kelas' => 'required',
            'matakuliah_id' => 'required'
        ]);

        Mahasiswa::create($request->all());
        return redirect()->route('mahasiswa.index');
    }
}