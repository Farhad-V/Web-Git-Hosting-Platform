# Requirements traceability matrix (RTM)

Selected requirement-to-evidence paths. Test-file presence identifies a verification path, not fresh per-case execution.

| Existing requirement | Design / behavior | Verification evidence |
| --- | --- | --- |
| FR-013–020 | Repository metadata and bare initialization | [RepositoryTest](../../../../../../backend/tests/Feature/Api/V1/RepositoryTest.php) |
| FR-029–035 | Git-native browser | [RepositoryBrowserTest](../../../../../../backend/tests/Feature/Api/V1/RepositoryBrowserTest.php) |
| FR-036–049 | Smart HTTP read/write | [Read E2E](../../../../../../backend/tests/Feature/Git/GitSmartHttpReadEndToEndTest.php) · [Write E2E](../../../../../../backend/tests/Feature/Git/GitSmartHttpWriteEndToEndTest.php) |
| FR-050–060 | PAT lifetime | [PersonalAccessTokenTest](../../../../../../backend/tests/Feature/Api/V1/PersonalAccessTokenTest.php) |
| FR-061–066 | Server authorization | [Private concealment](../../../../../../backend/tests/Feature/Security/PrivateRepositoryConcealmentSecurityTest.php) |
| V2 collaboration contract | Branch/PR/check workflow | [RepositoryWorkflowTest](../../../../../../backend/tests/Feature/Api/V1/RepositoryWorkflowTest.php) |

**Sources:** [Complete historical RTM](../../14-requirements-traceability-matrix.md) · [Test traceability](../../../../06-Testing/Evidence/19-test-traceability.md) · [Showcase evidence map](../../../../../prototype/TRACEABILITY.md).

[Return to deliverables index](../../../../DELIVERABLES.md)
