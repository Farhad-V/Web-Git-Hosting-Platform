# System analysis

The application coordinates two authoritative stores and separates identity, authorization, Git execution and presentation.

| Actor / component | Responsibility and boundary |
| --- | --- |
| Public visitor | Reads public repository information; no owner mutations |
| Signed-in user / owner | Session identity, repo creation, owner mutations; private visibility enforced |
| Git client | Smart HTTP with PAT where required; read and write service policies differ |
| PostgreSQL | Ownership, visibility, token verification, workflow metadata |
| Managed bare repository / native Git | Refs, history, trees, blobs and pack data |
| Actions worker | Built-in checks only; pinned commit and controlled log |

Important failure distinctions: unknown/hidden repository, invalid or revoked credential, Git process failure, inconsistent metadata/storage, stale PR comparison. Preserve fail-closed behavior.

**Sources:** [Domain analysis](../../03-domain-analysis.md) · [Trust boundaries](../../15-trust-boundary-analysis.md) · [Failure analysis](../../16-failure-and-exception-analysis.md) · [V2 collaboration](../../../../05-Implementation/Evidence/Features/repository-collaboration.md).

[Return to deliverables index](../../../../DELIVERABLES.md)
