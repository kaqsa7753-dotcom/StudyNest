@extends('layouts.app')

@section('title', 'My Learning — StudyNest')

@section('content')
<div class="container" style="padding: 3rem 1.25rem;">
    <h1 style="font-size: 1.75rem; font-weight: 800; margin-bottom: 0.35rem;">My Learning</h1>
    <p style="color: var(--muted); margin-bottom: 1.75rem;">Track your enrolled courses and lesson progress, {{ $user->name }}.</p>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
        <div style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.25rem;">
            <p style="color: var(--muted); font-size: 0.85rem;">Enrolled Courses</p>
            <p style="font-size: 1.75rem; font-weight: 800;">{{ $studentStats['total_enrolled'] }}</p>
        </div>
        <div style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.25rem;">
            <p style="color: var(--muted); font-size: 0.85rem;">Completed Lessons</p>
            <p style="font-size: 1.75rem; font-weight: 800;">{{ $studentStats['total_completed_lessons'] }}</p>
        </div>
        <div style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.25rem;">
            <p style="color: var(--muted); font-size: 0.85rem;">Average Progress</p>
            <p style="font-size: 1.75rem; font-weight: 800; color: var(--success);">{{ $studentStats['average_progress'] }}%</p>
        </div>
    </div>

    @if ($enrolledCourses->isEmpty())
        <div style="background: var(--surface); border: 1px dashed var(--border); border-radius: var(--radius); padding: 3rem 1.5rem; text-align: center;">
            <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 0.5rem;">You have not enrolled in any courses yet</h2>
            <p style="color: var(--muted); margin-bottom: 1.25rem;">Explore our published catalog and start learning today.</p>
            <a href="{{ route('home') }}#courses" class="nav-cta">Browse Courses</a>
        </div>
    @else
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.25rem;">
            @foreach ($enrolledCourses as $course)
                <div style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.35rem; display: flex; flex-direction: column; justify-content: space-between; gap: 1rem;">
                    <div>
                        <span style="font-size: 0.78rem; font-weight: 600; color: var(--primary);">{{ $course->category }}</span>
                        <h3 style="font-size: 1.08rem; font-weight: 700; margin: 0.35rem 0;">{{ $course->title }}</h3>
                        <p style="font-size: 0.86rem; color: var(--muted);">Instructor: {{ $course->instructor?->name ?? 'StudyNest Instructor' }}</p>
                    </div>

                    <div>
                        <div style="display: flex; justify-content: space-between; font-size: 0.84rem; margin-bottom: 0.35rem;">
                            <span style="color: var(--muted);">{{ $course->completed_lessons_count }} / {{ $course->total_lessons_count }} lessons</span>
                            <strong>{{ $course->computed_progress }}%</strong>
                        </div>
                        <div role="progressbar" aria-valuenow="{{ $course->computed_progress }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ $course->title }} progress" style="width: 100%; height: 8px; background: #e2e8f0; border-radius: 999px; overflow: hidden; margin-bottom: 1rem;">
                            <div style="width: {{ $course->computed_progress }}%; height: 100%; background: var(--success);"></div>
                        </div>

                        @if ($course->next_lesson)
                            <a href="{{ route('lessons.show', [$course->slug, $course->next_lesson]) }}" class="nav-cta" style="display: inline-block; font-size: 0.88rem;">
                                Continue Learning
                            </a>
                        @else
                            <a href="{{ route('courses.show', $course->slug) }}" class="nav-cta" style="display: inline-block; font-size: 0.88rem;">
                                View Course
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
