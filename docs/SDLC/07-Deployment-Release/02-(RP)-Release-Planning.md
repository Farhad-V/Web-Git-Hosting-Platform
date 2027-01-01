# Release Planning

**Lifecycle workstream — GitForge.** This navigation and procedure supplement reflects the current repository evidence, not fresh operational certification.

Choose an immutable candidate, review migrations and scope, and record responsible operator, acceptance criteria, release window and recovery targets. Gate release on exact candidate CI, dependency/security review, manual collaboration checks, verified coordinated database/Git backup and documented restore/rollback.

- [Deployment plan and responsibilities](Evidence/01-deployment-plan.md)
- [Release readiness evidence map](Evidence/Deliverables/01-Release/RELEASE-READINESS.md)
- [Current V2 checklist](Release-History/v2/RELEASE-CHECKLIST.md), [V2 upgrade guide](Release-History/v2/UPGRADE-GUIDE.md)
- [Release readiness CI](../../../.github/workflows/release-readiness.yml)

The V2 tag and historic milestone are distinct from approval to deploy. Record any skipped workflows, manual blockers or recovery limitations before a go/no-go decision.

[Return to phase index](README.md)
