<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\LessonCompletion;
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
            ? $user->enrolledCourses()->with(['instructor:id,name', 'lessons' => fn ($q) => $q->orderBy('position')])->get()
            : collect();

        $studentStats = $user->role === 'student'
            ? $this->buildStudentLearningData($user, $enrolledCourses)
            : ['total_enrolled' => 0, 'total_completed_lessons' => 0, 'average_progress' => 0];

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
            'studentStats' => $studentStats,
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
        $user = $request->user();
        $enrolledCourses = $user
            ->enrolledCourses()
            ->with(['instructor:id,name', 'lessons' => fn ($q) => $q->orderBy('position')])
            ->get();

        $studentStats = $this->buildStudentLearningData($user, $enrolledCourses);

        return view('student.learning', [
            'user' => $user,
            'enrolledCourses' => $enrolledCourses,
            'studentStats' => $studentStats,
        ]);
    }

    private function buildStudentLearningData(User $user, $enrolledCourses): array
    {
        $completedIds = LessonCompletion::where('student_id', $user->id)
            ->pluck('lesson_id')
            ->flip();

        $totalCompleted = 0;

        foreach ($enrolledCourses as $course) {
            $lessons = $course->lessons;
            $totalLessons = $lessons->count();
            $completedInCourse = $lessons->filter(fn ($l) => $completedIds->has($l->id))->count();
            $progress = $totalLessons > 0 ? (int) round(($completedInCourse / $totalLessons) * 100) : 0;
            $nextLesson = $lessons->first(fn ($l) => ! $completedIds->has($l->id)) ?? $lessons->first();

            $course->setAttribute('total_lessons_count', $totalLessons);
            $course->setAttribute('completed_lessons_count', $completedInCourse);
            $course->setAttribute('computed_progress', $progress);
            $course->setAttribute('next_lesson', $nextLesson);

            $totalCompleted += $completedInCourse;
        }

        return [
            'total_enrolled' => $enrolledCourses->count(),
            'total_completed_lessons' => $totalCompleted,
            'average_progress' => $enrolledCourses->isNotEmpty()
                ? (int) round($enrolledCourses->avg('computed_progress'))
                : 0,
        ];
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
