<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipsKerja extends Model
{
    protected $table = 'tips_kerjas';

    protected $fillable = [
        'title',
        'content',
        'intro',
        'penulis',
        'image',
        'status',
        'section',
    ];
}
