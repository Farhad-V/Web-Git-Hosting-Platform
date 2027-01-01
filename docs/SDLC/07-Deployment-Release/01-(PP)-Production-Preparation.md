# Production Preparation

**Lifecycle workstream — GitForge.** This navigation and procedure supplement reflects the current repository evidence, not fresh operational certification.

Prepare a reproducible candidate on an isolated Linux target. Use PHP-FPM/Nginx, PostgreSQL, native Git and frontend build as the existing reference topology. Review available host space, permissions, Git root, database, TLS, PHP/Node/Git versions, environment and worker supervision before activation.

- [Reference architecture](Evidence/02-deployment-architecture.md), [configuration](Evidence/03-production-configuration.md)
- [Database and Git storage](Evidence/05-database-and-storage-deployment.md), [network/TLS/runtime](Evidence/06-network-tls-and-runtime.md)
- [Security checklist](Evidence/11-deployment-security-checklist.md), [preflight](../../../deployment/scripts/preflight.sh)

Secrets stay outside Git; preserve the application key on upgrades. Real target-host readiness and service setup require recorded verification; no server is certified by this document.

## Local development

Use the [local setup and dependency instructions](Evidence/LOCAL-SETUP.md) for a reproducible environment. The reference deployment package, production configuration and host preflight remain separate from local setup. No target-host installation is implied.

## Reference deployment architecture

![Reference deployment architecture](diagrams/02-deployment-architecture.svg)

[Editable PlantUML](diagrams/02-deployment-architecture.puml) · [Full SVG](diagrams/02-deployment-architecture.svg)

[Return to phase index](README.md)
