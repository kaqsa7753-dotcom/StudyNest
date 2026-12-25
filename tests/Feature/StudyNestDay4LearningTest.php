<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StudyNestDay4LearningTest extends TestCase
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

    public function test_student_can_enrol_in_published_course_and_duplicate_is_prevented(): void
    {
        $instructor = $this->makeUser('instructor', 'elena.d4@studynest.test');
        $student = $this->makeUser('student', 'aisha.d4@studynest.test');

        $course = Course::create([
            'title' => 'Day 4 Enrol Course',
            'slug' => 'day-4-enrol-course',
            'description' => 'Published course.',
            'category' => 'Web Development',
            'level' => 'Beginner',
            'price' => 49.99,
            'instructor_id' => $instructor->id,
            'is_published' => true,
        ]);

        $this->actingAs($student)
            ->post("/courses/{$course->slug}/enrol")
            ->assertRedirect("/courses/{$course->slug}");

        $this->assertDatabaseCount('enrollments', 1);

        // Duplicate enrolment attempt does not create a second record
        $this->actingAs($student)
            ->post("/courses/{$course->slug}/enrol")
            ->assertRedirect("/courses/{$course->slug}");

        $this->assertDatabaseCount('enrollments', 1);
    }

    public function test_guest_and_unpublished_course_enrolment_are_blocked(): void
    {
        $instructor = $this->makeUser('instructor', 'elena.unpub@studynest.test');
        $student = $this->makeUser('student', 'student.unpub@studynest.test');

        $draft = Course::create([
            'title' => 'Draft Course',
            'slug' => 'draft-course-d4',
            'description' => 'Unpublished.',
            'category' => 'Data Science',
            'level' => 'Beginner',
            'price' => 19.00,
            'instructor_id' => $instructor->id,
            'is_published' => false,
        ]);

        $this->post("/courses/{$draft->slug}/enrol")->assertRedirect('/login');
        $this->actingAs($student)->post("/courses/{$draft->slug}/enrol")->assertStatus(404);
    }

    public function test_student_dashboard_shows_only_own_courses_empty_state_and_real_statistics(): void
    {
        $instructor = $this->makeUser('instructor', 'elena.dash@studynest.test');
        $student1 = $this->makeUser('student', 'student1.dash@studynest.test');
        $student2 = $this->makeUser('student', 'student2.dash@studynest.test');

        // Empty state for student2
        $this->actingAs($student2)
            ->get('/student/learning')
            ->assertStatus(200)
            ->assertSee('You have not enrolled in any courses yet')
            ->assertSee('Browse Courses');

        $course = Course::create([
            'title' => 'Student 1 Course',
            'slug' => 'student-1-course',
            'description' => 'Enrolled by student 1.',
            'category' => 'Web Development',
            'level' => 'Beginner',
            'price' => 29.00,
            'instructor_id' => $instructor->id,
            'is_published' => true,
        ]);

        $l1 = Lesson::create(['title' => 'L1', 'content' => 'C1', 'position' => 1, 'course_id' => $course->id]);
        Lesson::create(['title' => 'L2', 'content' => 'C2', 'position' => 2, 'course_id' => $course->id]);

        Enrollment::create([
            'student_id' => $student1->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
            'progress_percentage' => 0,
        ]);

        $this->actingAs($student1)->post("/courses/{$course->slug}/lessons/{$l1->id}/complete");

        $this->actingAs($student1)
            ->get('/student/learning')
            ->assertStatus(200)
            ->assertSee('Student 1 Course')
            ->assertSee('50%');

        $this->actingAs($student2)
            ->get('/student/learning')
            ->assertDontSee('Student 1 Course');
    }

    public function test_lesson_player_content_protection_navigation_and_completion_progress(): void
    {
        $instructor = $this->makeUser('instructor', 'elena.lp@studynest.test');
        $otherInstructor = $this->makeUser('instructor', 'marcus.lp@studynest.test');
        $enrolledStudent = $this->makeUser('student', 'enrolled.lp@studynest.test');
        $nonEnrolledStudent = $this->makeUser('student', 'other.lp@studynest.test');

        $course = Course::create([
            'title' => 'Lesson Player Course',
            'slug' => 'lesson-player-course',
            'description' => 'Course with 2 lessons.',
            'category' => 'Web Development',
            'level' => 'Intermediate',
            'price' => 39.00,
            'instructor_id' => $instructor->id,
            'is_published' => true,
        ]);

        $l1 = Lesson::create(['title' => 'Intro Lesson', 'content' => 'Secret body 1', 'position' => 1, 'course_id' => $course->id]);
        $l2 = Lesson::create(['title' => 'Second Lesson', 'content' => 'Secret body 2', 'position' => 2, 'course_id' => $course->id]);

        Enrollment::create([
            'student_id' => $enrolledStudent->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
            'progress_percentage' => 0,
        ]);

        // Non-enrolled student & other instructor are blocked (403)
        $this->actingAs($nonEnrolledStudent)->get("/courses/{$course->slug}/lessons/{$l1->id}")->assertStatus(403);
        $this->actingAs($otherInstructor)->get("/courses/{$course->slug}/lessons/{$l1->id}")->assertStatus(403);

        // Course owner can preview
        $this->actingAs($instructor)->get("/courses/{$course->slug}/lessons/{$l1->id}")
            ->assertStatus(200)
            ->assertSee('Secret body 1');

        // Enrolled student sees content & Next Lesson link
        $this->actingAs($enrolledStudent)->get("/courses/{$course->slug}/lessons/{$l1->id}")
            ->assertStatus(200)
            ->assertSee('Secret body 1')
            ->assertSee('Next Lesson');

        // Mark L1 & L2 complete -> 100%
        $this->actingAs($enrolledStudent)->post("/courses/{$course->slug}/lessons/{$l1->id}/complete");
        $this->actingAs($enrolledStudent)->post("/courses/{$course->slug}/lessons/{$l2->id}/complete");

        $this->assertEquals(
            100,
            Enrollment::where('student_id', $enrolledStudent->id)->where('course_id', $course->id)->value('progress_percentage')
        );

        // Unmark L2 -> 50%
        $this->actingAs($enrolledStudent)->delete("/courses/{$course->slug}/lessons/{$l2->id}/complete");
        $this->assertEquals(
            50,
            Enrollment::where('student_id', $enrolledStudent->id)->where('course_id', $course->id)->value('progress_percentage')
        );
    }

    public function test_zero_lesson_course_does_not_cause_division_by_zero(): void
    {
        $instructor = $this->makeUser('instructor', 'elena.zero@studynest.test');
        $student = $this->makeUser('student', 'student.zero@studynest.test');

        $course = Course::create([
            'title' => 'Empty Curriculum Course',
            'slug' => 'empty-curriculum-course',
            'description' => 'Zero lessons.',
            'category' => 'UI/UX Design',
            'level' => 'Beginner',
            'price' => 0.00,
            'instructor_id' => $instructor->id,
            'is_published' => true,
        ]);

        Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
            'progress_percentage' => 0,
        ]);

        $this->actingAs($student)->get('/student/learning')
            ->assertStatus(200)
            ->assertSee('Empty Curriculum Course')
            ->assertSee('0 / 0 lessons')
            ->assertSee('0%');
    }
}
