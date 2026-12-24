<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StudyNestDay3CourseApiTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role, string $email): User
    {
        return User::create([
            'name' => ucfirst($role).' User',
            'email' => $email,
            'password' => Hash::make('StudyNest#2026'),
            'role' => $role,
        ]);
    }

    public function test_instructor_can_create_update_publish_unpublish_and_delete_course(): void
    {
        $instructor = $this->makeUser('instructor', 'elena.vance@studynest.test');

        $create = $this->actingAs($instructor)->postJson('/api/v1/courses', [
            'title' => 'Secure Laravel APIs',
            'description' => 'Learn ownership and policy enforcement.',
            'category' => 'Web Development',
            'level' => 'Intermediate',
            'price' => 49.00,
        ]);

        $create->assertStatus(201)->assertJsonPath('success', true);
        $courseId = $create->json('data.id');
        $this->assertFalse((bool) $create->json('data.is_published'));

        $this->actingAs($instructor)->putJson("/api/v1/courses/{$courseId}", [
            'title' => 'Secure Laravel 12 APIs',
            'price' => 59.00,
        ])->assertStatus(200)->assertJsonPath('data.title', 'Secure Laravel 12 APIs');

        $this->actingAs($instructor)->patchJson("/api/v1/courses/{$courseId}/publish")
            ->assertStatus(200)
            ->assertJsonPath('data.is_published', true);

        $this->actingAs($instructor)->patchJson("/api/v1/courses/{$courseId}/unpublish")
            ->assertStatus(200)
            ->assertJsonPath('data.is_published', false);

        $this->actingAs($instructor)->deleteJson("/api/v1/courses/{$courseId}")
            ->assertStatus(200);

        $this->assertDatabaseMissing('courses', ['id' => $courseId]);
    }

    public function test_course_validation_rejects_short_title_and_negative_price(): void
    {
        $instructor = $this->makeUser('instructor', 'elena.val@studynest.test');

        $this->actingAs($instructor)->postJson('/api/v1/courses', [
            'title' => 'Hey',
            'description' => 'Too short title.',
            'category' => 'Web Development',
            'level' => 'Beginner',
            'price' => -10,
        ])->assertStatus(422)->assertJsonValidationErrors(['title', 'price']);
    }

    public function test_two_instructors_cannot_modify_each_others_courses_or_lessons(): void
    {
        $elena = $this->makeUser('instructor', 'elena.vance@studynest.test');
        $marcus = $this->makeUser('instructor', 'marcus.sterling@studynest.test');

        $course = Course::create([
            'title' => 'Elena Private Course',
            'slug' => 'elena-private-course',
            'description' => 'Owned by Elena.',
            'category' => 'Web Development',
            'level' => 'Beginner',
            'price' => 29.00,
            'instructor_id' => $elena->id,
            'is_published' => false,
        ]);

        $lesson = Lesson::create([
            'title' => 'Lesson One',
            'content' => 'Secret content',
            'position' => 1,
            'course_id' => $course->id,
        ]);

        $this->actingAs($marcus)->putJson("/api/v1/courses/{$course->id}", ['title' => 'Hacked Title'])->assertStatus(403);
        $this->actingAs($marcus)->deleteJson("/api/v1/courses/{$course->id}")->assertStatus(403);
        $this->actingAs($marcus)->patchJson("/api/v1/courses/{$course->id}/publish")->assertStatus(403);
        $this->actingAs($marcus)->postJson("/api/v1/courses/{$course->id}/lessons", [
            'title' => 'Injected Lesson',
            'content' => 'Nope',
        ])->assertStatus(403);
        $this->actingAs($marcus)->putJson("/api/v1/courses/{$course->id}/lessons/{$lesson->id}", [
            'title' => 'Hacked Lesson',
        ])->assertStatus(403);
        $this->actingAs($marcus)->deleteJson("/api/v1/courses/{$course->id}/lessons/{$lesson->id}")->assertStatus(403);
    }

    public function test_student_cannot_create_update_delete_or_publish_courses(): void
    {
        $instructor = $this->makeUser('instructor', 'elena.std@studynest.test');
        $student = $this->makeUser('student', 'aisha.rahman@studynest.test');

        $course = Course::create([
            'title' => 'Published Course',
            'slug' => 'published-course',
            'description' => 'Public.',
            'category' => 'Web Development',
            'level' => 'Beginner',
            'price' => 19.00,
            'instructor_id' => $instructor->id,
            'is_published' => true,
        ]);

        $this->actingAs($student)->postJson('/api/v1/courses', [
            'title' => 'Student Course',
            'description' => 'Not allowed',
            'category' => 'Web',
            'level' => 'Beginner',
            'price' => 10,
        ])->assertStatus(403);

        $this->actingAs($student)->putJson("/api/v1/courses/{$course->id}", ['title' => 'Changed'])->assertStatus(403);
        $this->actingAs($student)->deleteJson("/api/v1/courses/{$course->id}")->assertStatus(403);
        $this->actingAs($student)->patchJson("/api/v1/courses/{$course->id}/unpublish")->assertStatus(403);
    }

    public function test_admin_can_manage_any_instructors_course(): void
    {
        $instructor = $this->makeUser('instructor', 'marcus.adm@studynest.test');
        $admin = $this->makeUser('admin', 'admin@studynest.test');

        $course = Course::create([
            'title' => 'Instructor Draft',
            'slug' => 'instructor-draft',
            'description' => 'Draft.',
            'category' => 'Cloud',
            'level' => 'Advanced',
            'price' => 99.00,
            'instructor_id' => $instructor->id,
            'is_published' => false,
        ]);

        $this->actingAs($admin)->patchJson("/api/v1/courses/{$course->id}/publish")
            ->assertStatus(200)
            ->assertJsonPath('data.is_published', true);
    }

    public function test_draft_courses_are_hidden_from_guests_and_students_and_invalid_slug_returns_404(): void
    {
        $instructor = $this->makeUser('instructor', 'elena.vis@studynest.test');
        $student = $this->makeUser('student', 'student.vis@studynest.test');

        $draft = Course::create([
            'title' => 'Hidden Draft Course',
            'slug' => 'hidden-draft-course',
            'description' => 'Should not leak.',
            'category' => 'Data Science',
            'level' => 'Beginner',
            'price' => 39.00,
            'instructor_id' => $instructor->id,
            'is_published' => false,
        ]);

        $this->get('/')->assertStatus(200)->assertDontSee($draft->title);
        $this->get('/courses/hidden-draft-course')->assertStatus(404);
        $this->actingAs($student)->get('/courses/hidden-draft-course')->assertStatus(404);
        $this->getJson('/api/v1/courses/hidden-draft-course')->assertStatus(404);
        $this->get('/courses/does-not-exist')->assertStatus(404);
        $this->getJson('/api/v1/courses/does-not-exist')->assertStatus(404);
    }

    public function test_lesson_crud_and_reordering_work_and_non_enrolled_student_sees_titles_only(): void
    {
        $instructor = $this->makeUser('instructor', 'elena.les@studynest.test');
        $student = $this->makeUser('student', 'student.les@studynest.test');

        $course = Course::create([
            'title' => 'Course With Lessons',
            'slug' => 'course-with-lessons',
            'description' => 'Has lessons.',
            'category' => 'Web Development',
            'level' => 'Beginner',
            'price' => 25.00,
            'instructor_id' => $instructor->id,
            'is_published' => true,
        ]);

        $l1 = $this->actingAs($instructor)->postJson("/api/v1/courses/{$course->id}/lessons", [
            'title' => 'First Lesson',
            'content' => 'Protected lesson body 1',
        ])->assertStatus(201)->json('data.id');

        $l2 = $this->actingAs($instructor)->postJson("/api/v1/courses/{$course->id}/lessons", [
            'title' => 'Second Lesson',
            'content' => 'Protected lesson body 2',
        ])->assertStatus(201)->json('data.id');

        $this->actingAs($instructor)->patchJson("/api/v1/courses/{$course->id}/lessons/reorder", [
            'order' => [$l2, $l1],
        ])->assertStatus(200);

        $this->assertEquals(1, Lesson::find($l2)->position);
        $this->assertEquals(2, Lesson::find($l1)->position);

        $publicView = $this->actingAs($student)->get('/courses/course-with-lessons');
        $publicView->assertStatus(200);
        $publicView->assertSee('First Lesson');
        $publicView->assertDontSee('Protected lesson body 1');
    }
}
