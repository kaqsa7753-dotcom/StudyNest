<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;

class CoursePolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Course $course): bool
    {
        if ($course->is_published) {
            return true;
        }

        if (! $user) {
            return false;
        }

        return $user->role === 'admin'
            || ($user->role === 'instructor' && $user->id === $course->instructor_id);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['instructor', 'admin'], true);
    }

    public function update(User $user, Course $course): bool
    {
        return $user->role === 'admin'
            || ($user->role === 'instructor' && $user->id === $course->instructor_id);
    }

    public function delete(User $user, Course $course): bool
    {
        return $this->update($user, $course);
    }

    public function publish(User $user, Course $course): bool
    {
        return $this->update($user, $course);
    }
}
