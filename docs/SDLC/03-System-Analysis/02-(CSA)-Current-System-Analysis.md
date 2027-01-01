# Current System Analysis

**Lifecycle workstream — GitForge.** Retrospective, source-backed summary for the current documentation structure; existing dated evidence remains authoritative and does not imply fresh sign-off, production deployment or new product scope.

GitForge V2 uses a web browser and standard Git clients. Session-authenticated API requests reach Laravel; Smart HTTP validates PAT/ownership before invoking native Git. PostgreSQL owns metadata; Git storage owns refs and objects. A queue worker runs built-in controlled checks.

| Analysis topic | Main boundary |
| --- | --- |
| Identity | Session lifecycle, sign-in and PAT handling |
| Repository lifecycle | Metadata → managed bare Git initialization |
| Authorization | Owner-only mutation and guest/public read concealment |
| Transport | Native upload-pack/receive-pack through authorized HTTP |
| Failures | Reject unsafe paths, stale comparisons, invalid credentials and unavailable storage |

The static demo simulates these interactions without real accounts, API or Git operations.

## Evidence and detailed sources

- [System context](Evidence/02-system-context-analysis.md)
- [Authentication](Evidence/05-authentication-analysis.md)
- [Authorization](Evidence/06-authorization-analysis.md)
- [Repository lifecycle](Evidence/07-repository-lifecycle-analysis.md)
- [Trust boundaries](Evidence/15-trust-boundary-analysis.md)
- [Failures](Evidence/16-failure-and-exception-analysis.md)

[Return to phase index](README.md)
