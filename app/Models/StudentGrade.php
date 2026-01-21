<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentGrade extends Model
{
    protected $fillable = [
        'student_id', 'subject', 'semester', 'year', 
        'uts', 'uas', 'daily_average', 'final_score'
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function calculateFinalScore(): ?int
    {
        if ($this->daily_average && $this->uts && $this->uas) {
            $this->final_score = round(
                ($this->daily_average * 0.3) + 
                ($this->uts * 0.3) + 
                ($this->uas * 0.4)
            );
            return $this->final_score;
        }
        return null;
    }

    public function getPredicateAttribute(): string
    {
        if (!$this->final_score) return '-';
        
        return match(true) {
            $this->final_score >= 90 => 'A',
            $this->final_score >= 80 => 'B',
            $this->final_score >= 70 => 'C',
            $this->final_score >= 60 => 'D',
            default => 'E',
        };
    }

    public function getSemesterLabelAttribute(): string
    {
        return ucfirst($this->semester);
    }
}
