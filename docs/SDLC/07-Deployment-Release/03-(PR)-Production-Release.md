# Production Release

**Lifecycle workstream — GitForge.** This navigation and procedure supplement reflects the current repository evidence, not fresh operational certification.

Follow the existing operator runbook, not an unreviewed deployment command. Prepare locked dependencies and production frontend build; block/drain all writers and jobs before making a paired backup. Review schema compatibility, apply migrations, rebuild caches, validate ingress and reload/restart services. Preserve Git data independently of application code.

- [Deployment runbook](Evidence/04-deployment-runbook.md)
- [Paired backup and restore](Evidence/07-backup-and-restore.md)
- [Rollback and recovery](Evidence/08-rollback-and-recovery.md)
- [Deployment validation](Evidence/10-deployment-validation.md)

A failed migration or validation is a stop gate; keep writes blocked and use the compatible recovery path. No production release is executed by updating these documents or publishing the offline static showcase.

[Return to phase index](README.md)
