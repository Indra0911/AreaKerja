<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatatanTransaksi extends Model
{
    use HasFactory;

    protected $table = 'catatan_transaksis';

    protected $fillable = [
        'user_id',
        'no_referensi',
        'pesanan',
        'dari',
        'sumber_dana',
        'tunai',
        'koin',
        'status',
        'bukti',
    ];

    /**
     * Relasi ke model User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Format total tunai dengan format Rupiah.
     */
    public function getTunaiFormattedAttribute()
    {
        if ($this->tunai) {
            return 'Rp. ' . number_format($this->tunai, 0, ',', '.');
        }
        return null;
    }

    /**
     * Format total koin dengan pemisah ribuan.
     */
    public function getKoinFormattedAttribute()
    {
        if ($this->koin) {
            return number_format($this->koin, 0, ',', '.');
        }
        return null;
    }
}