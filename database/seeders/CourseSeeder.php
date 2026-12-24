<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $elena = User::where('email', 'elena.vance@studynest.test')->firstOrFail();
        $marcus = User::where('email', 'marcus.sterling@studynest.test')->firstOrFail();

        $courses = [
            [
                'title' => 'Laravel 12 From Scratch: Modern Full-Stack Web Apps',
                'slug' => 'laravel-12-from-scratch',
                'description' => 'Master routing, Eloquent ORM, Blade components, migrations, and automated testing by building real-world Laravel 12 applications.',
                'category' => 'Web Development',
                'level' => 'Beginner',
                'price' => 49.99,
                'instructor_id' => $elena->id,
            ],
            [
                'title' => 'Relational Database Architecture & SQL Performance',
                'slug' => 'relational-database-architecture',
                'description' => 'Design normalized schemas, composite indexes, foreign key constraints, and high-throughput queries for MySQL and MariaDB.',
                'category' => 'Data Science',
                'level' => 'Intermediate',
                'price' => 59.00,
                'instructor_id' => $elena->id,
            ],
            [
                'title' => 'Design Systems & Accessible UI Foundations',
                'slug' => 'design-systems-accessible-ui',
                'description' => 'Craft cohesive typography, color scales, responsive CSS Grid layouts, and WCAG-compliant interfaces from first principles.',
                'category' => 'UI/UX Design',
                'level' => 'Beginner',
                'price' => 39.50,
                'instructor_id' => $marcus->id,
            ],
            [
                'title' => 'Applied Python for Data Analysis & Visualization',
                'slug' => 'applied-python-data-analysis',
                'description' => 'Clean, transform, and visualize complex datasets using Python, Pandas, and reproducible analytical workflows.',
                'category' => 'Data Science',
                'level' => 'Beginner',
                'price' => 44.00,
                'instructor_id' => $marcus->id,
            ],
            [
                'title' => 'Production Docker & Linux Server Fundamentals',
                'slug' => 'production-docker-linux',
                'description' => 'Containerize PHP and web services, configure reverse proxies, and automate zero-downtime deployments.',
                'category' => 'Cloud & DevOps',
                'level' => 'Advanced',
                'price' => 79.00,
                'instructor_id' => $elena->id,
            ],
            [
                'title' => 'RESTful API Design & Security Best Practices',
                'slug' => 'restful-api-design-security',
                'description' => 'Build versioned, rate-limited APIs with clean resource modeling, validation, and industry-standard security controls.',
                'category' => 'Web Development',
                'level' => 'Intermediate',
                'price' => 54.99,
                'instructor_id' => $marcus->id,
            ],
        ];

        foreach ($courses as $course) {
            Course::updateOrCreate(
                ['slug' => $course['slug']],
                array_merge($course, ['is_published' => true])
            );
        }
    }
}
