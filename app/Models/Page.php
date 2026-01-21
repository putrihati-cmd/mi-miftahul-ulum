<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model Page
 * 
 * Digunakan untuk halaman naratif statis:
 * - Tentang Kami
 * - Cara Kami Mendidik
 * - Nilai & Budaya
 * - Profil Kepala Sekolah
 */
class Page extends Model
{
    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'title',
        'slug',
        'body',
    ];

    // =========================================
    // ACCESSORS
    // =========================================

    /**
     * Get URL untuk page
     */
    public function getUrlAttribute(): string
    {
        return "/{$this->slug}";
    }
}
