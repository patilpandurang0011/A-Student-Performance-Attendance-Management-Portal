# SmartTrack 2.0 — Migration Plan

## Safety
Never run target migrations against the only legacy database copy. Back up and verify restoration first. Migrate into a separate database. Preserve legacy tables until reconciliation passes. Do not invent dates for month-only records or copy plaintext passwords into password_hash.

## Legacy issues
Separate login tables, month-text attendance/results, integer phone numbers, missing foreign keys, inconsistent sample attendance values and teacher identity mixed with subject assignment. Some PHP pages still interpolate submitted values into SQL and have inconsistent session checks.

## Mapping
admin_login -> users/roles/user_roles; student_login -> users/students; teacher_login -> users/teachers/teacher_subjects; attendance -> attendance_sessions/attendance_records; result -> examinations/marks; contact_us -> contact_messages.

## Sequence
1. Export legacy database and verify import into a disposable database.
2. Inventory row counts, duplicates, orphan records, invalid attendance/marks and ambiguous periods.
3. Apply target schema to a new empty database.
4. Create deterministic mapping tables for legacy IDs.
5. Migrate users and roles; force reset for legacy plaintext credentials unless a reviewed secure upgrade process is used.
6. Migrate profiles, academic structure, assignments and enrollments.
7. Migrate attendance and marks only where relationships and periods are clear.
8. Export unresolved rows to an exception report.
9. Reconcile counts and sample records.
10. Test new application, backup restoration and rollback.
11. Switch one workflow at a time; retain legacy database read-only during rollback window.
