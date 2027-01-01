# Deployment runbook summary

Reference procedure (not executed here). Follow the full runbook and approve the exact candidate/host first.

1. Prepare supported Linux/Nginx/PHP-FPM, PostgreSQL and native Git with dedicated runtime identity and persistent repository root.
2. Preflight; configure host-specific secrets outside source control; retain existing metadata/Git backups and app key.
3. Install production PHP dependencies and build frontend assets; validate database migration and cache configuration.
4. Configure and validate Nginx/PHP-FPM; supervise the `gitforge-actions` worker and restart on update.
5. Verify health, authorized Git transport, application smoke tests and failure safety. Record deployed SHA.
6. Stop on failure; follow coordinated recovery and rollback instructions, never declare partial deployment successful.

**Sources:** [Full runbook](../../04-deployment-runbook.md) · [Reference topology](../../02-deployment-architecture.md) · [Backup and restore](../../07-backup-and-restore.md) · [Rollback and recovery](../../08-rollback-and-recovery.md) · [Worker guidance](../../../../05-Implementation/Evidence/Features/repository-collaboration.md#actions).

[Return to deliverables index](../../../../DELIVERABLES.md)
