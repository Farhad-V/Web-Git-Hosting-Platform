# Planning and Integration

**Lifecycle workstream — GitForge.** This navigation and procedure supplement reflects the current repository evidence, not fresh operational certification.

| Check | Evidence or gate |
| --- | --- |
| Test plan, scope and design | [Testing plan](Evidence/01-testing-plan.md), [case design](Evidence/02-test-case-specification.md), [environment](Evidence/03-test-environment-validation.md) |
| Module boundaries | [Authentication](Evidence/04-authentication-testing.md), [repository metadata](Evidence/05-repository-metadata-testing.md), [authorization](Evidence/06-authorization-testing.md), [storage](Evidence/07-repository-storage-testing.md), [Git process](Evidence/08-git-process-execution-testing.md) |
| Transport integration | [Smart HTTP read](Evidence/10-git-smart-http-read-testing.md), [PAT](Evidence/11-personal-access-token-testing.md), [Smart HTTP write](Evidence/12-git-smart-http-write-testing.md) |
| Change verification | [Regression](Evidence/17-regression-testing.md), [traceability](Evidence/19-test-traceability.md), [validation](Evidence/20-testing-validation.md) |

Use isolated test data and exact candidate commits. Backend and frontend gates are defined by the [backend CI](../../../.github/workflows/backend-ci.yml) and [frontend CI](../../../.github/workflows/frontend-ci.yml); path-filtered runs must be reported as such, not counted as passed.

## CI verification layers

![CI verification layers](Diagrams/01-testing-plan-ci.svg)

[Editable PlantUML](Diagrams/01-testing-plan-ci.puml) · [Full SVG](Diagrams/01-testing-plan-ci.svg)

[Return to phase index](README.md)
