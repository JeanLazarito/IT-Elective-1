<?php

use App\Models\Course;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Adds the eight programs offered by the school to databases that were seeded earlier.
return new class extends Migration
{
    public function up(): void
    {
        foreach (Course::CHOICES as $code => $name) {
            DB::table('courses')->updateOrInsert(
                ['code' => $code],
                ['name' => $name, 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }

    public function down(): void
    {
        // Courses may already hold students, so nothing is removed on rollback.
    }
};
