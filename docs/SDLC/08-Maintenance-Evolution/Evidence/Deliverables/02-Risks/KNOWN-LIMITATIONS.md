# Known limitations and follow-up

This summary retains current scope exclusions and operational limitations without inventing incidents or dates.

- Owner-centric repository permissions; no organization/team role model, forks or cross-repository PRs.
- No branch protection, required merge checks, SSH transport, distributed Git storage or arbitrary workflow runners.
- Actions requires a running queue worker; local restart and production supervision are operational responsibilities.
- Merge crosses SQL and Git authorities; preserve ref consistency and reconciliation tests.
- Database and Git storage require coordinated backup; V2 restore/rollback rehearsal remains open.
- Prototype and CI do not prove full visual/accessibility acceptance, real host security or a public production deployment.

**Sources:** [Product scope](../../../../01-Project-Planning/Evidence/Project-Definition/README.md#product-scope) · [Backlog and risks](../../../../01-Project-Planning/Evidence/Project-Management/BACKLOG.md) · [V2 feature contracts](../../../../05-Implementation/Evidence/Features/repository-collaboration.md) · [Security maintenance](../../04-security-maintenance.md) · [V2 checklist](../../../../07-Deployment-Release/Release-History/v2/RELEASE-CHECKLIST.md).

[Return to deliverables index](../../../../DELIVERABLES.md)
