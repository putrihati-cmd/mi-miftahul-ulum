<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CurriculumDocument extends Model
{
    protected $fillable = [
        'title', 'slug', 'type', 'description', 'file', 'content', 'is_published'
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($document) {
            if (empty($document->slug)) {
                $document->slug = Str::slug($document->title);
            }
        });
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function getUrlAttribute()
    {
        return route('kurikulum.document', $this->slug);
    }

    public function getTypeLabelAttribute()
    {
        return match($this->type) {
            'kosp' => 'KOSP (Kurikulum Operasional Satuan Pendidikan)',
            'atp' => 'ATP (Alur Tujuan Pembelajaran)',
            'prota' => 'Program Tahunan',
            'promes' => 'Program Semester',
            'silabus' => 'Silabus',
            'modul_ajar' => 'Modul Ajar',
            default => $this->type,
        };
    }
}
