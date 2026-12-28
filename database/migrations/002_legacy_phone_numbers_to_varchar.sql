-- Legacy compatibility migration. BACK UP the spt database first.
-- Run once on the legacy spt database; test on a restored copy before production.
USE spt;
ALTER TABLE student_login MODIFY stud_phno VARCHAR(25) NOT NULL;
ALTER TABLE teacher_login MODIFY t_phno VARCHAR(25) NOT NULL;
