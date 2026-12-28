# SmartTrack 2.0

Student Attendance, Academic Performance and Management Portal.

SmartTrack 2.0 incrementally upgrades the existing PHP/MySQL application. It retains the current technology and useful legacy workflows while adding security, normalized data, maintainable structure, testing and documentation.

## Decisions
- Backend: PHP 8.2+
- Database: MySQL 8+
- Frontend: HTML, CSS and JavaScript
- Migration: gradual; legacy routes remain until replacements are verified
- AI: no AI features in this release

## Roles
- Administrator: accounts, academic structure, institutional records and reports.
- Teacher: assigned subjects, attendance, examinations, marks and assignments.
- Student: own attendance, results, timetable, assignments and notices.

## Structure
- app/: new PHP foundation
- database/migrations/: versioned target schema
- docs/: SRS, architecture, ERD and migration plan
- Existing root-level PHP files: legacy application retained during migration

## Status
This branch introduces planning and foundation files. It does not yet replace legacy pages or migrate production data. Test the target schema in a separate disposable database before use.

## Legacy local setup
Install PHP with MySQLi and MySQL/MariaDB, import spt_database.sql into a local development database only, configure the local web server and open home.php. Do not expose the legacy app publicly until its authentication and authorization gaps are fixed.

## Security principles
Prepared statements; password_hash/password_verify; server-side role and ownership checks; CSRF protection; output escaping; session ID regeneration; secrets and private uploads outside the public web root.

## Documentation
See docs/SMARTTRACK_2.0_SRS.md, docs/ARCHITECTURE.md, docs/DATABASE_ERD.md, docs/MIGRATION_PLAN.md and docs/IMPLEMENTATION_ROADMAP.md.

This is an incremental foundation, not a claim that the full portal is production-ready. Review and test each migration step before deployment.
