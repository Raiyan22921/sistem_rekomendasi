<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'kode_buku',
        'judul',
        'penulis',
        'genre',
        'subjek',
        'deskripsi',
        'cover_url',
        'penerbit',
        'tahun_terbit',
        'jumlah_halaman',
        'rating',
    ];

    protected function casts(): array
    {
        return [
            'tahun_terbit' => 'integer',
            'jumlah_halaman' => 'integer',
            'rating' => 'decimal:2',
        ];
    }
}