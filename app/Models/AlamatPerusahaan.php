<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlamatPerusahaan extends Model
{
    use HasFactory;
    protected $table = 'alamat_perusahaan';

    protected $fillable = [
        'perusahaan_id', 
        'label', 
        'desa', 
        'kecamatan', 
        'kota', 
        'provinsi', 
        'kode_pos', 
        'detail', 
        'utama'
    ];

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class);
    }

    public function fullAlamat()
    {
        $parts = array_filter([$this->detail, $this->kecamatan, $this->kota, $this->provinsi]);
        return implode(', ', $parts);
    }
}
