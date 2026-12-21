<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{
    public function run(): void
    {
        $lessonsBySlug = [
            'laravel-12-from-scratch' => [
                ['title' => 'Project Setup & Environment Configuration', 'content' => 'Install Laravel 12, configure .env, and explore the directory structure.', 'video_url' => 'https://example.com/videos/laravel-01'],
                ['title' => 'Routing, Controllers & Blade Views', 'content' => 'Map HTTP routes to controllers and render dynamic Blade templates.', 'video_url' => 'https://example.com/videos/laravel-02'],
                ['title' => 'Migrations & Eloquent Relationships', 'content' => 'Define relational tables and model hasMany/belongsTo associations.', 'video_url' => 'https://example.com/videos/laravel-03'],
                ['title' => 'Feature Testing with PHPUnit', 'content' => 'Write fast, reliable feature tests for your routes and models.', 'video_url' => null],
            ],
            'relational-database-architecture' => [
                ['title' => 'Normalization & Entity-Relationship Modeling', 'content' => 'Eliminate redundancy using 1NF, 2NF, and 3NF design principles.', 'video_url' => 'https://example.com/videos/db-01'],
                ['title' => 'Foreign Keys & Cascading Rules', 'content' => 'Protect referential integrity with ON DELETE CASCADE and RESTRICT.', 'video_url' => 'https://example.com/videos/db-02'],
                ['title' => 'B-Tree Indexes & EXPLAIN Plans', 'content' => 'Diagnose slow queries and design composite indexes effectively.', 'video_url' => 'https://example.com/videos/db-03'],
            ],
            'design-systems-accessible-ui' => [
                ['title' => 'Typography Hierarchy & Spacing Scales', 'content' => 'Establish readable type scales and consistent 8px spacing rhythms.', 'video_url' => 'https://example.com/videos/ui-01'],
                ['title' => 'Color Contrast & Semantic Tokens', 'content' => 'Build accessible light/dark palettes that meet WCAG AA standards.', 'video_url' => 'https://example.com/videos/ui-02'],
                ['title' => 'Responsive Layouts with CSS Grid & Flexbox', 'content' => 'Create fluid card grids that adapt cleanly from mobile to desktop.', 'video_url' => 'https://example.com/videos/ui-03'],
                ['title' => 'Interactive States & Focus Management', 'content' => 'Design clear hover, focus-visible, and empty states.', 'video_url' => null],
            ],
            'applied-python-data-analysis' => [
                ['title' => 'DataFrames & Vectorized Operations', 'content' => 'Load CSV/SQL datasets and perform fast column transformations.', 'video_url' => 'https://example.com/videos/py-01'],
                ['title' => 'Handling Missing & Dirty Data', 'content' => 'Detect outliers, impute missing values, and validate schemas.', 'video_url' => 'https://example.com/videos/py-02'],
                ['title' => 'Exploratory Data Visualization', 'content' => 'Communicate trends clearly with histograms, scatter plots, and summaries.', 'video_url' => 'https://example.com/videos/py-03'],
            ],
            'production-docker-linux' => [
                ['title' => 'Multi-Stage Dockerfiles for PHP', 'content' => 'Minimize image size and separate build dependencies from runtime.', 'video_url' => 'https://example.com/videos/ops-01'],
                ['title' => 'Docker Compose & Service Networking', 'content' => 'Orchestrate app, database, and cache containers locally.', 'video_url' => 'https://example.com/videos/ops-02'],
                ['title' => 'Nginx Reverse Proxy & TLS', 'content' => 'Terminate HTTPS and configuregzip/caching headers.', 'video_url' => 'https://example.com/videos/ops-03'],
                ['title' => 'Zero-Downtime Releases & Health Checks', 'content' => 'Implement readiness probes and safe rollback strategies.', 'video_url' => null],
            ],
            'restful-api-design-security' => [
                ['title' => 'Resource Modeling & HTTP Semantics', 'content' => 'Use proper status codes, idempotency, and consistent JSON envelopes.', 'video_url' => 'https://example.com/videos/api-01'],
                ['title' => 'Input Validation & Error Contracts', 'content' => 'Return structured 422 validation errors without leaking internals.', 'video_url' => 'https://example.com/videos/api-02'],
                ['title' => 'Rate Limiting & OWASP API Top 10', 'content' => 'Defend endpoints against abuse, injection, and broken object-level auth.', 'video_url' => 'https://example.com/videos/api-03'],
            ],
        ];

        foreach ($lessonsBySlug as $slug => $lessons) {
            $course = Course::where('slug', $slug)->firstOrFail();

            foreach ($lessons as $index => $lesson) {
                Lesson::updateOrCreate(
                    [
                        'course_id' => $course->id,
                        'position' => $index + 1,
                    ],
                    [
                        'title' => $lesson['title'],
                        'content' => $lesson['content'],
                        'video_url' => $lesson['video_url'],
                    ]
                );
            }
        }
    }
}
