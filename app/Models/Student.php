<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    public const STATUSES = ['Enrolled', 'On leave', 'Graduated', 'Dropped'];

    public const GENDERS = ['Male', 'Female'];

    protected $fillable = ['student_id', 'last_name', 'first_name', 'middle_name', 'full_name', 'gender', 'birth_date',
        'contact_number', 'email', 'course_id', 'year', 'section', 'status', 'photo', 'user_id'];

    protected function casts(): array
    {
        return ['birth_date' => 'date'];
    }

    // full_name is kept as "Last, First Middle" so lists, searches and reports can use one column.
    protected static function booted(): void
    {
        static::saving(function (Student $student) {
            if ($student->last_name && $student->first_name) {
                $student->full_name = trim("{$student->last_name}, {$student->first_name} {$student->middle_name}");
            }
        });
    }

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
