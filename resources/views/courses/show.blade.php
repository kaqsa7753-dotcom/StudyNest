@extends('layouts.app')

@section('title', $course->title . ' — StudyNest')

@section('content')
<div class="container" style="padding: 3rem 1.25rem; max-width: 920px;">
    <a href="{{ route('home') }}#courses" style="font-size: 0.9rem; color: var(--primary); font-weight: 600;">&larr; Back to Courses</a>

    <div style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 2rem; box-shadow: var(--shadow); margin-top: 1rem;">
        <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1rem;">
            <span style="background: var(--primary-soft); color: var(--primary); font-size: 0.8rem; font-weight: 600; padding: 0.28rem 0.7rem; border-radius: 999px;">{{ $course->category }}</span>
            <span style="background: #f1f5f9; color: var(--muted); font-size: 0.8rem; font-weight: 600; padding: 0.28rem 0.7rem; border-radius: 999px;">{{ $course->level }}</span>
        </div>

        <h1 style="font-size: 2rem; font-weight: 800; line-height: 1.2; margin-bottom: 0.75rem;">{{ $course->title }}</h1>
        <p style="color: var(--muted); font-size: 1.02rem; margin-bottom: 1.5rem;">{{ $course->description }}</p>

        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1rem; border-top: 1px solid var(--border); padding-top: 1.25rem;">
            <p style="font-size: 0.95rem; color: var(--muted);">
                Instructor: <strong style="color: var(--text);">{{ $course->instructor?->name ?? 'StudyNest Instructor' }}</strong>
            </p>
            <p style="font-size: 1.35rem; font-weight: 800; color: var(--success);">
                ${{ number_format((float) $course->price, 2) }}
            </p>
        </div>
    </div>

    <div style="margin-top: 2rem;">
        <h2 style="font-size: 1.4rem; font-weight: 700; margin-bottom: 1rem;">Course Curriculum ({{ $course->lessons->count() }} {{ Str::plural('lesson', $course->lessons->count()) }})</h2>

        @if ($course->lessons->isEmpty())
            <p style="color: var(--muted);">No lessons added yet.</p>
        @else
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                @foreach ($course->lessons as $lesson)
                    <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 10px; padding: 1rem 1.25rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <strong>{{ $lesson->position }}. {{ $lesson->title }}</strong>
                            @if (! $isEnrolled)
                                <span style="font-size: 0.78rem; color: var(--muted); background: #f1f5f9; padding: 0.2rem 0.6rem; border-radius: 999px;">Enroll to unlock content</span>
                            @endif
                        </div>
                        @if ($isEnrolled)
                            <p style="color: var(--muted); font-size: 0.92rem; margin-top: 0.5rem;">{{ $lesson->content }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
