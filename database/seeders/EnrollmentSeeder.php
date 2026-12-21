<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    public function run(): void
    {
        $students = User::where('role', 'student')->orderBy('id')->get();
        $courses = Course::orderBy('id')->get();

        if ($students->isEmpty() || $courses->isEmpty()) {
            return;
        }

        $enrollments = [
            [$students[0]->id, $courses[0]->id, 85],
            [$students[0]->id, $courses[2]->id, 40],
            [$students[1]->id, $courses[0]->id, 100],
            [$students[1]->id, $courses[1]->id, 25],
            [$students[2]->id, $courses[3]->id, 60],
            [$students[3]->id, $courses[4]->id, 15],
            [$students[4]->id, $courses[5]->id, 50],
            [$students[5]->id, $courses[1]->id, 0],
        ];

        foreach ($enrollments as [$studentId, $courseId, $progress]) {
            Enrollment::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'course_id' => $courseId,
                ],
                [
                    'enrolled_at' => now()->subDays(rand(1, 30)),
                    'progress_percentage' => $progress,
                ]
            );
        }
    }
}
