<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'student_id', 'first_name', 'last_name', 'email', 'phone',
        'date_of_birth', 'gender', 'address', 'department',
        'year_level', 'status', 'photo',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    /**
     * Full name accessor
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Year level label accessor
     */
    public function getYearLevelLabelAttribute(): string
    {
        $labels = [1 => '1st Year', 2 => '2nd Year', 3 => '3rd Year', 4 => '4th Year', 5 => '5th Year'];
        return $labels[$this->year_level] ?? 'N/A';
    }

    // ─── Relationships ────────────────────────────────────────────────

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'registrations')
                    ->withPivot(['status', 'grade', 'remarks', 'registered_at'])
                    ->withTimestamps();
    }

    public function enrolledCourses()
    {
        return $this->courses()->wherePivot('status', 'Enrolled');
    }

    // ─── Scopes ───────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('first_name', 'like', "%{$term}%")
              ->orWhere('last_name', 'like', "%{$term}%")
              ->orWhere('email', 'like', "%{$term}%")
              ->orWhere('student_id', 'like', "%{$term}%")
              ->orWhere('department', 'like', "%{$term}%");
        });
    }
}
