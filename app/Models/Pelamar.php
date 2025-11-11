<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Pelamar extends Model
{
    use HasFactory;
    
    protected $table = 'pelamars'; // Sesuai database
    
    protected $fillable = [
        'user_id',
        'nama_pelamar',
        'deskripsi_diri',
        'tanggal_lahir',
        'gender', // Enum: 'laki-laki', 'perempuan' (huruf kecil)
        'teleponPelamar',
        'divisi',
        'mulai_pelatihan',
        'selesai_pelatihan',
        'img_profile',
        'kategori', // Enum: 'pelamar', 'calon kandidat', 'kandidat aktif', 'kandidat nonaktif'
        'gaji_minimal',
        'gaji_maksimal'
    ];
 
    // Relasi dengan nama yang benar
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    public function alamatPelamar() {
        return $this->hasMany(AlamatPelamar::class, 'pelamar_id');
    }
    
    public function riwayatPendidikan() {
        return $this->hasMany(RiwayatPendidikan::class, 'pelamar_id');
    }
    
    public function pengalamanOrganisasi() {
        return $this->hasMany(PengalamanOrganisasi::class, 'pelamar_id');
    }
    
    public function pengalamanKerja() {
        return $this->hasMany(PengalamanKerja::class, 'pelamar_id');
    }
    
    public function skill() {
        return $this->hasMany(Skill::class, 'pelamar_id');
    }
    
    public function socialMediaPelamar() {
        return $this->hasOne(SocialMediaPelamar::class, 'pelamar_id');
    }
}