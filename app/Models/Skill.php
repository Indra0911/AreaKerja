<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// app/Models/Skill.php
class Skill extends Model
{
    use HasFactory;
    protected $table = 'skill'; // Sesuai database
    
    protected $fillable = [
        'pelamar_id',
        'skill',
        'experience_level'
    ];
    
    public function pelamar() { 
        return $this->belongsTo(Pelamar::class, 'pelamar_id'); 
    }
}