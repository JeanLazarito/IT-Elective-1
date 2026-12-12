<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index()
    {
        Course::syncChoices();

        return view('courses.index', [
            'courses' => Course::withCount(['students', 'subjects'])->orderBy('code')->paginate(10),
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
        ];
    }
}
