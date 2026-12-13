<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\MyRecordsController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

// Guests only
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register']);
});

// Any signed-in user
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/password', [AuthController::class, 'showPassword']);
    Route::post('/password', [AuthController::class, 'updatePassword']);
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Students only
    Route::get('/my-records', [MyRecordsController::class, 'index'])->middleware('role:student');

    // Admin and staff
    Route::middleware('role:admin,staff')->group(function () {
        Route::resource('students', StudentController::class)->only(['index', 'store', 'edit', 'update']);
        Route::resource('courses', CourseController::class)->only(['index', 'store', 'edit', 'update']);
        Route::resource('subjects', SubjectController::class)->only(['index', 'store', 'edit', 'update']);
        Route::get('/enrollments', [EnrollmentController::class, 'index']);
        Route::post('/enrollments', [EnrollmentController::class, 'store']);
        Route::get('/grades', [GradeController::class, 'index']);
        Route::put('/grades/{enrollment}', [GradeController::class, 'update']);
        Route::get('/reports', [ReportController::class, 'index']);
        Route::get('/reports/students.csv', [ReportController::class, 'csv']);
        Route::get('/reports/grades/{student}', [ReportController::class, 'grades']);
    });

    // Admin only: deleting records and managing user accounts
    Route::middleware('role:admin')->group(function () {
        Route::post('/students/bulk-delete', [StudentController::class, 'bulkDestroy']);
        Route::post('/courses/bulk-delete', [CourseController::class, 'bulkDestroy']);
        Route::post('/subjects/bulk-delete', [SubjectController::class, 'bulkDestroy']);
        Route::post('/enrollments/bulk-delete', [EnrollmentController::class, 'bulkDestroy']);
        Route::post('/users/bulk-delete', [UserController::class, 'bulkDestroy']);
        Route::delete('/students/{student}', [StudentController::class, 'destroy']);
        Route::delete('/courses/{course}', [CourseController::class, 'destroy']);
        Route::delete('/subjects/{subject}', [SubjectController::class, 'destroy']);
        Route::delete('/enrollments/{enrollment}', [EnrollmentController::class, 'destroy']);
        Route::resource('users', UserController::class)->only(['index', 'store', 'edit', 'update', 'destroy']);
    });
});
