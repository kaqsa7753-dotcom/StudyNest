<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $courses = $user->role === 'instructor'
            ? $user->courses()->withCount('lessons')->orderBy('id')->get()
            : collect();

        $enrolledCourses = $user->role === 'student'
            ? $user->enrolledCourses()->with('instructor:id,name')->get()
            : collect();

        $adminStats = $user->role === 'admin'
            ? [
                'users' => User::count(),
                'courses' => Course::count(),
                'enrollments' => Enrollment::count(),
            ]
            : [];

        return view('dashboard', [
            'user' => $user,
            'courses' => $courses,
            'enrolledCourses' => $enrolledCourses,
            'adminStats' => $adminStats,
        ]);
    }

    public function instructorCourses(Request $request): View
    {
        $courses = $request->user()
            ->courses()
            ->withCount('lessons')
            ->orderBy('id')
            ->get();

        return view('instructor.courses', [
            'user' => $request->user(),
            'courses' => $courses,
        ]);
    }

    public function studentLearning(Request $request): View
    {
        $enrolledCourses = $request->user()
            ->enrolledCourses()
            ->with('instructor:id,name')
            ->get();

        return view('student.learning', [
            'user' => $request->user(),
            'enrolledCourses' => $enrolledCourses,
        ]);
    }

    public function adminPanel(Request $request): View
    {
        return view('admin.index', [
            'user' => $request->user(),
            'stats' => [
                'users' => User::count(),
                'courses' => Course::count(),
                'enrollments' => Enrollment::count(),
            ],
        ]);
    }
}
