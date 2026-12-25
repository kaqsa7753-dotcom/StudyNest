@extends('layouts.app')

@section('title', $course->title . ' — StudyNest')

@section('content')
<div class="container" style="padding: 3rem 1.25rem; max-width: 920px;">
    <a href="{{ route('home') }}#courses" style="font-size: 0.9rem; color: var(--primary); font-weight: 600;">&larr; Back to Courses</a>

    @if (session('status'))
        <div style="background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 0.9rem 1.2rem; border-radius: 10px; margin-top: 1rem;">
            {{ session('status') }}
        </div>
    @endif

    <div style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 2rem; box-shadow: var(--shadow); margin-top: 1rem;">
        <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1rem;">
            <span style="background: var(--primary-soft); color: var(--primary); font-size: 0.8rem; font-weight: 600; padding: 0.28rem 0.7rem; border-radius: 999px;">{{ $course->category }}</span>
            <span style="background: #f1f5f9; color: var(--muted); font-size: 0.8rem; font-weight: 600; padding: 0.28rem 0.7rem; border-radius: 999px;">{{ $course->level }}</span>
        </div>

        <h1 style="font-size: 2rem; font-weight: 800; line-height: 1.2; margin-bottom: 0.75rem;">{{ $course->title }}</h1>
        <p style="color: var(--muted); font-size: 1.02rem; margin-bottom: 1.5rem;">{{ $course->description }}</p>

        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1rem; border-top: 1px solid var(--border); padding-top: 1.25rem;">
            <div>
                <p style="font-size: 0.95rem; color: var(--muted);">
                    Instructor: <strong style="color: var(--text);">{{ $course->instructor?->name ?? 'StudyNest Instructor' }}</strong>
                </p>
                <p style="font-size: 1.35rem; font-weight: 800; color: var(--success); margin-top: 0.25rem;">
                    ${{ number_format((float) $course->price, 2) }}
                </p>
            </div>

            <div>
                @guest
                    <a href="{{ route('login') }}" class="nav-cta">Sign in to Enrol</a>
                @elseif ($canEnrol)
                    <form method="POST" action="{{ route('courses.enrol', $course->slug) }}" onsubmit="var b = this.querySelector('button'); b.disabled = true; b.textContent = 'Enrolling...';">
                        @csrf
                        <button type="submit" class="nav-cta" style="border: none; cursor: pointer; font-size: 0.95rem; padding: 0.7rem 1.35rem;">
                            Enrol Now (Free Simulation)
                        </button>
                    </form>
                @elseif ($isEnrolled && $nextLesson)
                    <a href="{{ route('lessons.show', [$course->slug, $nextLesson]) }}" class="nav-cta" style="padding: 0.7rem 1.35rem;">
                        Continue Learning
                    </a>
                @endif
            </div>
        </div>

        @if ($isEnrolled && $course->lessons->isNotEmpty())
            <div style="margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid var(--border);">
                <div style="display: flex; justify-content: space-between; font-size: 0.85rem; margin-bottom: 0.4rem;">
                    <span style="color: var(--muted);">Course Progress</span>
                    <strong>{{ $progressPercentage }}%</strong>
                </div>
                <div role="progressbar" aria-valuenow="{{ $progressPercentage }}" aria-valuemin="0" aria-valuemax="100" aria-label="Course progress" style="width: 100%; height: 8px; background: #e2e8f0; border-radius: 999px; overflow: hidden;">
                    <div style="width: {{ $progressPercentage }}%; height: 100%; background: var(--success);"></div>
                </div>
            </div>
        @endif
    </div>

    <div style="margin-top: 2rem;">
        <h2 style="font-size: 1.4rem; font-weight: 700; margin-bottom: 1rem;">Course Curriculum ({{ $course->lessons->count() }} {{ Str::plural('lesson', $course->lessons->count()) }})</h2>

        @if ($course->lessons->isEmpty())
            <p style="color: var(--muted);">No lessons added yet.</p>
        @else
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                @foreach ($course->lessons as $lesson)
                    <div style="background: var(--surface); border: 1px solid var(--border); border-radius: 10px; padding: 1rem 1.25rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.75rem;">
                            @if ($isEnrolled)
                                <a href="{{ route('lessons.show', [$course->slug, $lesson]) }}" style="font-weight: 700; color: var(--primary);">
                                    {{ $lesson->position }}. {{ $lesson->title }}
                                </a>
                                @if (in_array($lesson->id, $completedLessonIds, true))
                                    <span style="font-size: 0.78rem; color: #065f46; background: #ecfdf5; padding: 0.2rem 0.6rem; border-radius: 999px; font-weight: 600;">Completed</span>
                                @else
                                    <span style="font-size: 0.78rem; color: var(--primary); background: var(--primary-soft); padding: 0.2rem 0.6rem; border-radius: 999px; font-weight: 600;">Start Lesson</span>
                                @endif
                            @else
                                <strong>{{ $lesson->position }}. {{ $lesson->title }}</strong>
                                <span style="font-size: 0.78rem; color: var(--muted); background: #f1f5f9; padding: 0.2rem 0.6rem; border-radius: 999px;">Enrol to unlock content</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
