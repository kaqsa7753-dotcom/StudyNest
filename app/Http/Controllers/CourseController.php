<?php

namespace App\Http\Controllers;

use App\Models\Course;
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

        return view('courses.show', [
            'course' => $course,
            'isEnrolled' => $isEnrolled || $canViewDraft,
        ]);
    }
}
