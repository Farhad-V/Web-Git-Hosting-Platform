# User Experience Design (UX)

[Phase index](README.md) · [SDLC map](../DELIVERABLES.md)

**Baseline:** GitForge source at `0530e6febb0ce175be9d30b5b21aa65e87f945eb`; implemented interactions and separately verified synthetic prototype. No independent user survey or comprehensive accessibility audit is claimed.

## Personas and principal journeys

The following engineering personas reflect actual permissions, not invented user research. A developer-owner needs to create repositories, use Git in a local clone, inspect history and collaborate safely. A signed-in reader of public code can propose a same-repository branch comparison/comment but cannot push or merge. An anonymous reader needs safe read-only browsing without requiring an account; unauthorized private repository data must remain concealed.

| Journey | Information and action | Success and recovery |
|---|---|---|
| New user | Homepage → register or sign in → dashboard | Validation feedback, pending indication, valid session; no reusable PAT in browser |
| Owner dashboard | Discover, filter and create owned repositories | Visible owner/visibility metadata, empty/search states; invalid or duplicate names explain correction |
| Repository code | Select branch, navigate tree or sidebar, open text/PDF, return to directory | Stable breadcrumbs and branch context; failure, oversized/binary and empty handled without false data |
| Git usage | Find clone URL and PAT instructions | Copy URL without credentials; authenticate locally with PAT; anonymous public reads where allowed |
| Branches/history/tags | Inspect native refs, search branch and browse branch; paginated commits and tags | Owner create/default controls; invalid/stale/missing branch errors visible |
| PR collaboration | Select distinct branches, view exact comparison and discussion, comment/open/close/reopen where authorized | Stale or conflict requires refreshed review or local resolution; merged immutable |
| Actions | Choose branch, queue check, inspect status/steps/log, cancel or rerun | Queued/running/success/failure/cancelled accurately represented; stopped worker not shown as successful build |
| Repository settings | Rename or visibility update as owner | Keep numeric identity and refresh metadata/clone address; no unsupported delete |
| Personal access tokens | Create labeled credential, copy secret once, dismiss or revoke | One-time secret display, not reconstructed later; no real token in examples |
| Public or denied reader | Open visible public resource; no owner-only settings/merge/start/check controls | Private 404 concealed, public browsing available; sign-in required for discussion |

## Information architecture and navigation

The actual React routes are /, guest-only /login and /register, protected /dashboard and /settings/access-tokens, and repository detail /repositories/:repositoryId accessible outside the protected route so public reads work. Unknown paths return to homepage. AuthenticationProvider obtains the current session from API; GuestRoute/ProtectedRoute display a session-verification loading state. Login and register set current-user query; logout clears cached non-auth queries. An API error is not proof of expired session; current route guards use absence of authenticated data after loading, so network-error differentiation is a follow-up check in real acceptance rather than an invented behavior.

RepositoryWorkspace controls URL query parameter tab and optional branch. Visible tabs are Code, Branches, Pull requests, Actions, Commits, Tags, and Settings for owner only. Invalid tab falls back to Code. Code tab provides a collapsible clone/details disclosure, branch selection, folder tree, recent history and selected content. Public reader sees read-only explanation. Branch switching resets stale file/commit/folder selection. Move between file and containing directory using breadcrumbs/back. Branch names with slash remain legitimate names, not separate navigation paths.

The repository route's numeric ID remains stable after rename; the clone URL derives displayed logical owner/name. Do not equate public repository direct access with a global repository discovery service. Prototype sample guest browsing is not an implemented searchable public catalog.

![Current browser navigation and workspace tab states](Diagrams/current-navigation-workspace-dark.svg)

*Source-backed routes and current V2 tab boundaries; actual API authority separate.* [Editable PlantUML source](Diagrams/current-navigation-workspace-dark.puml).

## Collaboration interactions and feedback

Pull request creation presents two branch choices, title and description. A PR read shows commit count, the exact base/head reviewed abbreviations, diff and truncation warning, discussion and current status. Branches may be removed or unrelated, so comparison error is possible. Only owner can merge; author/owner may change open/closed state; authenticated reader of visible public repository can comment and propose. The UI sends exact full comparison hashes to the server on merge and must surface conflict/stale responses without claiming success. The source branch should be resolved locally and pushed for conflicts. Checks do not act as required merge gates in this version.

Actions shows pinned commit, queued/in_progress/success/failure/cancelled and controlled step logs. Polling while checks are active updates current state. Owner can start one qualifying check, cancel or request another after terminal state. No file-execution controls, workflow YAML, arbitrary project runner or approval system should be implied. History labels should distinguish check result from GitHub Actions product CI.

PAT issuance creates a secret visible once in a dialog; dismissing it loses the plaintext display; revoke if secret misplaced. Never use a real token in preview or source docs. PDF preview fetches authorized bytes through dedicated endpoint, creates object URL and cleans it up on removal; download fallback helps browsers without inline PDF support.

## Interaction states, responsiveness and accessibility

| State | Expected presentation |
|---|---|
| Loading | Visible labeled status while query/request pending |
| Empty | Meaningful initial repository, list or history empty; no fabricated rows |
| Search/no matches | Indicate filtered results separately from initial empty state |
| Form validation | Clear field feedback; server rejection does not become success |
| Unauthorized/private | Safe not-found or denied message; no private metadata leaked |
| Conflict/stale PR | Explain branch changed or conflict; refresh comparison or resolve locally |
| Missing file/branch / unsupported binary | Controlled feedback and retry/back path; no rendering unsupported binary as text |
| Queue failure/cancel | Preserve actual terminal state and safe logs; no false success |
| PDF error | Explain access or reload, maintain return navigation |
| Read-only public surface | Owner-only controls absent; eligible signed-in user contribution distinguished |

CSS uses a minimum 320px layout, responsive repository tabs/sidebar and breakpoints at 639/767px; page layout should remain contained, long code can scroll inside preview. Navigation labels, aria-current, focus-visible outlines, native controls, and reduced motion/transparency/forced-colors handling are source-defined. Full manual keyboard, screen-reader, contrast and focus acceptance remain a deployment/release gate. Preserve meaningful button names, visible focus, code/PDF fallback, theme readability and denial/error feedback.

## Synthetic walkthrough and review scope

[Open the live Interactive Prototype](https://farhad-v.github.io/Web-Git-Hosting-Platform/) to explore fictional accounts and populated data. It simulates repository interactions in memory only, resets on reload, and has no Git storage, API, real session or actual role enforcement. [Prototype guide](../../prototype/README.md) and [traceability](../../prototype/TRACEABILITY.md) document isolated interaction checks and limitations.

Prototype smoke tests exercise simulated sign-in, branching/PR, checks, tokens, PDF, visitor concealment, color themes and 320/390px layout. These are useful presentation evidence, not tests of actual Git protocol or private data enforcement. Separate frontend Vitest and backend E2E tests cover source behavior; exact candidate verification is required when the implementation changes.

## Evidence and detailed sources

- [UI information architecture](Evidence/10-ui-information-architecture.md) · [Wireframes](Evidence/11-wireframes.md) · [UX evidence](Evidence/Deliverables/03-UX/UI-DESIGN.md)
- [App routes](../../../frontend/src/App.tsx) · [Repository workspace](../../../frontend/src/features/repositories/RepositoryWorkspace.tsx) · [Browser](../../../frontend/src/features/repositories/RepositoryBrowser.tsx)
- [Collaboration UI](../../../frontend/src/features/repositories/RepositoryCollaboration.tsx) · [PDF viewer](../../../frontend/src/features/repositories/PdfViewer.tsx) · [UX testing](../06-Testing/04-%28UX%29-User-Experience.md)

[Return to phase index](README.md)
