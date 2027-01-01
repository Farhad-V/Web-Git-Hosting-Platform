# Risk, Quality and Communication Plan

**Baseline:** GitForge source main 0530e6febb0ce175be9d30b5b21aa65e87f945eb. Historical approved V1.0.0 requirements and release evidence retain their original scope; newer RE contracts describe implemented development additions. This revision is documentation, not release or production authorization.

## Risk register and response

Existing qualitative risk IDs, controls and responsible roles are preserved. No new scores, staff assignments or deadlines are invented.

| ID | Risk | Existing control or follow-up | Responsible role |
| --- | --- | --- | --- |
| R-01 | Unauthorized repository access | Server-side policies, concealment, CSRF/token checks, security regression tests | Maintainer/security reviewer |
| R-02 | Git storage and metadata diverge during recovery | Coordinated backups and verified restore procedures | Operator |
| R-03 | Concurrent branch changes invalidate reviewed merges | Reviewed hashes, atomic ref checks, durable merge preparation/reconciliation | Backend maintainer |
| R-04 | Stopped worker leaves Actions pending | Dedicated worker starter; supervise in production and restart after reboot | Operator |
| R-05 | Large transfers exhaust memory or process time | Bounded upload streams, configured limits, subprocess timeouts | Backend maintainer |
| R-06 | Folder moves break Linux CI or links | Exact-case path validation and release/documentation checks | Documentation maintainer |
| R-07 | Dependency defects or vulnerabilities recur | Lockfiles, dependency audits, maintenance update policy | Maintainer |
| R-08 | Glass effects reduce readability or browser compatibility | Shared tokens, fallback styles, keyboard/responsive/visual QA | Frontend maintainer |
| R-09 | Planned or merged features are mistaken for released capabilities | Scope exclusions and explicit release status | Project owner |
| R-10 | Historical QA evidence becomes stale | Record commit identity and rerun affected checks after changes | Reviewer |

## Quality gates and communication plan

| Gate | Required evidence | Failure response |
| --- | --- | --- |
| Identity/authorization | Direct API, role/ownership, concealment, CSRF and PAT challenge/revocation. | Stop affected change; contain disclosure; record safe repro without credentials. |
| Git integrity | Native read/write E2E, invalid paths/refs, stable ID/storage, bounded streams. | Reject operation without deleting unrelated store or overwriting refs. |
| PR merge/recovery | Stale reviewed refs, conflict, concurrent close, atomic update and durable prepared state. | No force push or routine ref rollback; reconcile state under verified conditions. |
| Queue/worker | Pinned commit, concurrency, cancel and errors; actual worker supervision target. | Pending remains queued if worker absent; report actual state, no successful run claim. |
| Interface/quality | Frontend lint/type/build, bounded browser keyboard/theme/narrow cases and fallback. | Retain honest manual gaps; static demo not equivalent to actual API QA. |
| Operational | Config/TLS/permissions, migrations, paired backup/restore and smoke. | Block deployment; agree target objectives, rehearse and approve separately. |
| Documentation/release | Exact source/preview/link checks; candidate SHA and observed run result; separate release identity. | Preserve historic proof and report failed, skipped or pending scope. |

## Communication and escalation

| Trigger | Role | Required record |
| --- | --- | --- |
| Scope or permission ambiguity | Project owner / maintainer | Requirement, affected actor and risk, alternative, explicit decision. |
| Confirmed defect or private exposure | Maintainer/security reviewer and owner | Exact revision, safe reproduction, affected data, containment and regression; no secrets or private code. |
| Merge/candidate review | Reviewer and owner | Source/CI results, historical versus fresh scope, manual/target gaps, acceptance decision. |
| Release or operational proposal | Owner/operator | Environment, migration, worker, backup/rollback/smoke and actual go/no-go. |
| Documentation change | Maintainer | Source+preview consistency, relevant links, exact evidence provenance. |

Use repository PRs/backlog and the incident/defect procedure. Proposed operational contacts and response-time targets require actual assignment; no staffed support function is claimed.

## Evidence and detailed sources

- [Risk register](Evidence/Deliverables/02-Risks/RISK-REGISTER.md)
- [Project risks](Evidence/Project-Definition/project-risks.md)
- [Delivery process](Evidence/Project-Management/DELIVERY.md)
- [Verification evidence](../06-Testing/README.md)

[Return to phase index](README.md)
