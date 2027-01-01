# Production Release

> **Verified source baseline:** main commit [0530e6febb0ce175be9d30b5b21aa65e87f945eb](https://github.com/Farhad-V/Web-Git-Hosting-Platform/commit/0530e6febb0ce175be9d30b5b21aa65e87f945eb), January 1, 2027. Evidence refers to that exact historical candidate. This deliverable specifies work and does not itself execute tests or authorize deployment.

## Proposed controlled production runbook (not executed)

Execute only after separate authorization and target identification. Use the existing [deployment runbook](Evidence/04-deployment-runbook.md) and [V2 upgrade guide](Release-History/v2/UPGRADE-GUIDE.md). Do not apply a historical version's commands to an unreviewed newer host. Identify actual current source/assets/DB/Git root and service controls.

| Step | Intended procedure, conditional on approval | Verification / stop gate |
| --- | --- | --- |
| Preflight | Confirm exact candidate, prior live source, effective config, operator/window, Linux/PHP/Node/PostgreSQL/Git availability, storage and permissions | Stop if target/version/authority unknown |
| Pause and drain | Block new writes via approved file-based maintenance; wait for in-flight API/Git push to finish, pause Actions worker/jobs and external/direct writers | Maintenance marker is not a drain; confirm actual writer silence |
| Paired backup | Capture PostgreSQL dump plus managed Git archive with shared recovery point, manifest, SHA-256 checksums; preserve app key/config and previous code/assets securely | Verify checksums/archive and isolated restore compatibility; stop on failure |
| Stage candidate | Install locked backend dependencies and build frontend artifacts from exact source | Stop on dependency/build failure; archive candidate/asset identity |
| Review/apply migration | Check migration status, V2 additive collaboration data implications, backward compatibility, operator approval | No unsafe down/fresh/reset; stop on migration failure and keep writers paused |
| Runtime activation | Validate Nginx/PHP-FPM config, service account, Git root, protected DB, TLS, secure cookies and worker; refresh appropriate caches and reload actual services | Stop if config/service/identity invalid; worker restart loads new code |
| Verify and handover | Run liveness + readiness, actual session/private concealment, native Git clone/fetch/push, branch/PR and prepared merge recovery in fixture, worker-consumed Actions and browser checks | Required failure blocks reopening; preserve compatible recovery options |
| Resume | Resume writers/worker only after relevant acceptance criteria, record actual health and approval | No production success based on CI alone |

Typical **candidate preparation** in isolated staging only:

~~~bash
git rev-parse HEAD
bash deployment/scripts/preflight.sh
cd backend
composer install --no-dev --prefer-dist --optimize-autoloader
php artisan migrate:status
cd ../frontend
npm ci
npm run build
~~~

Actual target migration (`php artisan migrate --force`), Laravel cache rebuild/config cache/route cache and service reload depend on approved change and runtime. Existing APP_KEY must be preserved; generate key only for genuinely new isolated install. For V2 supervise the actual `gitforge-actions` worker with `--tries=1 --timeout=60 --sleep=1`; queue retry delay exceeds worker timeout. No arbitrary repository scripts or workflow YAML execute. Target commands are not executed here.

![Proposed release execution sequence](diagrams/04-deployment-runbook.svg)

*Proposed runbook sequence only; no target action.* [Editable PlantUML source](diagrams/04-deployment-runbook.puml).

## Coordinated backup and compatibility-preserving rollback

[Backup procedure](Evidence/07-backup-and-restore.md) and [backup script](../../../deployment/scripts/backup.sh) enforce GITFORGE_BACKEND_ROOT, maintenance marker, and explicit GITFORGE_BACKUP_WRITES_PAUSED=1; this flag is operator confirmation after complete drain, not automatic writer detection. Script rechecks maintenance marker between database dump and archive. [Verification script](../../../deployment/scripts/verify-backup.sh) checks files/checksums/archive readability; those checks are not a completed application restore.

| Failure | Decision and preservation rule | Verify before reopening |
| --- | --- | --- |
| Build fails before activation | Keep prior version running or paused as appropriate; no live data changes | Actual previous assets/API and state intact |
| App/asset error with backward-compatible schema | Assess code rollback to known previous version while retaining current PostgreSQL/Git data | Correct runtime/asset identity, auth + Git + workflow smoke |
| Migration incompatible, missing or inconsistent metadata/storage | Stop all further writes; assess actual DB/ref state; no automatic adoption or recreation | Isolated paired restore, compatible app/key/config, row/ref/object and authorization checks, reviewed data-loss impact |
| Prepared merge interrupted | Reconcile only exact proposed commit reachability/current ref via application recovery; do not overwrite user branch refs or force-push | SQL merge state and Git refs agree, denied stale or conflict attempts preserve refs |
| Backup/restore failure | Keep writers blocked; protect backup/recovery logs, check checksum/target/compatibility; require approved recovery | Verify separate restored destination, no user data overwrite without explicit decision |

Paired backups contain private source and sensitive metadata; protect access, encryption, key ownership, retention and offsite strategy. The V2 checklist coordinated restore/rollback remains open; no production RPO/RTO, backup completion or restore is claimed.

![Coordinated PostgreSQL and Git backup/restore](diagrams/07-backup-and-restore.svg)

*Proposed quiescence and coordinated integrity checks; target restore not established.* [Editable PlantUML source](diagrams/07-backup-and-restore.puml).

![Compatibility-preserving rollback decision](diagrams/08-rollback-and-recovery.svg)

*Proposed rollback, prior code compatibility and coordinated backup recovery.* [Editable PlantUML source](diagrams/08-rollback-and-recovery.puml).

## Actual execution record template

| Record | Current observation |
| --- | --- |
| Target, operator, approved candidate, window | Source baseline known; real target/operator/window not established |
| Backup ID, recovery point, previous app/assets and config/key references | Not recorded for target |
| Migration, service reload, worker status and runtime identity | Not executed |
| Target HTTPS/API/Git/browser smoke | Not executed |
| Failure/rollback decision, restored state and residual risks | Not observed |
| Reopening writers and operational approval | Pending actual evidence and authorized decision |

No command in this document was executed to modify production. Historical M6 approvals and earlier release notes preserve their own evidence boundary.

## Source and verification references

- [Deployment runbook](Evidence/04-deployment-runbook.md)
- [Paired backup and restore](Evidence/07-backup-and-restore.md)
- [Rollback and recovery](Evidence/08-rollback-and-recovery.md)
- [Deployment validation](Evidence/10-deployment-validation.md)

[Return to phase index](README.md)
