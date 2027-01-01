# Isolated clean install, upgrade and coordinated restore drill

**Date:** 2027-01-01. Issues #184 and #182. Exercise of the published release sources on a disposable Linux host, not a production deployment.

| Release | Commit |
|---|---|
| v1.0.0 | `c941302d32c5e1f494703437824efbd6feeaacca` |
| v2.0.0 | `ebb46b236afed9f82a178421135b906f8b8fd162` |

Environment: separate temporary PHP 8.4.29 CLI, release-specific Composer lock installations, PostgreSQL 17.12 fixture on loopback only, native Git, Python 3, and no existing user data. Latest repository CI separately targets PHP 8.4/PostgreSQL 18. The drill was performed twice; the second run included row-digest comparison.

## Results

| Scenario | Observed result |
|---|---|
| Clean V2 installation | Seven migrations applied; synthetic account registration and authentication, private repository creation, one-time PAT, authenticated native Git clone and pushes, real pull request merge, all three built-in Actions checks, post-merge clone and push passed. |
| V1 installation | Six migrations applied; created one synthetic account, one private repository and one PAT; authenticated real clone and pushes of main and feature refs. |
| Coordinated backup | Paused the isolated writers and enabled file maintenance mode; existing `backup.sh` used actual `pg_dump` plus Git archive; existing `verify-backup.sh` passed checksums/archive validation. |
| Restore to independent storage | Restored the same backup into a new empty PostgreSQL database and Git storage directory. Counts 1 user / 1 repository / 1 PAT; database row digest, all Git refs and reachable object IDs matched; native Git fsck succeeded. Authenticated original PAT clone and independent push passed; original source refs were unchanged. |
| V1-to-V2 upgrade | Only additive `2026_10_10_100000_create_repository_workflows.php` ran (three collaboration tables). Before any writes, original metadata digest and refs/object IDs were unchanged. Existing account and PAT worked; merge and three pinned Actions checks passed; authenticated post-merge clone and push passed. |

Measured second restore interval 1.25 seconds (new disposable DB creation through verification, login, clone and independent push). This is a tiny synthetic local fixture, **not an RTO/SLA promise**. No real credentials, original backup, release tag changes, production changes, or host deployment involved. The first run independently passed with 1.26 seconds.

## Reproduction

Use an isolated machine or disposable PostgreSQL cluster on 127.0.0.1:55432 with a fixture-only role `gitforge` permitted to create databases. Do not execute against an existing application database. The harness creates unique `gitforge_drill_*` databases. Run as a non-root identity. Install PHP 8.4 with Laravel's required extensions, Composer, Git, PostgreSQL client tools, Python 3, and tar. Example:

```bash
export PROJECT_ROOT="$PWD"
export DRILL_ROOT="$(mktemp -d)"
for tag in v1.0.0 v2.0.0; do
  mkdir -p "$DRILL_ROOT/releases/$tag"
  git archive "$tag" backend | tar -xf - -C "$DRILL_ROOT/releases/$tag"
  (cd "$DRILL_ROOT/releases/$tag/backend" && composer install --no-interaction --prefer-dist)
done
python3 deployment/tests/release-restore-drill.py
```

The [drill script](../../../../deployment/tests/release-restore-drill.py) asserts exact release tags and additive migration diff, creates synthetic credentials in memory, and uses temporary localhost servers. Stop and dispose of the isolated database cluster and temporary directory when finished. Do not publish backup archives, DB hashes, credentials, or raw HTTP logs.

## Recovery and rollback

1. Pause and drain web/Git and Actions writes, enter maintenance mode and verify the coordinated backup before any migration.
2. Restore the verified dump and archive into empty separate targets; preserve appropriate ownership, and activate schema-compatible application code, configuration and keys.
3. Compare row counts/digests, refs/object IDs, run `git fsck --strict`, and verify authentication, authorized clone/push and workflow acceptance on the separate restoration.
4. Only after acceptance, plan controlled cutover. Normal code rollback is separate from database rollback; never restore a dump over active production or down-migrate without compatibility analysis. The V1 isolated restoration in this drill proves the pre-upgrade backup is recoverable, not that any production rollback was executed.

See [deployment guide](../../../../deployment/README.md).
