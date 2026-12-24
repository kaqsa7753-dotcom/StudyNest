<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InstructorCourseController extends Controller
{
    use AuthorizesRequests;

    public function create(): View
    {
        $this->authorize('create', Course::class);

        return view('instructor.courses.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Course::class);

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:100'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string', 'max:100'],
            'level' => ['required', 'string', 'max:50'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        $base = Str::slug($validated['title']);
        $slug = $base;
        $i = 1;
        while (Course::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        $course = Course::create([
            ...$validated,
            'slug' => $slug,
            'instructor_id' => $request->user()->id,
            'is_published' => false,
        ]);

        return redirect()
            ->route('instructor.courses.edit', $course)
            ->with('status', 'Course created as draft.');
    }

    public function edit(Course $course): View
    {
        $this->authorize('update', $course);

        $course->load(['lessons' => fn ($q) => $q->orderBy('position')]);

        return view('instructor.courses.edit', [
            'course' => $course,
        ]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $this->authorize('update', $course);

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:100'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string', 'max:100'],
            'level' => ['required', 'string', 'max:50'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        $course->update($validated);

        return redirect()
            ->route('instructor.courses.edit', $course)
            ->with('status', 'Course updated successfully.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $this->authorize('delete', $course);

        $course->delete();

        return redirect()
            ->route('instructor.courses')
            ->with('status', 'Course deleted.');
    }

    public function publish(Course $course): RedirectResponse
    {
        $this->authorize('publish', $course);
        $course->update(['is_published' => true]);

        return back()->with('status', 'Course published.');
    }

    public function unpublish(Course $course): RedirectResponse
    {
        $this->authorize('publish', $course);
        $course->update(['is_published' => false]);

        return back()->with('status', 'Course unpublished.');
    }

    public function storeLesson(Request $request, Course $course): RedirectResponse
    {
        $this->authorize('update', $course);

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:150'],
            'content' => ['required', 'string'],
            'video_url' => ['nullable', 'url', 'max:255'],
            'position' => ['nullable', 'integer', 'min:1'],
        ]);

        $nextPos = ($course->lessons()->max('position') ?? 0) + 1;

        $course->lessons()->create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'video_url' => $validated['video_url'] ?? null,
            'position' => $validated['position'] ?? $nextPos,
        ]);

        return back()->with('status', 'Lesson added.');
    }

    public function updateLesson(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        $this->authorize('update', $course);

        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:150'],
            'content' => ['required', 'string'],
            'video_url' => ['nullable', 'url', 'max:255'],
            'position' => ['required', 'integer', 'min:1'],
        ]);

        $lesson->update($validated);

        return back()->with('status', 'Lesson updated.');
    }

    public function destroyLesson(Course $course, Lesson $lesson): RedirectResponse
    {
        $this->authorize('update', $course);

        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        $lesson->delete();

        return back()->with('status', 'Lesson deleted.');
    }
}
