# Backend Foundation and Data

**Lifecycle workstream — GitForge.** Retrospective, source-backed summary for the current documentation structure; existing dated evidence remains authoritative and does not imply fresh sign-off, production deployment or new product scope.

The backend is Laravel 12 / PHP 8.4 with PostgreSQL 18 reference runtime and managed bare Git repositories. The initial implementation establishes models/migrations, policies, request validation, sessions, API resources and structured Git/storage services.

| Foundation | Source surface |
| --- | --- |
| HTTP boundary | Controllers, requests, resources and middleware |
| Persistence | Models and database migrations |
| Authorization | Policies and auth services |
| Native Git | Managed storage and subprocess service boundary |

Maintain SQL/Git authority separation, secret-free documentation and versioned API behavior. Build and migration verification belongs to the exact candidate CI.

## Evidence and detailed sources

- [Backend source](../../../backend/app)
- [Database migrations](../../../backend/database/migrations)
- [Git services](../../../backend/app/Services/Git)
- [Implementation plan](Evidence/01-implementation-plan.md)
- [Design/data contracts](../04-System-Design/02-%28LLD%29-Low-Level-Design.md)

## Process diagram

![GitForge implementation evidence map](Diagrams/implementation-evidence-map.svg)

[Editable PlantUML source](Diagrams/implementation-evidence-map.puml) · [Full SVG](Diagrams/implementation-evidence-map.svg)

[Return to phase index](README.md)
