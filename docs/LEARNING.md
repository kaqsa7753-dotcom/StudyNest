# StudyNest — Enrolment, Student Dashboard & Progress Tracking (Day 4)

## 1. Enrolment Workflow
- Authenticated students can enrol in any **published** course via `POST /courses/{slug}/enrol` (`EnrollmentController@store`).
- Payment is simulated (no payment gateway or card details are collected).
- Duplicate enrolments are prevented at both the **database level** (`UNIQUE(student_id, course_id)` on `enrollments`) and **application level** inside a `DB::transaction()`.
- Unpublished courses return `404` on enrolment attempts.
- Once enrolled, the **Enrol Now** button on the course detail page is replaced with **Continue Learning**.

## 2. Student Dashboard (`My Learning`)
- Accessible at `/student/learning` (and `/dashboard` for students).
- Displays real database statistics scoped to the authenticated student:
  - **Enrolled Courses**: total count of enrolled courses.
  - **Completed Lessons**: total count of completed lessons across enrolled courses.
  - **Average Progress**: mean completion percentage across enrolled courses.
- Each enrolled course card shows title, instructor name, category, accessible progress bar (`role="progressbar"`), percentage, completed/total lessons, and a **Continue Learning** button linking to the next incomplete lesson.
- Students with no enrolments see a friendly empty state with a **Browse Courses** button.

## 3. Lesson Player & Completion
- Dedicated player at `GET /courses/{slug}/lessons/{lesson}` (`LessonPlayerController@show`).
- Displays course title, lesson title, styled video placeholder, lesson content, Previous/Next Lesson navigation, and a **Mark as Complete** / **Completed (Mark Incomplete)** toggle (`POST` / `DELETE /courses/{slug}/lessons/{lesson}/complete`).
- Completions are stored in `lesson_completions` with `UNIQUE(student_id, lesson_id)`.

## 4. Server-Side Progress Calculation
- Progress is calculated on the server from actual `lesson_completions` records:
  `round((completed_lessons / total_lessons) * 100)`
- Zero-lesson courses safely evaluate to `0%` without division-by-zero errors.

## 5. Content Protection
- Guests and non-enrolled students can view published course details and lesson titles, but **not** lesson content.
- Direct URL access to `/courses/{slug}/lessons/{lesson}` returns `403` for non-enrolled students and non-owner instructors, and `404` for unpublished courses.
- Course owners (instructors) and admins can preview full lesson content.
