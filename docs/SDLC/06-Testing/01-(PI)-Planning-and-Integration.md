# Planning and Integration

> **Verified source baseline:** main commit [0530e6febb0ce175be9d30b5b21aa65e87f945eb](https://github.com/Farhad-V/Web-Git-Hosting-Platform/commit/0530e6febb0ce175be9d30b5b21aa65e87f945eb), January 1, 2027. Evidence refers to that exact historical candidate. This deliverable specifies work and does not itself execute tests or authorize deployment.

## STLC scope and test planning

GitForge combines Laravel session-authenticated metadata and collaboration with PostgreSQL, isolated native Git commands and persistent bare repositories. The quality risk is not only the API response: SQL metadata and physical repository data must agree; private read concealment, owner-only mutation, scoped/revocable PATs and fail-closed data/process boundaries must survive invalid input, stale refs and partial failure. Current V2 extends historic V1 testing through same-repository branch/PR/check execution; older acceptance records remain historical.

| STLC stage | Entry and activity | Exit evidence |
| --- | --- | --- |
| Requirements analysis | Trace current RE-F/RE-S/RE-N/RE-D/RE-I requirements and approved legacy IDs, actor and operation | Affected requirement and test IDs, role/authority rules, explicit exclusions |
| Plan | Exact candidate, change scope, PostgreSQL and native Git availability, locked packages | Independent backend, client, real Git, process/storage, deployment validation and manual acceptance scope; documented owner, risk, skipped checks |
| Case design | Define actor, repository visibility, exact source/ref and initial DB/Git state | Positive control, denied cases, expected responses/ref/status/hash, persistence and side-effect assertions |
| Environment | Disposable DB and Git roots, fake identities/tokens, isolated worker and service runtime | Effective environment recorded; no shared storage/real credentials; PostgreSQL and Git versions confirmed |
| Execution | Candidate ID and applicable cases, fixtures prepared | Retain run/job/step output, actual response/ref/status, before/after state and sanitized error evidence |
| Closure | Triaged failures, scoped corrective regression, corrected candidate | Evidence of actual outcome, unresolved/blocked cases visible; release/production approval remains separate |

## Historical test inventory and current traceability

The [WP-19 record](Evidence/19-test-traceability.md) identifies 390 historical primary requirements (FR 98, NFR 98, DR 94, IR 100) and 141 formal V1 test cases. The original cases and IDs below remain evidence identifiers, **not counts of newly executed tests**. Current RE requirements add explicit PR/Actions, navigation and paired recovery acceptance. The historical [test specification](Evidence/02-test-case-specification.md) contains exact preconditions/procedures/outcomes.

| Historical test family | Original case IDs | Count |
| --- | --- | --- |
| AUTH | TC-AUTH-001, TC-AUTH-002, TC-AUTH-003, TC-AUTH-004, TC-AUTH-005, TC-AUTH-006, TC-AUTH-007, TC-AUTH-008, TC-AUTH-009, TC-AUTH-010 | 10 |
| REPO | TC-REPO-001, TC-REPO-002, TC-REPO-003, TC-REPO-004, TC-REPO-005, TC-REPO-006, TC-REPO-007, TC-REPO-008, TC-REPO-009, TC-REPO-010 | 10 |
| AUTHZ | TC-AUTHZ-001, TC-AUTHZ-002, TC-AUTHZ-003, TC-AUTHZ-004, TC-AUTHZ-005, TC-AUTHZ-006, TC-AUTHZ-007, TC-AUTHZ-008 | 8 |
| STORE | TC-STORE-001, TC-STORE-002, TC-STORE-003, TC-STORE-004, TC-STORE-005, TC-STORE-006, TC-STORE-007 | 7 |
| GEXEC | TC-GEXEC-001, TC-GEXEC-002, TC-GEXEC-003, TC-GEXEC-004, TC-GEXEC-005, TC-GEXEC-006, TC-GEXEC-007 | 7 |
| BROWSE | TC-BROWSE-001, TC-BROWSE-002, TC-BROWSE-003, TC-BROWSE-004, TC-BROWSE-005, TC-BROWSE-006, TC-BROWSE-007, TC-BROWSE-008, TC-BROWSE-009 | 9 |
| GITR | TC-GITR-001, TC-GITR-002, TC-GITR-003, TC-GITR-004, TC-GITR-005, TC-GITR-006, TC-GITR-007, TC-GITR-008 | 8 |
| PAT | TC-PAT-001, TC-PAT-002, TC-PAT-003, TC-PAT-004, TC-PAT-005, TC-PAT-006, TC-PAT-007, TC-PAT-008, TC-PAT-009 | 9 |
| GITW | TC-GITW-001, TC-GITW-002, TC-GITW-003, TC-GITW-004, TC-GITW-005, TC-GITW-006, TC-GITW-007, TC-GITW-008 | 8 |
| DB | TC-DB-001, TC-DB-002, TC-DB-003, TC-DB-004, TC-DB-005 | 5 |
| UI | TC-UI-001, TC-UI-002, TC-UI-003, TC-UI-004, TC-UI-005, TC-UI-006, TC-UI-007, TC-UI-008, TC-UI-009 | 9 |
| SEC | TC-SEC-001, TC-SEC-002, TC-SEC-003, TC-SEC-004, TC-SEC-005, TC-SEC-006, TC-SEC-007, TC-SEC-008, TC-SEC-009, TC-SEC-010, TC-SEC-011, TC-SEC-012 | 12 |
| OBS | TC-OBS-001, TC-OBS-002, TC-OBS-003, TC-OBS-004, TC-OBS-005, TC-OBS-006 | 6 |
| FAIL | TC-FAIL-001, TC-FAIL-002, TC-FAIL-003, TC-FAIL-004, TC-FAIL-005, TC-FAIL-006, TC-FAIL-007 | 7 |
| E2E | TC-E2E-001, TC-E2E-002, TC-E2E-003, TC-E2E-004, TC-E2E-005, TC-E2E-006, TC-E2E-007 | 7 |
| PERF | TC-PERF-001, TC-PERF-002, TC-PERF-003 | 3 |
| REG | TC-REG-001, TC-REG-002, TC-REG-003, TC-REG-004, TC-REG-005, TC-REG-006 | 6 |
| ACC | TC-ACC-001, TC-ACC-002, TC-ACC-003, TC-ACC-004, TC-ACC-005, TC-ACC-006, TC-ACC-007, TC-ACC-008, TC-ACC-009, TC-ACC-010 | 10 |

## Integration boundaries and executable coverage

| Boundary | Positive and negative controls | Source |
| --- | --- | --- |
| Identity and metadata | Register/login/logout, invalid credentials, public/private metadata, failed storage init rollback and no adoption | [AuthenticationTest](../../../backend/tests/Feature/Api/V1/AuthenticationTest.php), [RepositoryTest](../../../backend/tests/Feature/Api/V1/RepositoryTest.php) |
| PAT and Git transport | Token issue once, hashed lookup, revoke, real native clone/fetch/push, unauthorized write and private concealment | [PersonalAccessTokenTest](../../../backend/tests/Feature/Api/V1/PersonalAccessTokenTest.php), [Smart HTTP read](../../../backend/tests/Feature/Git/GitSmartHttpReadEndToEndTest.php), [write](../../../backend/tests/Feature/Git/GitSmartHttpWriteEndToEndTest.php) |
| Browser/Git execution | Native tree/blob/PDF boundaries, path/size validation and central structured subprocess runner | [RepositoryBrowserTest](../../../backend/tests/Feature/Api/V1/RepositoryBrowserTest.php), [GitCommandRunnerTest](../../../backend/tests/Unit/Services/Git/GitCommandRunnerTest.php) |
| Collaboration | Repository-scoped PR/comments, expected hashes, stale/conflicting merge, prepared-merge reconciliation, branch refs, Actions cancellation/results | [RepositoryWorkflowTest](../../../backend/tests/Feature/Api/V1/RepositoryWorkflowTest.php), [workflow implementation contract](../05-Implementation/Evidence/Features/repository-collaboration.md) |
| Persistence and failure | Database constraints, fail-safe error, rollback storage failures | [DatabaseIntegrityTest](../../../backend/tests/Feature/Database/DatabaseIntegrityTest.php), [DatabaseFailureTest](../../../backend/tests/Feature/Failure/DatabaseFailureTest.php) |
| Security/observability | Authorization, CSRF, private concealment, orphan storage, SQL/process injection, health/log correlation | [Security suites](../../../backend/tests/Feature/Security/), [Observability suites](../../../backend/tests/Feature/Observability/) |
| UI / build | React Vitest component and service assertions, TypeScript/Vite, lint | [Frontend package commands](../../../frontend/package.json), [frontend source](../../../frontend/src/) |

## Exact current main verification

| Gate | Actual observed result | Exact run/job |
| --- | --- | --- |
| Backend PHP 8.4 / PostgreSQL 18 | Composer validation, migrations, Pint 102 files, Composer locked audit no vulnerability advisories; 227 passed, 1,153 assertions | [Backend CI](https://github.com/Farhad-V/Web-Git-Hosting-Platform/actions/runs/53062494801), job 164310604587 |
| Release gate backend | 227 passed, 1,153 assertions; formatting, locked Composer audit | [Release Readiness](https://github.com/Farhad-V/Web-Git-Hosting-Platform/actions/runs/53062494914), job 164310605093 |
| Release gate frontend | 15 test files, 58 passed, lint and TypeScript/Vite build success; production-only npm audit found 0 vulnerabilities; full npm install separately reported 16 advisories (12 moderate, 2 high, 2 critical), requiring dependency-scope review | same release job |
| Release metadata/scope | Stable package/lock and changelog/note checks, owner-centric scope declarations passed; read-only workflow does not publish | same release job |
| Documentation | 386 PlantUML source/SVG/hash/reference pairs verified at baseline | [Documentation Diagrams](https://github.com/Farhad-V/Web-Git-Hosting-Platform/actions/runs/53062494859), job 164310604694 |
| Standalone frontend CI, deployment validation, publication | No run on exact main push (path filtered); not marked passed | [frontend config](../../../.github/workflows/frontend-ci.yml), [deployment config](../../../.github/workflows/deployment-validation.yml), [historical publication config](../../../.github/workflows/publish-v1.0.0.yml) |

These runs compare identical baseline SHA from checkout logs. Do not sum two backend executions as 454 unique tests or interpret a passing scoped audit as all dependency trees clean. Release readiness executes actual frontend checks despite no separate frontend trigger. Deployment validation is target-independent even when it runs; host and manual V2 acceptance are separate.

![CI verification layers and path filters](Diagrams/01-testing-plan-ci.svg)

*Workflow configuration and exact-triggered runs differ; skipped runs are not passing evidence.* [Editable PlantUML source](Diagrams/01-testing-plan-ci.puml).

## Isolated reproduction and closure

Use the exact commit, fresh disposable PostgreSQL 18 and root outside existing repositories. From an isolated checkout with PHP 8.4, Composer, system Git 2.38+ and Node 24, configure testing database/cache/session/queue and fixture storage as in CI, then:

~~~bash
cd backend
composer install
vendor/bin/pint --test
composer audit --locked --no-interaction
php artisan test
# Targeted collaboration investigation:
php artisan test --filter=RepositoryWorkflowTest
cd ../frontend
npm ci
npm run lint
npm run test
npm run build
npm audit --omit=dev --audit-level=high
~~~

Never point the suite at existing PostgreSQL/RW Git roots or expose PATs/log headers. Record case/requirement, candidate/environment, fixture actors and reviewed Git hashes, expected/observed response and persisted SQL/ref state, result Pass/Fail/Blocked/Not run/justified N/A, evidence, residual risk and next owner. Failures require isolated reproduction and corrected candidate rerun; green source CI does not approve public deployment.

## Source and verification references

| Check | Evidence or gate |
| --- | --- |
| Test plan, scope and design | [Testing plan](Evidence/01-testing-plan.md), [case design](Evidence/02-test-case-specification.md), [environment](Evidence/03-test-environment-validation.md) |
| Module boundaries | [Authentication](Evidence/04-authentication-testing.md), [repository metadata](Evidence/05-repository-metadata-testing.md), [authorization](Evidence/06-authorization-testing.md), [storage](Evidence/07-repository-storage-testing.md), [Git process](Evidence/08-git-process-execution-testing.md) |
| Transport integration | [Smart HTTP read](Evidence/10-git-smart-http-read-testing.md), [PAT](Evidence/11-personal-access-token-testing.md), [Smart HTTP write](Evidence/12-git-smart-http-write-testing.md) |
| Change verification | [Regression](Evidence/17-regression-testing.md), [traceability](Evidence/19-test-traceability.md), [validation](Evidence/20-testing-validation.md) |



[Return to phase index](README.md)
