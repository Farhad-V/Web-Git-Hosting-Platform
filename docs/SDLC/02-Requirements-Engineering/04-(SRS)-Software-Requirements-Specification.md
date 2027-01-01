# Software Requirements Specification

**Lifecycle workstream — GitForge.** Retrospective, source-backed summary for the current documentation structure; existing dated evidence remains authoritative and does not imply fresh sign-off, production deployment or new product scope.

The condensed SRS preserves the existing requirement identifiers. Detailed numbered V1 specifications remain in Evidence; V2 additions use the recorded feature contracts rather than invented new IDs.

| Requirement IDs | Specified software outcome |
| --- | --- |
| FR-001–009 | Register, authenticate, end sessions and restrict protected routes |
| FR-013–028 | Create, initialize and list/retrieve repositories; enforce ownership and visibility |
| FR-029–049 | Browse Git objects; authorized native clone/fetch/push |
| FR-050–066 | Generate, verify and revoke PATs; server authorization |
| FR-067–083 | Contain paths and process arguments; validate input and fail safely |
| NFR-001–018 | Credential confidentiality, path isolation, validation, CSRF, secure transport and logging |

V2 adds rename/default branch, tags, PDF viewing, same-repository PRs/discussion/owner merge, and queued built-in checks. No organization/fork model, SSH, distributed storage or arbitrary workflow execution is claimed.

## Evidence and detailed sources

- [Full SRS evidence](Evidence/Deliverables/01-Specification/SRS.md)
- [Functional requirements](Evidence/04-functional-requirements.md)
- [Non-functional requirements](Evidence/05-non-functional-requirements.md)
- [Use case specifications](Evidence/10-detailed-use-case-specifications.md)
- [Acceptance criteria](Evidence/11-user-stories-and-acceptance-criteria.md)
- [V2 feature contract](../05-Implementation/Evidence/Features/repository-collaboration.md)

[Return to phase index](README.md)
