# Development Guide

## Coding conventions

- PHP 8.3, strict types, PSR-4 namespaces.
- Controllers stay thin; business logic belongs in services.
- Use PDO prepared statements.
- Escape output in HTML views.
- Validate and normalize all input at the boundary.
- Use UTC for storage; convert to user timezone for display.
- Keep uploads outside `public/`.
- Use transactions for multi-step writes.
- Use structured, redacted logs.

## Next implementation milestone: tenant onboarding

Implement registration as one database transaction:
1. Validate organization and owner details.
2. Create tenant with normalized unique slug.
3. Create user with `password_hash()`.
4. Link user to global Owner role in `tenant_users`.
5. Create default workspace settings.
6. Commit, then establish authenticated session.

Never allow public registration to choose an arbitrary role or tenant ID.

## Tests to add

- Login rejects invalid password.
- CSRF rejects missing/invalid tokens.
- Tenant A cannot read Tenant B API connections, jobs, records or reports.
- Queue dispatch stores JSON payload and correct tenant.
- Retry handling does not execute a completed job twice.
