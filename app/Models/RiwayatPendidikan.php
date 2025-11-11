<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// app/Models/RiwayatPendidikan.php
class RiwayatPendidikan extends Model
{
    use HasFactory;
    protected $table = 'riwayat_pendidikans'; // Sesuai database
    
    protected $fillable = [
        'pelamar_id',
        'pendidikan',
        'jurusan',
        'asal_pendidikan',
        'tahun_awal',
        'tahun_akhir'
    ];
    
    public function pelamar() { 
        return $this->belongsTo(Pelamar::class, 'pelamar_id'); 
    }
}
