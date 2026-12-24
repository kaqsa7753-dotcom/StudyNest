<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Traits\ApiResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CourseApiController extends Controller
{
    use ApiResponse;
    use AuthorizesRequests;

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = Course::query()->with('instructor:id,name')->withCount('lessons')->orderBy('id');

        if (! $user || $user->role === 'student') {
            $query->published();
        } elseif ($user->role === 'instructor') {
            $query->where(function ($q) use ($user): void {
                $q->where('is_published', true)
                    ->orWhere('instructor_id', $user->id);
            });
        }

        return $this->successResponse($query->get(), 'Courses retrieved successfully.');
    }

    public function show(Request $request, string $slug): JsonResponse
    {
        $course = Course::with(['instructor:id,name', 'lessons:id,course_id,title,position'])
            ->where('slug', $slug)
            ->first();

        if (! $course) {
            return $this->errorResponse('Course not found.', 404);
        }

        $user = $request->user();
        if (! $course->is_published && (! $user || ($user->role !== 'admin' && $user->id !== $course->instructor_id))) {
            return $this->errorResponse('Course not found.', 404);
        }

        return $this->successResponse($course, 'Course retrieved successfully.');
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Course::class);

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:100'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string', 'max:100'],
            'level' => ['required', 'string', 'max:50'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        $course = Course::create([
            ...$validated,
            'slug' => $this->generateUniqueSlug($validated['title']),
            'instructor_id' => $request->user()->id,
            'is_published' => false,
        ]);

        return $this->successResponse($course, 'Course created successfully.', 201);
    }

    public function update(Request $request, Course $course): JsonResponse
    {
        $this->authorize('update', $course);

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'min:5', 'max:100'],
            'description' => ['sometimes', 'required', 'string'],
            'category' => ['sometimes', 'required', 'string', 'max:100'],
            'level' => ['sometimes', 'required', 'string', 'max:50'],
            'price' => ['sometimes', 'required', 'numeric', 'min:0'],
        ]);

        $course->update($validated);

        return $this->successResponse($course->fresh(), 'Course updated successfully.');
    }

    public function destroy(Course $course): JsonResponse
    {
        $this->authorize('delete', $course);

        $course->delete();

        return $this->successResponse(null, 'Course deleted successfully.');
    }

    public function publish(Course $course): JsonResponse
    {
        $this->authorize('publish', $course);

        $course->update(['is_published' => true]);

        return $this->successResponse($course->fresh(), 'Course published successfully.');
    }

    public function unpublish(Course $course): JsonResponse
    {
        $this->authorize('publish', $course);

        $course->update(['is_published' => false]);

        return $this->successResponse($course->fresh(), 'Course unpublished successfully.');
    }

    private function generateUniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 1;

        while (Course::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
