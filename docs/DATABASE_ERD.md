# SmartTrack 2.0 — Database ERD

The target schema is introduced separately from the legacy database. Apply it only to a new test database.

## Relationships
- users have user_roles; roles are assigned through user_roles.
- users optionally map to student or teacher profiles.
- departments offer courses and employ teachers.
- courses include students and subjects and define semesters.
- academic years group semesters.
- students enroll in semesters.
- teachers, subjects and semesters connect through teacher_subjects.
- teaching assignments create attendance sessions, exams, timetable entries and assignments.
- sessions contain attendance records; exams contain marks.
- assignments receive student submissions; students submit leave requests.
- users publish notices and perform audit events.

## Main tables
users, roles, user_roles, departments, courses, academic_years, semesters, students, teachers, subjects, enrollments, teacher_subjects, attendance_sessions, attendance_records, examinations, marks, timetable_entries, assignments, assignment_submissions, notices, leave_requests, audit_logs and contact_messages.

## Key constraints
Unique email, roll number and employee number; unique course/subject code; unique student/semester enrollment; unique teaching assignment per teacher/subject/semester/section; unique attendance session per assignment/date/label; unique attendance record per session/student; unique marks per examination/student.

## Service-layer rules
A student must be enrolled in the class/semester represented by the teaching assignment before attendance or marks entry. A teacher must be assigned to that teaching record. Marks cannot exceed the exam maximum. Timetable overlaps must be checked. Approved leave treatment follows institutional policy. Role and ownership restrictions apply to every request.

## Legacy mapping
admin_login -> users, roles, user_roles; student_login -> users, students; teacher_login -> users, teachers, teacher_subjects; attendance -> attendance_sessions, attendance_records; result -> examinations, marks; contact_us -> contact_messages.

Month-only legacy records do not identify an exact date. Preserve month/year context; do not fabricate dates. Legacy plaintext passwords require controlled reset or secure credential migration.
