# STLC test plan

The following test lifecycle condenses the approved V1 plan and its current verification supplement.

1. Requirements analysis: map scope, authorization, Git transport and safe failure paths to the RTM.
2. Test planning: isolate PostgreSQL, temporary Git repositories and synthetic users; define applicable acceptance and environment limits.
3. Test design: authenticate, create/read/write, test denied paths, revocation, ref changes, merge/check state, regressions and UI.
4. Environment preparation: supported PHP/Node/Git/PostgreSQL and configured test fixtures.
5. Execution: backend/Frontend CI, real-Git E2E tests, targeted manual and accessibility checks; prototype browser testing separately.
6. Closure: record candidate SHA, results, unresolved defects and exclusions; do not mark pending manual/recovery gates complete.

**Sources:** [Full testing plan](../../01-testing-plan.md) · [Formal test cases](../../02-test-case-specification.md) · [Historical traceability](../../19-test-traceability.md) · [V2 validation limits](../../../../07-Deployment-Release/Release-History/v2/RELEASE-CHECKLIST.md).

[Return to deliverables index](../../../../DELIVERABLES.md)
