<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    public const STATUSES = ['Enrolled', 'On leave', 'Graduated', 'Dropped'];

    protected $fillable = ['student_id', 'full_name', 'course_id', 'year', 'section', 'status', 'photo', 'user_id'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    // Weighted average (by units) of all graded subjects, or null if nothing is graded yet
    public function gpa(): ?float
    {
        $graded = $this->enrollments()->with('subject')->whereNotNull('grade')->get();
        $units = $graded->sum(fn ($e) => $e->subject->units);

        return $units ? round($graded->sum(fn ($e) => $e->grade * $e->subject->units) / $units, 2) : null;
    }
}
