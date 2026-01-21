<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Achievement extends Model
{
    protected $fillable = [
        'title', 'slug', 'category', 'level', 'participant', 'competition',
        'organizer', 'rank', 'achieved_at', 'image', 'description', 'is_featured'
    ];

    protected $casts = [
        'achieved_at' => 'date',
        'is_featured' => 'boolean',
    ];

    public const CATEGORY_LABELS = [
        'academic' => 'Akademik',
        'non_academic' => 'Non-Akademik',
        'school' => 'Prestasi Sekolah',
    ];

    public const LEVEL_LABELS = [
        'sekolah' => 'Tingkat Sekolah',
        'kecamatan' => 'Tingkat Kecamatan',
        'kabupaten' => 'Tingkat Kabupaten/Kota',
        'provinsi' => 'Tingkat Provinsi',
        'nasional' => 'Tingkat Nasional',
        'internasional' => 'Tingkat Internasional',
    ];

    public const RANK_LABELS = [
        'juara_1' => 'Juara 1',
        'juara_2' => 'Juara 2',
        'juara_3' => 'Juara 3',
        'harapan_1' => 'Harapan 1',
        'harapan_2' => 'Harapan 2',
        'harapan_3' => 'Harapan 3',
        'partisipan' => 'Partisipan',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($achievement) {
            if (!$achievement->slug) {
                $achievement->slug = Str::slug($achievement->title) . '-' . Str::random(5);
            }
        });
    }

    public function scopeOfCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function scopeOfLevel($query, string $level)
    {
        return $query->where('level', $level);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORY_LABELS[$this->category] ?? $this->category;
    }

    public function getLevelLabelAttribute(): string
    {
        return self::LEVEL_LABELS[$this->level] ?? $this->level;
    }

    public function getRankLabelAttribute(): ?string
    {
        return $this->rank ? (self::RANK_LABELS[$this->rank] ?? $this->rank) : null;
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset($this->image) : null;
    }
}
