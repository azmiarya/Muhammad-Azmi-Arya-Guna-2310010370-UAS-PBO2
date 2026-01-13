<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    protected $table = 'resep';
    protected $fillable = [
        'nama_resep', 
        'kategori', 
        'bahan', 
        'cara_masak',
        'gambar'
    ];
}
