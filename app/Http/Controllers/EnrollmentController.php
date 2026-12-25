<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EnrollmentController extends Controller
{
    public function store(Request $request, string $slug): RedirectResponse
    {
        $course = Course::where('slug', $slug)->firstOrFail();

        if (! $course->is_published) {
            abort(404);
        }

        $user = $request->user();

        $alreadyEnrolled = Enrollment::where('student_id', $user->id)
            ->where('course_id', $course->id)
            ->exists();

        if ($alreadyEnrolled) {
            return redirect()
                ->route('courses.show', $course->slug)
                ->with('status', 'You are already enrolled in this course.');
        }

        DB::transaction(function () use ($user, $course): void {
            Enrollment::create([
                'student_id' => $user->id,
                'course_id' => $course->id,
                'enrolled_at' => now(),
                'progress_percentage' => 0,
            ]);
        });

        return redirect()
            ->route('courses.show', $course->slug)
            ->with('status', 'Enrolled successfully! You can now start learning.');
    }
}
