<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Event extends Model
{
    use HasFactory;
    
    protected $table = 'events';

    protected $fillable = [
        'status',
        'title',
        'pendaftaran',
        'kuota',
        'image',
        'content',
        'tgl_mulai',
        'jam_mulai',
        'tgl_akhir',
        'jam_akhir',
        'lokasi',
        'link_form',
        'penutupan_pendaftaran'
    ];

    // Relasi
    public function kegiatan()
    {
        return $this->hasMany(KegiatanEvent::class, 'event_id');
    }

    // Accessor status (hanya pakai tanggal)
    public function getStatusAttribute()
    {
        $now   = Carbon::today(); // hanya tanggal hari ini
        $start = $this->tgl_mulai ? Carbon::parse($this->tgl_mulai)->startOfDay() : null;
        $end   = $this->tgl_akhir ? Carbon::parse($this->tgl_akhir)->endOfDay() : null;

        if ($start && $now->lt($start)) {
            return 'Segera Hadir';
        }

        if ($start && $end && $now->between($start, $end)) {
            return 'Buka';
        }

        if ($start && !$end && $now->gte($start)) {
            return 'Buka';
        }

        if ($end && $now->gt($end)) {
            return 'Tutup';
        }

        return 'Tidak Diketahui';
    }

    // Accessor badge color
    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'Segera Hadir' => 'bg-yellow-500',
            'Buka'         => 'bg-green-500',
            'Tutup'        => 'bg-red-500',
            default        => 'bg-gray-500',
        };
    }
}
