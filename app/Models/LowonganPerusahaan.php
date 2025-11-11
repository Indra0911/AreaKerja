<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LowonganPerusahaan extends Model
{
    use HasFactory;

    protected $table = 'lowongan_perusahaans';

    protected $fillable = [
        'perusahaan_id',
        'paket_id',
        'nama',
        'slug',
        'jenis',
        'rekomendasi',
        'gaji_awal',
        'gaji_akhir',
        'label_gaji',
        'deskripsi',
        'alamat',
        'kategori',
        'batas_lamaran',
        'syarat_pekerjaan',
        'tanggung_jawab',
        'benefit',
        'gender',
        'umur_max',
        'umur_min',
        'pendidikan',
        'jurusan',
    ];

    // 🔹 Cast field tanggal ke Carbon
    protected $casts = [
        'batas_lamaran' => 'date',
        'gaji_awal'     => 'integer',
        'gaji_akhir'    => 'integer',
    ];

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class, 'perusahaan_id');
    }


    public function paket()
    {
        return $this->belongsTo(PaketLowongan::class, 'paket_id');
    }
    
}
