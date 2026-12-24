<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class StudyNestDay1Test extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_loads_successfully_and_displays_database_courses(): void
    {
        $instructor = User::create([
            'name' => 'Dr. Elena Vance',
            'email' => 'elena@studynest.test',
            'password' => bcrypt('secret123'),
            'role' => 'instructor',
        ]);

        $course = Course::create([
            'title' => 'Laravel 12 Mastery',
            'slug' => 'laravel-12-mastery',
            'description' => 'Build modern full-stack web apps with Laravel 12.',
            'category' => 'Web Development',
            'level' => 'Beginner',
            'price' => 49.99,
            'instructor_id' => $instructor->id,
            'is_published' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee($course->title);
        $response->assertSee($course->category);
        $response->assertSee($course->level);
        $response->assertSee($instructor->name);
        $response->assertSee('49.99');
    }

    public function test_course_instructor_and_lessons_relationships_work(): void
    {
        $instructor = User::create([
            'name' => 'Marcus Sterling',
            'email' => 'marcus@studynest.test',
            'password' => bcrypt('secret123'),
            'role' => 'instructor',
        ]);

        $course = Course::create([
            'title' => 'Database Architecture',
            'slug' => 'database-architecture',
            'description' => 'Relational modeling and indexing.',
            'category' => 'Data Science',
            'level' => 'Intermediate',
            'price' => 59.00,
            'instructor_id' => $instructor->id,
        ]);

        Lesson::create([
            'title' => 'Normalization Basics',
            'content' => '1NF, 2NF, 3NF explained.',
            'video_url' => null,
            'position' => 1,
            'course_id' => $course->id,
        ]);

        Lesson::create([
            'title' => 'Composite Indexes',
            'content' => 'Optimizing query plans.',
            'video_url' => null,
            'position' => 2,
            'course_id' => $course->id,
        ]);

        $this->assertTrue($course->instructor->is($instructor));
        $this->assertCount(2, $course->lessons);
        $this->assertEquals('Normalization Basics', $course->lessons->first()->title);
    }

    public function test_duplicate_student_enrollment_is_prevented(): void
    {
        $instructor = User::create([
            'name' => 'Dr. Elena Vance',
            'email' => 'elena2@studynest.test',
            'password' => bcrypt('secret123'),
            'role' => 'instructor',
        ]);

        $student = User::create([
            'name' => 'Aisha Rahman',
            'email' => 'aisha@studynest.test',
            'password' => bcrypt('secret123'),
            'role' => 'student',
        ]);

        $course = Course::create([
            'title' => 'UI Foundations',
            'slug' => 'ui-foundations',
            'description' => 'Accessible design systems.',
            'category' => 'UI/UX Design',
            'level' => 'Beginner',
            'price' => 39.50,
            'instructor_id' => $instructor->id,
        ]);

        Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
            'progress_percentage' => 25,
        ]);

        $this->expectException(QueryException::class);

        Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
            'progress_percentage' => 50,
        ]);
    }

    public function test_enrollment_progress_constraints_are_respected(): void
    {
        $instructor = User::create([
            'name' => 'Dr. Elena Vance',
            'email' => 'elena3@studynest.test',
            'password' => bcrypt('secret123'),
            'role' => 'instructor',
        ]);

        $student = User::create([
            'name' => 'Liam OConnor',
            'email' => 'liam@studynest.test',
            'password' => bcrypt('secret123'),
            'role' => 'student',
        ]);

        $course = Course::create([
            'title' => 'Docker Fundamentals',
            'slug' => 'docker-fundamentals',
            'description' => 'Containers in production.',
            'category' => 'Cloud & DevOps',
            'level' => 'Advanced',
            'price' => 79.00,
            'instructor_id' => $instructor->id,
        ]);

        $this->expectException(InvalidArgumentException::class);

        Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
            'progress_percentage' => 150,
        ]);
    }
}
