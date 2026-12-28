# Phase 1 — Security implementation notes

## What this branch changes
- Central legacy helper sets strict session mode and HttpOnly/SameSite cookies; Secure is enabled when HTTPS is detected.
- Login handlers accept POST only, validate email shape, return generic failure redirects and regenerate the session ID on successful login.
- Existing plaintext passwords are upgraded to password_hash() only after the user successfully authenticates. Newly registered student passwords are hashed.
- Student, teacher and administrator portal pages require the corresponding signed-in session.
- Teacher attendance and marks writes use prepared statements, CSRF tokens, teacher-subject assignment checks, student existence checks and range validation.
- Student reports derive the student ID from the authenticated email; a submitted student ID is never accepted for report lookup.
- Admin student/teacher lists and edits require an administrator session; edits use prepared statements and CSRF validation.
- Contact form input is validated and inserted with a prepared statement.
- Public teacher self-registration is disabled because it allowed unverified users to create teacher identities and claim arbitrary subject codes.

## Required legacy database migrations
These scripts affect the old spt database, not the new SmartTrack 2.0 target schema.

1. Back up spt and verify that the backup can be restored to a separate database.
2. Run a duplicate check before migration 003:
   SELECT stud_id, COUNT(*) AS occurrences FROM student_login GROUP BY stud_id HAVING COUNT(*) > 1;
3. Resolve duplicate student IDs using institution-approved records. Do not guess which record is correct.
4. Apply 002_legacy_phone_numbers_to_varchar.sql to the selected restored test database.
5. Apply 003_unique_legacy_student_id.sql only after the duplicate check returns no rows.
6. Apply 004_expand_contact_subject.sql to support normal contact subject lengths.
7. Test login, attendance entry, marks entry, contact form and student reports against the restored test database.

The legacy migration files do not select a database internally. Select the restored test database explicitly when running each script, for example: mysql -u root -p spt_phase1_test < database/migrations/002_legacy_phone_numbers_to_varchar.sql. Never run the test command against the live spt database.

Do not run these scripts against the only copy of the database.

## Environment configuration
The compatibility helper reads:
- LEGACY_DB_HOST (default: localhost)
- LEGACY_DB_PORT (default: 3306)
- LEGACY_DB_NAME (default: spt)
- LEGACY_DB_USER (local fallback: root)
- LEGACY_DB_PASSWORD (local fallback: empty)

For anything beyond a local-only development setup, create a dedicated database user with only the privileges required by the application, set all LEGACY_DB_* variables in the web server environment, and use a strong password. Do not deploy with the default local root/empty-password fallback.

## Account migration and teacher provisioning
Legacy plaintext credentials are not bulk-copied or silently converted. A legacy user is upgraded to a password hash after a successful login. Users who do not know their old password need an administrator-assisted reset process.

Teacher self-registration is intentionally disabled until an administrator-managed teacher creation and subject-assignment workflow exists. Existing teacher records remain usable.

## Remaining work / limitations
- The old schema still has no true foreign keys between attendance/results and student/teacher assignments. This branch validates teacher-subject membership and student existence in application code, but the normalized v2 schema is the long-term solution.
- Teacher authorization is limited by the legacy one-row-per-teacher table model; multiple subjects per teacher require the v2 assignment model.
- Login throttling, password reset/email verification, audit events, and full automated integration/security tests remain to be implemented.
- Other legacy pages not yet refactored must not be assumed secure merely because the portals now have guards.
- Do not expose this branch publicly until local end-to-end tests and the database migration checks pass.

## Validation
A GitHub Actions workflow was added to lint PHP files and apply the v2 schema to a disposable MySQL 8.4 service. The workflow must run successfully on GitHub before the phase is accepted.
