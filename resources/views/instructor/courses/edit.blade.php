@extends('layouts.app')

@section('title', 'Edit Course — StudyNest')

@section('content')
<div class="container" style="padding: 3rem 1.25rem; max-width: 820px;">
    <a href="{{ route('instructor.courses') }}" style="font-size: 0.9rem; color: var(--primary); font-weight: 600;">&larr; Back to My Courses</a>
    <h1 style="font-size: 1.75rem; font-weight: 800; margin: 0.75rem 0 1.25rem;">Edit: {{ $course->title }}</h1>

    @if (session('status'))
        <div style="background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 0.9rem 1.2rem; border-radius: 10px; margin-bottom: 1.5rem;">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('instructor.courses.update', $course) }}" style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.75rem; display: flex; flex-direction: column; gap: 1rem; margin-bottom: 2.5rem;">
        @csrf @method('PUT')

        <div>
            <label for="title" style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.35rem;">Course Title (5–100 chars)</label>
            <input id="title" type="text" name="title" value="{{ old('title', $course->title) }}" required style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid var(--border); border-radius: 8px;">
            @error('title') <p style="color: var(--danger-text); font-size: 0.82rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description" style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.35rem;">Description</label>
            <textarea id="description" name="description" rows="3" required style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid var(--border); border-radius: 8px;">{{ old('description', $course->description) }}</textarea>
            @error('description') <p style="color: var(--danger-text); font-size: 0.82rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
            <div>
                <label for="category" style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.35rem;">Category</label>
                <input id="category" type="text" name="category" value="{{ old('category', $course->category) }}" required style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid var(--border); border-radius: 8px;">
            </div>
            <div>
                <label for="level" style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.35rem;">Level</label>
                <select id="level" name="level" required style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid var(--border); border-radius: 8px;">
                    @foreach (['Beginner', 'Intermediate', 'Advanced'] as $lvl)
                        <option value="{{ $lvl }}" {{ old('level', $course->level) === $lvl ? 'selected' : '' }}>{{ $lvl }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="price" style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.35rem;">Price ($)</label>
                <input id="price" type="number" step="0.01" min="0" name="price" value="{{ old('price', $course->price) }}" required style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid var(--border); border-radius: 8px;">
            </div>
        </div>

        <button type="submit" class="nav-cta" style="border: none; cursor: pointer; padding: 0.75rem 1.25rem; font-size: 0.95rem; align-self: flex-start;">Update Course</button>
    </form>

    <h2 style="font-size: 1.4rem; font-weight: 700; margin-bottom: 1rem;">Lesson Manager</h2>

    @foreach ($course->lessons as $lesson)
        <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 10px; padding: 1rem; margin-bottom: 0.75rem;">
            <form method="POST" action="{{ route('instructor.lessons.update', [$course, $lesson]) }}" style="display: grid; grid-template-columns: 70px 1fr auto; gap: 0.75rem; align-items: center;">
                @csrf @method('PUT')
                <input type="number" min="1" name="position" value="{{ $lesson->position }}" required style="padding: 0.45rem; border: 1px solid var(--border); border-radius: 6px;">
                <div>
                    <input type="text" name="title" value="{{ $lesson->title }}" required style="width: 100%; padding: 0.45rem; border: 1px solid var(--border); border-radius: 6px; margin-bottom: 0.4rem;">
                    <input type="text" name="content" value="{{ $lesson->content }}" required style="width: 100%; padding: 0.45rem; border: 1px solid var(--border); border-radius: 6px;">
                </div>
                <button type="submit" style="background: var(--primary-soft); color: var(--primary); border: none; padding: 0.45rem 0.85rem; border-radius: 6px; font-weight: 600; cursor: pointer;">Save</button>
            </form>
            <form method="POST" action="{{ route('instructor.lessons.destroy', [$course, $lesson]) }}" onsubmit="return confirm('Delete this lesson?');" style="margin-top: 0.5rem;">
                @csrf @method('DELETE')
                <button type="submit" style="background: var(--danger-bg); color: var(--danger-text); border: none; padding: 0.3rem 0.7rem; border-radius: 6px; font-size: 0.8rem; font-weight: 600; cursor: pointer;">Delete Lesson</button>
            </form>
        </div>
    @endforeach

    <form method="POST" action="{{ route('instructor.lessons.store', $course) }}" style="background: var(--surface); border: 1px dashed var(--border); border-radius: 10px; padding: 1.25rem; margin-top: 1.25rem; display: flex; flex-direction: column; gap: 0.75rem;">
        @csrf
        <strong>Add New Lesson</strong>
        <input type="text" name="title" placeholder="Lesson title" required style="padding: 0.55rem; border: 1px solid var(--border); border-radius: 6px;">
        <textarea name="content" rows="2" placeholder="Lesson content" required style="padding: 0.55rem; border: 1px solid var(--border); border-radius: 6px;"></textarea>
        <button type="submit" class="nav-cta" style="border: none; cursor: pointer; align-self: flex-start;">+ Add Lesson</button>
    </form>
</div>
@endsection
