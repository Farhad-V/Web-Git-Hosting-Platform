# Protected branches and independent pull request reviews

Selected bounded PB-06 / issue #168 candidate. This extends existing same-repository GitForge workflows. It does not add organizations, write-access collaborators, forks, arbitrary project runners, SSH or distributed storage.

## Actor and rule model

- An owner configures an **existing exact branch name** and nominates one existing account as reviewer. While enabled, every protected target requires both an independent current-head approval and the latest successful current-head built-in Actions run. There is no owner direct-push bypass.
- A nominated account gains repository-wide read-only access for review, including existing private files, PDF/diffs, PRs, Actions history and authenticated Git clone/fetch. The account appears in its review-assignment dashboard list. A reviewer can propose same-repository PRs from already existing branches, discuss and review, but cannot push, configure rules, start checks, or merge unless independently the repository owner. A PR author cannot approve their own PR, including an owner-author or nominated-author.
- Replacing the nominated reviewer dismisses their previous approval. Removing the last nomination revokes the reviewer's access to private repository requests; information already downloaded cannot be recalled. Removing a protection rule explicitly allows normal owner pushes to that target. UI confirmation communicates this.
- Approval, request changes, and withdrawal apply to an exact source commit and its server-owned generation. The current review decision is stored per PR/rule. This bounded implementation does not supply multi-reviewer policies or full append-only review history.

## API and UI

| Method and path (under `/api/v1`) | Authorization / effect |
| --- | --- |
| GET `/repositories/{id}/branch-protections` | Read policy; list exact rules and nominated reviewer identity. |
| PUT `/repositories/{id}/branch-protections` | Owner only; validate existing branch and reviewer username. Creates or replaces nomination. |
| DELETE `/repositories/{id}/branch-protections/{rule}` | Owner only; numeric rule scoped to repository; removes protection. |
| POST `/repositories/{id}/pulls/{pull}/reviews` | Designated non-author reviewer only; decision `approved`, `changes_requested` or `withdrawn`, exact expected head and current generation (null before initial generation). Stale values return 409. |
| GET `/repositories/{id}/pulls/{pull}` | The existing PR detail now returns protection, reviewer, review/check status, eligibility and whether both gates pass. |
| POST `/repositories/{id}/pulls/{pull}/merge` | Existing owner and expected base/head contract; server independently enforces the active rule and stores merge evidence. Missing/stale reviews or checks return 409. |

The actual application has branch protection in owner Settings, protected badges in Branches, reviewer actions and current review/check status in PR detail, a run-check button for owners, and a disabled merge control until both gates pass. Backend authorization is authoritative regardless of client state.

## Native enforcement and stale state

The application serializes native receive-pack, settings changes, review mutations, check creation, and branch/merge mutations with the existing cache admission lock and an advisory file lock in the service-owned bare repository. The native receive-pack process uses a trusted temporary pre-receive hook and an exact list of protected refs. The hook rejects the entire ref request before any write when a protected branch is included, including ordinary, forced, deletion and mixed-ref pushes. API branch creation cannot bypass protection; the controlled PR merge verifies both hashes in a native compare-and-swap ref transaction.

A server-owned marker identifies each branch mutation generation. Native updates rotate the generation before applying refs; controlled API ref changes do the same, which invalidates earlier reviews and checks even if a force update later returns to the same commit. A failed attempted source update may conservatively dismiss an earlier result, never grant stale approval. Generation markers are stored with bare repositories and included in coordinated backups. Linux names are exact/case-sensitive; Windows protection conservatively folds ASCII case to prevent physical ref aliases, and rejects non-ASCII source/target branch protection updates where case aliases cannot safely be guaranteed. Native Windows server testing is not claimed.

The only accepted Actions run is the latest run for the same repository, source branch, exact commit and generation. It must have terminal success and all three named built-in checks passed: commit object exists, commit tree readable, Git object connectivity. A newer queued, cancelled or failed run blocks merge. **These are repository object-integrity checks, not arbitrary build/test pipelines.** No repository scripts execute.

## Recovery and deployment

The additive migration introduces two policy/review tables plus nullable head-generation and merge-policy evidence columns. Existing repositories without rules retain previous owner-controlled merge behavior. The controlled merge saves a durable `merging` record with rule, review, reviewer, check-run ID, exact head/generation, required check names and authorization timestamp before changing the ref. A prepared retry re-evaluates current policy; a completed native merge with a missing response reconciles by reachability. Proof survives subsequent review/retention cleanup in the merged PR record.

A hard-killed application parent may leave its native child process alive. A durable `gitforge-mutation-inflight` marker intentionally blocks subsequent repository mutations in that ambiguous case. **Never delete it just because a PID/lease expired.** Pause ingress/queue and any other native repository writers, stop and verify that no orphaned Git process remains, verify the repository refs/objects and the prepared PR record from the same backup point, then remove only that repository's marker under the service identity. Resume with a schema-compatible version and refresh the PR, which reconciles any actually committed prepared merge. A normal exception or completed operation releases the lock and deletes its own marker. An ambiguous writer is therefore fail-closed rather than silently bypassing policy. Do not remove the durable advisory lock file from an active repository.

Deployments must drain old application/worker processes, migrate, and back up the DB and complete managed Git storage together before activating this candidate. This implementation assumes single-host service-owned Git storage and excludes privileged filesystem/SSH writes or arbitrary external Git hooks. Do not activate mixed-version writers or claim an installed production release.

See [candidate verification](../../../06-Testing/Evidence/protected-branch-regression.md).
