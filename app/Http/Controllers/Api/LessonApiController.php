<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Traits\ApiResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LessonApiController extends Controller
{
    use ApiResponse;
    use AuthorizesRequests;

    public function store(Request $request, Course $course): JsonResponse
    {
        $this->authorize('update', $course);

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:150'],
            'content' => ['required', 'string'],
            'video_url' => ['nullable', 'url', 'max:255'],
            'position' => ['nullable', 'integer', 'min:1'],
        ]);

        $nextPosition = ($course->lessons()->max('position') ?? 0) + 1;

        $lesson = $course->lessons()->create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'video_url' => $validated['video_url'] ?? null,
            'position' => $validated['position'] ?? $nextPosition,
        ]);

        return $this->successResponse($lesson, 'Lesson created successfully.', 201);
    }

    public function update(Request $request, Course $course, Lesson $lesson): JsonResponse
    {
        $this->authorize('update', $course);

        if ($lesson->course_id !== $course->id) {
            return $this->errorResponse('Lesson not found for this course.', 404);
        }

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'min:3', 'max:150'],
            'content' => ['sometimes', 'required', 'string'],
            'video_url' => ['nullable', 'url', 'max:255'],
            'position' => ['sometimes', 'required', 'integer', 'min:1'],
        ]);

        $lesson->update($validated);

        return $this->successResponse($lesson->fresh(), 'Lesson updated successfully.');
    }

    public function destroy(Course $course, Lesson $lesson): JsonResponse
    {
        $this->authorize('update', $course);

        if ($lesson->course_id !== $course->id) {
            return $this->errorResponse('Lesson not found for this course.', 404);
        }

        $lesson->delete();

        return $this->successResponse(null, 'Lesson deleted successfully.');
    }

    public function reorder(Request $request, Course $course): JsonResponse
    {
        $this->authorize('update', $course);

        $validated = $request->validate([
            'order' => ['required', 'array', 'min:1'],
            'order.*' => ['required', 'integer'],
        ]);

        foreach ($validated['order'] as $index => $lessonId) {
            Lesson::where('id', $lessonId)
                ->where('course_id', $course->id)
                ->update(['position' => $index + 1]);
        }

        return $this->successResponse(
            $course->lessons()->get(),
            'Lessons reordered successfully.'
        );
    }
}
