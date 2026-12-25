<?php

use App\Http\Controllers\Api\CourseApiController;
use App\Http\Controllers\Api\LessonApiController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InstructorCourseController;
use App\Http\Controllers\LessonPlayerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/courses/{slug}', [CourseController::class, 'show'])->name('courses.show');

Route::middleware('guest')->group(function (): void {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::middleware(['auth', 'no-cache'])->group(function (): void {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:instructor,admin')->group(function (): void {
        Route::get('/instructor/courses', [DashboardController::class, 'instructorCourses'])->name('instructor.courses');
        Route::get('/instructor/courses/create', [InstructorCourseController::class, 'create'])->name('instructor.courses.create');
        Route::post('/instructor/courses', [InstructorCourseController::class, 'store'])->name('instructor.courses.store');
        Route::get('/instructor/courses/{course}/edit', [InstructorCourseController::class, 'edit'])->name('instructor.courses.edit');
        Route::put('/instructor/courses/{course}', [InstructorCourseController::class, 'update'])->name('instructor.courses.update');
        Route::delete('/instructor/courses/{course}', [InstructorCourseController::class, 'destroy'])->name('instructor.courses.destroy');
        Route::patch('/instructor/courses/{course}/publish', [InstructorCourseController::class, 'publish'])->name('instructor.courses.publish');
        Route::patch('/instructor/courses/{course}/unpublish', [InstructorCourseController::class, 'unpublish'])->name('instructor.courses.unpublish');

        Route::post('/instructor/courses/{course}/lessons', [InstructorCourseController::class, 'storeLesson'])->name('instructor.lessons.store');
        Route::put('/instructor/courses/{course}/lessons/{lesson}', [InstructorCourseController::class, 'updateLesson'])->name('instructor.lessons.update');
        Route::delete('/instructor/courses/{course}/lessons/{lesson}', [InstructorCourseController::class, 'destroyLesson'])->name('instructor.lessons.destroy');
    });

    Route::get('/student/learning', [DashboardController::class, 'studentLearning'])
        ->middleware('role:student,admin')
        ->name('student.learning');

    Route::post('/courses/{slug}/enrol', [EnrollmentController::class, 'store'])
        ->middleware('role:student,admin')
        ->name('courses.enrol');

    Route::get('/courses/{slug}/lessons/{lesson}', [LessonPlayerController::class, 'show'])
        ->name('lessons.show');
    Route::post('/courses/{slug}/lessons/{lesson}/complete', [LessonPlayerController::class, 'complete'])
        ->name('lessons.complete');
    Route::delete('/courses/{slug}/lessons/{lesson}/complete', [LessonPlayerController::class, 'incomplete'])
        ->name('lessons.incomplete');

    Route::get('/admin', [DashboardController::class, 'adminPanel'])
        ->middleware('role:admin')
        ->name('admin.index');
});

// Day 3 Course & Lesson Management JSON API
Route::prefix('api/v1')->group(function (): void {
    Route::get('/courses', [CourseApiController::class, 'index']);
    Route::get('/courses/{slug}', [CourseApiController::class, 'show']);

    Route::middleware('auth')->group(function (): void {
        Route::post('/courses', [CourseApiController::class, 'store']);
        Route::put('/courses/{course}', [CourseApiController::class, 'update']);
        Route::delete('/courses/{course}', [CourseApiController::class, 'destroy']);
        Route::patch('/courses/{course}/publish', [CourseApiController::class, 'publish']);
        Route::patch('/courses/{course}/unpublish', [CourseApiController::class, 'unpublish']);

        Route::post('/courses/{course}/lessons', [LessonApiController::class, 'store']);
        Route::put('/courses/{course}/lessons/{lesson}', [LessonApiController::class, 'update']);
        Route::delete('/courses/{course}/lessons/{lesson}', [LessonApiController::class, 'destroy']);
        Route::patch('/courses/{course}/lessons/reorder', [LessonApiController::class, 'reorder']);
    });
});
