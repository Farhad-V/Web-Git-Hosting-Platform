# GitForge showcase: SDLC and STLC alignment

The showcase is a **documentation and offline-prototype supplement** based on app source at `fe77bd416a73fa837830da329fb4a25a16441399`. The current package is V2.0.0; the approved M0–M7 lifecycle documents refer to the historic V1.0.0 baseline. Existing release decisions, historical results and pending acceptance checks are unchanged.

## SDLC map

| Phase | Existing source | Showcase contribution |
| --- | --- | --- |
| Project definition | [Definition](../SDLC/01-Project-Planning/Evidence/Project-Definition/README.md), [scope](../SDLC/01-Project-Planning/Evidence/Project-Definition/project-scope.md) | Clearly label a portfolio-oriented, self-hosted web Git platform; no implication of public hosting |
| Planning | [Project Management](../SDLC/01-Project-Planning/Evidence/Project-Management/README.md), [roadmap](../SDLC/01-Project-Planning/Evidence/Project-Management/sdlc-roadmap.md) | Scope visual supplement separately from application release |
| Requirements engineering | [Functional requirements](../SDLC/02-Requirements-Engineering/Evidence/04-functional-requirements.md), [RTM](../SDLC/02-Requirements-Engineering/Evidence/14-requirements-traceability-matrix.md) | Map representative browser use cases, owner/read-only boundary and token handling to prototype tasks |
| System analysis | [System Analysis](../SDLC/03-System-Analysis/README.md), [trust boundary](../SDLC/03-System-Analysis/Evidence/15-trust-boundary-analysis.md) | Differentiate sample UI events from authenticated API/Git transport |
| System design | [UI information architecture](../SDLC/04-System-Design/Evidence/10-ui-information-architecture.md), [wireframes](../SDLC/04-System-Design/Evidence/11-wireframes.md), [component design](../SDLC/04-System-Design/Evidence/04-component-design.md) | High-fidelity prototype, visual palette and component reference |
| Implementation | [Implementation](../SDLC/05-Implementation/README.md), [repository collaboration](../SDLC/05-Implementation/Evidence/Features/repository-collaboration.md), [frontend](../../frontend/src/) | Document current v2 route/components; no runtime app change |
| Testing | [Testing plan](../SDLC/06-Testing/Evidence/01-testing-plan.md), [Web UI testing](../SDLC/06-Testing/Evidence/13-web-ui-testing.md), [test traceability](../SDLC/06-Testing/Evidence/19-test-traceability.md) | Isolated prototype interaction/viewport checks; real app tests remain authoritative |
| Deployment | [Deployment](../SDLC/07-Deployment-Release/README.md), [validation workflow](../../.github/workflows/deployment-validation.yml) | Standalone static prototype, published on GitHub Pages; no application or host deployment claim |
| Maintenance | [Maintenance](../SDLC/08-Maintenance-Evolution/README.md), [v2 checklist](../SDLC/07-Deployment-Release/Release-History/v2/RELEASE-CHECKLIST.md) | Re-render previews when product CSS changes; review drift and keep old release artifacts immutable |

The historical eight-phase grouping includes planning in project definition. This table separates planning for visibility without redefining historical milestone status.

## Feature-to-evidence trace

| Prototype workflow | Source / authority | Existing verification path |
| --- | --- | --- |
| Home, simulated sign-in, registration and sign-out | [App routes](../../frontend/src/App.tsx), [auth routes](../../frontend/src/features/auth/AuthRoutes.tsx), [login](../../frontend/src/features/auth/LoginPage.tsx), [registration](../../frontend/src/features/auth/RegisterPage.tsx) | [AuthPages.test.tsx](../../frontend/src/features/auth/AuthPages.test.tsx); local session simulation is separate |
| Owned repository search, creation and metadata | [Dashboard page](../../frontend/src/features/dashboard/DashboardPage.tsx), [repository requirements](../SDLC/02-Requirements-Engineering/Evidence/04-functional-requirements.md) | [DashboardPage.test.tsx](../../frontend/src/features/dashboard/DashboardPage.test.tsx), [RepositoryTest.php](../../backend/tests/Feature/Api/V1/RepositoryTest.php) |
| Files, local PDF preview, branch selection, commits, tags, browse history | [Repository browser](../../frontend/src/features/repositories/RepositoryBrowser.tsx), [Workspace](../../frontend/src/features/repositories/RepositoryWorkspace.tsx) | [RepositoryBrowser.test.tsx](../../frontend/src/features/repositories/RepositoryBrowser.test.tsx), [RepositoryBrowserTest.php](../../backend/tests/Feature/Api/V1/RepositoryBrowserTest.php) |
| Create/default branch, same-repo pull request and owner merge | [Repository collaboration](../SDLC/05-Implementation/Evidence/Features/repository-collaboration.md) | [RepositoryCollaboration.test.tsx](../../frontend/src/features/repositories/RepositoryCollaboration.test.tsx), [RepositoryWorkflowTest.php](../../backend/tests/Feature/Api/V1/RepositoryWorkflowTest.php) |
| Queue, inspect and cancel built-in checks | [Repository collaboration / Actions](../SDLC/05-Implementation/Evidence/Features/repository-collaboration.md) | Same collaboration and workflow test suites; worker supervision still operational |
| PAT lifecycle and real native Git | [PAT testing](../SDLC/06-Testing/Evidence/11-personal-access-token-testing.md), [PAT page](../../frontend/src/features/access-tokens/PersonalAccessTokensPage.tsx) | [PersonalAccessTokenTest.php](../../backend/tests/Feature/Api/V1/PersonalAccessTokenTest.php), [Smart HTTP read](../../backend/tests/Feature/Git/GitSmartHttpReadEndToEndTest.php), [Smart HTTP write](../../backend/tests/Feature/Git/GitSmartHttpWriteEndToEndTest.php) |
| Private concealment, owner-only settings, readable light/dark | [Authorization design](../SDLC/04-System-Design/Evidence/07-authorization-design-matrix.md), [Theme toggle](../../frontend/src/components/ThemeToggle.tsx) | [PrivateRepositoryConcealmentSecurityTest.php](../../backend/tests/Feature/Security/PrivateRepositoryConcealmentSecurityTest.php), [RepositoryWorkspace.test.tsx](../../frontend/src/features/repositories/RepositoryWorkspace.test.tsx), [ThemeToggle.test.tsx](../../frontend/src/components/ThemeToggle.test.tsx) |

## STLC — scope of this supplement

1. **Requirement analysis:** map the selected workflows to the implemented source and documented scope.
2. **Test planning:** exercise only local presentation/interaction behavior; no production credential, account, network or Git operation.
3. **Test design:** check simulated sign-in, registration, sample-owner separation, search and creation, file/branch/PDF navigation, PR creation/comment/close/reopen/stale review, merge-state feedback, built-in checks queue/cancel, commit pagination and tags, settings, token display/revocation, visitor concealment, themes, mobile layout and no external network requests.
4. **Environment preparation:** open standalone HTML and use a local browser. `verify_prototype.py` is the reproducible Playwright harness for interactions and screenshot capture.
5. **Execution:** see the [verification record](README.md#verification) for the evidence of this supplement only. The [backend CI](../../.github/workflows/backend-ci.yml), [frontend CI](../../.github/workflows/frontend-ci.yml) and [release readiness](../../.github/workflows/release-readiness.yml) retain real app validation.
6. **Closure:** no new application release, milestone completion, production deployment, or full accessibility/security acceptance is claimed. The static GitHub Pages demo is a separate publication. Manual acceptance and recovery tasks remain tracked in the v2 release checklist.

This is trace linkage, not a replacement for the formal requirements matrix or a newly approved test-case specification. A simulated merge, check result or token is never proof of a real operation.
