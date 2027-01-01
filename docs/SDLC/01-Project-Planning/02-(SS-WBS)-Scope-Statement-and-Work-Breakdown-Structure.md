# Scope Statement and Work Breakdown Structure

**Baseline:** GitForge source main 0530e6febb0ce175be9d30b5b21aa65e87f945eb. Historical approved V1.0.0 requirements and release evidence retain their original scope; newer RE contracts describe implemented development additions. This revision is documentation, not release or production authorization.

## Scope baseline

| Included product scope | Explicit exclusion |
| --- | --- |
| Register/login/logout, protected session routes | No implied team account management or enterprise SSO. |
| Manage repository name and visibility; native managed bare storage | Deletion/archive not asserted; no filesystem exposing repositories directly. |
| PAT issue/list/revoke, one-time secret display, clone/fetch/push | No SSH, unrestricted tokens, external Git providers or universal credential reuse. |
| Branch, commit, tag, directory and bounded content browsing, text/PDF | No arbitrary file execution; unsupported or oversized content receives controlled feedback. |
| Branch creation and default selection; same-repo PR discussion and owner merge | No fork model, approval review, branch protection, required checks. |
| Queued built-in checks, run state/log and cancellation | No arbitrary CI script/YAML workflow. |
| Light/dark, responsive and keyboard-capable UI, isolated demo | Demo is not a running Git hosting instance. |
| CI, reference deployment runbook and recovery guidance | No paid hosting decision, commercial SLA or deployed operational evidence. |

![Product scope boundary](Diagrams/Project-Definition/scope-boundary.svg)

*Current implemented scope and excluded capabilities.* [Editable PlantUML source](Diagrams/Project-Definition/scope-boundary.puml).

## Work-breakdown structure

The WBS codes organize engineering outcomes, not external issue numbers, paid work estimates or actual sprint assignments.

| Code | Work package / deliverable | Predecessor | Exit evidence |
| --- | --- | --- | --- |
| WP1.1 | Account sessions, validated identity | Requirements | Valid/invalid auth, CSRF, expired session. |
| WP1.2 | Owner/reader permissions and private concealment | WP1.1 | Owner allowed, nonowner/guest denied appropriately, nested visibility. |
| WP2.1 | SQL metadata and bare Git initialization | WP1.2 | Valid initial creation, collision/failure compensation without deleting another store. |
| WP2.2 | Git read browser and branch/tag history | WP2.1 | Selected ref/ODB content, bounded previews, invalid refs/paths rejected. |
| WP3.1 | PAT lifecycle | WP1.1 | One-time secret display, hashed persistence, revoke and failing reuse. |
| WP3.2 | Native Smart HTTP read/write | WP2.1, WP3.1 | Real clone/fetch/push, owner-only write, streaming bounds and auth failures. |
| WP4.1 | Branch/default and rename improvements | WP2.2 | Stable repo ID/path; compare-and-swap branch creation; correct clone URL. |
| WP4.2 | PR and guarded merge | WP4.1 | Branch-pair and actor rules, stale/conflict rejection, atomic ref update and prepared-merge recovery. |
| WP4.3 | Queued built-in checks | WP2.1, WP4.1 | Pinned commit, run states, owner start/cancel, concurrent completion and worker behavior. |
| WP5.1 | UI and responsive theme/preview | WP2–4 | Relevant source builds, visual test/keyboard checks, demo distinct from app. |
| WP6.1 | Exact candidate verification | WP1–5 | CI, native Git/PostgreSQL checks, known platform/manual gaps recorded. |
| WP6.2 | Reference deployment and coordinated recovery | WP6.1 + operational approval | Target mapping, key/permissions/worker controls, rehearsed paired restore; actual deployment separate. |

## Scope change control

Record affected RE/FR/AR, actors, validation, Git/SQL data boundary, acceptable failure and regression plan. No silent broadening of review, permissions, arbitrary workflow execution or deletion/retention. Candidate testing needs isolated users/repositories and actual Git transport; prototype fixtures cannot substitute server authorization or ref transactions. Stable package/tag metadata does not prove publication or production acceptance.

## Evidence and detailed sources

- [Scope](Evidence/Project-Definition/project-scope.md)
- [Planning process](Evidence/project-planning.md)
- [Product roadmap](Evidence/Project-Management/product-roadmap.md)
- [Project plan detail](Evidence/Deliverables/01-Scope/PROJECT-PLAN.md)



[Return to phase index](README.md)
