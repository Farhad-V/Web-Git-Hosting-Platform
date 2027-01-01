# Stakeholder Requirements Specification

**Lifecycle workstream — GitForge.** Retrospective, source-backed summary for the current documentation structure; existing dated evidence remains authoritative and does not imply fresh sign-off, production deployment or new product scope.

| Stakeholder | Requirement / need |
| --- | --- |
| Repository owner | Register/authenticate, create owned repositories, change permitted metadata, manage tokens and merge reviewed changes |
| Authorized public/guest reader | Browse permitted public repositories without leaking private state or actions |
| Git client user | Clone/fetch permitted refs and push only under appropriate owner authorization |
| Operator | Configure host, preserve durable Git/SQL state, observe health and recover safely |
| Technical evaluator | Understand implementation, trace requirements, inspect tests and try fictional demo |

Organization/team membership and cross-repository collaboration are outside the current product. Operator/support roles refer to responsibilities, not a claim of installed administrator UI or active staffing.

## Evidence and detailed sources

- [Stakeholders](../01-Project-Planning/Evidence/Project-Definition/stakeholders-and-external-systems.md)
- [Stakeholder needs](Evidence/stakeholder-needs.md)
- [Actors and external systems](Evidence/03-actors-and-external-systems.md)
- [Authorization matrix](Evidence/12-authorization-requirements-matrix.md)

## Use case model

![Use case model](Diagrams/use-case.svg)

[Editable PlantUML](Diagrams/use-case.puml) · [Full SVG](Diagrams/use-case.svg)

[Return to phase index](README.md)
