<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->string('school_year', 9);       // e.g. 2026-2027
            $table->string('semester', 6);          // 1st | 2nd | Summer
            $table->decimal('grade', 3, 2)->nullable(); // 1.00 (best) to 5.00 (failed)
            $table->timestamps();

            // A student cannot enroll in the same subject twice in the same term
            $table->unique(['student_id', 'subject_id', 'school_year', 'semester']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
