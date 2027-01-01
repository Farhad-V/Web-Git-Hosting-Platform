# Frontend Features (FE)

[Phase index](README.md) · [SDLC map](../DELIVERABLES.md)

**Baseline:** `0530e6febb0ce175be9d30b5b21aa65e87f945eb`. Current React feature inventory for standalone GitForge. Historic v1 milestones remain evidence; prototype data is synthetic.

## Page and feature implementation inventory

| Surface | Components/locations | Actual interaction |
|---|---|---|
| Public home / | App HomePage, HomeHero | Product explanation, registration/sign-in links |
| /login, /register | LoginPage, RegisterPage, AuthLayout, auth services | Validated forms; session provider updates after server result |
| /dashboard | DashboardPage, RepositoryCard/CreateRepositoryDialog | Owned repository lists, search/create, public/private metadata |
| /repositories/:repositoryId | RepositoryDetailPage, RepositoryWorkspace | Validated numeric ID, view policy response, clone URL, role-aware tabs |
| Code | RepositoryBrowser, Sidebar, ContentViews, CommitViews, Feedback | Native branch/tree/text/PDF navigation and contextual history |
| Branches | RepositoryCollaboration | Search/list, owner create and default selection, view code |
| Pull requests | RepositoryCollaboration | Visibility-scoped list/filter, create, compare/comment, author/owner management and owner merge |
| Actions | RepositoryCollaboration | List/run detail, owner queue/cancel, polling while active |
| Commits/tags | RepositoryWorkspace history/tags, service functions | Branch and page selection, commit detail and tag metadata |
| Settings | RepositorySettingsForm | Owner rename/visibility, refresh metadata and logical clone address |
| /settings/access-tokens | PersonalAccessTokensPage/CreatePersonalAccessTokenDialog | Own metadata, issue one-time secret, copy/dismiss/revoke |

RepositoryDetailPage validates numeric positive safe integer before querying; server policy controls access. Workspace shows Settings only for owner; public reader gets explanatory read-only code area. A signed-in non-owner can contribute to public PRs, but cannot push/merge/rename, branch/default update or check actions. Public visitor is not asked to sign in just to read public data; private API returns not-found for unauthorized view. No implemented organization, forks, issues/kanban, public repository search catalog or generic workflow runner is inferred from portfolio preview.

## Code browser and native object navigation

RepositoryBrowser fetches branches/default_branch first, distinguishes empty Git repository when no branches and default null. Selected branch and current path are used for cache keys; branch switching clears prior file/commit and folder state, so data from unrelated ref does not remain authoritative. Tree navigation and collapsible sidebar load folder content on demand and share directory cache. Selected file and breadcrumb return directory stay synchronized; submodule entries are not treated as ordinary files. Recent commits and dedicated history are paginated; tags have separate history list. File errors and invalid/unsupported path display controlled feedback. Commit details use hash-specific cache.

PdfViewer requests authorized blob response for selected repo/branch/path with 120s client timeout, creates object URL, embeds browser PDF frame, offers download and back. On dependency change/unmount abort request and revoke object URL. Text browser uses bounded backend response; never treat arbitrary file contents as executable UI. No external PDF converter is involved.

Repository clone address comes from current logical owner/name and VITE_GIT_BASE_URL override, or development backend origin / current production origin fallback, not user password/token. Use clipboard feedback without storing real credential. API rename keeps numeric ID and invalidates affected data; clone URL reflects changed logical path.

## Branching, comparison and guarded merge UX

RepositoryCollaboration exposes branch-specific create/default controls only for owner; branch create from source and exact Git-native name. Backend validates and rejects existing branch rather than overwrite. Branch browse sets code tab/branch URL query. Pull list accepts status filter/pagination; form selects distinct same-repository branches, title and optional description. After create, list updates. Detail queries current comparison and discussion; compare displays commit count, base/head abbreviated hashes, bounded preview and truncation warning. Refresh control re-reads both hashes and diff.

When displayed server flag can_merge permits owner merge, mutation sends expected_base and expected_head from actual comparison response. Backend independently performs guarded merge. A stale/conflicting response must expose error and require refresh or local conflict resolution; UI cannot force merge, nor assume a previous Actions pass grants permission. can_manage controls author/owner close/reopen; merged/merging record is not editable. Discussion creation is limited to authenticated users with repository view permission. Guest/public reads remain separate.

[Related engineering model](../04-System-Design/Diagrams/current-guarded-merge-sequence-dark.svg) · [Canonical inline context](../04-System-Design/02-%28LLD%29-Low-Level-Design.md).

## Actions and token lifecycle UI

Actions selects a native branch and queues manually triggered fixed checks. Backend pins hash; UI shows run list, pinned commit, step outcomes/log and timestamps. Polls active queued/running results; owner can cancel/create other run when eligible. Controlled terminal states differ from GitHub Actions CI and no arbitrary workflow UI exists. Worker unavailable may leave pending state; client must not mark success by timeout alone.

PAT page list shows only returned metadata, issues a secret once and displays copy/dismiss instructions. Revoke updates status; revoked secret cannot authorize Git. This is separate from application session and credentials are not embedded into preview. Dismissal should remove plaintext from component state, not keep a reconstructible secret. Authentication cache is cleared on logout and non-auth data removed. A failed logout network call still clears local auth state; do not claim server session invalidation without a completed server response.

## Verification acceptance matrix

| Scenario | Expected behavior | Relevant source |
|---|---|---|
| Session loading/guest/register/login | Guard and form feedback, correct valid session transition | AuthPages.test.tsx, App.test.tsx |
| Public/private detail and owner controls | Safe denied state, visible appropriate tabs/actions | RepositoryDetailPage.test.tsx, RepositoryWorkspace.test.tsx |
| Repository list/create/navigation | Owned records, validation, search and create feedback | DashboardPage.test.tsx |
| Folder/branch/file transitions | Cache scoped by ref/path; clears stale selection; error/retry | RepositoryBrowser.test.tsx, RepositoryFileSidebar.test.tsx |
| PDF | Request authorized bytes and abort/revoke old view; visible fallback | PdfViewer.test.tsx |
| PR/Actions | Stale hashes sent and refreshed review, status/cancel controls | RepositoryCollaboration.test.tsx |
| PAT | One-time disclosure, dismiss/revoke; no stored plaintext in list | PersonalAccessTokensPage.test.tsx, personal-access-token-service.test.ts |
| Theme/accessibility | Light/dark toggle, labeled focus, responsive and reduced-motion behavior | ThemeToggle.test.tsx, CSS, targeted browser acceptance |
| Data protocol | Real access and Git behavior independent of frontend | Backend policy, workflow and Smart HTTP E2E checks |

Current frontend workflow runs Vitest, ESLint and Vite/TypeScript build against exact candidate. Tests listed indicate available checks, not a newly executed local suite. Target-specific manual accessibility/production acceptance remains distinct. Inspect actual browser routes and server behavior when changing these interactions.

## Prototype and evidence scope

[Open the live Interactive Prototype](https://farhad-v.github.io/Web-Git-Hosting-Platform/) with fictional accounts and populated repository fixtures. The static demo illustrates current source routes and feature flows; does not execute Git, persist records, authenticate, enforce server policy or call external network endpoints. Simulated PR/check outcomes cannot be presented as production merge or CI evidence. Its [verification guide](../../prototype/README.md) and traceability describe separate isolated browser checks. Real source tests remain authoritative for functional implementation.

## Evidence and detailed sources

- [Dashboard source](../../../frontend/src/features/dashboard/) · [Repository features](../../../frontend/src/features/repositories/) · [Authentication](../../../frontend/src/features/auth/) · [Access tokens](../../../frontend/src/features/access-tokens/)
- [Repository browser](../../../frontend/src/features/repositories/RepositoryBrowser.tsx) · [Collaboration UI](../../../frontend/src/features/repositories/RepositoryCollaboration.tsx) · [PDF viewer](../../../frontend/src/features/repositories/PdfViewer.tsx)
- [Frontend CI](../../../.github/workflows/frontend-ci.yml) · [Prototype verification](../../prototype/README.md) · [Historical implementation validation](Evidence/04-implementation-validation.md)

[Return to phase index](README.md)
