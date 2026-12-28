-- Run after a verified backup and after checking for duplicate student IDs.
-- Preflight: SELECT stud_id, COUNT(*) AS occurrences FROM student_login GROUP BY stud_id HAVING COUNT(*) > 1;
-- Resolve every duplicate before applying this migration.
USE spt;
ALTER TABLE student_login ADD UNIQUE KEY uq_student_login_stud_id (stud_id);
