<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'course_id', 'status', 'grade', 'remarks',
    ];

    protected $casts = [
        'grade'         => 'decimal:2',
        'registered_at' => 'datetime',
    ];

    // ─── Relationships ────────────────────────────────────────────────

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────────

    public function scopeEnrolled($query)
    {
        return $query->where('status', 'Enrolled');
    }

    public function scopeByStudent($query, int $studentId)
    {
        return $query->where('student_id', $studentId);
    }
}
