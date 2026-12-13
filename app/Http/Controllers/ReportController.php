<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        return view('reports.index', [
            'students' => $this->filtered($request)->get(),
            'courses' => Course::orderBy('code')->get(),
        ]);
    }

    // Downloads the same filtered list as a CSV file (opens in Excel)
    public function csv(Request $request)
    {
        $students = $this->filtered($request)->get();

        return response()->streamDownload(function () use ($students) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Student ID', 'Full name', 'Course', 'Year', 'Section', 'Status']);
            foreach ($students as $s) {
                fputcsv($out, [$s->student_id, $s->full_name, $s->course->code, $s->year, $s->section, $s->status]);
            }
            fclose($out);
        }, 'students-report.csv', ['Content-Type' => 'text/csv']);
    }

    // Printable grade report for one student
    public function grades(Student $student)
    {
        $student->load('course', 'enrollments.subject');

        return view('reports.grades', ['student' => $student, 'gpa' => $student->gpa()]);
    }

    private function filtered(Request $request)
    {
        $query = Student::with('course')->orderBy('full_name');

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('ids')) {
            $query->whereIn('id', array_filter((array) $request->input('ids'), 'is_numeric'));
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn ($w) => $w->where('full_name', 'like', "%$q%")->orWhere('student_id', 'like', "%$q%"));
        }
        return $this->applySort($query, $request, [
            'student_id' => 'student_id',
            'name' => 'full_name',
            'course' => '(SELECT code FROM courses WHERE courses.id = students.course_id)',
            'year' => 'year',
            'status' => 'status',
        ], 'name');
    }
}
