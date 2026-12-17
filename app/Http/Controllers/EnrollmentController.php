<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Enrollment::with(['student', 'subject'])->latest('id');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->whereHas('student', fn ($s) => $s->where(fn ($w) => $w->where('full_name', 'like', "%$q%")->orWhere('student_id', 'like', "%$q%")));
        }
        $this->applySort($query, $request, [
            'student_id' => '(SELECT student_id FROM students WHERE students.id = enrollments.student_id)',
            'student' => '(SELECT full_name FROM students WHERE students.id = enrollments.student_id)',
            'subject' => '(SELECT code FROM subjects WHERE subjects.id = enrollments.subject_id)',
            'school_year' => 'school_year',
        ]);

        return view('enrollments.index', [
            'enrollments' => $query->paginate(10)->withQueryString(),
            'students' => Student::with('course')->where('status', 'Enrolled')->orderBy('full_name')->get(),
            'subjects' => Subject::with('course')->orderBy('code')->get(),
            'courses' => Course::forDropdown(),
        ]);
    }

    // Enroll one student in several subjects at once
    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'school_year' => ['required', 'regex:/^\d{4}-\d{4}$/'],
            'semester' => 'required|in:1st,2nd,Summer',
            'subjects' => 'required|array|min:1',
            'subjects.*' => 'exists:subjects,id',
        ]);

        $added = 0;

        // All subjects are saved together, or none are if something fails
        DB::transaction(function () use ($data, &$added) {
            foreach ($data['subjects'] as $subjectId) {
                $enrollment = Enrollment::firstOrCreate([
                    'student_id' => $data['student_id'],
                    'subject_id' => $subjectId,
                    'school_year' => $data['school_year'],
                    'semester' => $data['semester'],
                ]);
                if ($enrollment->wasRecentlyCreated) {
                    $added++;
                }
            }
        });

        return redirect('/enrollments')->with('success', "$added subject(s) enrolled.");
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect('/enrollments')->with('success', 'Enrollment removed.');
    }

    /** Remove every ticked enrollment (admin). */
    public function bulkDestroy(Request $request)
    {
        $ids = array_values(array_filter((array) $request->input('ids', []), 'is_numeric'));
        $count = Enrollment::whereIn('id', $ids)->delete();

        return back()->with('success', $count.' enrollment(s) removed.');
    }
}
