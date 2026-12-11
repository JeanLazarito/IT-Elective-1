<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with('course');

        // Search by ID, name or course code
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('student_id', 'like', "%$q%")
                  ->orWhere('full_name', 'like', "%$q%")
                  ->orWhereHas('course', fn ($c) => $c->where('code', 'like', "%$q%"));
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Sort
        match ($request->sort) {
            'az' => $query->orderBy('full_name'),
            'za' => $query->orderByDesc('full_name'),
            default => $query->orderByDesc('id'),
        };

        return view('students.index', [
            'students' => $query->paginate(10)->withQueryString(),
            'courses' => Course::orderBy('code')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        }

        Student::create($data);

        return redirect('/students')->with('success', 'Student added.');
    }

    public function edit(Student $student)
    {
        return view('students.edit', [
            'student' => $student,
            'courses' => Course::orderBy('code')->get(),
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate($this->rules($student));

        if ($request->hasFile('photo')) {
            if ($student->photo) {
                Storage::disk('public')->delete($student->photo);
            }
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        }

        $student->update($data);

        return redirect('/students')->with('success', 'Student updated.');
    }

    public function destroy(Student $student)
    {
        if ($student->photo) {
            Storage::disk('public')->delete($student->photo);
        }
        $student->delete(); // enrollments are removed by the foreign key cascade

        return redirect('/students')->with('success', 'Student deleted.');
    }

    private function rules(?Student $student = null): array
    {
        return [
            'student_id' => ['required', 'digits_between:1,20', Rule::unique('students', 'student_id')->ignore($student?->id)],
            'full_name' => 'required|string|max:100',
            'course_id' => 'required|exists:courses,id',
            'year' => 'required|integer|between:1,5',
            'section' => ['required', 'regex:/^[A-Z]$/'],
            'status' => ['required', Rule::in(Student::STATUSES)],
            'photo' => 'nullable|image|max:2048',
        ];
    }
}
