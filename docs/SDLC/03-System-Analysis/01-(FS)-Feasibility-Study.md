# Feasibility Study

**Baseline:** GitForge source main 0530e6febb0ce175be9d30b5b21aa65e87f945eb. Historical approved V1.0.0 requirements and release evidence retain their original scope; newer RE contracts describe implemented development additions. This revision is documentation, not release or production authorization.

## Technical alternatives and feasibility

| Alternative | Evidence / tradeoff | Disposition |
| --- | --- | --- |
| Modular Laravel API + React UI + PostgreSQL and native bare Git | Existing application and Git process/storage boundaries, versioned HTTP, tests and reference deployment profiles support focused self-hostable scope. | Existing architecture retained. |
| Manual filesystem/SSH-only hosting | Standard Git operations possible but requires manual authorization, metadata, credential lifecycle and browser integration; does not satisfy current product goals. | Outside current implemented protocol. |
| Existing third-party hosted Git platform | Mature full capabilities but separate infrastructure ownership and integration control; not this self-hosting portfolio objective. | Not a replacement for project deliverable. |
| Distributed service/object-store architecture | More operational and consistency overhead for Git refs, coupled SQL workflow and recovery; no measured workload demonstrating need. | Not justified for current single-server scope. |
| Client-only interactive fixture | Good UI showcase, no server authorization, Git transfer, merge transaction or durable worker evidence. | Separate demo, not actual application. |

## Feasibility constraints and evidence

Historical V1 integrated backend, real native Smart HTTP read/write, PostgreSQL integrity, security, failure/system, frontend lint/tests/build, dependency audits and deployment validation. The V2 checklist records five passing preparation workflows on deb3447 but leaves unchecked manual QA, paired recovery and target-specific activity. Exact current SHA verification is separate; a prior successful check is not a universal capacity/production guarantee.

| Dimension | Evidence-backed feasibility | Unknown / gate |
| --- | --- | --- |
| Technical | Native Git with managed bare repositories and SQL metadata; source contracts for V2 ref/merge and queue. | Actual target Git/PHP/database/runtime, bounded load and interleavings. |
| Security | Owner-centric authorization, private concealment, validated refs/path/process and PAT. | Target networking/TLS/storage permissions, privacy policy and diagnostics review. |
| Operational | Reference Nginx/PHP-FPM, migration/runbook/worker guidance. | Target staffing, supervision, consistent backup/restore, RPO/RTO and smoke. |
| Economic | Current source and CI can demonstrate local features without paid public host. | No approved cost ceiling or recurring infrastructure commitment. |
| Schedule | V1 milestones and proof exist. | Current exact candidate/manual acceptance and actual publication/hosting dates pending. |

## Go/no-go logic

Maintain current component scope until a measured need justifies complexity. If required authorization, integrity or native Git evidence fails, block the affected acceptance. Before public operation approve actual target and security/worker settings, define capacity and retention, rehearse coordinated SQL/Git recovery and record separate rollout decision.

![Feasibility and evidence-based roadmap](../01-Project-Planning/Diagrams/Project-Management/product-roadmap.svg)

*Conditional roadmap: scope, candidate verification and authorization precede release.* [Editable PlantUML source](../01-Project-Planning/Diagrams/Project-Management/product-roadmap.puml).

## Evidence and detailed sources

- [Analysis plan](Evidence/01-system-analysis-plan.md)
- [Project assumptions](../01-Project-Planning/Evidence/Project-Definition/assumptions-and-constraints.md)
- [Technology choices](../04-System-Design/Evidence/TECHNOLOGY-DECISIONS.md)
- [Testing and evidence](../06-Testing/README.md)

[Return to phase index](README.md)
