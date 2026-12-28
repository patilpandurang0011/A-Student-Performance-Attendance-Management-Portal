# SmartTrack 2.0 — Architecture

## Style
Lightweight MVC/service/repository structure in plain PHP. No framework replacement. Legacy root-level pages remain while workflows are migrated and tested.

## Request flow
Browser -> public route -> bootstrap/session -> authentication -> role and resource authorization -> controller -> business service -> repository with prepared SQL -> MySQL -> response/view.

## Responsibilities
- Routes map HTTP requests to handlers.
- Bootstrap loads configuration and secure session settings.
- Middleware verifies identity, role and CSRF token.
- Controllers handle HTTP input/output.
- Services implement business rules and transaction boundaries.
- Repositories execute prepared SQL.
- Views render escaped data and contain no authorization decisions.
- Database enforces keys, relationships and uniqueness.

## Security boundaries
Authentication identifies the user. Role authorization checks permitted operations. Resource authorization checks ownership or teacher assignment for the specific record. CSRF protection validates state changes. Server-side validation checks values. Output encoding prevents untrusted data becoming executable markup. Audit logging records changes without secrets.

## Gradual migration
New routes use the new bootstrap and PDO connection. Replace one workflow at a time. Add redirects only after replacements are verified. Switch traffic only after reconciliation and acceptance tests. Keep a rollback path for each database migration.

## Configuration and operations
Use environment variables for database connection details. Do not commit secrets. The eventual web document root should be public/. Logs, backups and private uploads remain outside it. Attendance and marks updates use transactions. Index common filters and paginate admin lists. Never log passwords, session cookies or CSRF tokens.
