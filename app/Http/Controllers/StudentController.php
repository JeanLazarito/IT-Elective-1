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

        // Sort by the column picked in the table heading; newest first by default
        $query->orderByDesc('id');
        $this->applySort($query, $request, [
            'student_id' => 'student_id',
            'name' => 'full_name',
            'course' => '(SELECT code FROM courses WHERE courses.id = students.course_id)',
            'year' => 'year',
            'status' => 'status',
            'joined' => 'created_at',
        ]);

        return view('students.index', [
            'students' => $query->paginate(10)->withQueryString(),
            'courses' => Course::forDropdown(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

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
            'courses' => Course::forDropdown(),
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate($this->rules($student), $this->messages());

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
            'student_id' => ['required', 'digits:8', Rule::unique('students', 'student_id')->ignore($student?->id)],
            'last_name' => 'required|string|max:50',
            'first_name' => 'required|string|max:50',
            'middle_name' => 'nullable|string|max:50',
            'gender' => ['required', Rule::in(Student::GENDERS)],
            'birth_date' => 'required|date|before:today|after:1900-01-01',
            'contact_number' => ['required', 'regex:/^(09|\+639)\d{9}$/'],
            'email' => ['required', 'email', 'max:100', Rule::unique('students', 'email')->ignore($student?->id)],
            'course_id' => ['required', 'exists:courses,id', function ($attribute, $value, $fail) use ($student) {
                $course = Course::find($value);
                // A student who stays in their current course never counts against the limit
                if ($course && $student?->course_id != $value && $course->isFull($student?->id)) {
                    $fail("{$course->code} is full ({$course->capacity} students).");
                }
            }],
            'year' => 'required|integer|between:1,5',
            'section' => ['required', 'regex:/^[A-Z]$/'],
            'status' => ['required', Rule::in(Student::STATUSES)],
            'photo' => 'nullable|image|max:2048',
        ];
    }

    private function messages(): array
    {
        return [
            'contact_number.regex' => 'The contact number must look like 09171234567 or +639171234567.',
            'birth_date.before' => 'The date of birth must be in the past.',
        ];
    }

    /** Delete every ticked student (admin). Same photo clean-up as destroy(). */
    public function bulkDestroy(Request $request)
    {
        $students = Student::whereIn('id', $this->ids($request))->get();
        foreach ($students as $student) {
            if ($student->photo) {
                Storage::disk('public')->delete($student->photo);
            }
            $student->delete();
        }

        return back()->with('success', $students->count().' student(s) deleted.');
    }

    private function ids(Request $request): array
    {
        return array_values(array_filter((array) $request->input('ids', []), 'is_numeric'));
    }
}
