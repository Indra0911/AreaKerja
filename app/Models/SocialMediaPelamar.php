<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// app/Models/MediaSocialPelamar.php
class SocialmediaPelamar extends Model
{
    use HasFactory;
    protected $table = 'social_media_pelamar'; // Sesuai database
    
    protected $fillable = [
        'pelamar_id',
        'instagram',
        'linkedin',
        'website',
        'twitter'
    ];
    
    public function pelamar() { 
        return $this->belongsTo(Pelamar::class, 'pelamar_id'); 
    }
}