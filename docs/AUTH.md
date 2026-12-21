# StudyNest — Authentication & Authorization Architecture (Day 2)

## 1. Authentication Flow
- **Registration (`GET/POST /register`)**: Validates `name`, `email` (unique), `password` (min 8, confirmed), and `role` (`student` or `instructor` only; `admin` is rejected). Hashes the password with `Hash::make()`, logs the user in, regenerates the session ID, and redirects to `/dashboard`.
- **Login (`GET/POST /login`)**: Validates `email` and `password`, checks brute-force rate limits, verifies credentials via `Auth::attempt()`, clears the rate limiter on success, regenerates the session ID, and redirects to `/dashboard`. Failed logins return a single generic error: `Invalid email or password`.
- **Logout (`POST /logout`)**: Logs out via `Auth::logout()`, invalidates the session (`$request->session()->invalidate()`), regenerates the CSRF token (`$request->session()->regenerateToken()`), and redirects to `/`.

## 2. Password Hashing Approach
- Passwords are hashed using Laravel's `Hash::make()` (bcrypt by default, configured in `config/hashing.php`).
- Plaintext passwords are never stored or logged.

## 3. Session & Cookie Handling
- **Session Driver**: Database-backed sessions (`SESSION_DRIVER=database` in `.env` / `config/session.php`).
- **Cookie Security**: `http_only => true` (prevents JavaScript `document.cookie` access) and `same_site => 'lax'` (mitigates CSRF). No authentication tokens are stored in `localStorage`.
- **Back-Button Cache Prevention**: Protected routes use the `no-cache` middleware (`PreventBackHistory`), which sets `Cache-Control: no-store, no-cache, must-revalidate, max-age=0`, `Pragma: no-cache`, and `Expires: Sat, 01 Jan 2000 00:00:00 GMT`.

## 4. Role-Based Access Rules
- Implemented via `EnsureUserHasRole` (`role` middleware alias in `bootstrap/app.php`):
  - `/dashboard`: Any authenticated user.
  - `/student/learning`: `student` or `admin` (`403` for `instructor`).
  - `/instructor/courses`: `instructor` or `admin` (`403` for `student`).
  - `/admin`: `admin` only (`403` for `student` and `instructor`).

## 5. Rate-Limiting Strategy & Limitations
- **Strategy**: `LoginController` uses Laravel's `RateLimiter` keyed by `strtolower(email) | ip_address`. After **5 failed attempts**, further attempts are blocked for **15 minutes (900 seconds)**. Successful login clears the counter.
- **Limitations**:
  - Keyed by `email + IP`, so an attacker rotating IPs (distributed brute force) can bypass per-IP limits.
  - Relies on the configured cache store (if cache is cleared or in-memory during tests, counters reset).

## 6. Fictional Test Accounts (Seeded via `UserSeeder`)
All seeded accounts share the development password: `StudyNest#2026`
- **Admin**: `admin@studynest.test` (role: `admin`)
- **Instructor**: `elena.vance@studynest.test` (role: `instructor`)
- **Student**: `aisha.rahman@studynest.test` (role: `student`)

## 7. Future Security Improvement
- **Email Verification & Password Reset**: Require signed email verification links (`MustVerifyEmail`) before accessing protected features, and implement time-limited password reset tokens.
