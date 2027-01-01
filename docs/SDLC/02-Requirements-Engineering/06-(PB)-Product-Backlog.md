# Product Backlog

**Baseline:** GitForge source main 0530e6febb0ce175be9d30b5b21aa65e87f945eb. Historical approved V1.0.0 requirements and release evidence retain their original scope; newer RE contracts describe implemented development additions. This revision is documentation, not release or production authorization.

## Existing product backlog and item state

The following is the original 2026-10-11 snapshot with actual proposed priority labels. Historical pending/blocked wording is retained; later change evidence must be checked before inferring current completion. V2 stable metadata/tag is separately recorded; release page/deployment cannot be assumed from tag.

| ID | Item | State | Proposed priority | Record |
| --- | --- | --- | --- | --- |
| PB-01 | Release merged collaboration and UI work | Pending release review | High | [Release candidate](../01-Project-Planning/Evidence/Project-Management/backlog-items/PB-01-release-candidate.md) |
| PB-02 | Reliable local Actions worker startup | Manual startup documented; improvement pending | High | [Worker startup](../01-Project-Planning/Evidence/Project-Management/backlog-items/PB-02-worker-startup.md) |
| PB-03 | Reduce the main frontend bundle | Improvement opportunity | Medium | [Bundle optimization](../01-Project-Planning/Evidence/Project-Management/backlog-items/PB-03-frontend-bundle.md) |
| PB-04 | Fresh visual/accessibility verification | Latest read-only visual pass blocked by tooling | High | [Visual QA](../01-Project-Planning/Evidence/Project-Management/backlog-items/PB-04-visual-qa.md) |
| PB-05 | Execute Windows-skipped symlink coverage on a supporting platform | Platform coverage limitation | Medium | Existing backend CI and relevant symlink checks |
| PB-06 | Protected branches, independent PR reviews and required built-in checks | Owner-selected implementation candidate | Selected | [Protection scope](../05-Implementation/Evidence/Features/protected-branches-and-reviews.md) |

## Refinement and prioritization gates

| Item | Acceptance / evidence expectation | Dependency and residual risk |
| --- | --- | --- |
| PB-01 | Agree exact candidate/scope/version, current CI and applicable manual/browser/recovery notes, separately authorized release identity. | Historical pending release review; no claim that tag proves manual checks. |
| PB-02 | Worker startup or supervision, identified process reuse, queued → completed under worker, restart after reboot. | Local starter documented; production target supervision separate (R-04). |
| PB-03 | Record actual main bundle baseline, agreed budget, compare after optimization and test route loading. | Improvement opportunity; no fabricated size threshold or speed gain. |
| PB-04 | Candidate-specific light/dark, keyboard/focus, narrow layout, PDF fallback and actual app journeys. | Historical tooling limitation not automatically a current blocker; obtain current evidence. |
| PB-05 | Execute skipped symlink coverage on supporting platform and record exact environment/result. | Environment limitation, not universal security proof. |
| PB-06 | Exact protected targets, non-author nominated reviewer, current successful built-in checks, native/API enforcement and race/recovery tests. | No forks, organizations, arbitrary runner, SSH or distributed storage implied. |

## Backlog refinement workflow

1. Record concrete user problem, RE/FR, actors/data and current candidate behavior.
2. Bound affected permissions, Git/SQL state, error and recovery; define expected accepted/rejected and persisted outcome.
3. Identify dependencies and actual authority, evaluate risk and candidate verification cost, select scope without inventing estimates.
4. Implement explicitly approved change and record test/CI evidence, skipped cases and review.
5. Update trace, status and release decision separately; preserve original backlog records and historical context.

Priority labels are proposed triage, not assigned sprint commitments. Changes affecting private concealment or owner push/merge require authorization and concurrency regression before acceptance. Operational recovery or supervision waits for target decision.

![Backlog refinement workflow](../01-Project-Planning/Diagrams/Project-Management/sprint-workflow.svg)

*Delivery planning model; unfinished work does not imply a release.* [Editable PlantUML source](../01-Project-Planning/Diagrams/Project-Management/sprint-workflow.puml).

## Evidence and detailed sources

- [Product backlog](../01-Project-Planning/Evidence/Project-Management/product-backlog.md)
- [Implementation backlog](../01-Project-Planning/Evidence/Project-Management/BACKLOG.md)
- [Backlog items](../01-Project-Planning/Evidence/Project-Management/backlog-items/README.md)
- [Refinement](../01-Project-Planning/Evidence/Project-Management/backlog-refinement.md)
- [Future scope](../01-Project-Planning/Evidence/Project-Management/future-scope.md)
- [Release checklist](../07-Deployment-Release/Release-History/v2/RELEASE-CHECKLIST.md)

[Return to phase index](README.md)
