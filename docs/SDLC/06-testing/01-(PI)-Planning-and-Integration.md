# Planning and Integration

**Lifecycle workstream — GitForge.** This navigation and procedure supplement reflects the current repository evidence, not fresh operational certification.

| Check | Evidence or gate |
| --- | --- |
| Test plan, scope and design | [Testing plan](01-testing-plan.md), [case design](02-test-case-specification.md), [environment](03-test-environment-validation.md) |
| Module boundaries | [Authentication](04-authentication-testing.md), [repository metadata](05-repository-metadata-testing.md), [authorization](06-authorization-testing.md), [storage](07-repository-storage-testing.md), [Git process](08-git-process-execution-testing.md) |
| Transport integration | [Smart HTTP read](10-git-smart-http-read-testing.md), [PAT](11-personal-access-token-testing.md), [Smart HTTP write](12-git-smart-http-write-testing.md) |
| Change verification | [Regression](17-regression-testing.md), [traceability](19-test-traceability.md), [validation](20-testing-validation.md) |

Use isolated test data and exact candidate commits. Backend and frontend gates are defined by the [backend CI](../../../.github/workflows/backend-ci.yml) and [frontend CI](../../../.github/workflows/frontend-ci.yml); path-filtered runs must be reported as such, not counted as passed.

[Return to phase index](README.md)
