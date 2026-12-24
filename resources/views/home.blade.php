@extends('layouts.app')

@section('title', 'StudyNest — Learn Modern Skills Online')

@push('styles')
<style>
    .hero {
        background: radial-gradient(circle at top right, #e0e7ff 0%, #f8fafc 55%);
        padding: 4.5rem 0 3.5rem;
        border-bottom: 1px solid var(--border);
    }

    .hero-content {
        max-width: 760px;
    }

    .hero-pill {
        display: inline-block;
        background: var(--primary-soft);
        color: var(--primary);
        font-weight: 600;
        font-size: 0.82rem;
        padding: 0.35rem 0.85rem;
        border-radius: 999px;
        margin-bottom: 1.1rem;
    }

    .hero h1 {
        font-size: clamp(2rem, 4vw, 3.1rem);
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -0.03em;
        margin-bottom: 1.1rem;
        color: var(--text);
    }

    .hero p {
        font-size: 1.1rem;
        color: var(--muted);
        margin-bottom: 1.8rem;
        max-width: 620px;
    }

    .hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.9rem;
    }

    .btn-primary {
        background: var(--primary);
        color: #fff;
        padding: 0.8rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.95rem;
        transition: transform 0.15s ease, background 0.2s ease;
    }

    .btn-primary:hover {
        background: var(--primary-dark);
        transform: translateY(-1px);
    }

    .btn-secondary {
        background: var(--surface);
        color: var(--text);
        border: 1px solid var(--border);
        padding: 0.8rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.95rem;
    }

    .section {
        padding: 3.5rem 0 1rem;
    }

    .section-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: flex-end;
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .section-header h2 {
        font-size: 1.75rem;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .section-header p {
        color: var(--muted);
        font-size: 0.98rem;
    }

    .course-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.5rem;
    }

    .course-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: var(--shadow);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .course-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 20px 30px -10px rgba(15, 23, 42, 0.12);
    }

    .course-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.9rem;
    }

    .badge-category {
        background: var(--primary-soft);
        color: var(--primary);
        font-size: 0.78rem;
        font-weight: 600;
        padding: 0.28rem 0.65rem;
        border-radius: 999px;
    }

    .badge-level {
        background: #f1f5f9;
        color: var(--muted);
        font-size: 0.78rem;
        font-weight: 600;
        padding: 0.28rem 0.65rem;
        border-radius: 999px;
    }

    .course-title {
        font-size: 1.15rem;
        font-weight: 700;
        line-height: 1.35;
        margin-bottom: 0.6rem;
        color: var(--text);
    }

    .course-desc {
        font-size: 0.92rem;
        color: var(--muted);
        margin-bottom: 1.25rem;
    }

    .course-footer {
        border-top: 1px solid var(--border);
        padding-top: 1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
    }

    .instructor-name {
        font-size: 0.86rem;
        color: var(--muted);
        font-weight: 500;
    }

    .instructor-name strong {
        color: var(--text);
        font-weight: 600;
    }

    .course-price {
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--success);
    }

    .alert-error {
        background: var(--danger-bg);
        color: var(--danger-text);
        border: 1px solid #fecaca;
        border-radius: var(--radius);
        padding: 1.25rem 1.5rem;
        margin-bottom: 1.5rem;
        font-weight: 500;
    }

    .empty-state {
        background: var(--surface);
        border: 1px dashed var(--border);
        border-radius: var(--radius);
        padding: 3rem 1.5rem;
        text-align: center;
        color: var(--muted);
    }

    @media (max-width: 992px) {
        .course-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 640px) {
        .hero { padding: 3rem 0 2.5rem; }
        .course-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<section class="hero">
    <div class="container hero-content">
        <span class="hero-pill">StudyNest Learning Platform</span>
        <h1>Master practical engineering &amp; design skills at your own pace.</h1>
        <p>
            Explore structured, instructor-led courses with hands-on lessons, clear progression,
            and real-world projects built for modern developers and designers.
        </p>
        <div class="hero-actions">
            <a href="#courses" class="btn-primary">Explore Courses</a>
            <a href="#features" class="btn-secondary">How It Works</a>
        </div>
    </div>
</section>

<section id="courses" class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <h2>Featured Courses</h2>
                <p>Live catalog loaded directly from the StudyNest database.</p>
            </div>
            <p><strong>{{ $courses->count() }}</strong> {{ Str::plural('course', $courses->count()) }} available</p>
        </div>

        @if ($databaseError)
            <div class="alert-error" role="alert">
                {{ $databaseError }}
            </div>
        @elseif ($courses->isEmpty())
            <div class="empty-state">
                <h3>No courses available yet</h3>
                <p>Run the database seeders to populate the StudyNest course catalog.</p>
            </div>
        @else
            <div class="course-grid">
                @foreach ($courses as $course)
                    <article class="course-card">
                        <div>
                            <div class="course-meta">
                                <span class="badge-category">{{ $course->category }}</span>
                                <span class="badge-level">{{ $course->level }}</span>
                            </div>
                            <h3 class="course-title">
                                <a href="{{ route('courses.show', $course->slug) }}">{{ $course->title }}</a>
                            </h3>
                            <p class="course-desc">{{ Str::limit($course->description, 115) }}</p>
                        </div>

                        <div class="course-footer">
                            <div class="instructor-name">
                                By <strong>{{ $course->instructor?->name ?? 'StudyNest Instructor' }}</strong>
                                @if ($course->lessons_count > 0)
                                    &bull; {{ $course->lessons_count }} {{ Str::plural('lesson', $course->lessons_count) }}
                                @endif
                            </div>
                            <div class="course-price">
                                ${{ number_format((float) $course->price, 2) }}
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
