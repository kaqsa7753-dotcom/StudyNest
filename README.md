# StudyNest — Online Learning Platform (Day 1)

StudyNest is a full-stack online learning management platform built with **Laravel 12**, **PHP 8.2+**, **MySQL / MariaDB**, and **Blade**. Day 1 establishes the relational database schema, Eloquent models, realistic seed data, automated tests, and a responsive, database-driven course catalog homepage.

## Features (Day 1)
- **Relational Database Schema**: `users`, `courses`, `lessons`, and `enrollments` with foreign keys, unique constraints, composite indexes, and progress validation (`0–100`).
- **Eloquent Models & Relationships**: `User`, `Course`, `Lesson`, and `Enrollment` with `hasMany`, `belongsTo`, and `belongsToMany` associations.
- **Idempotent Seeders**: 2 instructors, 6 students, 6 courses across 4 categories, 3–4 lessons per course, and 8 student enrollments.
- **Database-Driven Homepage**: Responsive Blade UI displaying live courses, categories, levels, instructor names, lesson counts, and prices.
- **Automated Testing & Formatting**: PHPUnit feature/relationship tests and Laravel Pint code style verification.

## Technology Stack
- PHP 8.2+
- Laravel 12
- MySQL / MariaDB
- Laravel Eloquent ORM & Blade Templates
- HTML5, CSS3, Minimal Vanilla JS
- Laravel Pint & PHPUnit

## Requirements
- PHP >= 8.2
- Composer >= 2.0
- MySQL 8.0+ or MariaDB 10.4+
- Git

## Installation & Setup

1. **Clone the repository**
   ```bash
   git clone <your-repo-url> studynest
   cd studynest
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update `.env` with your local MariaDB/MySQL credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=studynest
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Create the database**
   ```sql
   CREATE DATABASE studynest CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

5. **Run migrations & seeders**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Run the application**
   ```bash
   php artisan serve
   ```
   Visit `http://127.0.0.1:8000` in your browser.

## Running Tests & Code Formatting
```bash
php artisan test
./vendor/bin/pint --test
```

## Screenshots
- Save a full-page screenshot of the running homepage (`http://127.0.0.1:8000`) to `screenshots/homepage.png` after starting MariaDB and seeding the database.

## Architecture, Auth & API Documentation
- [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md) — System architecture, database schema, and Day 1 design.
- [`docs/AUTH.md`](docs/AUTH.md) — Day 2 authentication, session security, RBAC, and rate limiting.
- [`docs/API.md`](docs/API.md) — Day 3 Course & Lesson Management API and ownership rules.
- [`docs/LEARNING.md`](docs/LEARNING.md) — Day 4 enrolment, student dashboard, lesson player, and progress tracking.
