<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mahasiswa extends Model
{
    // Kolom yang boleh diisi
    protected $fillable = ['nim', 'nama', 'jurusan', 'matakuliah_id'];

    // Relasi ke Matakuliah
    public function matakuliah(): BelongsTo
    {
        return $this->belongsTo(Matakuliah::class);
    }
}