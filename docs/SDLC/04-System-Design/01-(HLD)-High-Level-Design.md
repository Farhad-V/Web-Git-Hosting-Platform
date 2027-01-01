# High-Level Design

**Lifecycle workstream — GitForge.** Retrospective, source-backed summary for the current documentation structure; existing dated evidence remains authoritative and does not imply fresh sign-off, production deployment or new product scope.

**Container topology.** Browser / Git CLI → Nginx reference ingress → React SPA or Laravel API / Git transport → PostgreSQL and managed bare repositories; Git subprocesses and a distinct Laravel Actions worker execute controlled operations.

| Design choice | Rationale |
| --- | --- |
| Modular monolith | Single application deployment with clear service boundaries |
| Separate SQL/Git authority | Native Git state is never duplicated into database objects |
| Native transport | Standard Git client compatibility; constrained process execution |
| Credential boundary | Browser sessions and revocable PATs |
| Reference deployment | Small topology with persistent state and explicit recovery |

Existing ADRs and diagrams, including formal component, deployment and sequence UML, establish the design evidence. They do not prove a running public host.

## Evidence and detailed sources

- [System design description](Evidence/Deliverables/01-Architecture/SDD.md)
- [Architecture decisions](Evidence/02-architecture-decisions.md)
- [Container architecture](Evidence/03-container-architecture.md)
- [Component design](Evidence/04-component-design.md)
- [Formal UML](Diagrams/Architecture/README.md)
- [Technology rationale](Evidence/TECHNOLOGY-DECISIONS.md)

## Formal component UML

![Formal component UML](Diagrams/Architecture/component-uml.svg)

[Editable PlantUML](Diagrams/Architecture/component-uml.puml) · [Full SVG](Diagrams/Architecture/component-uml.svg)

## Formal deployment UML (reference topology)

![Formal deployment UML (reference topology)](Diagrams/Architecture/deployment-uml.svg)

[Editable PlantUML](Diagrams/Architecture/deployment-uml.puml) · [Full SVG](Diagrams/Architecture/deployment-uml.svg)

[Return to phase index](README.md)
