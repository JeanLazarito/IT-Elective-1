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
        User::create(['name' => 'System Admin', 'email' => 'admin@sims.test', 'password' => 'password', 'role' => 'admin', 'designation' => 'System Administrator']);
        User::create(['name' => 'Registrar Staff', 'email' => 'staff@sims.test', 'password' => 'password', 'role' => 'staff', 'designation' => 'Registrar']);
        $studentUser = User::create(['name' => 'Juan Dela Cruz', 'email' => 'student@sims.test', 'password' => 'password', 'role' => 'student']);

        // The migrations already add the eight programs; this only fills in any that are missing
        foreach (Course::CHOICES as $code => $name) {
            Course::firstOrCreate(['code' => $code], ['name' => $name, 'capacity' => 50]);
        }
        $bsit = Course::where('code', 'BSIT')->first();
        $bscrim = Course::where('code', 'BSCrim')->first();

        $web = Subject::create(['code' => 'IT101', 'title' => 'Web Programming', 'units' => 3, 'course_id' => $bsit->id]);
        $db = Subject::create(['code' => 'IT102', 'title' => 'Database Management', 'units' => 3, 'course_id' => $bsit->id]);
        Subject::create(['code' => 'CRIM101', 'title' => 'Introduction to Criminology', 'units' => 3, 'course_id' => $bscrim->id]);

        // full_name is filled in from the name parts when a student is saved
        $juan = Student::create(['student_id' => '20240001', 'last_name' => 'Dela Cruz', 'first_name' => 'Juan', 'middle_name' => 'Santos',
            'gender' => 'Male', 'birth_date' => '2005-03-14', 'contact_number' => '09171234567', 'email' => 'juan.delacruz@sims.test',
            'course_id' => $bsit->id, 'year' => 2, 'section' => 'A', 'status' => 'Enrolled', 'user_id' => $studentUser->id]);
        Student::create(['student_id' => '20240002', 'last_name' => 'Santos', 'first_name' => 'Maria', 'middle_name' => 'Reyes',
            'gender' => 'Female', 'birth_date' => '2004-07-02', 'contact_number' => '09181234567', 'email' => 'maria.santos@sims.test',
            'course_id' => $bscrim->id, 'year' => 3, 'section' => 'B', 'status' => 'Enrolled']);
        Student::create(['student_id' => '20240003', 'last_name' => 'Reyes', 'first_name' => 'Pedro', 'middle_name' => null,
            'gender' => 'Male', 'birth_date' => '2003-11-23', 'contact_number' => '09191234567', 'email' => 'pedro.reyes@sims.test',
            'course_id' => $bsit->id, 'year' => 4, 'section' => 'A', 'status' => 'Graduated']);

        Enrollment::create(['student_id' => $juan->id, 'subject_id' => $web->id, 'school_year' => '2026-2027', 'semester' => '1st', 'grade' => 1.75]);
        Enrollment::create(['student_id' => $juan->id, 'subject_id' => $db->id, 'school_year' => '2026-2027', 'semester' => '1st']);
    }
}
