@extends('layouts.app')

@section('title', $lesson->title . ' — ' . $course->title)

@section('content')
<div class="container" style="padding: 2.5rem 1.25rem; max-width: 900px;">
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1rem; margin-bottom: 1rem;">
        <a href="{{ route('courses.show', $course->slug) }}" style="font-size: 0.9rem; color: var(--primary); font-weight: 600;">
            &larr; Back to {{ $course->title }}
        </a>
        <span style="font-size: 0.85rem; color: var(--muted);">
            Progress: <strong>{{ $completedCount }} / {{ $totalLessons }}</strong> ({{ $progressPercentage }}%)
        </span>
    </div>

    <div role="progressbar" aria-valuenow="{{ $progressPercentage }}" aria-valuemin="0" aria-valuemax="100" aria-label="Course completion progress" style="width: 100%; height: 8px; background: #e2e8f0; border-radius: 999px; overflow: hidden; margin-bottom: 1.5rem;">
        <div style="width: {{ $progressPercentage }}%; height: 100%; background: var(--success);"></div>
    </div>

    @if (session('status'))
        <div style="background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 0.85rem 1.15rem; border-radius: 10px; margin-bottom: 1.25rem;">
            {{ session('status') }}
        </div>
    @endif

    <div style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 2rem; box-shadow: var(--shadow);">
        <p style="font-size: 0.82rem; font-weight: 600; color: var(--primary); text-transform: uppercase;">
            Lesson {{ $lesson->position }}
        </p>
        <h1 style="font-size: 1.75rem; font-weight: 800; margin: 0.35rem 0 1.25rem;">{{ $lesson->title }}</h1>

        <div style="background: #0f172a; color: #e2e8f0; border-radius: 12px; padding: 2.5rem 1.5rem; text-align: center; margin-bottom: 1.5rem;">
            <p style="font-weight: 600; font-size: 1rem;">Lesson Video Player</p>
            <p style="font-size: 0.85rem; color: #94a3b8; margin-top: 0.35rem;">
                {{ $lesson->video_url ? 'Sample video reference: ' . $lesson->video_url : 'Text-based lesson module' }}
            </p>
        </div>

        <div style="font-size: 1.02rem; line-height: 1.75; color: var(--text); margin-bottom: 2rem;">
            {{ $lesson->content }}
        </div>

        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1rem; border-top: 1px solid var(--border); padding-top: 1.25rem;">
            <div style="display: flex; gap: 0.75rem;">
                @if ($previousLesson)
                    <a href="{{ route('lessons.show', [$course->slug, $previousLesson]) }}" style="background: #f1f5f9; color: var(--text); padding: 0.55rem 1rem; border-radius: 8px; font-weight: 600; font-size: 0.9rem;">
                        &larr; Previous Lesson
                    </a>
                @endif
                @if ($nextLesson)
                    <a href="{{ route('lessons.show', [$course->slug, $nextLesson]) }}" style="background: #f1f5f9; color: var(--text); padding: 0.55rem 1rem; border-radius: 8px; font-weight: 600; font-size: 0.9rem;">
                        Next Lesson &rarr;
                    </a>
                @endif
            </div>

            <div>
                @if ($isCompleted)
                    <form method="POST" action="{{ route('lessons.incomplete', [$course->slug, $lesson]) }}">
                        @csrf @method('DELETE')
                        <button type="submit" style="background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 0.6rem 1.1rem; border-radius: 8px; font-weight: 600; cursor: pointer;">
                            Completed (Mark Incomplete)
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('lessons.complete', [$course->slug, $lesson]) }}">
                        @csrf
                        <button type="submit" class="nav-cta" style="border: none; cursor: pointer; padding: 0.6rem 1.1rem;">
                            Mark as Complete
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
