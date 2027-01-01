# Support and Incidents

> **Verified source baseline:** main commit [0530e6febb0ce175be9d30b5b21aa65e87f945eb](https://github.com/Farhad-V/Web-Git-Hosting-Platform/commit/0530e6febb0ce175be9d30b5b21aa65e87f945eb), January 1, 2027. Evidence refers to that exact historical candidate. This deliverable specifies work and does not itself execute tests or authorize deployment.

## Incident handling and proposed severity criteria

No real production incident register, on-call roster, staffed support SLA or deployed service is established. This is a proposed troubleshooting/containment guide for an identified target; rehearse with synthetic fixtures only. Native Git and SQL can diverge under failure; preserve data/ref integrity and private boundaries even when the browser looks healthy.

| Proposed classification | Illustrative symptoms (not recorded incidents) | Initial response within authorized scope |
| --- | --- | --- |
| Critical confidentiality/integrity | Private repo data leaked, unauthorized push/merge, user refs overwritten or storage lost | Escalate authorized owner; preserve minimal safe evidence, stop further unsafe writes if authorized, assess scope and compatible recovery |
| Major availability/integrity | API/DB unavailable, Git push/clone failure, failed migration, prepared merge unresolved, storage full | Identify affected target/revision/operations; avoid repeated unsafe writes, assess actual ref/SQL and backup point |
| Degraded experience | Actions queued due stopped worker, slow browser/compare, PDF fallback or stale UI | Diagnose actual worker, bounded Git command and authoritative result; distinguish client from persisted state |
| Minor/documentation | Inaccurate guidance or visual mismatch without unsafe runtime effect | Correct and test relevant docs/UI; preserve historical evidence |

## Triage and response workflow

1. Record time, target and running revision/asset identity, caller/actor scope, request/operation, expected vs actual, sanitized correlation. Do not collect raw credentials/tokens, source contents or Git protocol payloads.
2. Identify impact: availability, confidentiality, data/ref consistency, session/PAT, process lock/timeout, queue or presentation. Run only authorized safe checks, verify actual PostgreSQL/Git state and positive controls where appropriate.
3. Escalate material risk to actual owner; establish authorized containment. If writes endangered, approved maintenance and drain all API/Git/worker/direct writers. Maintenance flag alone does not drain in-flight tasks.
4. Diagnose actual runtime settings, storage/permissions, Git process, ref and SQL merge status, queue state and recent candidate change. No automatic orphan adoption/missing path recreation and no arbitrary force-push.
5. Apply reviewed fix or compatible recovery only when authorized. Preserve existing app key, metadata, user Git refs and backup identity; separate destination restore before live replacement.
6. Verify real allowed and denied authentication/repository operations, native Git history/ref correctness, SQL/Git consistency, worker cancellation/reconciliation and affected browser behavior. Record residual failures and acceptance to resume.
7. Close with actual UTC observations, impact and root cause, corrected revision/evidence, recovery decision and preventive backlog item. Source fix is not live recovery until verified.

![Incident triage and recovery decision](diagrams/incident-triage.svg)

*Proposed workflow; illustrative scenarios are not real incidents.* [Editable PlantUML source](diagrams/incident-triage.puml).

## Illustrative incident walkthroughs — not actual recorded incidents

| Scenario | Investigation | Recovery verification |
| --- | --- | --- |
| Private repository content exposed through PR or Git path | Compare owner vs denied visitor, repository-scoped IDs and visibility in both API and native Git; minimize captured data. Assess actual exposure with authorized owner | Verify owner allowed and unauthorized concealment/read/write denials, no leaked metadata or unauthorized ref change |
| Merge process stops after Git base update | Inspect durable prepared merging record, expected/proposed SHAs and ref reachability; do not force-push rollback or overwrite user refs | Application reconciliation confirms proposed commit reachable and state agrees; stale/conflict rejection preserves refs |
| Owner Git push fails or repo metadata has missing storage | Check authorized PAT scope/revocation, actual Git root/permissions/process limits and DB record, not merely UI response | Correctly control failure; preserve prior repo refs; authorized clone/fetch/push tested in safe fixture; missing/orphan stays fail closed |
| Actions remain queued, cancel clicked during running check | Inspect queue driver, worker actual status, selected pinned commit and timeout/retry; do not execute user code to recover | Worker resumes authorized queue, controlled result/log and cancellation preserved even if one Git subprocess finishes |
| Failed migration / corrupt data after rollout | Stop additional changes, assess migration/schema and Git storage; preserve paired recovery point and key/config | Compatible approved recovery; separate restore checksum/object/ref/DB verification, real allowed/denied smoke and worker before reopening |

Automated baseline [Backend CI](https://github.com/Farhad-V/Web-Git-Hosting-Platform/actions/runs/53062494801) and [Release Readiness](https://github.com/Farhad-V/Web-Git-Hosting-Platform/actions/runs/53062494914) include scoped failure/authorization/observability and collaboration tests; no real target incident response or recovery exercise implied. Proposed operator/cadence and recovery target remain unconfirmed.

## Incident record and review outputs (template)

Incident ID, reported UTC and authorized contact, target/version and actor/repo scope, actual symptoms and severity, expected/observed data/ref/availability impact, sanitized reproduction, authority/owner, containment and compatible recovery action, actual smoke and restored state, remaining risk, next approved action and preventive regression. Unknown facts explicitly unresolved. Preserve original evidence under applicable access controls.

## Source and verification references

- [Incident and defect handling](Evidence/05-incident-and-defect-handling.md)
- [Rollback and recovery](../07-Deployment-Release/Evidence/08-rollback-and-recovery.md)
- [Security maintenance](Evidence/04-security-maintenance.md)



[Return to phase index](README.md)
