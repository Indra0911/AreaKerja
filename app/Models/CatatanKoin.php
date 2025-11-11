<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatatanKoin extends Model
{
    use HasFactory;

    protected $table = 'catatan_koins';

    protected $fillable = [
        'user_id',
        'no_referensi',
        'pesanan',
        'dari',
        'sumber_dana',
        'total',
    ];

    /**
     * Relasi ke model User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Format total koin dalam angka dengan pemisah ribuan.
     */
    public function getTotalFormattedAttribute()
    {
        return number_format($this->total, 0, ',', '.');
    }
}