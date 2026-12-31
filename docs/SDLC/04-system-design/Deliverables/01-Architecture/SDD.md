# Software design description (SDD)

**Physical architecture:** web browser / Git CLI → Nginx (reference profile) → React SPA or Laravel API / Git transport → PostgreSQL and managed bare repositories; Git subprocesses and a Laravel Actions worker execute controlled operations.

| Design decision | Rationale / consequence |
| --- | --- |
| ADR-001 modular monolith | Clear components, single deployment, no premature distribution |
| ADR-003–005 separate authority | SQL metadata and bare Git native state; no duplicated object store |
| ADR-008–010 native Git, structured execution, Smart HTTP | Standard client compatibility without arbitrary shell commands |
| ADR-012–014 credentials | Sessions for browser, revocable PATs for Git; one-time plaintext |
| ADR-049–051 reference deployment | Small topology with durable metadata and Git storage |

V2 queue and collaboration contracts extend the historical design; no new ADR approval is asserted.

**Sources:** [Approved architecture decisions](../../02-architecture-decisions.md) · [Container design](../../03-container-architecture.md) · [Component design](../../04-component-design.md) · [Technology rationale](../../../../TECHNOLOGY-DECISIONS.md).

[Return to deliverables index](../../../DELIVERABLES.md)
