<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        Course::syncChoices();

        $query = Course::withCount(['students', 'subjects']);
        $this->applySort($query, $request, [
            'code' => 'code',
            'name' => 'name',
            'students' => 'students_count',
        ], 'code');

        return view('courses.index', [
            'courses' => $query->paginate(10)->withQueryString(),
        ]);
    }

    public function store(Request $request)
    {
        Course::create($request->validate($this->rules()));

        return redirect('/courses')->with('success', 'Course added.');
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $course->update($request->validate($this->rules($course)));

        return redirect('/courses')->with('success', 'Course updated.');
    }

    public function destroy(Course $course)
    {
        if ($course->students()->exists()) {
            return back()->withErrors(['course' => 'This course still has students. Move or delete them first.']);
        }
        $course->delete();

        return redirect('/courses')->with('success', 'Course deleted.');
    }

    private function rules(?Course $course = null): array
    {
        return [
            'code' => ['required', Rule::in(array_keys(Course::CHOICES)), Rule::unique('courses', 'code')->ignore($course?->id)],
            'name' => 'required|string|max:120',
            // Can't go below the number of students already in the course
            'capacity' => 'required|integer|min:'.max(1, $course?->students()->count() ?? 0).'|max:1000',
        ];
    }

    /** Delete every ticked course that has no students (admin). */
    public function bulkDestroy(Request $request)
    {
        $ids = array_values(array_filter((array) $request->input('ids', []), 'is_numeric'));
        $courses = Course::whereIn('id', $ids)->withCount('students')->get();
        $deletable = $courses->where('students_count', 0);
        Course::whereIn('id', $deletable->pluck('id'))->delete();
        $skipped = $courses->count() - $deletable->count();

        $message = $deletable->count().' course(s) deleted.'.($skipped ? " {$skipped} skipped because they still have students." : '');
        return back()->with('success', $message);
    }
}
