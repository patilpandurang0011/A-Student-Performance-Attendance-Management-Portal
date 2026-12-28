-- Legacy spt schema adjustment. Back up and test on a restored database first.
USE spt;
ALTER TABLE contact_us MODIFY subject VARCHAR(180) NOT NULL;
