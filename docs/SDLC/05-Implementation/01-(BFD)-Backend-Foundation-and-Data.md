# Backend Foundation and Data (BFD)

[Phase index](README.md) · [SDLC map](../DELIVERABLES.md)

**Baseline:** `0530e6febb0ce175be9d30b5b21aa65e87f945eb`. Source-backed local foundation, not a production installation or migration execution.

## Runtime and dependency inventory

GitForge backend is Laravel 12, PHP, PostgreSQL and system Git. Composer manifest permits PHP ^8.2 and Laravel ^12.0, but validated/reference CI/runtime uses PHP 8.4 with Composer 2 and PostgreSQL 18. PHPUnit 11 and Pint are development dependencies. Use composer.lock; do not treat manifest ranges as installed exact versions. V2 merge-tree modern mode requires Git 2.38 or later. Database-backed sessions, cache and queue are configured by local template; Redis is not a mandatory application deployment dependency.

| Layer | Committed foundation | Contract |
|---|---|---|
| HTTP application | artisan, public/index.php, bootstrap/app.php | Laravel routes, request lifecycle, /up liveness |
| API and Git routes | routes/api.php, routes/git.php | JSON web/session API under /api/v1; separate Smart HTTP paths |
| Authentication/authorization | AuthController, requests, RepositoryPolicy, token services | Browser session/CSRF vs Git Basic PAT; policy-before-storage |
| Models/migrations | app/Models, database/migrations | PostgreSQL identity, metadata, collaboration/queue records |
| Git execution | app/Services/Git | Controlled binary/arguments, timeout, bare storage root, native object/ref authority |
| Jobs | app/Jobs/RunRepositoryChecks.php | Dedicated gitforge-actions queue, fixed operations |
| Observability | middleware and HealthService | Request correlation, readiness and secret-free diagnostic events |
| Verification | PHPUnit tests, backend CI, deployment tests | Database migration, dependency audit, format/tests, real Git E2E |

![GitForge implementation evidence map](Diagrams/implementation-evidence-map.svg)

[Editable PlantUML source](Diagrams/implementation-evidence-map.puml) · [Full SVG](Diagrams/implementation-evidence-map.svg).

## Migration and data foundation

The checked-in migrations create framework users/password_reset_tokens/sessions, cache/locks and queue tables; add custom personal_access_tokens, username and repositories; and add pull_requests, pull_request_comments and repository_action_runs (October 10 workflow migration). Business table relationships and unique/index/FK constraints are documented in [LLD](../04-System-Design/02-%28LLD%29-Low-Level-Design.md). Framework tables do not establish password-reset interface or worker availability.

Git content is stored in native bare repositories at configured root/repositories/<repository-id>.git. Default local root is backend/storage/app/git. SQL metadata never duplicates authoritative branches/objects. Initialization, path resolution and recovery checks reject mismatch, unexpected existing target and missing/corrupt storage. Use a dedicated test database and root; do not copy real data or reuse a production path. Database restore alone cannot recover Git history; coordinate both metadata and repository storage plus required protected environment configuration.

## Local setup and reproducible commands

The established local setup uses an authorized disposable PostgreSQL database and dedicated application role (example database git_hosting_platform, role git_hosting_app). Configure .env with your own local credentials. Avoid using production secrets or destructive test/reset commands on an existing instance. On first setup only:

```bash
cd backend
composer install
# New environment only; preserve an existing .env and APP_KEY.
cp .env.example .env
php artisan key:generate
# Edit .env for dedicated PostgreSQL database and absolute managed storage.
php artisan migrate:status
php artisan migrate
php artisan serve --host=127.0.0.1 --port=8000
```

Check APP_URL, database host/port/name/user, configured system Git and storage root. Default Git timeout 30 seconds; request limit 100 MiB, text blob 1 MiB and PDF 100 MiB. Keep storage outside public/ and protect runtime credentials. Readiness may create configured root; verify target and permissions first. Health checks /up and /api/v1/health/readiness distinguish app liveness from database/storage/Git/config dependency readiness.

Use a separate terminal for Actions worker in the same backend environment:

```bash
cd backend
php artisan queue:work --queue=gitforge-actions --tries=1 --timeout=60 --sleep=1
```

Jobs remain queued when worker is absent. Worker retry delay must exceed timeout; restart workers appropriately after code changes. A working worker only proves local execution of built-in native checks—not general CI or production deployment.

## Development verification and configuration boundaries

```bash
cd backend
php artisan route:list
php artisan test
vendor/bin/pint --test
composer audit --locked
```

Run tests against explicitly isolated PostgreSQL and managed Git roots as configured by test/CI setup; check target database and path before starting. Git E2E tests create/fetch/push disposable test repositories; never point them at an existing live Git service. Dependency audit reflects the audit at execution time, not permanent vulnerability-free status. Reference production files use Nginx/PHP-FPM and secure configuration; local APP_DEBUG=true/template values are not production defaults. No release script, live migration, external service configuration or tag creation is part of this document.

| Gate | Expected evidence |
|---|---|
| Toolchain | PHP/Composer/PostgreSQL/Git versions and locked dependencies |
| Migration | Correct disposable target, schema status, constraint behavior |
| Readiness | Liveness/ready response, unavailable dependency returns controlled failure |
| Auth/data boundary | Session/CSRF tests, PAT digest/revocation, private concealment and owner checks |
| Git storage | Containment, orphan/missing mismatch, real bare repo and Smart HTTP E2E |
| Workflow | PR exact-ref consistency, blocked stale merge, queue/cancel transitions |
| Candidate review | Exact SHA, CI tests/audit/format, deployment/recovery limitations |

## Source and verification references

- [Composer manifest](../../../backend/composer.json) · [Backend README](../../../backend/README.md) · [Git config](../../../backend/config/git.php)
- [Migrations](../../../backend/database/migrations/) · [Git services](../../../backend/app/Services/Git/) · [Queue job](../../../backend/app/Jobs/RunRepositoryChecks.php)
- [Local setup](../07-Deployment-Release/Evidence/LOCAL-SETUP.md) · [Implementation plan](Evidence/01-implementation-plan.md) · [Collaboration and worker](Evidence/Features/repository-collaboration.md)
- [Backend CI](../../../.github/workflows/backend-ci.yml) · [Reference deployment](../../../deployment/README.md)

[Return to phase index](README.md)
