<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CurriculumStructure extends Model
{
    protected $fillable = [
        'subject', 'type', 'grade', 'hours_per_week', 'description', 'order'
    ];

    public function scopeForGrade($query, $grade)
    {
        return $query->where('grade', $grade)->orderBy('order');
    }

    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function getTypeLabelAttribute()
    {
        return match($this->type) {
            'wajib' => 'Wajib',
            'muatan_lokal' => 'Muatan Lokal',
            'kepesantrenan' => 'Kepesantrenan',
            default => $this->type,
        };
    }
}
