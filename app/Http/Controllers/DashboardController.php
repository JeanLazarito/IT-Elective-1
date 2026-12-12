<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        if ($user->isStudent()) {
            return redirect('/my-records');
        }

        // Query Builder: simple counts for the stat cards
        $stats = [
            'Students' => DB::table('students')->count(),
            'Currently enrolled' => DB::table('students')->where('status', 'Enrolled')->count(),
            'Courses' => DB::table('courses')->count(),
            'Subjects' => DB::table('subjects')->count(),
            'Enrollment records' => DB::table('enrollments')->count(),
            'Grades not yet posted' => DB::table('enrollments')->whereNull('grade')->count(),
        ];

        // Query Builder: students per course
        $byCourse = DB::table('courses')
            ->leftJoin('students', 'students.course_id', '=', 'courses.id')
            ->select('courses.code', 'courses.name', DB::raw('COUNT(students.id) as total'))
            ->groupBy('courses.id', 'courses.code', 'courses.name')
            ->get();

        // Eloquent: latest activity
        $recent = Student::with('course')->latest()->take(5)->get();

        return view('dashboard', compact('stats', 'byCourse', 'recent'));
    }
}
