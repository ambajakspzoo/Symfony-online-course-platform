# Online Course Platform

A Symfony 7 PHP application for managing online courses, instructors, students, and enrollments through a web dashboard and REST API.

## Features

- **Courses** — create draft courses, add lessons, and publish to the catalog
- **Lessons** — ordered content with duration and free preview support
- **Categories** — organize courses by topic
- **Instructors** — course creators with profiles
- **Students** — learners who enroll in published courses
- **Enrollments** — track progress and completion status
- **Dashboard** — course/enrollment overview and recent activity
- **REST API** — JSON endpoints under `/api`

## Requirements

- PHP 8.2+
- Composer
- SQLite (default), or MySQL/PostgreSQL

## Quick Start

```bash
cd /Users/mpc/dev/symfony-online-course-platform
composer install
php bin/console doctrine:migrations:diff
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console app:seed
php -S localhost:8000 -t public
```

Open [http://localhost:8000](http://localhost:8000)

## Course Lifecycle

```
draft → (add lessons) → publish → archived
```

Students can only enroll in **published** courses.

## REST API

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/dashboard` | Dashboard stats |
| GET/POST | `/api/courses` | List / create courses |
| GET | `/api/courses/{id}` | Course details |
| POST | `/api/courses/{id}/publish` | Publish course |
| POST | `/api/courses/{id}/lessons` | Add lesson |
| GET/POST | `/api/enrollments` | List / create enrollments |
| PATCH | `/api/enrollments/{id}/progress` | Update progress |
| GET | `/api/categories` | List categories |
| GET/POST | `/api/instructors` | List / create instructors |
| GET/POST | `/api/students` | List / create students |

### Example

```bash
curl -X POST http://localhost:8000/api/courses \
  -H 'Content-Type: application/json' \
  -d '{
    "instructorId": 1,
    "categoryId": 1,
    "title": "PHP Advanced Patterns",
    "description": "Deep dive into design patterns in PHP.",
    "price": "29.99",
    "level": "intermediate"
  }'
```

## Project Structure

```
src/
├── Entity/       Course, Lesson, Category, Instructor, Student, Enrollment
├── Enum/         CourseStatus, CourseLevel, EnrollmentStatus
├── Service/      CourseService, EnrollmentService, SlugGenerator
├── Controller/   Web + Api controllers
└── Command/      app:seed
```

## License

MIT
