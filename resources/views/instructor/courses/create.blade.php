@extends('layouts.app')

@section('title', 'Create Course — StudyNest')

@section('content')
<div class="container" style="padding: 3rem 1.25rem; max-width: 640px;">
    <a href="{{ route('instructor.courses') }}" style="font-size: 0.9rem; color: var(--primary); font-weight: 600;">&larr; Back to My Courses</a>
    <h1 style="font-size: 1.75rem; font-weight: 800; margin: 0.75rem 0 1.5rem;">Create New Course</h1>

    <form method="POST" action="{{ route('instructor.courses.store') }}" style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.75rem; display: flex; flex-direction: column; gap: 1rem;">
        @csrf

        <div>
            <label for="title" style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.35rem;">Course Title (5–100 chars)</label>
            <input id="title" type="text" name="title" value="{{ old('title') }}" required style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid var(--border); border-radius: 8px;">
            @error('title') <p style="color: var(--danger-text); font-size: 0.82rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description" style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.35rem;">Description</label>
            <textarea id="description" name="description" rows="4" required style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid var(--border); border-radius: 8px;">{{ old('description') }}</textarea>
            @error('description') <p style="color: var(--danger-text); font-size: 0.82rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div>
                <label for="category" style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.35rem;">Category</label>
                <input id="category" type="text" name="category" value="{{ old('category', 'Web Development') }}" required style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid var(--border); border-radius: 8px;">
                @error('category') <p style="color: var(--danger-text); font-size: 0.82rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="level" style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.35rem;">Level</label>
                <select id="level" name="level" required style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid var(--border); border-radius: 8px;">
                    @foreach (['Beginner', 'Intermediate', 'Advanced'] as $lvl)
                        <option value="{{ $lvl }}" {{ old('level') === $lvl ? 'selected' : '' }}>{{ $lvl }}</option>
                    @endforeach
                </select>
                @error('level') <p style="color: var(--danger-text); font-size: 0.82rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label for="price" style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.35rem;">Price ($)</label>
            <input id="price" type="number" step="0.01" min="0" name="price" value="{{ old('price', '0.00') }}" required style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid var(--border); border-radius: 8px;">
            @error('price') <p style="color: var(--danger-text); font-size: 0.82rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="nav-cta" style="border: none; cursor: pointer; padding: 0.75rem 1.25rem; font-size: 0.95rem;">Save as Draft</button>
    </form>
</div>
@endsection
