<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Subject;
use App\Notifications\GradePosted;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index(Request $request)
    {
        $query = Enrollment::with(['student', 'subject'])->latest('id');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->whereHas('student', function ($s) use ($q) {
                $s->where(fn ($w) => $w->where('full_name', 'like', "%$q%")->orWhere('student_id', 'like', "%$q%"));
            });
        }
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }
        $this->applySort($query, $request, [
            'student_id' => '(SELECT student_id FROM students WHERE students.id = enrollments.student_id)',
            'student' => '(SELECT full_name FROM students WHERE students.id = enrollments.student_id)',
            'subject' => '(SELECT code FROM subjects WHERE subjects.id = enrollments.subject_id)',
            'grade' => 'grade',
        ]);

        return view('grades.index', [
            'enrollments' => $query->paginate(10)->withQueryString(),
            'subjects' => Subject::orderBy('code')->get(),
        ]);
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $data = $request->validate(['grade' => 'nullable|numeric|between:1,5']);

        $enrollment->update(['grade' => $data['grade'] ?? null]);

        // Tell the student, if they have an account
        if ($enrollment->grade !== null && $enrollment->student->user) {
            $enrollment->student->user->notify(new GradePosted($enrollment));
        }

        return back()->with('success', 'Grade saved.');
    }
}
