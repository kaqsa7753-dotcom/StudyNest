<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonCompletion;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LessonPlayerController extends Controller
{
    public function show(Request $request, string $slug, Lesson $lesson): View
    {
        $course = Course::with([
            'instructor:id,name',
            'lessons' => fn ($q) => $q->orderBy('position'),
        ])->where('slug', $slug)->firstOrFail();

        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        $user = $request->user();
        $this->authorizeLessonAccess($user, $course);

        $lessons = $course->lessons;
        $currentIndex = $lessons->search(fn (Lesson $item): bool => $item->id === $lesson->id);

        $previousLesson = $currentIndex !== false && $currentIndex > 0
            ? $lessons->get($currentIndex - 1)
            : null;
        $nextLesson = $currentIndex !== false && $currentIndex < ($lessons->count() - 1)
            ? $lessons->get($currentIndex + 1)
            : null;

        $completedLessonIds = LessonCompletion::where('student_id', $user->id)
            ->whereIn('lesson_id', $lessons->pluck('id'))
            ->pluck('lesson_id')
            ->all();

        $totalLessons = $lessons->count();
        $completedCount = count($completedLessonIds);
        $progressPercentage = $totalLessons > 0
            ? (int) round(($completedCount / $totalLessons) * 100)
            : 0;

        return view('lessons.show', [
            'course' => $course,
            'lesson' => $lesson,
            'previousLesson' => $previousLesson,
            'nextLesson' => $nextLesson,
            'isCompleted' => in_array($lesson->id, $completedLessonIds, true),
            'completedCount' => $completedCount,
            'totalLessons' => $totalLessons,
            'progressPercentage' => $progressPercentage,
        ]);
    }

    public function complete(Request $request, string $slug, Lesson $lesson): RedirectResponse
    {
        $course = Course::where('slug', $slug)->firstOrFail();

        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        $user = $request->user();
        $this->authorizeLessonAccess($user, $course);

        LessonCompletion::firstOrCreate(
            [
                'student_id' => $user->id,
                'lesson_id' => $lesson->id,
            ],
            [
                'completed_at' => now(),
            ]
        );

        $this->recalculateEnrollmentProgress($user->id, $course);

        return back()->with('status', 'Lesson marked as complete.');
    }

    public function incomplete(Request $request, string $slug, Lesson $lesson): RedirectResponse
    {
        $course = Course::where('slug', $slug)->firstOrFail();

        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        $user = $request->user();
        $this->authorizeLessonAccess($user, $course);

        LessonCompletion::where('student_id', $user->id)
            ->where('lesson_id', $lesson->id)
            ->delete();

        $this->recalculateEnrollmentProgress($user->id, $course);

        return back()->with('status', 'Lesson marked as incomplete.');
    }

    private function authorizeLessonAccess($user, Course $course): void
    {
        $isOwnerOrAdmin = $user->role === 'admin'
            || ($user->role === 'instructor' && $user->id === $course->instructor_id);

        if (! $course->is_published && ! $isOwnerOrAdmin) {
            abort(404);
        }

        if ($isOwnerOrAdmin) {
            return;
        }

        if ($user->role === 'instructor') {
            abort(403, 'You do not have permission to access another instructor\'s course.');
        }

        $isEnrolled = Enrollment::where('student_id', $user->id)
            ->where('course_id', $course->id)
            ->exists();

        if (! $isEnrolled) {
            abort(403, 'Please enrol in this course to access lesson content.');
        }
    }

    private function recalculateEnrollmentProgress(int $studentId, Course $course): void
    {
        $lessonIds = $course->lessons()->pluck('id');
        $totalLessons = $lessonIds->count();

        $percentage = 0;
        if ($totalLessons > 0) {
            $completed = LessonCompletion::where('student_id', $studentId)
                ->whereIn('lesson_id', $lessonIds)
                ->count();
            $percentage = (int) round(($completed / $totalLessons) * 100);
        }

        Enrollment::where('student_id', $studentId)
            ->where('course_id', $course->id)
            ->update(['progress_percentage' => $percentage]);
    }
}
