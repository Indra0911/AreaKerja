<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatatanCash extends Model
{
    use HasFactory;

    protected $table = 'catatan_cashs';

    protected $fillable = [
        'user_id',
        'no_referensi',
        'pesanan',
        'dari',
        'sumberDana',
        'total',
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
     * Format total uang tunai dengan format Rupiah.
     */
    public function getTotalFormattedAttribute()
    {
        return 'Rp. ' . number_format($this->total, 0, ',', '.');
    }
}