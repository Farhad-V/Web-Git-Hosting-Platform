# System and Acceptance

> **Verified source baseline:** main commit [0530e6febb0ce175be9d30b5b21aa65e87f945eb](https://github.com/Farhad-V/Web-Git-Hosting-Platform/commit/0530e6febb0ce175be9d30b5b21aa65e87f945eb), January 1, 2027. Evidence refers to that exact historical candidate. This deliverable specifies work and does not itself execute tests or authorize deployment.

## Acceptance scope, actors and fixture preparation

Verify GitForge real Laravel/API, PostgreSQL and system Git with matching client assets, not the static demo. Prepare two synthetic users (owner and unrelated visitor), public/private repositories, separate local clones, disposable tokens, initial/default and feature branches, intentionally stale reviewed SHAs and a dedicated Actions worker. Confirm DB/storage root correspondence before mutation. For private data, verify both HTTP/API and Git protocol concealment with positive owner control. Record DB record, physical ref/object hashes, Git command status and UI feedback after each mutation.

## Historical V1 acceptance catalogue

WP-18 recorded ten formal V1 acceptance cases as PASS on its historical environment. The original IDs below are retained with current source verification mechanisms. The exact baseline CI full backend suite succeeds; it is not a new manually signed acceptance of V2 and public hosting.

| Original case ID | Historical specified outcome | Current scoped verification mechanism and gap |
| --- | --- | --- |
| TC-ACC-001 | User Can Establish an Account and Authenticate | Backend AuthenticationTest and SystemEndToEndTest; full target browser/session check pending. |
| TC-ACC-002 | User Can Create and Access Repository | RepositoryTest and SystemEndToEndTest test storage and metadata; target environment separate. |
| TC-ACC-003 | Public Repository Supports Intended Public Read | Smart HTTP read real Git tests and repository visibility API tests. |
| TC-ACC-004 | Private Repository Remains Protected | PrivateRepositoryConcealmentSecurityTest plus real read/write tests; target ingress/visibility pending. |
| TC-ACC-005 | User Can Create and Revoke PAT | PersonalAccessTokenTest and service test; user-visible manual lifecycle remains to check. |
| TC-ACC-006 | Valid Git Clone and Fetch Work | GitSmartHttpReadEndToEndTest uses actual Git clone/fetch; target HTTPS transport not inferred. |
| TC-ACC-007 | Valid Git Push Works | GitSmartHttpWriteEndToEndTest uses actual Git push; target Git ingress separate. |
| TC-ACC-008 | Repository Can Be Browsed Through Web Application | RepositoryBrowserTest and frontend suite; manual actual UI/PDF/device matrix pending. |
| TC-ACC-009 | GitForge Rejects Unauthorized Git Write | Real Git/write and authorization regressions; confirm denied refs unchanged in target test. |
| TC-ACC-010 | GitForge Is Operationally Observable | HealthReadinessTest and observability suites; no installed target monitoring stack. |

## Historical end-to-end cases and current coverage

| Original case ID | Historical specified outcome | Current scoped verification mechanism and gap |
| --- | --- | --- |
| TC-E2E-001 | Registration to Repository Creation Flow | SystemEndToEndTest includes authenticated registration and creation. |
| TC-E2E-002 | Public Repository Create, Push, Browse, Clone Flow | Actual Git Smart HTTP read/write and system suite; verify public target separately. |
| TC-E2E-003 | Private Repository Owner Workflow | Backend ownership, PAT, private read/write and browser tests with fixture repositories. |
| TC-E2E-004 | Private Repository Unauthorized User Workflow | Private concealment/API and Git protocol selected regressions; no arbitrary public host tested. |
| TC-E2E-005 | PAT Revocation End-to-End | PAT revoked authenticators denied in backend service/API and Git tests. |
| TC-E2E-006 | Push-to-Browser Consistency | System, Git write and browser evidence; compare actual committed content/ref after push. |
| TC-E2E-007 | Logout Terminates Browser Session Access | Backend AuthenticationTest/system and frontend controlled session behavior; real target browser logout pending. |

## Current V2 acceptance requirements

| Current criteria (IDs from requirements) | Reproducible candidate observation and residual evidence |
| --- | --- |
| RE-F01 / RE-S03 | Establish valid account/session, invalid login/validation, logout and deny subsequent protected access. Backend source evidence; manually verify real browser/CSRF. |
| RE-F02 / RE-S01 | Owner creates metadata plus managed Git; failed initialization does not overwrite pre-existing storage; visitor private concealment. |
| RE-F03 / RE-S04, RE-F04 / RE-N02 | Issue token once, verify hashed persisted credential, native clone/fetch and owner push; deny revoked token/non-owner writes, compare refs. |
| RE-F05 / RE-F07; RE-F06; RE-F08 | Browse selected branch/tag/path/commit, text/PDF fallback, bounded invalid content; rename retains ID/storage, updated clone URL no unsupported redirect; create branch CAS/no overwrite and select existing default. |
| RE-F09 / RE-F10 / RE-N03 | Same-repository PR and comments scoped; author/owner close/reopen, owner merge only, preserve reviewed base/head. Stale→409, conflict rejected, concurrent close guarded, SQL/Git ref reconciliation; recheck prepared merge interruption on fixture. |
| RE-F11 / RE-I05 | Pin selected commit, manual built-in existence/tree/connectivity checks only; queue logs/control and cancellation survives concurrent worker completion. Verify worker stop/restart and queued job progression on disposable target. |
| RE-F12 / RE-N04 | Real theme, keyboard, narrow layout and fallback styles manual review on candidate; frontend tests and demo not full acceptance. |
| RE-I04 / RE-D02 | Paired DB/Git backup while writers drained and compatible restore; candidate recovery exercise remains unchecked in V2 checklist. |

Source: [Current acceptance criteria](../02-Requirements-Engineering/Evidence/acceptance-criteria.md). Exact backend and full release suite success: [Backend CI](https://github.com/Farhad-V/Web-Git-Hosting-Platform/actions/runs/53062494801), [Release Readiness](https://github.com/Farhad-V/Web-Git-Hosting-Platform/actions/runs/53062494914). Standalone manual V2 host collaboration, browser and coordinated recovery items remain unchecked by source CI.

## Proposed acceptance protocol

1. Confirm exact candidate, runtime and isolated DB/Git roots, fixture actors and target approval. Establish allowed/denied requests and initial ref/hash/state.
2. Execute identity/repository creation and public/private read. Issue temporary synthetic PAT; real clone/fetch/push; verify expected commits, branch tree and no unauthorized mutation; revoke token and verify denial.
3. Create and select valid default branches; create same-repository PR, comments and compare. Review exact SHAs; move one ref and reject stale merge, create conflict and reject it; successful owner merge must have correct parents and durable SQL/Git consistency; test recovery under interrupted prepared state.
4. Trigger pinned Actions on worker, observe controlled statuses/log, cancel and retry, verify queued/running cancellation preservation and worker liveness. No user repository code execution.
5. Check browser navigation/light-dark/keyboard/overflow, selected refs, PDF fallback and error behavior; separate static prototype evidence. Exercise paired backup/restore only in isolated environment and inspect DB/Git/ref reachability.
6. Record actual acceptance results and exclusions; severe confidentiality, unauthorized mutation, corrupt Git/SQL or failed recovery block target approval. No unsupported forks/SSH/organization/check-required workflows implied.

![Identity and Git acceptance journeys](Diagrams/01-testing-plan-journeys.svg)

*Historical V1 acceptance workflow; additional current V2 criteria remain separate.* [Editable PlantUML source](Diagrams/01-testing-plan-journeys.puml).

## Acceptance record template

| Candidate, actor, environment | Requirement/case | Expected/actual evidence | State |
| --- | --- | --- | --- |
| Exact baseline above; disposable PostgreSQL native Git | Full backend and frontend release gate | 227 tests/1153 assertions; 58 frontend tests, lint/build | Scoped automated Pass |
| Specific selected public/production host | V2 manual/restore/worker/visual acceptance | Not observed | Not run / blocked until scope and authorization established |

Retain historical [V1 acceptance](Evidence/18-acceptance-testing.md) separately, with actual candidate and case-level result. Review [V2 checklist](../07-Deployment-Release/Release-History/v2/RELEASE-CHECKLIST.md); source/tag metadata is not host or manual UAT approval.

## Source and verification references

- [System/E2E testing](Evidence/16-system-and-end-to-end-testing.md)
- [Acceptance testing](Evidence/18-acceptance-testing.md)
- [Current V2 manual acceptance and recovery gates](../07-Deployment-Release/Release-History/v2/RELEASE-CHECKLIST.md)

[Return to phase index](README.md)
