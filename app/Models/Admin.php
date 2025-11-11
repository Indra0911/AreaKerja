<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;
    protected $table = 'admins';

    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'provinsi',
        'kota',
        'kecamatan',
        'desa',
        'kode_pos',
        'detail_alamat',
        'img_profile',
        'akses_kota'
    ];

    // Relasi
    public function user() { return $this->belongsTo(User::class, 'user_id'); }
}
