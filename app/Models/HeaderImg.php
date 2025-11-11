<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeaderImg extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'header_img';

    // Kolom yang bisa diisi (mass assignable)
    protected $fillable = [
        'halaman',
        'image',
        'is_active',
    ];

    // Cast tipe data
    protected $casts = [
        'is_active' => 'boolean',
    ];
}
