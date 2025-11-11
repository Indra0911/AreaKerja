<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    use HasFactory;

    // Kolom yang bisa diisi (mass assignable)
    protected $fillable = [
        'nama',
        'link'
    ];

    /**
     * Get full URL for the social media platform
     */
    public function getUrlAttribute()
    {
        $urls = [
            'Facebook' => 'https://facebook.com/',
            'Youtube' => 'https://youtube.com/',
            'Instagram' => 'https://instagram.com/',
            'LinkedIn' => 'https://linkedin.com/in/',
            'TikTok' => 'https://tiktok.com/@',
            'Twitter' => 'https://twitter.com/',
        ];

        return ($urls[$this->nama] ?? '') . $this->link;
    }

    /**
     * Get icon for the social media platform
     */
    public function getIconAttribute()
    {
        $icons = [
            'Facebook' => 'fab fa-facebook',
            'Twitter' => 'fab fa-twitter',
            'Instagram' => 'fab fa-instagram',
            'LinkedIn' => 'fab fa-linkedin',
         
        ];

        return $icons[$this->nama] ?? 'fas fa-link';
    }
}