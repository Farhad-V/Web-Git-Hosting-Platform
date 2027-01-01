# Build and verification handoff

Develop against PHP 8.4 / Laravel 12, PostgreSQL 18, native Git and Node 24. Install and launch from the documented isolated local setup.

| Gate | Command / evidence |
| --- | --- |
| Backend | Composer install/validate, database migration, Pint, Composer audit, `php artisan test` |
| Frontend | `npm ci`, lint, Vitest, production build and production dependency audit |
| Release | Combined critical tests and release documentation checks |
| Documentation | PlantUML source/preview consistency |
| Operations | Production-oriented deployment profile and worker runbook; actual host acceptance separate |

Use the exact candidate SHA and record fresh CI. No release certification follows from a build alone.

**Sources:** [Local setup](../../../../07-Deployment-Release/Evidence/LOCAL-SETUP.md) · [Backend CI](../../../../../../.github/workflows/backend-ci.yml) · [Frontend CI](../../../../../../.github/workflows/frontend-ci.yml) · [Release readiness](../../../../../../.github/workflows/release-readiness.yml) · [Implementation validation](../../04-implementation-validation.md).

[Return to deliverables index](../../../../DELIVERABLES.md)
