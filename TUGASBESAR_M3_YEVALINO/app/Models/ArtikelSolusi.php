<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArtikelSolusi extends Model
{
    use HasFactory;

    protected $table = 'artikel_solusis';

    protected $fillable = [
        'judul',
        'kategori',
        'penulis',
        'deskripsi',
    ];
}
