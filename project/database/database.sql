CREATE DATABASE IF NOT EXISTS student_information_system;
USE student_information_system;

CREATE TABLE departments (
    department_id INT AUTO_INCREMENT PRIMARY KEY,
    department_name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE courses (
    course_id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL UNIQUE,
    course_name VARCHAR(100) NOT NULL,
    department_id INT NOT NULL,
    credits INT NOT NULL DEFAULT 3,
    FOREIGN KEY (department_id) REFERENCES departments(department_id)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    roll_no VARCHAR(30) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    gender VARCHAR(20),
    date_of_birth DATE,
    address VARCHAR(255),
    department_id INT NOT NULL,
    admission_year INT NOT NULL,
    FOREIGN KEY (department_id) REFERENCES departments(department_id)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE enrollments (
    enrollment_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    semester VARCHAR(20) NOT NULL,
    enrolled_on DATE NOT NULL,
    UNIQUE KEY unique_enrollment (student_id, course_id, semester),
    FOREIGN KEY (student_id) REFERENCES students(student_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(course_id)
        ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE results (
    result_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    semester VARCHAR(20) NOT NULL,
    marks DECIMAL(5,2) NOT NULL,
    grade VARCHAR(5) NOT NULL,
    published_on DATE NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(student_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(course_id)
        ON DELETE CASCADE ON UPDATE CASCADE
);

INSERT INTO departments (department_name) VALUES
('Computer Science and Engineering'),
('Electrical and Electronic Engineering'),
('Business Administration');

INSERT INTO courses (course_code, course_name, department_id, credits) VALUES
('CSE101', 'Database Management Systems', 1, 3),
('CSE102', 'Data Structures', 1, 3),
('EEE101', 'Circuit Theory', 2, 3),
('BBA101', 'Principles of Management', 3, 3);

INSERT INTO students (roll_no, full_name, email, phone, gender, date_of_birth, address, department_id, admission_year) VALUES
('24052374', 'Mrinmoy Sarkar Joti', 'mrinmoy@example.com', '01700000001', 'Male', '2004-02-11', 'Dhaka, Bangladesh', 1, 2024),
('24052362', 'Amit Mojumder', 'amit@example.com', '01700000002', 'Male', '2004-04-15', 'Dhaka, Bangladesh', 1, 2024),
('24052359', 'Aditto Narayon Ghosh Utsho', 'aditto@example.com', '01700000003', 'Male', '2004-06-20', 'Khulna, Bangladesh', 1, 2024),
('24052368', 'K AM Thamid Hossan Moon', 'moon@example.com', '01700000004', 'Male', '2004-08-10', 'Chattogram, Bangladesh', 1, 2024);

INSERT INTO enrollments (student_id, course_id, semester, enrolled_on) VALUES
(1, 1, 'Spring 2026', '2026-01-15'),
(2, 1, 'Spring 2026', '2026-01-15'),
(3, 2, 'Spring 2026', '2026-01-15'),
(4, 1, 'Spring 2026', '2026-01-15');

INSERT INTO results (student_id, course_id, semester, marks, grade, published_on) VALUES
(1, 1, 'Spring 2026', 89.50, 'A', '2026-03-01'),
(2, 1, 'Spring 2026', 84.00, 'A-', '2026-03-01'),
(3, 2, 'Spring 2026', 79.00, 'B+', '2026-03-01'),
(4, 1, 'Spring 2026', 92.00, 'A+', '2026-03-01');
