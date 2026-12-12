<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Subject::with('course');

        if ($request->filled('q')) {
            $query->where(fn ($w) => $w->where('code', 'like', "%{$request->q}%")->orWhere('title', 'like', "%{$request->q}%"));
        }
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        return view('subjects.index', [
            'subjects' => $query->orderBy('code', $request->sort === 'za' ? 'desc' : 'asc')->paginate(10)->withQueryString(),
            'courses' => Course::forDropdown(),
        ]);
    }

    public function store(Request $request)
    {
        Subject::create($request->validate($this->rules()));

        return redirect('/subjects')->with('success', 'Subject added.');
    }

    public function edit(Subject $subject)
    {
        return view('subjects.edit', ['subject' => $subject, 'courses' => Course::forDropdown()]);
    }

    public function update(Request $request, Subject $subject)
    {
        $subject->update($request->validate($this->rules($subject)));

        return redirect('/subjects')->with('success', 'Subject updated.');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();

        return redirect('/subjects')->with('success', 'Subject deleted.');
    }

    private function rules(?Subject $subject = null): array
    {
        return [
            'code' => ['required', 'string', 'max:15', Rule::unique('subjects', 'code')->ignore($subject?->id)],
            'title' => 'required|string|max:120',
            'units' => 'required|integer|between:1,6',
            'course_id' => 'nullable|exists:courses,id',
        ];
    }
}
