# DataFlow Pro

**Enterprise Data Integration, Processing & Automation Platform**

DataFlow Pro is a PHP 8.3 / MySQL 8 multi-tenant SaaS foundation for API integration, data processing, workflow automation, synchronization and analytics.

> Current release: **0.1.0 – Foundation**. This release establishes the application skeleton, database schema, authentication foundation, tenant context, dashboard and queue dispatch foundation. API execution, workflow runtime, imports/exports and billing are planned modules, not yet implemented.

## Product goals

- Connect to external REST APIs.
- Ingest JSON, XML, CSV and spreadsheet data.
- Validate, normalize, deduplicate and transform records.
- Schedule recurring jobs and orchestrate workflows.
- Synchronize data between sources and destinations.
- Monitor execution, errors, data quality and performance.
- Provide customer-facing analytics and downloadable reports.

## Technology

- PHP 8.3+
- MySQL 8+
- PDO with native prepared statements
- Custom MVC and PSR-4 autoloading
- Bootstrap 5.3
- Chart.js
- Composer
- PHPUnit

## Requirements

- PHP 8.3 or later
- MySQL 8.0 or later
- Composer 2
- PHP extensions: PDO, pdo_mysql, curl, json, mbstring, fileinfo, zip, xml, gd
- Apache with mod_rewrite or Nginx configured to route requests to `public/index.php`

## Local installation

1. Clone the repository:

   ```bash
   git clone https://github.com/YOUR-USERNAME/dataflow-pro.git
   cd dataflow-pro
   ```

2. Install dependencies:

   ```bash
   composer install
   ```

3. Create environment configuration:

   ```bash
   cp .env.example .env
   ```

   Set a unique `APP_KEY`, database name, username and password.

4. Create the database and import the schema:

   ```bash
   mysql -u root -p < database/schema.sql
   ```

5. Create a demo workspace:

   ```bash
   php database/seed_demo.php
   ```

6. Start the local PHP server:

   ```bash
   composer serve
   ```

7. Open `http://127.0.0.1:8000/login`.

### Demo login

- Email: `demo@example.com`
- Password: `ChangeMe123!`

The demo seeder creates these credentials. Change or remove them immediately; never use them in production.

## Project structure

```text
app/
  Controllers/       HTTP controllers
  Core/              Application, router, database, auth, tenant context
  Repositories/      Database access
  Services/          Business services (audit, queue, etc.)
database/
  schema.sql         Initial relational schema
  seed_demo.php      Local demo workspace seeder
public/
  assets/            Public CSS and JS
  index.php          Front controller
resources/views/     PHP templates
routes/              Route definitions
storage/              Runtime files (not committed)
tests/                Automated tests (to be expanded)
workers/              Background workers (next module)
cron/                 Scheduler commands (next module)
docs/                 Architecture and development notes
```

## Architecture principles

1. **Tenant isolation:** business tables carry `tenant_id`. Every tenant-scoped query must derive its tenant ID from the authenticated server-side session, never from a request parameter.
2. **Least privilege:** users are linked to tenants through `tenant_users`; roles and permissions are separate.
3. **Secure database access:** PDO prepared statements and native prepares.
4. **Secrets:** credentials must be encrypted at rest in later API-connection releases. Do not store raw API secrets in JSON or logs.
5. **Background execution:** long-running work belongs in the queue/worker layer, not in HTTP requests.
6. **Auditability:** important administrative and data operations should emit audit events.
7. **Idempotency:** import and sync operations should be designed to safely retry.

## Security checklist before production

- Configure HTTPS and secure session cookies.
- Set `APP_DEBUG=false`.
- Generate a high-entropy `APP_KEY`; implement authenticated encryption for API credentials before enabling saved secrets.
- Add login throttling, password reset and email verification.
- Add permission middleware to every protected route.
- Add tenant-scoped repository methods and cross-tenant authorization tests.
- Restrict upload MIME types, file sizes and storage paths.
- Keep `storage/`, `.env` and source configuration outside the public web root.
- Add CSRF validation to all state-changing forms.
- Review security headers, dependency advisories and server permissions.
- Never expose raw API responses or secrets in logs.

## Roadmap

- [x] 0.1.0 – MVC skeleton, DB schema, tenant-aware login foundation, dashboard, queue dispatch foundation
- [ ] 0.2.0 – Tenant onboarding, invitations, role/permission enforcement
- [ ] 0.3.0 – API connection CRUD, encrypted credentials, API test client
- [ ] 0.4.0 – Data ingestion, field mapping, validation and deduplication
- [ ] 0.5.0 – Queue worker, retries, failure management and cron scheduler
- [ ] 0.6.0 – Workflow builder and workflow execution engine
- [ ] 0.7.0 – Data synchronization and exports
- [ ] 0.8.0 – Analytics, reports and monitoring
- [ ] 0.9.0 – Automated tests, security hardening and deployment
- [ ] 1.0.0 – Production release

## Contributing

Pull requests are welcome. Please include tests for new behavior and never commit secrets, production data or customer exports.

## License

MIT. See [LICENSE](LICENSE).
