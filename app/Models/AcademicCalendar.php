<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicCalendar extends Model
{
    protected $fillable = [
        'title', 'description', 'type', 'start_date', 'end_date', 'color'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>=', now())->orderBy('start_date');
    }

    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function getDurationAttribute()
    {
        if ($this->end_date) {
            return $this->start_date->diffInDays($this->end_date) + 1 . ' hari';
        }
        return '1 hari';
    }

    public function getTypeLabelAttribute()
    {
        return match($this->type) {
            'semester' => 'Semester',
            'libur' => 'Libur',
            'ujian' => 'Ujian',
            'ppdb' => 'PPDB',
            'kegiatan' => 'Kegiatan',
            default => $this->type,
        };
    }
}
