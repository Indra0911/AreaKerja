<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class PengalamanKerja extends Model
{
    use HasFactory;
    protected $table = 'pengalaman_kerjas'; // Sesuai database
    
    protected $fillable = [
        'pelamar_id',
        'posisi_pekerjaan', // Bukan 'posisi'
        'jabatan_pekerjaan', // Bukan 'jabatan'
        'nama_perusahaan', // Bukan 'perusahaan'
        'tahun_awal',
        'tahun_akhir',
        'deskripsi'
    ];
    
    public function pelamar() { 
        return $this->belongsTo(Pelamar::class, 'pelamar_id'); 
    }
}