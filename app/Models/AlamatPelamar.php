<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// app/Models/AlamatPelamar.php
class AlamatPelamar extends Model
{
    use HasFactory;
    protected $table = 'alamat_pelamars'; // Sesuai database
    
    protected $fillable = [
        'pelamar_id',
        'label',
        'desa', 
        'kecamatan',
        'kota',
        'provinsi',
        'kode_pos',
        'detail'
    ];
    
    public function pelamar() { 
        return $this->belongsTo(Pelamar::class, 'pelamar_id'); 
    }
}
