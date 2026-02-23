<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matakuliah extends Model
{
    //
}
public function up(): void { 
    Schema::create('matakuliahs', function (Blueprint $table) 
{ 
        $table->id(); 
        $table->string('kode_mk')->unique(); 
        $table->string('nama_mk'); 
        $table->integer('sks'); 
        $table->timestamps(); 
    }); 
} 
 	 
