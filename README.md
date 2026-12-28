# SmartTrack 2.0

Student Attendance, Academic Performance and Management Portal.

SmartTrack 2.0 incrementally upgrades the existing PHP/MySQL application. The existing UI and useful legacy workflows are retained while security and data structure are improved one module at a time.

## Technology
- PHP 8.2+
- MySQL 8+ (legacy database currently uses the spt schema)
- HTML, CSS and JavaScript
- PDO for the new application foundation; MySQLi prepared statements in the legacy compatibility layer

## Roles
- Administrator: manages institutional records and reports.
- Teacher: manages only assigned subjects, attendance and marks.
- Student: views their own attendance and results.

## Development status
The smarttrack-2-0-foundation branch contains the project specifications, target schema and the first security refactor of key legacy workflows. It is not yet a complete or production-ready portal.

Completed in this branch:
- Central session, CSRF, escaping and database helpers.
- Password verification with a successful-login upgrade path for old plaintext credentials.
- Role guards on the main portals and admin record pages.
- Prepared statements and validation for teacher attendance/marks and contact form writes.
- Student reports scoped to the signed-in student's account.
- Protected admin student/teacher edits.
- Target schema and migration documentation.
- PHP lint and MySQL schema smoke-test workflow.

Still required:
- Apply and test legacy database migrations on a restored copy.
- Run the GitHub Actions checks and local end-to-end tests.
- Implement login throttling, password reset, audit logging and administrator-managed teacher provisioning.
- Refactor remaining legacy pages before public deployment.

## Local setup
1. Install PHP with MySQLi and MySQL support plus MySQL/MariaDB.
2. Back up your existing spt database before changing it.
3. Import spt_database.sql into a local development database only if you need to recreate the legacy sample app.
4. Configure LEGACY_DB_HOST, LEGACY_DB_PORT, LEGACY_DB_NAME, LEGACY_DB_USER and LEGACY_DB_PASSWORD in your web-server environment.
5. Serve the repository locally and open home.php.

Do not deploy with the local root/empty-password fallback. Use a dedicated database user and a strong password for any shared environment. The PHP process does not automatically load .env files; configure environment variables in Apache/PHP-FPM or your local server configuration.

## Database migrations
- database/migrations/001_smarttrack_v2_schema.sql creates the new normalized schema in a separate empty database.
- database/migrations/002_legacy_phone_numbers_to_varchar.sql changes phone fields in the old spt database.
- database/migrations/003_unique_legacy_student_id.sql adds a unique constraint to old student IDs after duplicate cleanup.
- database/migrations/004_expand_contact_subject.sql expands the legacy contact subject field.

Migrations 002, 003 and 004 affect the legacy database. Back up and verify restoration first, check for duplicate student IDs, and test them against a restored copy before production.

## Documentation
- docs/SMARTTRACK_2.0_SRS.md
- docs/ARCHITECTURE.md
- docs/DATABASE_ERD.md
- docs/MIGRATION_PLAN.md
- docs/IMPLEMENTATION_ROADMAP.md
- docs/SECURITY_IMPLEMENTATION.md

This is an incremental upgrade. Do not assume that pages not yet refactored are secure.
