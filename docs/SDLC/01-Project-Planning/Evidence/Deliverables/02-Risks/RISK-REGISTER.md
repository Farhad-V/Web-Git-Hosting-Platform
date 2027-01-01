# Risk register

Selected existing risk IDs and documented controls; likelihood and residual risk are not newly assessed.

| ID | Risk | Control / remaining work |
| --- | --- | --- |
| R-01 | Unauthorized repository access | Server policies, concealment, token and CSRF tests |
| R-02 | Database and Git storage divergence | Coordinated backup and verified restore; V2 rehearsal open |
| R-03 | Concurrent merge references change | Reviewed hashes, atomic ref checks and reconciliation |
| R-04 | Stopped Actions worker | Local starter; production supervision and restart required |
| R-05 | Transfer/process exhaustion | Bounded streams, configured limits, timeouts |
| R-07 | Dependency vulnerabilities | Lockfiles, audits and controlled maintenance |
| R-08 / R-10 | UI readability or stale QA | Shared design tokens; repeat candidate-specific checks |

**Sources:** [Full risk register R-01–R-10](../../Project-Definition/project-risks.md) · [Backlog](../../Project-Management/BACKLOG.md) · [V2 validation checklist](../../../../07-Deployment-Release/Release-History/v2/RELEASE-CHECKLIST.md).

[Return to deliverables index](../../../../DELIVERABLES.md)
