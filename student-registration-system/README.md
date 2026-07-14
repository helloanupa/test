# EduReg — Student Course Registration System

> A full-stack web application built with **Laravel 11** + **MySQL** that allows students to register for courses and administrators to manage students, courses, and registrations.

---

## 📋 Table of Contents

1. [Features](#features)
2. [Tech Stack](#tech-stack)
3. [Project Structure](#project-structure)
4. [Database Design](#database-design)
5. [Setup Instructions](#setup-instructions)
6. [Demo (Standalone HTML)](#demo-standalone-html)
7. [Admin Credentials](#admin-credentials)
8. [API Routes](#api-routes)

---

## ✅ Features

### Student Module
- 🔍 Browse and search available courses
- 📝 Register for one or more courses (capacity validation)
- 📋 View registered courses with schedule and room info
- ❌ Drop a registered course
- 📊 View registration summary with credit totals
- 🔽 Filter courses by department, credits; sort by various columns

### Admin Module
- 🔐 Secure admin login with session-based authentication
- 👨‍🎓 **Students CRUD** — Create, Read, Update, Soft Delete with photo upload
- 📚 **Courses CRUD** — Create, Read, Update, Soft Delete with enrollment capacity
- 📋 **View All Registrations** — filter by status, course; update registration status inline
- 🔍 Search students or courses across all fields
- 📊 Dashboard with statistics, top course chart, recent registrations
- 📄 Export registrations to **Excel** (XLSX) and **CSV**
- 📑 Pagination (15 per page for students/courses, 20 for registrations)

---

## 🛠 Tech Stack

| Layer      | Technology                          |
|-----------|--------------------------------------|
| Backend    | PHP 8.2 / Laravel 11                |
| Database   | MySQL 8.0                           |
| Frontend   | Blade templates + Vanilla CSS/JS    |
| Auth       | Laravel built-in guard (multi-auth) |
| Export     | Maatwebsite/Laravel-Excel           |
| Validation | Laravel Form Request classes        |

---

## 📁 Project Structure

```
student-registration-system/
├── app/
│   ├── Exports/
│   │   └── RegistrationsExport.php       # Excel export
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── AuthController.php
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── StudentController.php
│   │   │   │   ├── CourseController.php
│   │   │   │   └── RegistrationController.php
│   │   │   └── Student/
│   │   │       └── CourseController.php
│   │   └── Middleware/
│   └── Models/
│       ├── Admin.php
│       ├── Student.php
│       ├── Course.php
│       └── Registration.php
├── database/
│   ├── migrations/
│   └── schema.sql                        # ← Import this first!
├── public/                               # Standalone HTML demo
│   ├── index.html                        # Admin login
│   ├── admin-dashboard.html
│   ├── admin-students.html
│   ├── admin-courses.html
│   ├── admin-registrations.html
│   └── student-dashboard.html
├── resources/views/
│   ├── auth/
│   ├── admin/
│   └── student/
├── routes/
│   └── web.php
├── docs/
│   └── system-architecture.md
├── composer.json
├── .env.example
└── README.md
```

---

## 🗄 Database Design

```
students              courses               registrations
──────────────        ──────────────        ──────────────────────
id (PK)               id (PK)               id (PK)
student_id (UNIQUE)   course_code (UNIQUE)  student_id (FK→students)
first_name            course_name           course_id  (FK→courses)
last_name             description           status (Enrolled/Dropped/Completed/Failed)
email (UNIQUE)        credits               grade
phone                 max_students          remarks
date_of_birth         instructor            registered_at
gender                schedule              updated_at
address               room
department            semester              UNIQUE(student_id, course_id)
year_level            department
status                status
photo                 deleted_at
deleted_at

admins
──────────────
id (PK)
name
email (UNIQUE)
password
remember_token
```

---

## 🚀 Setup Instructions

### Prerequisites

| Requirement | Minimum Version |
|------------|----------------|
| PHP        | 8.2+           |
| Composer   | 2.x            |
| MySQL      | 8.0+           |
| Node.js    | 18+ (optional) |

### Step 1 — Clone / Copy the Project

```bash
cd /your/www/directory
# Place the project folder here
```

### Step 2 — Install PHP Dependencies

```bash
cd student-registration-system
composer install
```

### Step 3 — Configure Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and update:
```
DB_DATABASE=student_registration_db
DB_USERNAME=root
DB_PASSWORD=your_mysql_password
```

### Step 4 — Create Database and Import Schema

```bash
# Option A: Using MySQL CLI
mysql -u root -p -e "CREATE DATABASE student_registration_db;"
mysql -u root -p student_registration_db < database/schema.sql

# Option B: Using phpMyAdmin
# 1. Create database "student_registration_db"
# 2. Import database/schema.sql
```

### Step 5 — Run the Application

```bash
php artisan serve
```

Visit: **http://localhost:8000**

---

## 🖥 Demo (Standalone HTML)

The `/public` folder contains fully functional standalone HTML files. Open them directly in any browser — no server required!

| File                         | Description                    |
|-----------------------------|--------------------------------|
| `public/index.html`          | Admin Login                    |
| `public/admin-dashboard.html`| Admin Dashboard with stats     |
| `public/admin-students.html` | Students CRUD management       |
| `public/admin-courses.html`  | Courses CRUD management        |
| `public/admin-registrations.html` | All registrations + export |
| `public/student-dashboard.html`   | Student portal (register/drop) |

> Open `public/index.html` in your browser → click "Sign In" → explore all pages.

---

## 🔑 Admin Credentials

| Field    | Value               |
|---------|---------------------|
| Email   | admin@school.edu    |
| Password | password           |

---

## 🛣 API Routes

### Admin Routes (`/admin/*`)
| Method | Route                          | Description              |
|--------|-------------------------------|--------------------------|
| GET    | /admin/login                  | Login form               |
| POST   | /admin/login                  | Authenticate             |
| POST   | /admin/logout                 | Logout                   |
| GET    | /admin/dashboard              | Dashboard                |
| GET    | /admin/students               | List students (paginated)|
| POST   | /admin/students               | Create student           |
| GET    | /admin/students/{id}          | View student             |
| PUT    | /admin/students/{id}          | Update student           |
| DELETE | /admin/students/{id}          | Delete student           |
| GET    | /admin/courses                | List courses             |
| POST   | /admin/courses                | Create course            |
| GET    | /admin/courses/{id}           | View course              |
| PUT    | /admin/courses/{id}           | Update course            |
| DELETE | /admin/courses/{id}           | Delete course            |
| GET    | /admin/registrations          | All registrations        |
| PATCH  | /admin/registrations/{id}     | Update registration      |
| GET    | /admin/registrations/export   | Export to Excel          |

### Student Routes (`/student/*`)
| Method | Route                            | Description                |
|--------|----------------------------------|----------------------------|
| GET    | /student/courses                 | Browse available courses   |
| GET    | /student/courses/{id}            | Course detail              |
| POST   | /student/courses/{id}/register   | Register for course        |
| PATCH  | /student/courses/{id}/drop       | Drop a course              |
| GET    | /student/registrations           | My registered courses      |
| GET    | /student/summary                 | Registration summary       |

---

## 👨‍💻 Author

Developed as part of the **Software Engineer Intern Assessment**.  
Built with care, clean code, full validation, and a premium UI/UX.
