# API and data design

Logical relationships: user owns repositories and PATs; a repository owns PRs/check runs; Git paths remain derived from stable internal identity. SQL stores metadata, while Git stores objects and refs.

| Interface / data area | Design evidence |
| --- | --- |
| Versioned application REST interfaces | Validation, session/CSRF, throttling and authorization |
| Repository lifecycle | Unique namespace, stable IDs; controlled storage mapping |
| Git HTTP transport | Discovery, upload-pack/receive-pack and PAT policy |
| Branch / PR / Actions APIs | Branch ref validation, owner mutation checks, repository-scoped resources |
| Merge | Expected base/head commit hashes; reject stale refs (HTTP 409) |
| Actions | Pinned commit, results/logs and cancellation; no uploaded workflow scripts |

**Sources:** [Database schema design](../../05-database-schema-design.md) · [API specification](../../06-api-specification.md) · [Authorization matrix](../../07-authorization-design-matrix.md) · [Repository storage design](../../08-repository-storage-design.md) · [Current V2 API contract](../../../../05-Implementation/Evidence/Features/repository-collaboration.md).

[Return to deliverables index](../../../../DELIVERABLES.md)
