# System Requirements Specification

**Lifecycle workstream — GitForge.** Retrospective, source-backed summary for the current documentation structure; existing dated evidence remains authoritative and does not imply fresh sign-off, production deployment or new product scope.

| Boundary | System requirement |
| --- | --- |
| Browser | React/TypeScript UI consumes Laravel versioned API and supports light/dark presentation |
| Application | Validate identity, request data, branch and repository metadata, enforce policies and return controlled errors |
| Database | PostgreSQL holds user/repository/PR/check metadata and credential records |
| Native Git | Managed bare repositories are authoritative for refs/objects; structured commands and Smart HTTP avoid a duplicate object store |
| Credentials | Revocable hashed token representation, one-time plaintext display, session security |
| Operations | Reference Nginx/PHP-FPM deployment, migrations, worker supervision, logging and coordinated backup |

System requirements specify the intended boundary. Public hosting and current target capacity are not proven by this specification.

## Evidence and detailed sources

- [Interface requirements](Evidence/07-interface-requirements.md)
- [Data requirements](Evidence/06-data-requirements.md)
- [Non-functional requirements](Evidence/05-non-functional-requirements.md)
- [Security/privacy requirements](Evidence/security-and-privacy-requirements.md)

[Return to phase index](README.md)
