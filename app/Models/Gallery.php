<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Gallery extends Model
{
    protected $fillable = [
        'title', 'slug', 'description', 'cover_image', 'event_date', 'is_published'
    ];

    protected $casts = [
        'event_date' => 'date',
        'is_published' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($gallery) {
            if (!$gallery->slug) {
                $gallery->slug = Str::slug($gallery->title) . '-' . Str::random(5);
            }
        });
    }

    public function images(): HasMany
    {
        return $this->hasMany(GalleryImage::class)->orderBy('order');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function getCoverUrlAttribute(): ?string
    {
        if ($this->cover_image) {
            return asset($this->cover_image);
        }
        return $this->images->first()?->image_url;
    }
}
