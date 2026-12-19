# StudyNest — System Architecture & Database Design

## 1. Product Description
StudyNest is a modern online learning management platform designed to connect instructors and students in a structured, distraction-free environment. Instructors can publish multi-lesson courses across diverse technical and creative categories, while students can discover courses, enroll, and track their learning progress. Day 1 establishes the core domain model, relational MariaDB/MySQL schema, realistic seed data, and a responsive, database-driven course catalog homepage built with Laravel 12 and Blade.

## 2. Technology Stack & Rationale
- **PHP 8.2+**: Provides modern type safety (enums, typed properties, readonly classes) and strong performance.
- **Laravel 12**: Offers a mature MVC framework with expressive Eloquent ORM, schema migrations, seeders, and built-in testing.
- **MySQL / MariaDB**: Reliable relational database with ACID compliance, foreign key enforcement, composite unique constraints, and check constraints.
- **Laravel Eloquent ORM**: Simplifies relationship modeling (`hasMany`, `belongsTo`, `belongsToMany`) and prevents SQL injection via prepared statements.
- **Blade Templates**: Server-rendered templating with zero frontend build complexity, ideal for fast, SEO-friendly pages.
- **HTML5, CSS3 & Minimal Vanilla JS**: Clean, responsive UI without heavy SPA frameworks (React/Vue).
- **Laravel Pint**: Official opinionated PHP code style fixer ensuring consistent PSR-12 / Laravel formatting.

## 3. Frontend, Backend & Database Communication Flow
1. **Browser Request**: A user visits `/` (the StudyNest homepage).
2. **Routing**: `routes/web.php` dispatches `GET /` to `HomeController@index`.
3. **Controller & Eloquent**: `HomeController` queries `Course::with('instructor')->withCount('lessons')->latest()->get()` via Eloquent.
4. **Database**: MariaDB executes the parameterized SQL queries and returns course and instructor records.
5. **View Rendering**: `HomeController` passes the `$courses` collection to `resources/views/home.blade.php`.
6. **Response**: Blade compiles the HTML5/CSS3 response and returns it to the browser.

## 4. Architecture Diagram

```mermaid
flowchart LR
    Client["Browser (HTML5 / CSS3 / Vanilla JS)"] -->|"HTTP GET /"| Routes["routes/web.php"]
    Routes --> Controller["HomeController"]
    Controller -->|"Eloquent ORM"| Models["Models (User, Course, Lesson, Enrollment)"]
    Models -->|"PDO / SQL"| DB[("MariaDB / MySQL")]
    DB -->|"Result Sets"| Models
    Models -->|"Collections"| Controller
    Controller -->|"View Data"| Blade["Blade Views (home.blade.php)"]
    Blade -->|"Rendered HTML"| Client
```

## 5. Project Folder Structure
- `app/Http/Controllers/` — HTTP request handlers (`HomeController.php`).
- `app/Models/` — Eloquent models (`User.php`, `Course.php`, `Lesson.php`, `Enrollment.php`).
- `database/migrations/` — Versioned schema definitions for users, courses, lessons, and enrollments.
- `database/seeders/` — Idempotent seeders (`DatabaseSeeder.php`, `UserSeeder.php`, `CourseSeeder.php`, `LessonSeeder.php`, `EnrollmentSeeder.php`).
- `docs/` — Architecture and design documentation (`ARCHITECTURE.md`).
- `resources/views/` — Blade templates (`layouts/app.blade.php`, `home.blade.php`).
- `routes/web.php` — Web route definitions.
- `tests/Feature/` & `tests/Unit/` — Automated PHPUnit feature and relationship tests.

## 6. Future Phases & Scalability
- **Day 2 (Authentication & Authorization)**: Add login, registration, password reset, and role-based middleware (`student`, `instructor`, `admin`).
- **Course Detail & Lesson Player**: Dedicated `/courses/{slug}` pages with ordered lesson playback and progress tracking.
- **Instructor Dashboard**: CRUD interfaces for instructors to create courses and manage lessons.
- **Search, Filtering & Pagination**: Category/level filters and full-text search on the catalog.

## 7. Building Day 2 Authentication on Today's `User` Model
Today's `users` table already includes `name`, `email` (unique), `password` (hashed), and `role` (`student`, `instructor`, `admin`). Day 2 will layer Laravel's `Authenticatable` session guards, login/registration controllers, and role-based policies directly onto this model without breaking existing course or enrollment foreign keys.

---

## 8. Database Design: Relationships, Constraints & Indexes

### Entity Relationships
- **User ↔ Course**: One-to-Many (`User::courses()`, `Course::instructor()`). An instructor (`users.id`) can create multiple courses; each course belongs to one instructor.
- **Course ↔ Lesson**: One-to-Many (`Course::lessons()`, `Lesson::course()`). A course has multiple ordered lessons; each lesson belongs to one course.
- **User ↔ Course (via Enrollment)**: Many-to-Many (`User::enrolledCourses()`, `Course::students()`, plus `Enrollment` pivot/model). A student can enroll in multiple courses, and a course can have multiple enrolled students.

### Constraints & Delete Behavior
- `users.email`: `UNIQUE` index.
- `users.role`: `ENUM('student', 'instructor', 'admin')` (default `'student'`), indexed for role-based queries.
- `courses.slug`: `UNIQUE` index.
- `courses.price`: `DECIMAL(8, 2)` (default `0.00`).
- `courses.instructor_id`: Foreign key → `users.id` with `ON DELETE CASCADE` (removing an instructor removes their courses) and index on `(category, level)`.
- `lessons.course_id`: Foreign key → `courses.id` with `ON DELETE CASCADE` (removing a course removes its lessons) and composite index on `(course_id, position)`.
- `enrollments.student_id`: Foreign key → `users.id` with `ON DELETE CASCADE`.
- `enrollments.course_id`: Foreign key → `courses.id` with `ON DELETE CASCADE`.
- `enrollments (student_id, course_id)`: `UNIQUE` composite constraint preventing duplicate student enrollments in the same course.
- `enrollments.progress_percentage`: `UNSIGNED TINYINT` (default `0`) with database `CHECK (progress_percentage >= 0 AND progress_percentage <= 100)` constraint (plus model-level validation).
