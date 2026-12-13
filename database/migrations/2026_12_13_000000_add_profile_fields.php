<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Separate name parts and contact details for students, a seat limit for courses,
// and a job title (designation) for admin and staff accounts.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('last_name', 50)->nullable()->after('student_id');
            $table->string('first_name', 50)->nullable()->after('last_name');
            $table->string('middle_name', 50)->nullable()->after('first_name');
            $table->string('gender', 10)->nullable()->after('full_name');
            $table->date('birth_date')->nullable()->after('gender');
            $table->string('contact_number', 13)->nullable()->after('birth_date');
            $table->string('email', 100)->nullable()->unique()->after('contact_number');
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->unsignedSmallInteger('capacity')->default(50)->after('name');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('designation', 60)->nullable()->after('role');
        });

        // Students added before this change only have a full name: split it so the edit form is filled in.
        foreach (DB::table('students')->whereNull('last_name')->get(['id', 'full_name']) as $s) {
            $parts = preg_split('/\s+/', trim($s->full_name));
            $last = count($parts) > 1 ? array_pop($parts) : '';
            DB::table('students')->where('id', $s->id)->update([
                'first_name' => implode(' ', $parts),
                'last_name' => $last,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropUnique(['email']);
            $table->dropColumn(['last_name', 'first_name', 'middle_name', 'gender', 'birth_date', 'contact_number', 'email']);
        });
        Schema::table('courses', fn (Blueprint $table) => $table->dropColumn('capacity'));
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('designation'));
    }
};
