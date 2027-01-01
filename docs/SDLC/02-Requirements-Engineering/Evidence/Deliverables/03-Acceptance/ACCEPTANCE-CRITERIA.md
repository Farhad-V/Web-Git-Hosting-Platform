# Acceptance criteria

Examples from the approved historical user-story specification, not newly approved acceptance or a pass report.

| Criterion | Observable expected result |
| --- | --- |
| AC-001.01 | Valid registration creates an account |
| AC-004.01 / .06 | Successful creation has metadata and physical repository; incomplete creation is not reported as success |
| AC-015.01 / AC-016.01 | Public clone works; private clone uses valid credential and authorization |
| AC-018.01–.03 | Owner push succeeds; anonymous and non-owner push are rejected |
| AC-019.03 / .04 | PAT plaintext shown once and not stored recoverably |
| AC-021.02 | Revoked token cannot authenticate in future |
| AC-022.03 / AC-023.04 | Unauthorized private reads denied; writes protected independently of UI |

V2 collaboration additionally requires fresh comparison when refs change, owner-only merge and retained/cancelled built-in check state. See the current feature contract; manual visual and recovery acceptance remain open.

**Sources:** [Full user stories/AC IDs](../../11-user-stories-and-acceptance-criteria.md) · [V2 workflow contract](../../../../05-Implementation/Evidence/Features/repository-collaboration.md) · [V2 checklist](../../../../07-Deployment-Release/Release-History/v2/RELEASE-CHECKLIST.md).

[Return to deliverables index](../../../../DELIVERABLES.md)
