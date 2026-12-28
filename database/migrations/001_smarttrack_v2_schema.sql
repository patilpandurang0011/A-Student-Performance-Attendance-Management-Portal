-- SmartTrack 2.0 target schema. Apply only to a NEW test database.
-- MySQL 8+, InnoDB, utf8mb4. Does not modify legacy tables.
CREATE TABLE roles (
 role_id SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 role_key VARCHAR(30) NOT NULL UNIQUE,
 role_name VARCHAR(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO roles(role_key,role_name) VALUES
 ('admin','Administrator'),('teacher','Teacher'),('student','Student');

CREATE TABLE users (
 user_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 email VARCHAR(254) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 status ENUM('active','inactive','suspended') NOT NULL DEFAULT 'active',
 email_verified_at DATETIME NULL,
 last_login_at DATETIME NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE user_roles (
 user_id BIGINT UNSIGNED NOT NULL,
 role_id SMALLINT UNSIGNED NOT NULL,
 assigned_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY(user_id,role_id),
 CONSTRAINT fk_ur_user FOREIGN KEY(user_id) REFERENCES users(user_id) ON DELETE CASCADE,
 CONSTRAINT fk_ur_role FOREIGN KEY(role_id) REFERENCES roles(role_id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE departments (
 department_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 department_code VARCHAR(30) NOT NULL UNIQUE,
 department_name VARCHAR(150) NOT NULL,
 status ENUM('active','inactive') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE courses (
 course_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 department_id BIGINT UNSIGNED NOT NULL,
 course_code VARCHAR(30) NOT NULL UNIQUE,
 course_name VARCHAR(150) NOT NULL,
 duration_years TINYINT UNSIGNED NULL,
 status ENUM('active','inactive') NOT NULL DEFAULT 'active',
 CONSTRAINT fk_courses_department FOREIGN KEY(department_id) REFERENCES departments(department_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE academic_years (
 academic_year_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 label VARCHAR(20) NOT NULL UNIQUE,
 start_date DATE NOT NULL,
 end_date DATE NOT NULL,
 CHECK(end_date >= start_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE semesters (
 semester_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 course_id BIGINT UNSIGNED NOT NULL,
 academic_year_id BIGINT UNSIGNED NOT NULL,
 semester_number TINYINT UNSIGNED NOT NULL,
 start_date DATE NULL,
 end_date DATE NULL,
 UNIQUE KEY uq_semester(course_id,academic_year_id,semester_number),
 CONSTRAINT fk_sem_course FOREIGN KEY(course_id) REFERENCES courses(course_id),
 CONSTRAINT fk_sem_year FOREIGN KEY(academic_year_id) REFERENCES academic_years(academic_year_id),
 CHECK(semester_number > 0),
 CHECK(end_date IS NULL OR start_date IS NULL OR end_date >= start_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE students (
 student_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NOT NULL UNIQUE,
 course_id BIGINT UNSIGNED NOT NULL,
 roll_number VARCHAR(40) NOT NULL UNIQUE,
 full_name VARCHAR(160) NOT NULL,
 phone_number VARCHAR(25) NULL,
 admission_date DATE NULL,
 status ENUM('active','inactive','graduated','suspended') NOT NULL DEFAULT 'active',
 CONSTRAINT fk_students_user FOREIGN KEY(user_id) REFERENCES users(user_id),
 CONSTRAINT fk_students_course FOREIGN KEY(course_id) REFERENCES courses(course_id),
 INDEX idx_students_course_status(course_id,status),
 INDEX idx_students_name(full_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE teachers (
 teacher_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NOT NULL UNIQUE,
 department_id BIGINT UNSIGNED NOT NULL,
 employee_number VARCHAR(40) NOT NULL UNIQUE,
 full_name VARCHAR(160) NOT NULL,
 phone_number VARCHAR(25) NULL,
 status ENUM('active','inactive') NOT NULL DEFAULT 'active',
 CONSTRAINT fk_teachers_user FOREIGN KEY(user_id) REFERENCES users(user_id),
 CONSTRAINT fk_teachers_department FOREIGN KEY(department_id) REFERENCES departments(department_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE subjects (
 subject_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 course_id BIGINT UNSIGNED NOT NULL,
 subject_code VARCHAR(30) NOT NULL,
 subject_name VARCHAR(160) NOT NULL,
 credits DECIMAL(4,1) NULL,
 status ENUM('active','inactive') NOT NULL DEFAULT 'active',
 UNIQUE KEY uq_subject(course_id,subject_code),
 CONSTRAINT fk_subject_course FOREIGN KEY(course_id) REFERENCES courses(course_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE enrollments (
 enrollment_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 student_id BIGINT UNSIGNED NOT NULL,
 semester_id BIGINT UNSIGNED NOT NULL,
 section_code VARCHAR(20) NOT NULL DEFAULT 'A',
 enrolled_at DATE NOT NULL,
 status ENUM('active','completed','withdrawn') NOT NULL DEFAULT 'active',
 UNIQUE KEY uq_enrollment(student_id,semester_id),
 CONSTRAINT fk_enroll_student FOREIGN KEY(student_id) REFERENCES students(student_id),
 CONSTRAINT fk_enroll_semester FOREIGN KEY(semester_id) REFERENCES semesters(semester_id),
 INDEX idx_enroll_semester_status(semester_id,status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE teacher_subjects (
 teacher_subject_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 teacher_id BIGINT UNSIGNED NOT NULL,
 subject_id BIGINT UNSIGNED NOT NULL,
 semester_id BIGINT UNSIGNED NOT NULL,
 section_code VARCHAR(20) NOT NULL DEFAULT 'A',
 UNIQUE KEY uq_teacher_subject(teacher_id,subject_id,semester_id,section_code),
 CONSTRAINT fk_ts_teacher FOREIGN KEY(teacher_id) REFERENCES teachers(teacher_id),
 CONSTRAINT fk_ts_subject FOREIGN KEY(subject_id) REFERENCES subjects(subject_id),
 CONSTRAINT fk_ts_semester FOREIGN KEY(semester_id) REFERENCES semesters(semester_id),
 INDEX idx_ts_lookup(teacher_id,semester_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE attendance_sessions (
 attendance_session_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 teacher_subject_id BIGINT UNSIGNED NOT NULL,
 attendance_date DATE NOT NULL,
 session_label VARCHAR(40) NOT NULL DEFAULT 'Lecture',
 created_by BIGINT UNSIGNED NOT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_attendance_session(teacher_subject_id,attendance_date,session_label),
 CONSTRAINT fk_as_assignment FOREIGN KEY(teacher_subject_id) REFERENCES teacher_subjects(teacher_subject_id),
 CONSTRAINT fk_as_creator FOREIGN KEY(created_by) REFERENCES users(user_id),
 INDEX idx_as_date(attendance_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE attendance_records (
 attendance_record_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 attendance_session_id BIGINT UNSIGNED NOT NULL,
 student_id BIGINT UNSIGNED NOT NULL,
 attendance_status ENUM('present','absent','leave') NOT NULL,
 recorded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_session_student(attendance_session_id,student_id),
 CONSTRAINT fk_ar_session FOREIGN KEY(attendance_session_id) REFERENCES attendance_sessions(attendance_session_id) ON DELETE CASCADE,
 CONSTRAINT fk_ar_student FOREIGN KEY(student_id) REFERENCES students(student_id),
 INDEX idx_ar_student(student_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE examinations (
 examination_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 teacher_subject_id BIGINT UNSIGNED NOT NULL,
 exam_name VARCHAR(120) NOT NULL,
 exam_date DATE NULL,
 maximum_marks DECIMAL(7,2) NOT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_exam_assignment FOREIGN KEY(teacher_subject_id) REFERENCES teacher_subjects(teacher_subject_id),
 CHECK(maximum_marks > 0),
 INDEX idx_exam_assignment(teacher_subject_id,exam_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE marks (
 mark_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 examination_id BIGINT UNSIGNED NOT NULL,
 student_id BIGINT UNSIGNED NOT NULL,
 marks_obtained DECIMAL(7,2) NOT NULL,
 entered_by BIGINT UNSIGNED NOT NULL,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 UNIQUE KEY uq_exam_student(examination_id,student_id),
 CONSTRAINT fk_marks_exam FOREIGN KEY(examination_id) REFERENCES examinations(examination_id) ON DELETE CASCADE,
 CONSTRAINT fk_marks_student FOREIGN KEY(student_id) REFERENCES students(student_id),
 CONSTRAINT fk_marks_user FOREIGN KEY(entered_by) REFERENCES users(user_id),
 CHECK(marks_obtained >= 0),
 INDEX idx_marks_student(student_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE timetable_entries (
 timetable_entry_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 teacher_subject_id BIGINT UNSIGNED NOT NULL,
 day_of_week TINYINT UNSIGNED NOT NULL,
 start_time TIME NOT NULL,
 end_time TIME NOT NULL,
 room VARCHAR(60) NULL,
 CONSTRAINT fk_tt_assignment FOREIGN KEY(teacher_subject_id) REFERENCES teacher_subjects(teacher_subject_id),
 CHECK(day_of_week BETWEEN 1 AND 7),
 CHECK(end_time > start_time),
 INDEX idx_tt_day_time(day_of_week,start_time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE assignments (
 assignment_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 teacher_subject_id BIGINT UNSIGNED NOT NULL,
 title VARCHAR(180) NOT NULL,
 description TEXT NULL,
 due_at DATETIME NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_assignment_teaching FOREIGN KEY(teacher_subject_id) REFERENCES teacher_subjects(teacher_subject_id),
 INDEX idx_assignment_due(due_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE assignment_submissions (
 submission_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 assignment_id BIGINT UNSIGNED NOT NULL,
 student_id BIGINT UNSIGNED NOT NULL,
 submitted_at DATETIME NULL,
 submission_note TEXT NULL,
 status ENUM('draft','submitted','late') NOT NULL DEFAULT 'draft',
 UNIQUE KEY uq_submission(assignment_id,student_id),
 CONSTRAINT fk_submission_assignment FOREIGN KEY(assignment_id) REFERENCES assignments(assignment_id) ON DELETE CASCADE,
 CONSTRAINT fk_submission_student FOREIGN KEY(student_id) REFERENCES students(student_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE notices (
 notice_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 published_by BIGINT UNSIGNED NOT NULL,
 title VARCHAR(180) NOT NULL,
 body TEXT NOT NULL,
 audience ENUM('all','students','teachers') NOT NULL DEFAULT 'all',
 published_at DATETIME NULL,
 expires_at DATETIME NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_notice_user FOREIGN KEY(published_by) REFERENCES users(user_id),
 INDEX idx_notice_visibility(audience,published_at,expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE leave_requests (
 leave_request_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 student_id BIGINT UNSIGNED NOT NULL,
 start_date DATE NOT NULL,
 end_date DATE NOT NULL,
 reason VARCHAR(1000) NOT NULL,
 status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
 reviewed_by BIGINT UNSIGNED NULL,
 reviewed_at DATETIME NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_leave_student FOREIGN KEY(student_id) REFERENCES students(student_id),
 CONSTRAINT fk_leave_reviewer FOREIGN KEY(reviewed_by) REFERENCES users(user_id),
 CHECK(end_date >= start_date),
 INDEX idx_leave_status(status,start_date,end_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE audit_logs (
 audit_log_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 actor_user_id BIGINT UNSIGNED NULL,
 action VARCHAR(100) NOT NULL,
 entity_type VARCHAR(80) NOT NULL,
 entity_id VARCHAR(80) NULL,
 details JSON NULL,
 ip_address VARCHAR(45) NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_audit_actor FOREIGN KEY(actor_user_id) REFERENCES users(user_id) ON DELETE SET NULL,
 INDEX idx_audit_actor_date(actor_user_id,created_at),
 INDEX idx_audit_entity(entity_type,entity_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE contact_messages (
 contact_message_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 sender_email VARCHAR(254) NOT NULL,
 subject VARCHAR(180) NOT NULL,
 message TEXT NOT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_contact_created(created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
