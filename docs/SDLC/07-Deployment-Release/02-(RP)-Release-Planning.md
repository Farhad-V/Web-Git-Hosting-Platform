# Release Planning

> **Verified source baseline:** main commit [0530e6febb0ce175be9d30b5b21aa65e87f945eb](https://github.com/Farhad-V/Web-Git-Hosting-Platform/commit/0530e6febb0ce175be9d30b5b21aa65e87f945eb), January 1, 2027. Evidence refers to that exact historical candidate. This deliverable specifies work and does not itself execute tests or authorize deployment.

## Release scope, version and exact evidence

The current stable frontend package identifier is 2.0.0. The historical v2 checklist and release notes record earlier permission-only snapshot and tag-request steps; current source MIT license changes do not retroactively overwrite earlier tags/third-party rights. Source publication, Git tag, GitHub Release page and product hosting are independent actions. This document does not select/create/move/publish any tag, release or production deployment.

| Gate | Actual exact source baseline |
| --- | --- |
| Backend CI | [Backend CI](https://github.com/Farhad-V/Web-Git-Hosting-Platform/actions/runs/53062494801): 227 passed/1,153 assertions, Pint, migrations and Composer locked audit |
| Release gate | [Release Readiness](https://github.com/Farhad-V/Web-Git-Hosting-Platform/actions/runs/53062494914): same backend counts plus frontend 58 tests, lint, build and production-only audit 0; full npm install reported 16 advisories including high/critical; investigate development dependency applicability separately |
| Documentation | [Documentation Diagrams](https://github.com/Farhad-V/Web-Git-Hosting-Platform/actions/runs/53062494859): 386 PlantUML sources, SVGs, hashes and references verified |
| Standalone frontend CI / deployment validation | No run on exact push due configured paths; frontend quality separately executed inside Release Readiness |
| Publication workflow | No run on exact push; historical v1 workflow is scoped to its own file/branch and checks existing v1 release before publishing. Do not trigger it to verify V2 or assume no-op was executed on this candidate. |
| Manual V2 acceptance, recovery and host | Checklist unchecked; no target/production authorization |

Release Readiness validates stable metadata against package lock/changelog/release notes and scope declarations with contents-read permissions. Its development-version branch validates draft metadata without publication; current stable metadata follows stable branch. Neither is a publication action.

## Candidate and release artifact definition

Select immutable SHA and review actual diff against the prior intended release: routes/policies, PR/Actions behavior, migrations, data compatibility, Git toolchain, storage/queue settings, frontend built asset identity and dependencies/lockfiles. Preserve historical tags/releases and earlier permissions. Validate approved version/changelog/notes, exact dependency lock alignment and current distribution terms. Record actual candidate and release scope rather than using moving main during execution; compare PR tested revision and final postmerge main. Record any path-filtered, failed, cancelled or skipped workflow distinctly.

## Proposed go/no-go gates

| Gate | Required evidence | Decision if unmet |
| --- | --- | --- |
| Scope, version and distribution | Exact candidate, approved scope/metadata, distribution permission and third-party notices, selected release identity (separate action) | Block publication |
| Verification | Applicable backend/frontend/release/diagram/deployment checks at exact candidate; any missing path-filtered test explicitly assessed/run as appropriate | Fail or block; do not borrow prior green execution |
| Manual V2 behavior | Identity/private concealment, PAT real clone/fetch/push, rename/default branch, stale/conflict merge and recovery, Actions worker and cancellation, manual themes/focus/narrow layout | Relevant failed/unexecuted cases remain visible; block critical authority/integrity |
| Target / migration | Approved actual host, effective runtime/Git version, schema/additive collaboration migration compatibility and worker controls | Block deployment; prepare separate authorization |
| Recovery | Coordinated PostgreSQL + Git storage backup after writer drain, checksum, isolated restore and compatible previous app/key/assets | No activation before adequate recovery proof |
| Approval | Exact release decision, operator, target, window, residual risks, acceptance/recovery authority | No implicit approval |

![Deployment readiness decision gates](diagrams/01-deployment-plan.svg)

*Proposed release steps require exact scope, verification and authority.* [Editable PlantUML source](diagrams/01-deployment-plan.puml).

## Recovery and communication planning

A normal compatible code rollback preserves DB and physical Git storage; never roll back Git refs to erase user work. The V2 collaboration migration creates pull request, comment and action run tables; dropping them loses history. Review old application compatibility with resulting schema and preserved Git structures; if incompatible, define reviewed coordinated paired restore and compatible code. Protect established APP_KEY and real configuration privately. No live rollback is authorized.

Release notes should contain exact version/SHA, scope and excluded features, API/migration/runtime implications, required worker/Git 2.38+ setup, owner-only permission model, verification/run links and missing manual/target tests, backup/rollback procedures, approved operator and window (unassigned), and post-release smoke result. Do not invent dates, recipients, acceptance or service ownership. Historical [V2 checklist](Release-History/v2/RELEASE-CHECKLIST.md) remains the version-specific evidence and unchecked manual gates must not be retroactively marked complete.

## Source and verification references

- [Deployment plan and responsibilities](Evidence/01-deployment-plan.md)
- [Release readiness evidence map](Evidence/Deliverables/01-Release/RELEASE-READINESS.md)
- [Current V2 checklist](Release-History/v2/RELEASE-CHECKLIST.md), [V2 upgrade guide](Release-History/v2/UPGRADE-GUIDE.md)
- [Release readiness CI](../../../.github/workflows/release-readiness.yml)

[Return to phase index](README.md)
