@extends('layouts.app')

@section('title', 'My Courses — StudyNest')

@section('content')
<div class="container" style="padding: 3rem 1.25rem;">
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1rem; margin-bottom: 2rem;">
        <div>
            <h1 style="font-size: 1.75rem; font-weight: 800; margin-bottom: 0.25rem;">My Courses</h1>
            <p style="color: var(--muted);">Manage your courses, publishing status, and lessons.</p>
        </div>
        <a href="{{ route('instructor.courses.create') }}" class="nav-cta">+ Create Course</a>
    </div>

    @if (session('status'))
        <div style="background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 0.9rem 1.2rem; border-radius: 10px; margin-bottom: 1.5rem;">
            {{ session('status') }}
        </div>
    @endif

    @if ($courses->isEmpty())
        <p style="color: var(--muted);">No courses assigned to your account yet.</p>
    @else
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(310px, 1fr)); gap: 1.25rem;">
            @foreach ($courses as $course)
                <div style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 1.35rem; display: flex; flex-direction: column; justify-content: space-between; gap: 1rem;">
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.6rem;">
                            <span style="font-size: 0.78rem; font-weight: 600; color: var(--primary);">{{ $course->category }}</span>
                            @if ($course->is_published)
                                <span style="background: #ecfdf5; color: #065f46; font-size: 0.75rem; font-weight: 700; padding: 0.2rem 0.6rem; border-radius: 999px;">Published</span>
                            @else
                                <span style="background: #fef3c7; color: #92400e; font-size: 0.75rem; font-weight: 700; padding: 0.2rem 0.6rem; border-radius: 999px;">Draft</span>
                            @endif
                        </div>
                        <h3 style="font-size: 1.08rem; font-weight: 700; margin-bottom: 0.35rem;">{{ $course->title }}</h3>
                        <p style="font-size: 0.88rem; color: var(--muted);">{{ $course->level }} &bull; ${{ number_format((float) $course->price, 2) }} &bull; {{ $course->lessons_count }} lessons</p>
                    </div>

                    <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; border-top: 1px solid var(--border); padding-top: 0.9rem;">
                        <a href="{{ route('instructor.courses.edit', $course) }}" style="background: var(--primary-soft); color: var(--primary); padding: 0.4rem 0.8rem; border-radius: 7px; font-size: 0.85rem; font-weight: 600;">Edit &amp; Lessons</a>

                        @if ($course->is_published)
                            <form method="POST" action="{{ route('instructor.courses.unpublish', $course) }}">
                                @csrf @method('PATCH')
                                <button type="submit" style="background: #fef3c7; color: #92400e; border: none; padding: 0.4rem 0.8rem; border-radius: 7px; font-size: 0.85rem; font-weight: 600; cursor: pointer;">Unpublish</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('instructor.courses.publish', $course) }}">
                                @csrf @method('PATCH')
                                <button type="submit" style="background: #ecfdf5; color: #065f46; border: none; padding: 0.4rem 0.8rem; border-radius: 7px; font-size: 0.85rem; font-weight: 600; cursor: pointer;">Publish</button>
                            </form>
                        @endif

                        <form method="POST" action="{{ route('instructor.courses.destroy', $course) }}" onsubmit="return confirm('Delete this course and all its lessons?');">
                            @csrf @method('DELETE')
                            <button type="submit" style="background: var(--danger-bg); color: var(--danger-text); border: none; padding: 0.4rem 0.8rem; border-radius: 7px; font-size: 0.85rem; font-weight: 600; cursor: pointer;">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
