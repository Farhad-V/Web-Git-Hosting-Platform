# System Proposal

**Baseline:** GitForge source main 0530e6febb0ce175be9d30b5b21aa65e87f945eb. Historical approved V1.0.0 requirements and release evidence retain their original scope; newer RE contracts describe implemented development additions. This revision is documentation, not release or production authorization.

## Proposed direction and design constraints

Retain current modular Laravel API, PostgreSQL metadata, React/TypeScript browser and managed bare Git storage. Standard Git Smart HTTP and token-based authentication for native clients retain interoperability, with backend authorization and Git-native object authority. The architecture is source-backed; actual environment acceptance requires separate decision.

| Recommendation | Rationale | Acceptance / decision boundary |
| --- | --- | --- |
| Keep owner-centric permissions | Current scope and private concealment; avoid unimplemented permission hierarchy. | Direct/nested denial tests and same-repo role contracts. |
| Keep native Git storage authoritative | Avoid duplicate object store and ref consistency complexity. | Native E2E, path/ref validation and compatible process/runtime. |
| Keep guarded same-repo merge | Reviewed hashes, atomic ref check, durable merging and recovery. | Stale/ref conflicts and interrupted merge regression. |
| Keep built-in queue checks only | No untrusted repository code execution; bounded commit/tree/connectivity checks. | Pinned commit/run state/cancel and active supervised worker. |
| Keep operational target separate | Source publication or tag not proof of deployed service. | Approved runtime, HTTPS, storage permissions, migration, paired backup/restore/smoke. |

## Target proposal and alternatives

A proposed production target would require compatible Nginx/PHP-FPM/Git/PostgreSQL runtime, least privilege and private storage roots, TLS/session settings, protected secrets, database/Git backup with synchronized writer pause and recovery validation, supervised queue worker, health diagnostics and actual load/recovery criteria. Alternatives: retain development/reference setup or defer target release until essential constraints are established. No provider, SLA, paid budget, staffing or deployed target asserted.

![Proposed system evolution](Diagrams/proposed-system-evolution-dark.svg)

*Conditional target, not approved deployment or scope expansion.* [Editable PlantUML source](Diagrams/proposed-system-evolution-dark.puml).

## Open decisions and expected evidence

Agree target storage and retention/backup policy, RPO/RTO, capacity/workload measurement, worker restart and support responsibility; choose exact release candidate/version and approval. Future organization/fork model, branch-protection, approval review, SSH and arbitrary runners need separate requirements/authorization. No expansion inferred from prototype or V1 planned statements.

## Validation sequence

Review actor/rules, exact migration/compatibility and Git/SQL data consistency; implement bounded change and run current source/negative/real Git/DB workflow checks. Inspect candidate-specific visual and deployment evidence; record failed/skipped cases and residual risks. Before target operation rehearse paired restore and verify approved configuration/smoke. Keep source release, tag and public production separate.

## Evidence and detailed sources

- [Logical decomposition](Evidence/04-logical-system-decomposition.md)
- [Architecture decisions](../04-System-Design/Evidence/02-architecture-decisions.md)
- [System analysis validation](Evidence/20-system-analysis-validation.md)
- [Scope and risks](Evidence/Deliverables/01-Models/SYSTEM-ANALYSIS.md)
- [Deployment plan](../07-Deployment-Release/Evidence/01-deployment-plan.md)

[Return to phase index](README.md)
