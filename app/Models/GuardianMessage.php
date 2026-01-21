<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuardianMessage extends Model
{
    protected $fillable = [
        'guardian_id', 'student_id', 'subject', 'message', 
        'reply', 'replied_at', 'is_read'
    ];

    protected $casts = [
        'replied_at' => 'datetime',
        'is_read' => 'boolean',
    ];

    public function guardian(): BelongsTo
    {
        return $this->belongsTo(Guardian::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeUnanswered($query)
    {
        return $query->whereNull('reply');
    }
}
