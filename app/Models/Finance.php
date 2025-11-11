<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Finance extends Model
{
    use HasFactory;

    // Nama tabel (kalau nggak pakai default Laravel plural)
    protected $table = 'finance';

    // Kolom yang bisa diisi massal
    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'img_profile',
        'provinsi',
        'kota',
        'kecamatan',
        'desa',
        'kode_pos',
        'detail_alamat',
    ];

    // =====================
    // 🔗 Relasi
    // =====================

    /**
     * Relasi ke tabel Users
     * 1 Finance hanya dimiliki oleh 1 User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
