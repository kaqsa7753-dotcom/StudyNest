<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::middleware(['auth', 'no-cache'])->group(function (): void {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/instructor/courses', [DashboardController::class, 'instructorCourses'])
        ->middleware('role:instructor,admin')
        ->name('instructor.courses');

    Route::get('/student/learning', [DashboardController::class, 'studentLearning'])
        ->middleware('role:student,admin')
        ->name('student.learning');

    Route::get('/admin', [DashboardController::class, 'adminPanel'])
        ->middleware('role:admin')
        ->name('admin.index');
});
