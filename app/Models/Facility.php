<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Facility extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'type',
        'description',
        'quantity',
        'capacity',
        'condition',
        'photo',
        'is_available',
        'order',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'quantity' => 'integer',
        'capacity' => 'integer',
        'order' => 'integer',
    ];

    // Auto generate slug
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($facility) {
            if (empty($facility->slug)) {
                $facility->slug = Str::slug($facility->name);
            }
        });
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('name');
    }

    // Accessors
    public function getConditionLabelAttribute()
    {
        return match($this->condition) {
            'baik' => 'Baik',
            'rusak_ringan' => 'Rusak Ringan',
            'rusak_berat' => 'Rusak Berat',
            default => 'Tidak Diketahui',
        };
    }

    public function getConditionColorAttribute()
    {
        return match($this->condition) {
            'baik' => 'green',
            'rusak_ringan' => 'yellow',
            'rusak_berat' => 'red',
            default => 'gray',
        };
    }

    public function getTypeLabelAttribute()
    {
        return match($this->type) {
            'ruangan' => 'Ruangan',
            'peralatan' => 'Peralatan',
            'area' => 'Area Outdoor',
            'kendaraan' => 'Kendaraan',
            'lainnya' => 'Lainnya',
            default => 'Lainnya',
        };
    }

    public function getPhotoUrlAttribute()
    {
        if ($this->photo) {
            return asset($this->photo);
        }
        return asset('images/default-facility.jpg');
    }
}
