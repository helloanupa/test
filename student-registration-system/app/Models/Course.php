<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'course_code', 'course_name', 'description', 'credits',
        'max_students', 'instructor', 'schedule', 'room',
        'semester', 'department', 'status',
    ];

    /**
     * Get the number of enrolled students.
     */
    public function getEnrolledCountAttribute(): int
    {
        return $this->registrations()->where('status', 'Enrolled')->count();
    }

    /**
     * Check if the course has available slots.
     */
    public function getHasSlotsAttribute(): bool
    {
        return $this->enrolled_count < $this->max_students;
    }

    /**
     * Available slots accessor.
     */
    public function getAvailableSlotsAttribute(): int
    {
        return max(0, $this->max_students - $this->enrolled_count);
    }

    // ─── Relationships ────────────────────────────────────────────────

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'registrations')
                    ->withPivot(['status', 'grade', 'remarks', 'registered_at'])
                    ->withTimestamps();
    }

    // ─── Scopes ───────────────────────────────────────────────────────

    public function scopeOpen($query)
    {
        return $query->where('status', 'Open');
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('course_code', 'like', "%{$term}%")
              ->orWhere('course_name', 'like', "%{$term}%")
              ->orWhere('instructor', 'like', "%{$term}%")
              ->orWhere('department', 'like', "%{$term}%");
        });
    }
}
