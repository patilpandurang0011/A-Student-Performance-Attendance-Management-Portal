-- Legacy compatibility migration. BACK UP the spt database first.
-- Run once on the legacy spt database; test on a restored copy before production.
-- Run with the intended legacy database selected (for example, mysql spt_phase1_test < this_file.sql).
ALTER TABLE student_login MODIFY stud_phno VARCHAR(25) NOT NULL;
ALTER TABLE teacher_login MODIFY t_phno VARCHAR(25) NOT NULL;
