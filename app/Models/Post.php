<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * Model Post
 * 
 * Digunakan untuk konten storytelling:
 * - Story: Cerita kehidupan sekolah
 * - Article: Artikel edukatif untuk orang tua
 * - Announcement: Pengumuman penting
 */
class Post extends Model
{
    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'body',
        'cover_image',
        'type',
        'is_featured',
        'published_at',
    ];

    /**
     * Attribute casting
     */
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    // =========================================
    // SCOPES
    // =========================================

    /**
     * Scope: Hanya post yang sudah dipublish
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
    }

    /**
     * Scope: Hanya post featured
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope: Filter berdasarkan type
     */
    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    /**
     * Scope: Hanya stories
     */
    public function scopeStories(Builder $query): Builder
    {
        return $query->ofType('story');
    }

    /**
     * Scope: Hanya articles
     */
    public function scopeArticles(Builder $query): Builder
    {
        return $query->ofType('article');
    }

    /**
     * Scope: Hanya announcements
     */
    public function scopeAnnouncements(Builder $query): Builder
    {
        return $query->ofType('announcement');
    }

    // =========================================
    // ACCESSORS
    // =========================================

    /**
     * Check apakah post sudah dipublish
     */
    public function getIsPublishedAttribute(): bool
    {
        return $this->published_at !== null 
            && $this->published_at->lte(now());
    }

    /**
     * Get URL untuk post
     */
    public function getUrlAttribute(): string
    {
        return match($this->type) {
            'story' => "/cerita/{$this->slug}",
            'article' => "/artikel/{$this->slug}",
            'announcement' => "/pengumuman/{$this->slug}",
            default => "/post/{$this->slug}",
        };
    }

    /**
     * Get label type dalam bahasa Indonesia
     */
    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'story' => 'Cerita',
            'article' => 'Artikel',
            'announcement' => 'Pengumuman',
            default => 'Post',
        };
    }
}
