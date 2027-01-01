# Low-Level Design

**Lifecycle workstream — GitForge.** Retrospective, source-backed summary for the current documentation structure; existing dated evidence remains authoritative and does not imply fresh sign-off, production deployment or new product scope.

| Component | Contract |
| --- | --- |
| API controllers/requests/resources | Validate requests and return consistent versioned resources/errors |
| Policies and services | Evaluate ownership, visibility and access before mutation or Git storage access |
| Models/migrations | PostgreSQL-backed identifiers, metadata and referential integrity |
| Git process/storage services | Managed roots, structured arguments, bounded process execution |
| Collaboration | Same-repository PR comparison, stale refs and controlled merge with consistency gates |
| Actions worker | Queue-bound built-in checks and explicit cancellation, no arbitrary source execution |

Database schema, API specification, storage, authorization and detailed security/observability design are maintained in the authoritative artifacts.

## Evidence and detailed sources

- [Database schema](Evidence/05-database-schema-design.md)
- [API specification](Evidence/06-api-specification.md)
- [Authorization matrix](Evidence/07-authorization-design-matrix.md)
- [Storage design](Evidence/08-repository-storage-design.md)
- [Git execution design](Evidence/09-git-process-execution-design.md)
- [Security design](Evidence/14-security-design.md)
- [API/data design](Evidence/Deliverables/02-Data/API-DATA-DESIGN.md)

## Database schema design

![Database schema design](Diagrams/05-database-schema-design.svg)

[Editable PlantUML](Diagrams/05-database-schema-design.puml) · [Full SVG](Diagrams/05-database-schema-design.svg)

[Return to phase index](README.md)
