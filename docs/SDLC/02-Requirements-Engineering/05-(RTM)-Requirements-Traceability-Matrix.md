# Requirements Traceability Matrix

**Lifecycle workstream — GitForge.** Retrospective, source-backed summary for the current documentation structure; existing dated evidence remains authoritative and does not imply fresh sign-off, production deployment or new product scope.

| Requirement | Behavior | Example verification path |
| --- | --- | --- |
| FR-013–020 | Repository metadata and bare initialization | RepositoryTest |
| FR-029–035 | Native Git browsing | RepositoryBrowserTest |
| FR-036–049 | Smart HTTP read/write | GitSmartHttpReadEndToEndTest / GitSmartHttpWriteEndToEndTest |
| FR-050–060 | PAT lifetime | PersonalAccessTokenTest |
| FR-061–066 | Owner authorization and concealment | PrivateRepositoryConcealmentSecurityTest |
| V2 collaboration | Branches, comparisons, checks | RepositoryWorkflowTest |

The full historical RTM retains 390 primary requirements and 141 formal cases with identified paths. These counts are not today's executed tests. Record exact candidate and run results separately when verifying a new change.

## Evidence and detailed sources

- [Detailed RTM](Evidence/14-requirements-traceability-matrix.md)
- [Selected test paths](Evidence/Deliverables/02-Traceability/RTM.md)
- [Test traceability](../06-Testing/Evidence/19-test-traceability.md)
- [Workflow tests](../../../backend/tests/Feature/Api/V1/RepositoryWorkflowTest.php)
- [Prototype STLC traceability](../../prototype/TRACEABILITY.md)

[Return to phase index](README.md)
