<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\LessonCompletion;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function show(Request $request, string $slug): View
    {
        $course = Course::with([
            'instructor:id,name',
            'lessons' => fn ($q) => $q->orderBy('position'),
        ])->where('slug', $slug)->first();

        if (! $course) {
            abort(404);
        }

        $user = $request->user();
        $canViewDraft = $user && ($user->role === 'admin' || $user->id === $course->instructor_id);

        if (! $course->is_published && ! $canViewDraft) {
            abort(404);
        }

        $isEnrolled = $user
            ? $course->students()->where('users.id', $user->id)->exists()
            : false;

        $completedLessonIds = $user && ($isEnrolled || $canViewDraft)
            ? LessonCompletion::where('student_id', $user->id)
                ->whereIn('lesson_id', $course->lessons->pluck('id'))
                ->pluck('lesson_id')
                ->all()
            : [];

        $totalLessons = $course->lessons->count();
        $completedCount = count($completedLessonIds);
        $progressPercentage = $totalLessons > 0
            ? (int) round(($completedCount / $totalLessons) * 100)
            : 0;

        $nextLesson = $course->lessons->first(fn ($l) => ! in_array($l->id, $completedLessonIds, true))
            ?? $course->lessons->first();

        return view('courses.show', [
            'course' => $course,
            'isEnrolled' => $isEnrolled || $canViewDraft,
            'canEnrol' => $user && $user->role === 'student' && ! $isEnrolled,
            'completedLessonIds' => $completedLessonIds,
            'progressPercentage' => $progressPercentage,
            'nextLesson' => $nextLesson,
        ]);
    }
}
