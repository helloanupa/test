-- ============================================================
-- Student Course Registration System - Database Schema
-- Compatible with MySQL 8.0+
-- ============================================================

CREATE DATABASE IF NOT EXISTS student_registration_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE student_registration_db;

-- ============================================================
-- Table: admins
-- ============================================================
CREATE TABLE IF NOT EXISTS admins (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: students
-- ============================================================
CREATE TABLE IF NOT EXISTS students (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id      VARCHAR(20) NOT NULL UNIQUE COMMENT 'e.g. STU-2024-001',
    first_name      VARCHAR(100) NOT NULL,
    last_name       VARCHAR(100) NOT NULL,
    email           VARCHAR(150) NOT NULL UNIQUE,
    phone           VARCHAR(20) NULL,
    date_of_birth   DATE NULL,
    gender          ENUM('Male', 'Female', 'Other') NULL,
    address         TEXT NULL,
    department      VARCHAR(100) NULL,
    year_level      TINYINT UNSIGNED NULL COMMENT '1=First Year, 2=Second Year, etc.',
    status          ENUM('Active', 'Inactive', 'Graduated', 'Suspended') DEFAULT 'Active',
    photo           VARCHAR(255) NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at      TIMESTAMP NULL COMMENT 'Soft delete'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: courses
-- ============================================================
CREATE TABLE IF NOT EXISTS courses (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    course_code     VARCHAR(20) NOT NULL UNIQUE COMMENT 'e.g. CS101',
    course_name     VARCHAR(200) NOT NULL,
    description     TEXT NULL,
    credits         TINYINT UNSIGNED NOT NULL DEFAULT 3,
    max_students    SMALLINT UNSIGNED NOT NULL DEFAULT 30,
    instructor      VARCHAR(150) NULL,
    schedule        VARCHAR(200) NULL COMMENT 'e.g. Mon/Wed 10:00-11:30',
    room            VARCHAR(50) NULL,
    semester        VARCHAR(50) NULL COMMENT 'e.g. 2024-1st',
    department      VARCHAR(100) NULL,
    status          ENUM('Open', 'Closed', 'Cancelled') DEFAULT 'Open',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at      TIMESTAMP NULL COMMENT 'Soft delete'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: registrations
-- ============================================================
CREATE TABLE IF NOT EXISTS registrations (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id      INT UNSIGNED NOT NULL,
    course_id       INT UNSIGNED NOT NULL,
    status          ENUM('Enrolled', 'Dropped', 'Completed', 'Failed') DEFAULT 'Enrolled',
    grade           DECIMAL(4,2) NULL COMMENT 'Final grade (0.00 - 100.00)',
    remarks         TEXT NULL,
    registered_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_reg_student FOREIGN KEY (student_id)
        REFERENCES students(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_reg_course FOREIGN KEY (course_id)
        REFERENCES courses(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT uq_student_course UNIQUE (student_id, course_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Indexes for performance
-- ============================================================
CREATE INDEX idx_students_email       ON students(email);
CREATE INDEX idx_students_student_id  ON students(student_id);
CREATE INDEX idx_students_status      ON students(status);
CREATE INDEX idx_courses_code         ON courses(course_code);
CREATE INDEX idx_courses_status       ON courses(status);
CREATE INDEX idx_reg_student          ON registrations(student_id);
CREATE INDEX idx_reg_course           ON registrations(course_id);
CREATE INDEX idx_reg_status           ON registrations(status);

-- ============================================================
-- Seed Data: Admins (password: Admin@123 hashed with bcrypt)
-- ============================================================
INSERT INTO admins (name, email, password) VALUES
('Super Admin', 'admin@school.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('John Manager', 'manager@school.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- ============================================================
-- Seed Data: Courses
-- ============================================================
INSERT INTO courses (course_code, course_name, description, credits, max_students, instructor, schedule, room, semester, department, status) VALUES
('CS101', 'Introduction to Computer Science', 'Fundamentals of computing, algorithms, and programming concepts.', 3, 40, 'Dr. Alice Johnson', 'Mon/Wed 08:00-09:30', 'ICT-101', '2024-1st', 'Computer Science', 'Open'),
('CS201', 'Data Structures & Algorithms', 'Arrays, linked lists, trees, graphs, sorting and searching algorithms.', 3, 35, 'Prof. Bob Smith', 'Tue/Thu 10:00-11:30', 'ICT-102', '2024-1st', 'Computer Science', 'Open'),
('CS301', 'Database Management Systems', 'Relational databases, SQL, normalization and transaction management.', 3, 30, 'Dr. Carol White', 'Mon/Wed 13:00-14:30', 'ICT-201', '2024-1st', 'Computer Science', 'Open'),
('CS401', 'Software Engineering', 'SDLC methodologies, design patterns, testing and project management.', 3, 30, 'Prof. David Lee', 'Fri 08:00-11:00', 'ICT-202', '2024-1st', 'Computer Science', 'Open'),
('MATH101', 'Calculus I', 'Limits, derivatives, and introductory integration with applications.', 4, 50, 'Dr. Emily Brown', 'Mon/Wed/Fri 09:00-10:00', 'MATH-101', '2024-1st', 'Mathematics', 'Open'),
('MATH201', 'Discrete Mathematics', 'Logic, sets, relations, graph theory, and combinatorics.', 3, 40, 'Prof. Frank Davis', 'Tue/Thu 13:00-14:30', 'MATH-102', '2024-1st', 'Mathematics', 'Open'),
('ENG101', 'Technical Writing', 'Professional writing skills for engineers and technical professionals.', 2, 35, 'Ms. Grace Wilson', 'Wed/Fri 10:00-11:00', 'HUM-101', '2024-1st', 'General Education', 'Open'),
('NET201', 'Computer Networks', 'OSI model, TCP/IP, routing protocols and network security basics.', 3, 30, 'Dr. Henry Martinez', 'Tue/Thu 08:00-09:30', 'ICT-301', '2024-1st', 'Computer Science', 'Open'),
('WEB301', 'Web Development', 'HTML, CSS, JavaScript, and modern frameworks for web applications.', 3, 35, 'Prof. Isabella Garcia', 'Mon/Thu 14:30-16:00', 'ICT-102', '2024-1st', 'Computer Science', 'Open'),
('AI401', 'Artificial Intelligence', 'Machine learning, neural networks, and AI application development.', 3, 25, 'Dr. James Thompson', 'Wed/Fri 13:00-14:30', 'ICT-401', '2024-1st', 'Computer Science', 'Open'),
('PHY101', 'Physics for Engineers', 'Mechanics, thermodynamics, electromagnetism for engineering students.', 4, 45, 'Prof. Karen Anderson', 'Mon/Wed/Fri 11:00-12:00', 'SCI-101', '2024-1st', 'Science', 'Open'),
('CS350', 'Operating Systems', 'Process management, memory management, file systems and I/O.', 3, 30, 'Dr. Liam Jackson', 'Tue/Thu 15:00-16:30', 'ICT-201', '2024-1st', 'Computer Science', 'Closed');

-- ============================================================
-- Seed Data: Students
-- ============================================================
INSERT INTO students (student_id, first_name, last_name, email, phone, date_of_birth, gender, department, year_level, status) VALUES
('STU-2024-001', 'Alex', 'Chen', 'alex.chen@student.edu', '+1-555-0101', '2003-03-15', 'Male', 'Computer Science', 2, 'Active'),
('STU-2024-002', 'Maria', 'Santos', 'maria.santos@student.edu', '+1-555-0102', '2002-07-22', 'Female', 'Computer Science', 3, 'Active'),
('STU-2024-003', 'James', 'Williams', 'james.williams@student.edu', '+1-555-0103', '2001-11-08', 'Male', 'Mathematics', 4, 'Active'),
('STU-2024-004', 'Priya', 'Sharma', 'priya.sharma@student.edu', '+1-555-0104', '2003-05-30', 'Female', 'Computer Science', 2, 'Active'),
('STU-2024-005', 'Carlos', 'Rivera', 'carlos.rivera@student.edu', '+1-555-0105', '2002-09-14', 'Male', 'Science', 3, 'Active'),
('STU-2024-006', 'Sophie', 'Martin', 'sophie.martin@student.edu', '+1-555-0106', '2004-01-25', 'Female', 'Computer Science', 1, 'Active'),
('STU-2024-007', 'Aiden', 'Kim', 'aiden.kim@student.edu', '+1-555-0107', '2003-08-12', 'Male', 'Computer Science', 2, 'Active'),
('STU-2024-008', 'Fatima', 'Hassan', 'fatima.hassan@student.edu', '+1-555-0108', '2002-04-18', 'Female', 'Mathematics', 3, 'Active'),
('STU-2024-009', 'Luca', 'Ferrari', 'luca.ferrari@student.edu', '+1-555-0109', '2001-12-03', 'Male', 'Science', 4, 'Inactive'),
('STU-2024-010', 'Emma', 'Johnson', 'emma.johnson@student.edu', '+1-555-0110', '2003-06-27', 'Female', 'Computer Science', 2, 'Active');

-- ============================================================
-- Seed Data: Registrations
-- ============================================================
INSERT INTO registrations (student_id, course_id, status, grade) VALUES
(1, 1, 'Enrolled', NULL),
(1, 2, 'Enrolled', NULL),
(1, 5, 'Enrolled', NULL),
(2, 1, 'Enrolled', NULL),
(2, 3, 'Enrolled', NULL),
(2, 9, 'Enrolled', NULL),
(3, 5, 'Enrolled', NULL),
(3, 6, 'Enrolled', NULL),
(3, 7, 'Enrolled', NULL),
(4, 1, 'Enrolled', NULL),
(4, 2, 'Enrolled', NULL),
(4, 9, 'Enrolled', NULL),
(5, 5, 'Enrolled', NULL),
(5, 11, 'Enrolled', NULL),
(6, 1, 'Enrolled', NULL),
(6, 7, 'Enrolled', NULL),
(7, 2, 'Enrolled', NULL),
(7, 8, 'Enrolled', NULL),
(7, 10, 'Enrolled', NULL),
(8, 6, 'Enrolled', NULL),
(8, 7, 'Enrolled', NULL),
(10, 1, 'Enrolled', NULL),
(10, 3, 'Enrolled', NULL),
(10, 9, 'Enrolled', NULL);
