# System Architecture & Design Document

**Project:** EduReg – Student Course Registration System  
**Date:** July 2024  
**Version:** 1.0.0

---

## 1. System Architecture

### Overview

EduReg follows a **Model-View-Controller (MVC)** architecture implemented with the **Laravel 11** framework. The system is separated into two distinct modules: an **Admin Module** and a **Student Module**, each with their own controllers, views, and middleware guards.

```
┌─────────────────────────────────────────────────────┐
│                  CLIENT (Browser)                    │
└─────────────────────┬───────────────────────────────┘
                      │ HTTP Requests
┌─────────────────────▼───────────────────────────────┐
│               LARAVEL APPLICATION                    │
│                                                      │
│  ┌─────────────┐    ┌─────────────┐                 │
│  │ Admin Guard │    │  Auth Guard │                 │
│  │ (admin DB)  │    │ (students)  │                 │
│  └──────┬──────┘    └──────┬──────┘                 │
│         │                  │                         │
│  ┌──────▼──────────────────▼──────┐                 │
│  │           CONTROLLERS           │                 │
│  │  Admin: Dashboard, Students,    │                 │
│  │         Courses, Registrations  │                 │
│  │  Student: CourseController      │                 │
│  └──────────────┬─────────────────┘                 │
│                 │                                    │
│  ┌──────────────▼─────────────────┐                 │
│  │     ELOQUENT MODELS (ORM)       │                 │
│  │  Admin, Student, Course,        │                 │
│  │  Registration                   │                 │
│  └──────────────┬─────────────────┘                 │
└─────────────────┼───────────────────────────────────┘
                  │
┌─────────────────▼───────────────────────────────────┐
│                  MySQL DATABASE                       │
│  Tables: admins, students, courses, registrations    │
└─────────────────────────────────────────────────────┘
```

### Key Architectural Decisions

| Decision | Choice | Rationale |
|----------|--------|-----------|
| Auth System | Multi-Guard (admin + web) | Separate auth for admins vs. students |
| ORM | Eloquent | Familiar Laravel pattern, clean relationships |
| Soft Deletes | Enabled on Students/Courses | Preserve data integrity, audit trail |
| Validation | Laravel Form Requests | Centralized, reusable validation rules |
| Export | Maatwebsite/Excel | Industry-standard Laravel export package |

---

## 2. Database Design

### Entity Relationship Diagram

```
admins                          students
──────────────                  ──────────────────────────
id (PK)                         id (PK)
name                            student_id (UNIQUE) VARCHAR(20)
email (UNIQUE)                  first_name
password                        last_name
                                email (UNIQUE)
                                phone
                                date_of_birth
courses                         gender
──────────────────────          address
id (PK)                         department
course_code (UNIQUE)            year_level
course_name                     status (Active/Inactive/Graduated/Suspended)
description                     photo
credits                         deleted_at (soft delete)
max_students
instructor                      registrations
schedule                        ──────────────────────────
room                            id (PK)
semester                        student_id (FK → students.id)
department                      course_id  (FK → courses.id)
status (Open/Closed/Cancelled)  status (Enrolled/Dropped/Completed/Failed)
deleted_at (soft delete)        grade (DECIMAL 0.00–100.00)
                                remarks
                                registered_at
                                UNIQUE(student_id, course_id)
```

### Normalization

The database is normalized to **3NF (Third Normal Form)**:

- **1NF**: All attributes are atomic; no repeating groups
- **2NF**: No partial dependency (composite key in `registrations` handled via surrogate PK)
- **3NF**: No transitive dependencies; course data stored in `courses` table, not duplicated in `registrations`

### Relationships

| Relationship | Type | Description |
|-------------|------|-------------|
| Student ↔ Registration | One-to-Many | A student has many registrations |
| Course ↔ Registration | One-to-Many | A course has many registrations |
| Student ↔ Course | Many-to-Many via registrations | Students enroll in multiple courses |

### Key Constraints

- `UNIQUE(student_id, course_id)` in `registrations` — prevents duplicate enrollment
- `max_students` on `courses` — enforced at application level before insert
- `deleted_at` (soft delete) on `students` and `courses` — preserves referential integrity

---

## 3. Module Design

### Admin Module

```
/admin
├── login          ← AuthController     (guest:admin)
├── dashboard      ← DashboardController
├── students/      ← StudentController  (CRUD + search + pagination)
├── courses/       ← CourseController   (CRUD + search + pagination)
└── registrations/ ← RegistrationController (view + update + export)
```

### Student Module

```
/student
├── courses        ← Browse available open courses
├── courses/{id}   ← Course detail view
├── courses/{id}/register ← POST: register
├── courses/{id}/drop     ← PATCH: drop
├── registrations  ← My registered courses
└── summary        ← Credit summary and status overview
```

---

## 4. Security Measures

| Measure | Implementation |
|---------|----------------|
| CSRF Protection | Laravel's `@csrf` token on all forms |
| Password Hashing | Bcrypt via Laravel's `Hash::make()` |
| Multi-Guard Auth | Separate `admin` and `web` guards |
| Input Validation | Laravel Form Request classes with strict rules |
| SQL Injection Protection | Eloquent ORM (parameterized queries) |
| Soft Deletes | Data preserved, only marked deleted |
| XSS Protection | Blade `{{ }}` escaping by default |
| Authorization | Middleware-protected route groups |

---

## 5. Assumptions Made During Development

1. **Single-semester view**: The system shows registrations for the current semester. Historical data is retained in the database.

2. **Student authentication**: Students authenticate using email + password. A student's portal is separate from the admin panel.

3. **Course capacity enforcement**: The application enforces `max_students` at the controller level (not via database trigger) for simplicity and flexibility.

4. **Grade management**: Grades are assigned by the admin after course completion. Students cannot modify their own grades.

5. **Soft deletes**: Deleting a student or course performs a soft delete (sets `deleted_at`), preserving registration history for reporting.

6. **Photo upload**: Student profile photos are stored in `storage/app/public/students/` and served via a symbolic link.

7. **Search**: Full-text search is implemented using LIKE queries. For production at scale, Elasticsearch would be recommended.

8. **No email verification**: Simple credential-based login is assumed per the assessment specification ("simple authentication is acceptable").

9. **Unique enrollment constraint**: A student cannot enroll in the same course twice (enforced at both DB and application level).

10. **Excel export**: Requires `maatwebsite/excel` package and PHP extensions: `ext-zip`, `ext-xmlwriter`.

---

## 6. Future Enhancements

- Email notifications on registration/drop events
- Role-based access (Super Admin, Department Admin)
- Student self-registration portal
- Grade point average (GPA) calculation
- Course prerequisite enforcement
- REST API with JWT authentication for mobile apps
- Automated waitlist management when slots open up
