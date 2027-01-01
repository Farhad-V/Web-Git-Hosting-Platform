# User Experience

> **Verified source baseline:** main commit [0530e6febb0ce175be9d30b5b21aa65e87f945eb](https://github.com/Farhad-V/Web-Git-Hosting-Platform/commit/0530e6febb0ce175be9d30b5b21aa65e87f945eb), January 1, 2027. Evidence refers to that exact historical candidate. This deliverable specifies work and does not itself execute tests or authorize deployment.

## User experience scope, real application and prototype

GitForge uses React/TypeScript browser views for signup/login, owner dashboard, repository list/detail, branch and selected-file views, commits/tags, PR, Actions, settings and PAT management. The interactive prototype is fixture-only with fictional identities/repositories and no real authentication, Git traffic or persistence. It is not a public Git server or substitute for actual application acceptance. Test the running application with isolated PostgreSQL/Git and real session/CSRF separately.

## Historical UI cases and current verification mechanisms

| Original case ID | Historical specified outcome | Current scoped verification mechanism and gap |
| --- | --- | --- |
| TC-UI-001 | Registration Page Supports Valid Registration Flow | Frontend registration form tests/current API authentication tests; actual browser invalid/valid flow separate. |
| TC-UI-002 | Login Page Supports Valid Login Flow | Frontend auth/service and backend auth tests; verify real cookie/CSRF on intended target. |
| TC-UI-003 | Dashboard Displays Accessible Repository Data | Frontend dashboard components and repository API; verify actual actor data and no private leaks. |
| TC-UI-004 | Repository Creation Dialog Creates Repository | Frontend create controls and RepositoryTest; verify rendered feedback, actual DB+storage and denied visitor. |
| TC-UI-005 | Repository Detail Page Loads | Frontend detail/browser and API coverage; check valid ref/path refresh and denied data. |
| TC-UI-006 | Repository Browser Displays Tree and File Content | RepositoryBrowserTest and frontend source; verify sidebar/tree/text/PDF fallback and branch switch manually. |
| TC-UI-007 | PAT Management UI Creates and Lists Token Metadata | PAT service/API and UI source; ensure one-time display, clipboard safety, revoked denied; manual screen flow pending. |
| TC-UI-008 | UI Displays Controlled Validation/Error State | Frontend controlled error/loading/validation states; actual network and keyboard feedback separate. |
| TC-UI-009 | Unauthorized Navigation Does Not Expose Private Data | Backend private concealment and scoped browser/service tests; manually verify direct route and visitor UI. |

## Proposed contextual UI acceptance matrix

| Surface / workflow | Acceptance observation | Residual check |
| --- | --- | --- |
| Identity and dashboard | Clearly labeled form/validation, guest/signed-in distinction, session recovery not exposing protected data, owner and public visitor states | Real target origin/session, password visibility/accessibility, errors and keyboard focus |
| Repository browser | Correct selected repo and branch, lazy folders with retry, file tree/breadcrumb/commit/tag pages, PDF preview/download fallback and file bounds; branch switch clears old selection | Keyboard/focus, small screen sidebar stacking, long filenames, invalid refs/binary/large blobs and fallback |
| Pull requests | Comparison/metadata/comments scoped, expected base/head shown, owner-only merge; stale/conflict and prepared merge errors clear; authoritative status after refresh | Actual same-repository review/merge workflow, denial and recovery, mobile diff readability |
| Actions | Pinned commit, queued/running/terminal status, step results/log and cancellation/re-run; no arbitrary YAML/code execution or fabricated running result with stopped worker | Real worker/queue and retry, owner-only action and accessible status, cancellation race |
| Settings and tokens | Owner-only rename/default branch, updated clone URL, stable ID; PAT displayed once and revoked lifecycle | Real API/Git and safe clipboard/logging; confirm destructive action and accessible labels |
| Themes, responsive and accessibility | Light/dark, readable contrast, keyboard focus/order, status beyond color, responsive narrow layouts and reduced motion | Actual contrast measurements, browser zoom/devices, assistive tools and meaningful test evidence |

![Environment validation and acceptance readiness](Diagrams/03-test-environment-validation-approval.svg)

*Review procedure; not completed current browser or accessibility certification.* [Editable PlantUML source](Diagrams/03-test-environment-validation-approval.puml).

## Actual baseline and visual review

Release gate [Release Readiness](https://github.com/Farhad-V/Web-Git-Hosting-Platform/actions/runs/53062494914) ran frontend lint, 58 Vitest tests across 15 files, TypeScript/Vite build and production-only dependency audit successfully. These are source/runtime unit/component checks, not a Playwright full-browser run or WCAG conformance. Manual UI criteria in [V2 checklist](../07-Deployment-Release/Release-History/v2/RELEASE-CHECKLIST.md) remain unchecked. Source tests and backend CI verify APIs and state; [repository collaboration guide](../05-Implementation/Evidence/Features/repository-collaboration.md) records current UI and worker boundaries.

The [Interactive Prototype](https://farhad-v.github.io/Web-Git-Hosting-Platform/) should be assessed independently with the [prototype verification instructions](../../prototype/README.md#verification), preserving synthetic-only fixtures and offline/no-external-data behavior. Record actual interactions and screenshots for the selected run; old static demo approval does not imply fresh verification or operational state.

## UX acceptance evidence and decision

For each case record exact application/source or prototype artifact, candidate URL/host, browser/version, viewport/zoom/theme, actor and fixture, interaction/focus, expected and actual feedback/authoritative state, safe evidence and result. Assess real API denials separately from hidden client controls; don't claim secure behavior from demo. Block inaccessible critical login/navigation, misleading persisted state or private data disclosure when observed; retain unexecuted manual and assistive checks as open.

## Source and verification references

- [Web UI testing](Evidence/13-web-ui-testing.md)
- [Repository browser testing](Evidence/09-repository-browser-testing.md)
- [Visual showcase and verification harness](../../prototype/README.md#verification)
- [Design system](../../prototype/DESIGN.md)

[Return to phase index](README.md)
