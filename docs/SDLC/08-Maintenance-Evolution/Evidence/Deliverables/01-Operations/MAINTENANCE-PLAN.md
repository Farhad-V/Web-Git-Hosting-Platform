# Maintenance plan

Maintain the established product behavior without silently expanding scope.

| Category | Deliverable |
| --- | --- |
| Corrective | Reproduce defects, trace root cause, implement bounded fix and regression test |
| Adaptive | Revalidate supported PHP/Node/PostgreSQL/Git/browser and dependency updates |
| Perfective | Improve documentation, observability and ergonomics without changing contracts |
| Preventive | Audit dependencies, verify backup/restore and review security boundaries |
| Incident response | Contain, preserve credential-safe logs, recover coordinated state, record findings |

Use reviewed branch/PR, green verification and versioning policy. Keep secrets and runtime data out of Git; no destructive recovery or production deployment without separate authorization.

**Sources:** [Maintenance plan](../../01-maintenance-plan.md) · [Versioning](../../02-versioning-policy.md) · [Dependency update policy](../../03-dependency-update-policy.md) · [Incident handling](../../05-incident-and-defect-handling.md).

[Return to deliverables index](../../../../DELIVERABLES.md)
