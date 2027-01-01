# Production Preparation

> **Verified source baseline:** main commit [0530e6febb0ce175be9d30b5b21aa65e87f945eb](https://github.com/Farhad-V/Web-Git-Hosting-Platform/commit/0530e6febb0ce175be9d30b5b21aa65e87f945eb), January 1, 2027. Evidence refers to that exact historical candidate. This deliverable specifies work and does not itself execute tests or authorize deployment.

## Environment prerequisites and production reference topology

The checked-in deployment package is a **reference design**, not a confirmed hosted application. Linux/Nginx serves built React static assets and Laravel API/Git Smart HTTP through dedicated PHP-FPM; PostgreSQL holds metadata, persistent bare Git repositories live outside web roots, system Git handles object/ref operations; a dedicated Actions queue worker Processes built-in checks. Public GitHub Pages is the static prototype only.

| Component | Source-supported baseline | Target preparation and acceptance gate |
| --- | --- | --- |
| API runtime | PHP 8.4 / Composer 2 / Laravel, locked packages | Supported Linux, PHP-FPM extensions (PDO PostgreSQL, mbstring etc.), dedicated non-root gitforge identity, approved runtime root and writable private storage |
| Build and routing | React/Vite/TypeScript, Node 24 CI, pinned npm lock | Build immutable assets from candidate; Nginx HTTPS SPA/API/Smart HTTP paths, selected TLS/domain, safe public roots and body/timeout limits |
| PostgreSQL | PostgreSQL 18 CI; metadata and workflow tables | Private DB endpoint, scoped runtime/backup role, migration state, storage capacity and tested restoration compatibility |
| Native Git and storage | Git >=2.38 for merge-tree, managed bare repositories; reference root /var/lib/gitforge/repositories | Correct executable/root/permissions, enough disk/inodes, no direct web exposure or automatic adoption |
| Queue worker | Database queue example, gitforge-actions worker, 60s timeout, retry delay greater than timeout | Supervised production worker, controlled restart/drain, separate liveness/backlog checks |
| Session, cache, secrets | Production template secure HTTP-only cookie and debug off; preserve established APP_KEY | Actual TLS, domain, secure cookies, CSRF, secret handling and effective runtime settings verified; never commit production .env |

![Reference deployment architecture](diagrams/02-deployment-architecture.svg)

*Production-oriented reference only; actual host not certified.* [Editable PlantUML source](diagrams/02-deployment-architecture.puml).

## Reproduce a new disposable development installation

Use [local setup](Evidence/LOCAL-SETUP.md) and [backend env template](../../../backend/.env.example). Check PHP 8.4 required extensions, PostgreSQL 18, Node 24, Composer 2 and native Git >=2.38. Select a reviewed commit; create a **new disposable** PostgreSQL database and dedicated role, not shared user data. Vite uses port 5173 and proxies API to 127.0.0.1:8000.

~~~bash
git clone https://github.com/Farhad-V/Web-Git-Hosting-Platform.git
cd Web-Git-Hosting-Platform/backend
composer install
cp .env.example .env
# Configure the NEW disposable database and private Git root.
php artisan key:generate
php artisan migrate
php artisan serve --host=127.0.0.1 --port=8000
# Second terminal from repository root
cd frontend
npm ci
npm run dev
npm run build
# Separate terminal, only when exercising synthetic built-in checks
cd ../backend
php artisan queue:work --queue=gitforge-actions --tries=1 --timeout=60 --sleep=1
~~~

The default local Git root is under backend/storage/app/git/repositories if GITFORGE_REPOSITORY_ROOT omitted. Do not copy template into existing installation, regenerate established key, reset migration, delete or reuse existing Git storage. Never insert real credentials in commands, documentation, public frontend settings or logs.

## Target configuration and readiness checklist

| Gate | Expected record | Status |
| --- | --- | --- |
| Host/domain/toolchain | Approved Linux target, hostname/TLS, actual PHP-FPM, Node/Git/PostgreSQL versions, disk/inode capacity | Not established |
| Effective app config | APP_ENV=production, APP_DEBUG=false, real HTTPS APP_URL, appropriate secure cookie/session/CSRF domain, established protected key | Source-safe template, actual target unknown |
| Git/storage | GITFORGE_GIT_BINARY and GITFORGE_REPOSITORY_ROOT; repository data owned by non-root runtime; configured limits including GIT_PROCESS_TIMEOUT_SECONDS, GIT_MAX_REQUEST_BYTES, GIT_BROWSER_MAX_BLOB_BYTES | Source reference limits only, target not verified |
| Database / cache / worker | Private DB and correct migration state; actual session/cache/queue drivers and worker restart/timeout supervision | Baseline DB CI passes; target unknown |
| Network/runtime | Nginx routing, HTTPS, no secret path/git storage exposure; PHP-FPM syntax/control and worker identity | Templates exist, no live target verified |
| Recovery | Prior compatible code/assets/key/config, protected paired PostgreSQL/Git backup while all writers drained, checksum and isolated restore | V2 checklist recovery pending |
| Acceptance | Exact candidate automated checks plus actual manual V2 and target smoke, roles/permissions/refs, worker and handoff | Target unverified |

Use [production example](../../../deployment/env/production.env.example), [Nginx configuration](../../../deployment/nginx/gitforge.conf) and [PHP-FPM pool](../../../deployment/php-fpm/gitforge.conf) as references only. The [preflight script](../../../deployment/scripts/preflight.sh) checks command availability, required files and selected template predicates, not actual effective host security, DB/schema or successful deployment. Exact source CI baseline passed, standalone deployment validation did not trigger on this push. Record actual target-specific preflight before authorization.

## Source and verification references

- [Reference architecture](Evidence/02-deployment-architecture.md), [configuration](Evidence/03-production-configuration.md)
- [Database and Git storage](Evidence/05-database-and-storage-deployment.md), [network/TLS/runtime](Evidence/06-network-tls-and-runtime.md)
- [Security checklist](Evidence/11-deployment-security-checklist.md), [preflight](../../../deployment/scripts/preflight.sh)

## Local development

Use the [local setup and dependency instructions](Evidence/LOCAL-SETUP.md) for a reproducible environment. The reference deployment package, production configuration and host preflight remain separate from local setup. No target-host installation is implied.



[Return to phase index](README.md)
