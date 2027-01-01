# Corrective and Preventive

> **Verified source baseline:** main commit [0530e6febb0ce175be9d30b5b21aa65e87f945eb](https://github.com/Farhad-V/Web-Git-Hosting-Platform/commit/0530e6febb0ce175be9d30b5b21aa65e87f945eb), January 1, 2027. Evidence refers to that exact historical candidate. This deliverable specifies work and does not itself execute tests or authorize deployment.

## Corrective maintenance and defect lifecycle

Current behavior is defined by source and physical Git/SQL authority, not optimistic UI, historical release labels or demo. Preserve user refs and owner-centric authorization; a prepared PR merge is not a reason to force-push or overwrite Git state. Separate corrected code candidate and actual target rollout.

| Activity | Concrete action | Exit evidence |
| --- | --- | --- |
| Report and scope | Sanitized repro with source SHA, actor/visibility, repo IDs and exact ref hashes (where authorized), DB/Git/runtime/browser environment and expected vs actual | Reproducible failing case or explicitly blocked; no invented production incident |
| Analyze | Trace middleware/controller/policy, SQL/storage mappings, Git runner/limits and ref transaction, queue/cancel and client states. Preserve existing refs and failing evidence | Root cause, data/exposure impact and affected functions identified |
| Correct | Scoped change with reviewed authority, atomic/ref/data boundaries and compatible API/UI behavior | Reviewable diff and explicit change scope |
| Regression | Add negative/positive controls, persisted ref/SQL and rollback/reconcile assertions, real Git process if affected; target browser tests when needed | Failing-before/passing-after on exact revision; CI and remaining manual/operational work explicit |
| Candidate release | Assess migration, dependencies, storage/worker runtime, compatible code and paired recovery | Approved scope/target/version and separate recovery decision |
| Close | Actual verified result, residual risks, follow-up owner | Source closure only unless target outcome verified |

![Defect retest and regression workflow](../06-Testing/Diagrams/01-testing-plan-defects.svg)

*Proposed corrective process; actual defect records require candidate evidence.* [Editable PlantUML source](../06-Testing/Diagrams/01-testing-plan-defects.puml).

## Preventive maintenance plan (check frequency to be approved)

| Area | Candidate action | Required verification / change boundary |
| --- | --- | --- |
| Dependencies/runtime | Review actual PHP, Node, PostgreSQL, Git and Composer/npm lock/advisories. Current npm install reported 16 advisories including high/critical; scoped production audit clean, full applicability review pending | Dated advisory/scope analysis, compatible upgrade, rebuild and exact tests; no blanket clean claim |
| Authorization/PAT | Preserve owner-only write/merge, public read/private concealment, scoped nested PR/run IDs and one-time/revocable tokens | Real Git read/write, denied cross-user/private, no token leakage or unauthorized mutation |
| Storage and Git process | Check managed root outside web paths, no orphan adoption or missing storage recreation, structured runner and bounded subprocess | Storage/path/process security/regression with no destructive repairs |
| Workflow/PR consistency | Preserve reviewed hashes, stale/conflict denial, CAS, durable prepared merge and actual ref reconciliation | Fixture interruption and stale/race checks, verify user refs retained |
| Actions and operational runtime | Review worker restart/supervision, pinning, one active run, cancellation, timeout/retry and controlled logs | Pinned built-in checks only; worker stop/restart manual target rehearsal, no arbitrary code |
| Backup and recovery | Review migrations and preserve established key; writer-drained paired PostgreSQL/Git backup and separate restore | Integrity/compatible app/refs and actual approved retention/RPO/RTO, not mere file checksum |
| Documentation and UI | Keep diagrams/source pairs and claims aligned; preserve historical evidence, manual responsive/keyboard/contrast review | Source/preview checker and manual validation; static demo is not real authority |

Exact baseline [Backend CI](https://github.com/Farhad-V/Web-Git-Hosting-Platform/actions/runs/53062494801), [Release Readiness](https://github.com/Farhad-V/Web-Git-Hosting-Platform/actions/runs/53062494914), [Documentation Diagrams](https://github.com/Farhad-V/Web-Git-Hosting-Platform/actions/runs/53062494859) provide scoped source verification. Current stand-alone deployment validation not observed on exact push; target-specific security/recovery remain pending.

## Preventive issue tracking and closure

Classify corrective versus preventive tasks separately. High integrity/confidentiality issues require appropriate escalation, and scope broadens only after reviewed requirement. Keep unresolved broader manual V2, target backup/restore and advisory findings visible. Track reproducible symptoms, role, expected state, impacted source and test, severity, candidate and corrective verification. A PR merge closes source work only; actual target incident recovery or deployment requires independent proof. Frequency, staffing and service window are not established.

## Source and verification references

- [Maintenance plan](Evidence/01-maintenance-plan.md), [dependency update policy](Evidence/03-dependency-update-policy.md)
- [Security maintenance](Evidence/04-security-maintenance.md), [regression test strategy](../06-Testing/Evidence/17-regression-testing.md)

[Return to phase index](README.md)
