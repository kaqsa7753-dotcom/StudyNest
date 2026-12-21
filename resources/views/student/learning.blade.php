@extends('layouts.app')

@section('title', 'My Learning — StudyNest')

@section('content')
<div class="container" style="padding: 3rem 1.25rem;">
    <h1 style="font-size: 1.75rem; font-weight: 800; margin-bottom: 0.5rem;">My Learning</h1>
    <p style="color: var(--muted); margin-bottom: 2rem;">Enrolled courses for {{ $user->name }}.</p>

    @if ($enrolledCourses->isEmpty())
        <p style="color: var(--muted);">You are not enrolled in any courses yet.</p>
    @else
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.25rem;">
            @foreach ($enrolledCourses as $course)
                <div style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.25rem;">
                    <span style="font-size: 0.78rem; font-weight: 600; color: var(--primary);">{{ $course->category }}</span>
                    <h3 style="font-size: 1.05rem; font-weight: 700; margin: 0.35rem 0;">{{ $course->title }}</h3>
                    <p style="font-size: 0.88rem; color: var(--muted);">Progress: <strong>{{ $course->pivot->progress_percentage }}%</strong></p>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
