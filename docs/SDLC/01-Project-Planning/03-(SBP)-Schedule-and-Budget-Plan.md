# Schedule and Budget Plan

**Baseline:** GitForge source main 0530e6febb0ce175be9d30b5b21aa65e87f945eb. Historical approved V1.0.0 requirements and release evidence retain their original scope; newer RE contracts describe implemented development additions. This revision is documentation, not release or production authorization.

## Dependency-based schedule

Planning is milestone- and evidence-based. No approved future calendar, personnel effort, cost estimate or hosting capacity is recorded. Foundation/authorization precede metadata and Git process operations; native Git transport and object authority precede V2 workflow; review and release are separate.

| Increment | Prerequisite | Checkpoint |
| --- | --- | --- |
| M0–M3 | Historical definition | Requirements, analysis, design accepted for historical V1. |
| M4–M5 | Scoped design | Implementation, formal cases and actual CI evidence. |
| M6–M7 | Candidate review | Reference deployment profiles, maintenance readiness and historical release. |
| V2 branch/PR/check additions | Owner/public permission and Git ref model | Exact source behavior including merge stale/ref recovery and controlled worker. |
| Current candidate | Metadata + source/CI | Final applicable runs, manual themes/keyboard, coordinated recovery and release authorization. |
| Operational rollout | Approved target | Hardware/runtime/HTTPS/worker, migrations, backup and actual smoke; no current commitment. |

## Recorded milestone gates

| Milestone | SDLC phase | Status | Primary evidence |
|---|---|---|---|
| M0 | Project Definition | Complete | `docs/SDLC/01-Project-Planning/Evidence/Project-Definition/` |
| M1 | Requirements Engineering | Complete | `docs/SDLC/02-Requirements-Engineering/` |
| M2 | System Analysis | Complete | `docs/SDLC/03-System-Analysis/` |
| M3 | System Design | Complete | `docs/SDLC/04-System-Design/` |
| M4 | Implementation | Complete | `docs/SDLC/05-Implementation/` + source |
| M5 | Testing | Complete | `docs/SDLC/06-Testing/` + CI |
| M6 | Deployment | Complete | `docs/SDLC/07-Deployment-Release/` + Deployment Validation |
| M7 | Release and Maintenance Readiness | Complete | `docs/SDLC/08-Maintenance-Evolution/` + Release Readiness + `v1.0.0` |

Historical M6 Complete describes reference deployment validation, not public hosting. M7 records V1.0.0 Git tag/release; V2 metadata/tag identity and independent publication/production state need exact evidence. The V2 checklist contains unchecked manual acceptance, backup/restore and target supervision tasks; no schedule or completed rollout inferred.

![Milestone, sprint and release evidence](Diagrams/Project-Management/milestone-sprint-release.svg)

*Milestones are outcomes, not estimated dates or approved budgets.* [Editable PlantUML source](Diagrams/Project-Management/milestone-sprint-release.puml).

## Budget and resource planning

| Category | Basis | Status |
| --- | --- | --- |
| Implementation | Accepted work packages × measured effort/rate | No recorded allocation or contracted rate. |
| CI and test | Disposable PostgreSQL, native Git streams, frontend build and browser review | Historical runner evidence exists; no agreed budget. |
| Hosting | CPU/RAM, repository capacity, PostgreSQL, TLS, durable storage and egress | Target not approved or measured. |
| Worker/operations | Queue restart/supervision, logging, backups, restore and operator review | No staffed SLA or recurring cost commitment. |
| Risk/recovery | Paired DB/Git set, retention, offsite protection and restore window | RPO/RTO and actual budget pending target. |

## Replanning triggers

Block affected delivery on unresolved private access, stale-ref or inconsistent merge, process/resource exhaustion, failed worker or data recovery, unsupported target configuration, or missing required candidate evidence. Revise scope and estimate only with actual decision authority. Never lower acceptance silently or interpret passing source build as deployment feasibility.

## Evidence and detailed sources

- [Milestones](Evidence/Project-Management/milestones.md)
- [Milestone timeline](Evidence/Project-Management/milestone-timeline.md)
- [Release pipeline](Evidence/Project-Management/release-pipeline.md)
- [V2 checklist](../07-Deployment-Release/Release-History/v2/RELEASE-CHECKLIST.md)

[Return to phase index](README.md)
