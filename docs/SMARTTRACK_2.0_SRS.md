# SmartTrack 2.0 — Software Requirements Specification

## Purpose
A PHP/MySQL academic management portal for student and teacher records, attendance, examinations, marks, timetables, assignments, notices, leave requests and reports. Migration is gradual; AI is out of scope.

## Actors
- Administrator: manages accounts, academic structure, institutional records and reports.
- Teacher: manages assigned subjects, attendance, exams, marks and assignments.
- Student: views their own profile, attendance, results, timetable, assignments, notices and leave status.

## Functional requirements
1. Authentication uses password_hash/password_verify, session ID regeneration and complete logout invalidation.
2. Every protected request checks authentication, role and record ownership or teacher assignment on the server.
3. Admin manages student and teacher profiles, account status, departments, courses, academic years, semesters, subjects and enrollments.
4. Teachers manage only assigned subjects and eligible enrolled students.
5. Attendance is recorded by date and session with present/absent/leave statuses; duplicates are rejected and corrections audited.
6. Exams define maximum marks; marks must satisfy 0 <= obtained <= maximum.
7. Students can view only their own records.
8. Timetables link to teaching assignments and detect conflicts.
9. Teachers create assignments; students view assignments for enrolled subjects.
10. Authorized users publish notices for permitted audiences.
11. Students submit leave requests; authorized staff approve or reject them.
12. Reports include attendance, results and student summaries; exports enforce the same permissions as web views.
13. Sensitive changes record actor, action, entity and timestamp without logging secrets.

## Non-functional requirements
- PHP 8.2+ and MySQL 8+ target.
- HTTPS in production.
- Prepared statements for all user-controlled SQL values.
- CSRF protection for state-changing forms and context-appropriate output escaping.
- Secure session cookie flags and session regeneration.
- Foreign keys, unique constraints, indexes and transactions.
- Responsive desktop/tablet/mobile UI.
- Safe user-facing errors and protected operational logs.
- Backups and documented restoration drills.
- Secrets and private uploads outside the public web root.

## Data integrity
Unique email, student roll number and teacher employee number; unique student/semester enrollment; unique student/session attendance; unique student/exam marks; valid attendance statuses; marks cannot exceed exam maximum; teachers restricted to assigned teaching records.

## Acceptance criteria
Role login works; direct unauthenticated URLs are rejected; student data is isolated; teacher assignments are enforced; duplicate attendance/marks are rejected; invalid marks are rejected; reports match authorized records; SQL injection, CSRF and XSS tests pass; migration exceptions are reconciled; backup restoration is demonstrated.

## Institutional policies to decide
Grading bands, attendance thresholds, treatment of approved leave, calendar rules, timetable conflict rules, retention periods and leave/marks approval authority must be defined by the institution, not guessed in code.
