<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perusahaan extends Model
{
    use HasFactory;

    protected $table = 'perusahaans';


      protected $fillable = [
        'user_id', 
        'namaPerusahaan', 
        'jenisPerusahaan', 
        'websitePerusahaan',
        'teleponPerusahaan', 
        'whatsapp', 
        'legalitas', 
        'deskripsi', 
        'visi', 
        'misi', 
        'img_profile'
    ];

    // In app/Models/Perusahaan.php
protected static function boot()
{
      parent::boot();

        static::saving(function ($perusahaan) {
            // Ganti validasi agar tidak error jika bukan update profil
            if (is_null($perusahaan->namaPerusahaan)) {
                // Beri default kosong agar tidak lempar error
                $perusahaan->namaPerusahaan = '';
            }
        });
}

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function alamats()
    {
        return $this->hasMany(AlamatPerusahaan::class);
    }

    public function alamatUtama()
    {
        return $this->hasOne(AlamatPerusahaan::class)->where('utama', 1);
    }
    
    public function lowongans()
    {
        return $this->hasMany(LowonganPerusahaan::class, 'perusahaan_id');
    }
    


}
