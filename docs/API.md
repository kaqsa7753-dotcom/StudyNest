# StudyNest — Course & Lesson Management API (Day 3)

Base URL: `/api/v1`

All endpoints return a consistent JSON envelope:
- **Success**: `{"success": true, "message": "...", "data": ...}`
- **Error**: `{"success": false, "message": "...", "errors": {...}}`

HTTP Status Codes:
- `200 OK`: Request succeeded.
- `201 Created`: Resource created.
- `400 Bad Request`: Malformed request.
- `401 Unauthorized`: Unauthenticated request to a protected endpoint.
- `403 Forbidden`: Authenticated user lacks role or ownership permission.
- `404 Not Found`: Resource does not exist or draft course is hidden from public/student access.
- `422 Unprocessable Entity`: Validation failed.

---

## Course Endpoints

### `GET /api/v1/courses`
- **Auth**: Optional (Public).
- **Visibility**: Guests & students see published courses only; instructors see published + their own drafts; admins see all.
- **200 Response**:
```json
{
  "success": true,
  "message": "Courses retrieved successfully.",
  "data": [
    {
      "id": 1,
      "title": "Laravel 12 From Scratch: Modern Full-Stack Web Apps",
      "slug": "laravel-12-from-scratch",
      "category": "Web Development",
      "level": "Beginner",
      "price": "49.99",
      "is_published": true
    }
  ]
}
```

### `GET /api/v1/courses/{slug}`
- **Auth**: Optional (Public).
- **Ownership/Visibility**: Published courses are public; unpublished drafts return `404` for guests/students and non-owner instructors.
- **404 Error**: `{"success": false, "message": "Course not found."}`

### `POST /api/v1/courses`
- **Auth / Role**: `instructor` or `admin` (`403` for `student`, `401` for guest).
- **Fields**: `title` (required, 5–100 chars), `description` (required), `category` (required), `level` (required), `price` (required, numeric >= 0).
- **201 Response**: Returns created course (`is_published: false`).

### `PUT /api/v1/courses/{course}`
- **Auth / Ownership**: Course owner (`instructor_id === user.id`) or `admin` (`403` otherwise).
- **Fields**: `title`, `description`, `category`, `level`, `price` (validated).
- **200 Response**: Returns updated course.

### `DELETE /api/v1/courses/{course}`
- **Auth / Ownership**: Course owner or `admin` (`403` otherwise).
- **200 Response**: `{"success": true, "message": "Course deleted successfully.", "data": null}`

### `PATCH /api/v1/courses/{course}/publish` & `PATCH /api/v1/courses/{course}/unpublish`
- **Auth / Ownership**: Course owner or `admin` (`403` otherwise).
- **200 Response**: Returns course with updated `is_published` flag.

---

## Lesson Endpoints

### `POST /api/v1/courses/{course}/lessons`
- **Auth / Ownership**: Course owner or `admin` (`403` otherwise).
- **Fields**: `title` (required, 3–150 chars), `content` (required), `video_url` (nullable URL), `position` (nullable integer >= 1).
- **201 Response**: Returns created lesson.

### `PUT /api/v1/courses/{course}/lessons/{lesson}`
- **Auth / Ownership**: Course owner or `admin` (`403` otherwise); `404` if lesson does not belong to `{course}`.
- **200 Response**: Returns updated lesson.

### `DELETE /api/v1/courses/{course}/lessons/{lesson}`
- **Auth / Ownership**: Course owner or `admin` (`403` otherwise); `404` if lesson does not belong to `{course}`.
- **200 Response**: `{"success": true, "message": "Lesson deleted successfully.", "data": null}`

### `PATCH /api/v1/courses/{course}/lessons/reorder`
- **Auth / Ownership**: Course owner or `admin` (`403` otherwise).
- **Fields**: `order` (required array of lesson IDs in desired order).
- **200 Response**: Returns reordered lessons list.
