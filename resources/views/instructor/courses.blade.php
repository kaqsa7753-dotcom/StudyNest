@extends('layouts.app')

@section('title', 'My Courses — StudyNest')

@section('content')
<div class="container" style="padding: 3rem 1.25rem;">
    <h1 style="font-size: 1.75rem; font-weight: 800; margin-bottom: 0.5rem;">My Courses</h1>
    <p style="color: var(--muted); margin-bottom: 2rem;">Instructor workspace for {{ $user->name }}.</p>

    @if ($courses->isEmpty())
        <p style="color: var(--muted);">No courses assigned to your account yet.</p>
    @else
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.25rem;">
            @foreach ($courses as $course)
                <div style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.25rem;">
                    <span style="font-size: 0.78rem; font-weight: 600; color: var(--primary);">{{ $course->category }}</span>
                    <h3 style="font-size: 1.05rem; font-weight: 700; margin: 0.35rem 0;">{{ $course->title }}</h3>
                    <p style="font-size: 0.88rem; color: var(--muted);">{{ $course->level }} &bull; {{ $course->lessons_count }} lessons</p>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
