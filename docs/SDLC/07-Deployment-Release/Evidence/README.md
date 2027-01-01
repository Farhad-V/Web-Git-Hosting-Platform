# Phase 07: Deployment

Prepare runtime configuration, migrations, workers, health, coordinated backups, recovery, and reproducible deployment checks.

## Lifecycle roadmap — four workstreams

- [Production Preparation](../01-%28PP%29-Production-Preparation.md)
- [Release Planning](../02-%28RP%29-Release-Planning.md)
- [Production Release](../03-%28PR%29-Production-Release.md)
- [Go-Live and Handover](../04-%28GLH%29-Go-Live-and-Handover.md)

The workstream summaries complement the detailed phase documents below; historical records and acceptance boundaries remain unchanged.

## Core deliverables

- [Release readiness](Deliverables/01-Release/RELEASE-READINESS.md)
- [Deployment runbook summary](Deliverables/02-Operations/DEPLOYMENT-RUNBOOK.md)

## Phase documents

- [Deployment Plan](01-deployment-plan.md)
- [Deployment Architecture](02-deployment-architecture.md)
- [Production Configuration](03-production-configuration.md)
- [Deployment Runbook](04-deployment-runbook.md)
- [Database and Repository Storage Deployment](05-database-and-storage-deployment.md)
- [Network, TLS and Runtime Configuration](06-network-tls-and-runtime.md)
- [Backup and Restore](07-backup-and-restore.md)
- [Rollback and Recovery](08-rollback-and-recovery.md)
- [Observability and Health Verification](09-observability-and-health.md)
- [Deployment Validation](10-deployment-validation.md)
- [Deployment Security Checklist](11-deployment-security-checklist.md)
- [M6 Milestone Review — Deployment](12-m6-milestone-review.md)

Phase documents retain their recorded version context. For new work, revisit the affected requirements and record fresh candidate-specific verification. Return to the [SDLC index](../../README.md).

## Deployment diagrams

Each of the 12 detailed historical phase documents includes a locally rendered SVG preview and an editable PlantUML source in `diagrams/`. The deployment plan includes a current-candidate supplement covering prerequisites, responsibilities, stop gates, acceptance evidence and Actions worker operations. Historical milestone approvals do not certify new candidates or an external production host.

### 2027-01-01 isolated release validation

- [Exact V1/V2 clean install, upgrade and coordinated restore drill](isolated-release-and-restore-drill.md)
