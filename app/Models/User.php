<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';

    /**
     * Kolom yang bisa diisi mass-assignment
     */
    protected $fillable = [
        'username',
        'email',
        'no_tlp',
        'email_verified_at',
        'password',
        'role',
        'verified',
        'alasan_freeze_akun',
        'status', // ✅ Tambahan kolom status (aktif / nonaktif)
        'remember_token',
    ];

    /**
     * Kolom yang disembunyikan saat serialisasi
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting otomatis
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'verified' => 'boolean',
    ];

    // ==========================
    // 🔗 Relasi
    // ==========================
    public function admin()
    {
        return $this->hasOne(Admin::class, 'user_id');
    }

    public function superadmin()
    {
        return $this->hasOne(Superadmin::class, 'user_id');
    }

    public function finance()
    {
        return $this->hasOne(Finance::class, 'user_id');
    }

    public function perusahaan()
    {
        return $this->hasOne(Perusahaan::class, 'user_id');
    }

    public function pelamar()
    {
        return $this->hasOne(Pelamar::class, 'user_id');
    }

    // public function passwordVerifs()
    // {
    //     return $this->hasMany(PasswordVerification::class, 'user_id');
    // }

    // ==========================
    // 🧠 Accessors
    // ==========================
    public function getFullNameAttribute()
    {
        switch ($this->role) {
            case 'admin':
                return optional($this->admin)->nama_lengkap ?? $this->username;
            case 'superadmin':
                return optional($this->superadmin)->nama_lengkap ?? $this->username;
            case 'finance':
                return optional($this->finance)->nama_lengkap ?? $this->username;
            case 'perusahaan':
                return optional($this->perusahaan)->nama_lengkap ?? $this->username;
            case 'pelamar':
                return optional($this->pelamar)->nama_lengkap ?? $this->username;
            default:
                return $this->username;
        }
    }

    public function getRegionAttribute()
    {
        switch ($this->role) {
            case 'admin':
                return optional($this->admin)->provinsi ?? '-';
            case 'superadmin':
                return optional($this->superadmin)->provinsi ?? '-';
            case 'finance':
                return optional($this->finance)->provinsi ?? '-';
            case 'perusahaan':
                return optional($this->perusahaan)->provinsi ?? '-';
            case 'pelamar':
                return optional($this->pelamar)->provinsi ?? '-';
            default:
                return '-';
        }
    }

    public function getFormattedRoleAttribute()
    {
        return ucfirst($this->role);
    }

    // ==========================
    // ⚙️ Helper Method
    // ==========================
    public function getRoleRecord()
    {
        switch ($this->role) {
            case 'admin':       return $this->admin;
            case 'finance':     return $this->finance;
            case 'pelamar':     return $this->pelamar;
            case 'perusahaan':  return $this->perusahaan;
            case 'superadmin':  return $this->superadmin;
            default:            return null;
        }
    }

    /**
     * Cek status aktif
     */
    public function isActive()
    {
        return $this->status === 'aktif';
    }

    /**
     * Cek status nonaktif
     */
    public function isBanned()
    {
        return $this->status === 'nonaktif';
    }
}
