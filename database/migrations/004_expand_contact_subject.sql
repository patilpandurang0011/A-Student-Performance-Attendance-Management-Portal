-- Legacy spt schema adjustment. Back up and test on a restored database first.
-- Run with the intended legacy database selected (for example, mysql spt_phase1_test < this_file.sql).
ALTER TABLE contact_us MODIFY subject VARCHAR(180) NOT NULL;
