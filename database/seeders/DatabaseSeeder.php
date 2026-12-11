<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Demo data only. Change these passwords before publishing the site.
    public function run(): void
    {
        User::create(['name' => 'System Admin', 'email' => 'admin@sims.test', 'password' => 'password', 'role' => 'admin']);
        User::create(['name' => 'Registrar Staff', 'email' => 'staff@sims.test', 'password' => 'password', 'role' => 'staff']);
        $studentUser = User::create(['name' => 'Juan Dela Cruz', 'email' => 'student@sims.test', 'password' => 'password', 'role' => 'student']);

        $bsit = Course::create(['code' => 'BSIT', 'name' => 'BS Information Technology']);
        $bscs = Course::create(['code' => 'BSCS', 'name' => 'BS Computer Science']);
        Course::create(['code' => 'BSBA', 'name' => 'BS Business Administration']);

        $web = Subject::create(['code' => 'IT101', 'title' => 'Web Programming', 'units' => 3, 'course_id' => $bsit->id]);
        $db = Subject::create(['code' => 'IT102', 'title' => 'Database Management', 'units' => 3, 'course_id' => $bsit->id]);
        Subject::create(['code' => 'CS101', 'title' => 'Data Structures', 'units' => 3, 'course_id' => $bscs->id]);

        $juan = Student::create(['student_id' => '2024001', 'full_name' => 'Juan Dela Cruz', 'course_id' => $bsit->id,
            'year' => 2, 'section' => 'A', 'status' => 'Enrolled', 'user_id' => $studentUser->id]);
        Student::create(['student_id' => '2024002', 'full_name' => 'Maria Santos', 'course_id' => $bscs->id,
            'year' => 3, 'section' => 'B', 'status' => 'Enrolled']);
        Student::create(['student_id' => '2024003', 'full_name' => 'Pedro Reyes', 'course_id' => $bsit->id,
            'year' => 4, 'section' => 'A', 'status' => 'Graduated']);

        Enrollment::create(['student_id' => $juan->id, 'subject_id' => $web->id, 'school_year' => '2026-2027', 'semester' => '1st', 'grade' => 1.75]);
        Enrollment::create(['student_id' => $juan->id, 'subject_id' => $db->id, 'school_year' => '2026-2027', 'semester' => '1st']);
    }
}
