@extends('layouts.app')

@section('title', 'Dashboard — StudyNest')

@section('content')
<div class="container" style="padding: 3rem 1.25rem;">
    <div style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 2rem; box-shadow: var(--shadow); margin-bottom: 2rem;">
        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1rem;">
            <div>
                <p style="font-size: 0.85rem; font-weight: 600; color: var(--primary); text-transform: uppercase; letter-spacing: 0.05em;">
                    {{ ucfirst($user->role) }} Dashboard
                </p>
                <h1 style="font-size: 1.8rem; font-weight: 800; margin-top: 0.25rem;">
                    Welcome, {{ $user->name }}
                </h1>
                <p style="color: var(--muted); font-size: 0.95rem; margin-top: 0.25rem;">
                    Signed in as <strong>{{ $user->email }}</strong> &bull; Role: <strong style="text-transform: capitalize;">{{ $user->role }}</strong>
                </p>
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
                @if ($user->role === 'instructor')
                    <a href="{{ route('instructor.courses') }}" class="nav-cta">My Courses</a>
                @elseif ($user->role === 'student')
                    <a href="{{ route('student.learning') }}" class="nav-cta">My Learning</a>
                @elseif ($user->role === 'admin')
                    <a href="{{ route('admin.index') }}" class="nav-cta">Admin</a>
                @endif
            </div>
        </div>
    </div>

    @if ($user->role === 'instructor')
        <h2 style="font-size: 1.35rem; font-weight: 700; margin-bottom: 1rem;">My Courses</h2>
        @if ($courses->isEmpty())
            <p style="color: var(--muted);">You have not created any courses yet.</p>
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
    @elseif ($user->role === 'student')
        <h2 style="font-size: 1.35rem; font-weight: 700; margin-bottom: 1rem;">My Learning</h2>
        @if ($enrolledCourses->isEmpty())
            <p style="color: var(--muted);">You are not enrolled in any courses yet. <a href="{{ route('home') }}#courses" style="color: var(--primary); font-weight: 600;">Browse catalog</a>.</p>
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
    @elseif ($user->role === 'admin')
        <h2 style="font-size: 1.35rem; font-weight: 700; margin-bottom: 1rem;">Platform Overview</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.25rem;">
            <div style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.25rem;">
                <p style="color: var(--muted); font-size: 0.85rem;">Total Users</p>
                <p style="font-size: 1.75rem; font-weight: 800;">{{ $adminStats['users'] ?? 0 }}</p>
            </div>
            <div style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.25rem;">
                <p style="color: var(--muted); font-size: 0.85rem;">Total Courses</p>
                <p style="font-size: 1.75rem; font-weight: 800;">{{ $adminStats['courses'] ?? 0 }}</p>
            </div>
            <div style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.25rem;">
                <p style="color: var(--muted); font-size: 0.85rem;">Total Enrollments</p>
                <p style="font-size: 1.75rem; font-weight: 800;">{{ $adminStats['enrollments'] ?? 0 }}</p>
            </div>
        </div>
    @endif
</div>
@endsection
