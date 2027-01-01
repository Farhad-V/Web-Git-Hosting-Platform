# Frontend Features

**Lifecycle workstream — GitForge.** Retrospective, source-backed summary for the current documentation structure; existing dated evidence remains authoritative and does not imply fresh sign-off, production deployment or new product scope.

| Feature surface | Purpose |
| --- | --- |
| Authentication and dashboard | Register/sign in, owned repo search and create |
| Repository browser | Code, files, branches, commits, tags and PDF |
| Collaboration | Same-repository PR comparison/discussion, owner merge and controlled Actions |
| Settings | Repository metadata and PAT management |
| Feedback/accessibility | Loading/empty/error states, responsive layouts and light/dark toggle |

Use Vitest, ESLint, TypeScript/Vite production build and candidate-specific browser checks to verify changes. The interactive prototype independently exercises simulated workflows with sample data, including public read-only access.

## Evidence and detailed sources

- [Dashboard source](../../../frontend/src/features/dashboard)
- [Repository features](../../../frontend/src/features/repositories)
- [Authentication](../../../frontend/src/features/auth)
- [Access tokens](../../../frontend/src/features/access-tokens)
- [CI workflow](../../../.github/workflows/frontend-ci.yml)
- [Prototype verification](../../prototype/README.md)
- [Implementation validation](Evidence/04-implementation-validation.md)

[Return to phase index](README.md)
