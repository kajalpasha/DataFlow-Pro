# Architecture Notes

## Request lifecycle

Browser/API client → `public/index.php` → Composer autoloader + environment → `Application` → `Router` → Controller → Service/Repository → MySQL → View/JSON response.

## Layer responsibilities

- Core: application bootstrap, routing, database, authentication, CSRF, tenant context.
- Controllers: HTTP input/output and orchestration only.
- Services: business rules and integrations.
- Repositories: SQL access. Tenant-aware repositories must require an explicit trusted tenant context.
- Views: presentation; escape user-controlled output.
- Workers: claim and execute queued jobs independently of web requests.

## Multi-tenancy model

The initial design uses a shared database and shared tables with `tenant_id` columns. Tenant membership is represented by `tenant_users`. The authenticated session stores the selected tenant ID. Never trust a `tenant_id` submitted by a browser. Every tenant-scoped SELECT, UPDATE and DELETE must include the tenant ID. Updates and deletes should check affected-row counts and return not-found when the record is outside the current tenant.

For high-risk records, consider composite unique keys and foreign-key patterns that include tenant ownership. Add automated tests that create two tenants and verify that neither can read or mutate the other's records.

## Queue model

`job_queue` stores a typed job and JSON payload. A worker will claim queued rows using a short transaction and row locking (`SELECT ... FOR UPDATE SKIP LOCKED` where supported), mark the job running, execute outside the claim transaction, and persist completion or retry/failure state. Jobs must be idempotent.

## API secret storage

`credentials_encrypted` is reserved for authenticated encryption (e.g. AES-256-GCM) using a key supplied outside the database. The encryption implementation and key rotation workflow must be added before storing real credentials. Never log authorization headers, tokens, passwords or full sensitive payloads.
