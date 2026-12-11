<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    protected $fillable = ['student_id', 'subject_id', 'school_year', 'semester', 'grade'];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    // 1.00 - 3.00 passes, anything higher fails
    public function getRemarksAttribute(): string
    {
        if ($this->grade === null) {
            return 'No grade yet';
        }

        return $this->grade <= 3 ? 'Passed' : 'Failed';
    }
}
