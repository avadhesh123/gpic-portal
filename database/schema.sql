-- ============================================================
-- GPIC School Portal — Complete Database Schema
-- Global Public Inter College, Gola Gokarannath
-- ============================================================

-- 1. Academic Sessions
CREATE TABLE academic_sessions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,              -- '2026-27'
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    is_active BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- 2. Classes
CREATE TABLE classes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,              -- 'Class 1', 'Class 10', 'Class 12'
    numeric_name TINYINT UNSIGNED NOT NULL, -- 1, 10, 12
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- 3. Sections
CREATE TABLE sections (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    class_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(10) NOT NULL,              -- 'A', 'B', 'C'
    capacity INT UNSIGNED DEFAULT 40,
    FOREIGN KEY (class_id) REFERENCES classes(id),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- 4. Subjects
CREATE TABLE subjects (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,             -- 'Mathematics', 'Hindi', 'English'
    code VARCHAR(20) NULL,                  -- 'MATH', 'HIN'
    type ENUM('compulsory', 'optional') DEFAULT 'compulsory',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- 5. Class-Subject mapping (which subjects in which class)
CREATE TABLE class_subject (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    class_id BIGINT UNSIGNED NOT NULL,
    subject_id BIGINT UNSIGNED NOT NULL,
    FOREIGN KEY (class_id) REFERENCES classes(id),
    FOREIGN KEY (subject_id) REFERENCES subjects(id),
    UNIQUE KEY (class_id, subject_id)
);

-- 6. Users (admin, teachers, staff)
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NULL,
    phone VARCHAR(15) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'teacher', 'accountant', 'staff', 'parent') NOT NULL,
    avatar VARCHAR(255) NULL,
    is_active BOOLEAN DEFAULT TRUE,
    email_verified_at TIMESTAMP NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- 7. Staff details (extends users for teachers/staff)
CREATE TABLE staff (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    employee_id VARCHAR(20) UNIQUE NOT NULL, -- 'GPIC-001'
    designation VARCHAR(100) NOT NULL,       -- 'PGT Mathematics', 'TGT Hindi'
    department VARCHAR(100) NULL,
    qualification VARCHAR(255) NULL,
    date_of_joining DATE NOT NULL,
    date_of_birth DATE NULL,
    gender ENUM('male', 'female', 'other') NOT NULL,
    address TEXT NULL,
    aadhar_number VARCHAR(12) NULL,
    pan_number VARCHAR(10) NULL,
    bank_account VARCHAR(20) NULL,
    bank_name VARCHAR(100) NULL,
    ifsc_code VARCHAR(11) NULL,
    basic_salary DECIMAL(10,2) DEFAULT 0,
    status ENUM('active', 'on_leave', 'resigned', 'terminated') DEFAULT 'active',
    FOREIGN KEY (user_id) REFERENCES users(id),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- 8. Students
CREATE TABLE students (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admission_no VARCHAR(20) UNIQUE NOT NULL,  -- 'GPIC/2026/001'
    roll_no INT UNSIGNED NULL,
    name VARCHAR(100) NOT NULL,
    class_id BIGINT UNSIGNED NOT NULL,
    section_id BIGINT UNSIGNED NOT NULL,
    session_id BIGINT UNSIGNED NOT NULL,
    date_of_birth DATE NOT NULL,
    gender ENUM('male', 'female', 'other') NOT NULL,
    aadhar_number VARCHAR(12) NULL,
    blood_group VARCHAR(5) NULL,
    religion VARCHAR(50) NULL,
    caste_category ENUM('General', 'OBC', 'SC', 'ST') NULL,
    address TEXT NULL,
    photo VARCHAR(255) NULL,

    -- Parent/Guardian info
    father_name VARCHAR(100) NOT NULL,
    father_phone VARCHAR(15) NULL,
    father_occupation VARCHAR(100) NULL,
    mother_name VARCHAR(100) NULL,
    mother_phone VARCHAR(15) NULL,
    guardian_name VARCHAR(100) NULL,
    guardian_phone VARCHAR(15) NULL,
    guardian_relation VARCHAR(50) NULL,

    parent_user_id BIGINT UNSIGNED NULL,     -- linked parent login
    admission_date DATE NOT NULL,
    status ENUM('active', 'promoted', 'tc_issued', 'dropped') DEFAULT 'active',

    FOREIGN KEY (class_id) REFERENCES classes(id),
    FOREIGN KEY (section_id) REFERENCES sections(id),
    FOREIGN KEY (session_id) REFERENCES academic_sessions(id),
    FOREIGN KEY (parent_user_id) REFERENCES users(id),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- 9. Fee Structure
CREATE TABLE fee_structures (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    session_id BIGINT UNSIGNED NOT NULL,
    class_id BIGINT UNSIGNED NOT NULL,
    fee_type VARCHAR(50) NOT NULL,           -- 'Tuition', 'Exam', 'Transport', 'Lab'
    amount DECIMAL(10,2) NOT NULL,
    frequency ENUM('monthly', 'quarterly', 'half_yearly', 'yearly', 'one_time') DEFAULT 'monthly',
    due_day TINYINT UNSIGNED DEFAULT 10,     -- due on 10th of each month
    FOREIGN KEY (session_id) REFERENCES academic_sessions(id),
    FOREIGN KEY (class_id) REFERENCES classes(id),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- 10. Fee Invoices
CREATE TABLE fee_invoices (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    invoice_no VARCHAR(30) UNIQUE NOT NULL,  -- 'INV-2026-0001'
    student_id BIGINT UNSIGNED NOT NULL,
    session_id BIGINT UNSIGNED NOT NULL,
    month VARCHAR(20) NULL,                  -- 'April 2026', 'Q1 2026'
    total_amount DECIMAL(10,2) NOT NULL,
    discount DECIMAL(10,2) DEFAULT 0,
    paid_amount DECIMAL(10,2) DEFAULT 0,
    balance DECIMAL(10,2) NOT NULL,
    status ENUM('unpaid', 'partial', 'paid', 'overdue') DEFAULT 'unpaid',
    due_date DATE NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (session_id) REFERENCES academic_sessions(id),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- 11. Fee Invoice Items
CREATE TABLE fee_invoice_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    invoice_id BIGINT UNSIGNED NOT NULL,
    fee_type VARCHAR(50) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (invoice_id) REFERENCES fee_invoices(id) ON DELETE CASCADE
);

-- 12. Fee Payments
CREATE TABLE fee_payments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    receipt_no VARCHAR(30) UNIQUE NOT NULL,  -- 'RCT-2026-0001'
    invoice_id BIGINT UNSIGNED NOT NULL,
    student_id BIGINT UNSIGNED NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_mode ENUM('cash', 'upi', 'bank_transfer', 'cheque', 'online') NOT NULL,
    payment_date DATE NOT NULL,
    transaction_id VARCHAR(100) NULL,
    remarks TEXT NULL,
    received_by BIGINT UNSIGNED NULL,
    FOREIGN KEY (invoice_id) REFERENCES fee_invoices(id),
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (received_by) REFERENCES users(id),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- 13. Attendance
CREATE TABLE attendances (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id BIGINT UNSIGNED NOT NULL,
    class_id BIGINT UNSIGNED NOT NULL,
    section_id BIGINT UNSIGNED NOT NULL,
    date DATE NOT NULL,
    status ENUM('present', 'absent', 'late', 'half_day', 'holiday') NOT NULL,
    remarks VARCHAR(255) NULL,
    marked_by BIGINT UNSIGNED NULL,
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (class_id) REFERENCES classes(id),
    FOREIGN KEY (section_id) REFERENCES sections(id),
    FOREIGN KEY (marked_by) REFERENCES users(id),
    UNIQUE KEY (student_id, date),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- 14. Staff Attendance
CREATE TABLE staff_attendances (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    staff_id BIGINT UNSIGNED NOT NULL,
    date DATE NOT NULL,
    status ENUM('present', 'absent', 'late', 'half_day', 'on_leave', 'holiday') NOT NULL,
    check_in TIME NULL,
    check_out TIME NULL,
    remarks VARCHAR(255) NULL,
    FOREIGN KEY (staff_id) REFERENCES staff(id),
    UNIQUE KEY (staff_id, date),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- 15. Exams
CREATE TABLE exams (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    session_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,              -- 'Half Yearly', 'Annual', 'Unit Test 1'
    type ENUM('unit_test', 'half_yearly', 'annual', 'pre_board', 'other') NOT NULL,
    start_date DATE NULL,
    end_date DATE NULL,
    status ENUM('upcoming', 'ongoing', 'completed', 'result_published') DEFAULT 'upcoming',
    FOREIGN KEY (session_id) REFERENCES academic_sessions(id),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- 16. Exam Schedule
CREATE TABLE exam_schedules (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    exam_id BIGINT UNSIGNED NOT NULL,
    class_id BIGINT UNSIGNED NOT NULL,
    subject_id BIGINT UNSIGNED NOT NULL,
    exam_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    max_marks INT UNSIGNED NOT NULL DEFAULT 100,
    passing_marks INT UNSIGNED NOT NULL DEFAULT 33,
    room VARCHAR(50) NULL,
    FOREIGN KEY (exam_id) REFERENCES exams(id),
    FOREIGN KEY (class_id) REFERENCES classes(id),
    FOREIGN KEY (subject_id) REFERENCES subjects(id),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- 17. Marks / Results
CREATE TABLE marks (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    exam_id BIGINT UNSIGNED NOT NULL,
    student_id BIGINT UNSIGNED NOT NULL,
    subject_id BIGINT UNSIGNED NOT NULL,
    class_id BIGINT UNSIGNED NOT NULL,
    marks_obtained DECIMAL(5,2) NULL,
    max_marks INT UNSIGNED NOT NULL DEFAULT 100,
    grade VARCHAR(5) NULL,                   -- 'A+', 'A', 'B', 'C', 'D', 'F'
    remarks VARCHAR(255) NULL,
    entered_by BIGINT UNSIGNED NULL,
    FOREIGN KEY (exam_id) REFERENCES exams(id),
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (subject_id) REFERENCES subjects(id),
    FOREIGN KEY (class_id) REFERENCES classes(id),
    FOREIGN KEY (entered_by) REFERENCES users(id),
    UNIQUE KEY (exam_id, student_id, subject_id),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- 18. Timetable
CREATE TABLE timetables (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    session_id BIGINT UNSIGNED NOT NULL,
    class_id BIGINT UNSIGNED NOT NULL,
    section_id BIGINT UNSIGNED NOT NULL,
    day ENUM('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday') NOT NULL,
    period_no TINYINT UNSIGNED NOT NULL,     -- 1, 2, 3...
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    subject_id BIGINT UNSIGNED NULL,
    teacher_id BIGINT UNSIGNED NULL,         -- staff.id
    room VARCHAR(50) NULL,
    type ENUM('class', 'break', 'assembly', 'sports', 'library') DEFAULT 'class',
    FOREIGN KEY (session_id) REFERENCES academic_sessions(id),
    FOREIGN KEY (class_id) REFERENCES classes(id),
    FOREIGN KEY (section_id) REFERENCES sections(id),
    FOREIGN KEY (subject_id) REFERENCES subjects(id),
    FOREIGN KEY (teacher_id) REFERENCES staff(id),
    UNIQUE KEY (session_id, class_id, section_id, day, period_no),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- 19. Salary Payments
CREATE TABLE salary_payments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    staff_id BIGINT UNSIGNED NOT NULL,
    month VARCHAR(20) NOT NULL,              -- 'December 2026'
    basic_salary DECIMAL(10,2) NOT NULL,
    allowances DECIMAL(10,2) DEFAULT 0,
    deductions DECIMAL(10,2) DEFAULT 0,
    net_salary DECIMAL(10,2) NOT NULL,
    payment_mode ENUM('cash', 'upi', 'bank_transfer') DEFAULT 'bank_transfer',
    payment_date DATE NULL,
    status ENUM('pending', 'paid') DEFAULT 'pending',
    paid_by BIGINT UNSIGNED NULL,
    FOREIGN KEY (staff_id) REFERENCES staff(id),
    FOREIGN KEY (paid_by) REFERENCES users(id),
    UNIQUE KEY (staff_id, month),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- 20. Notices / Announcements
CREATE TABLE notices (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    target ENUM('all', 'students', 'teachers', 'parents', 'staff') DEFAULT 'all',
    target_class_id BIGINT UNSIGNED NULL,    -- specific class (NULL = all)
    published_by BIGINT UNSIGNED NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    published_at TIMESTAMP NULL,
    FOREIGN KEY (target_class_id) REFERENCES classes(id),
    FOREIGN KEY (published_by) REFERENCES users(id),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- 21. Settings
CREATE TABLE settings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `key` VARCHAR(100) UNIQUE NOT NULL,
    value TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- Default settings
INSERT INTO settings (`key`, value) VALUES
('school_name', 'Global Public Inter College'),
('school_short_name', 'GPIC'),
('school_tagline', 'A place for growth & learning'),
('school_address', 'Gola Gokarannath'),
('school_phone', ''),
('school_email', ''),
('school_website', ''),
('principal_name', ''),
('affiliation_no', ''),
('school_board', 'UP Board');
