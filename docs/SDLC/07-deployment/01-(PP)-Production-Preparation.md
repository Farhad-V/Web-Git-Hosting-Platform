# Production Preparation

**Lifecycle workstream — GitForge.** This navigation and procedure supplement reflects the current repository evidence, not fresh operational certification.

Prepare a reproducible candidate on an isolated Linux target. Use PHP-FPM/Nginx, PostgreSQL, native Git and frontend build as the existing reference topology. Review available host space, permissions, Git root, database, TLS, PHP/Node/Git versions, environment and worker supervision before activation.

- [Reference architecture](02-deployment-architecture.md), [configuration](03-production-configuration.md)
- [Database and Git storage](05-database-and-storage-deployment.md), [network/TLS/runtime](06-network-tls-and-runtime.md)
- [Security checklist](11-deployment-security-checklist.md), [preflight](../../../deployment/scripts/preflight.sh)

Secrets stay outside Git; preserve the application key on upgrades. Real target-host readiness and service setup require recorded verification; no server is certified by this document.

[Return to phase index](README.md)
