# System Proposal

**Lifecycle workstream — GitForge.** Retrospective, source-backed summary for the current documentation structure; existing dated evidence remains authoritative and does not imply fresh sign-off, production deployment or new product scope.

Select a modular Laravel monolith and React/TypeScript browser with PostgreSQL metadata and native bare Git. Expose standard Smart HTTP, keep credentials revocable, and preserve explicit owner/read-only permissions.

The proposed architecture meets the original focused product goals without adding distributed services, organization roles or arbitrary workflow execution. The reference deployment includes Nginx/PHP-FPM and a distinct supervised queue worker. Candidate validation must check migration, Git/SQL consistency, storage permissions, HTTPS and recovery before actual go-live.

Existing architecture decisions and V2 increments are evidence of implementation. Planned limitations and manual tasks stay identified; no new deployment approval is made here.

## Evidence and detailed sources

- [Logical decomposition](Evidence/04-logical-system-decomposition.md)
- [Architecture decisions](../04-System-Design/Evidence/02-architecture-decisions.md)
- [System analysis validation](Evidence/20-system-analysis-validation.md)
- [Scope and risks](Evidence/Deliverables/01-Models/SYSTEM-ANALYSIS.md)
- [Deployment plan](../07-Deployment-Release/Evidence/01-deployment-plan.md)

[Return to phase index](README.md)
