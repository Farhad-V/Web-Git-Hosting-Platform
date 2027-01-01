# Software requirements specification (SRS)

This condensed SRS preserves the approved V1 specification and identifies V2 capability additions separately. It is not a new numbered requirements baseline.

| Requirement IDs | Specified outcome |
| --- | --- |
| FR-001–009 | Register, authenticate, end sessions and restrict protected routes |
| FR-013–028 | Create, initialize and list/retrieve repositories; enforce ownership and visibility |
| FR-029–049 | Browse Git objects; support authorized native clone/fetch/push |
| FR-050–066 | Generate, verify and revoke PATs; enforce server-side authorization |
| FR-067–083 | Contain paths and process arguments; validate input and fail safely |
| NFR-001–018 | Credential confidentiality, path isolation, validation, CSRF, secure transport and logging |

V2 adds rename/default branch, tags, PDF viewing, same-repository PRs/discussion/owner merge, and queued built-in checks. No organization/fork model, SSH, distributed storage or arbitrary workflow execution is claimed.

**Authoritative sources:** [Functional requirements](../../04-functional-requirements.md) · [Non-functional requirements](../../05-non-functional-requirements.md) · [Data requirements](../../06-data-requirements.md) · [Interface requirements](../../07-interface-requirements.md) · [V2 feature contract](../../../../05-Implementation/Evidence/Features/repository-collaboration.md).

[Return to deliverables index](../../../../DELIVERABLES.md)
