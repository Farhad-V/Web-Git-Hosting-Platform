# Backend Features (BE)

[Phase index](README.md) · [SDLC map](../DELIVERABLES.md)

**Baseline:** `0530e6febb0ce175be9d30b5b21aa65e87f945eb`. The current implementation extends historic V1 repository hosting with same-repository pull requests, branching, tags, PDF and built-in Actions checks. Historical deferral statements apply to their earlier milestones; no production scope is inferred.

## Feature inventory and source-to-verification mapping

| Feature | Actual implementation | Verification source |
|---|---|---|
| Register/login/logout/me/CSRF | AuthController, Register/LoginRequest, Laravel web guard | AuthenticationTest, CsrfSecurityTest |
| Repository creation/list/view/update | RepositoryController, RepositoryPolicy, requests and resource | RepositoryTest, DatabaseIntegrityTest |
| Managed bare storage | RepositoryStorageService | RepositoryStorageServiceTest, OrphanRepositorySecurityTest |
| PAT issue/list/revoke | PersonalAccessToken controller/service; hash/identifier/revoked timestamp | PersonalAccessTokenTest, token service tests |
| Git Smart HTTP | GitSmartHttpController, GitCredentialAuthenticator, GitSmartHttpService and runner | GitSmartHttpTest, real Read/WriteEndToEndTest |
| Git-native browser | RepositoryBrowserController/Service | RepositoryBrowserTest, browser service tests |
| Branch/default workflow | RepositoryWorkflowService and collaboration controller | RepositoryWorkflowTest |
| PR comparison/discussion/merge | PullRequest and comments models, workflow service, scoped controller | RepositoryWorkflowTest |
| Actions | RepositoryActionRun model, RunRepositoryChecks queue job/control endpoints | RepositoryWorkflowTest |
| Dependency/operational safety | HealthService, request observability, policy/runner logs | HealthReadinessTest, application/infrastructure/authorization observability tests |
| Security and system boundary | Explicit authorization, SQL validation, process/containment controls | Injection/concealment/deployment security and system E2E tests |

A test inventory is not a claimed execution result. Existing historical implementation/test records preserve exact date and branch. Use exact current head CI to verify any behavior change.

## Identity, repository lifecycle and authorization

Auth validates server input, hashes passwords through model cast and establishes web session. CSRF token endpoint supplies token for protected browser mutations; login/register throttled. Logout invalidates session. Git client credentials are independent: issue returns plaintext once; store only digest and identifier, match active token with username, revoke timestamp. Listing tokens returns metadata, not secrets.

Repository listing scopes owned items. Create normalizes validated name, ensures unique owner/name, then initializes bare storage while tracking rollback/cleanup. Private view by non-owner denied as not found for JSON API. Metadata update owner-only; rename changes logical address not ID or physical path. No unimplemented archive/delete/open-source visibility modes asserted. Native Git default branch is HEAD, not extra SQL column. The route and policy pair must be evaluated before exposing any repository path or content.

## Git read/write and browsing

Git Smart HTTP resolves username/name in SQL, selects upload-pack or receive-pack, validates actor permission and bounded protocol input, delegates structured native Git subprocess and returns protocol response. Public clone/fetch can be anonymous; private read and all pushes require owner active PAT. Browser session is not substitute for Git authentication. Wrong token owner cannot push. Unsupported service, invalid MIME, oversized request, subprocess timeout or damaged Git storage produce controlled failures.

Browser API reads actual branches, tags, commit history, tree and blobs from native Git. Branch/commit/path are validated within logical repository context, never arbitrary host filesystem arguments. Text blobs have byte limit and binary detection; PDF has dedicated bounded temporary response, signature validation and no-store/nosniff headers. Missing branch and invalid path, empty repository and oversized/binary states are separate API outcomes. Real Git smoke tests use disposable repositories; prototype file content cannot prove Git execution.

## Branch and pull request implementation

Branches created by native compare-and-swap update-ref from existing source; refuses overwriting branch. Default branch update uses Git-native symbolic ref after validation. No branch protection or branch deletion operation included.

Authenticated visible readers may open PR/comment (public or owner-private) between branches in same repository; no forks/cross-repository proposals. Number allocation and open-pair duplicate check serialize against repository DB row. Status updates limited to open/closed by author or owner, with merged/merging guarded. Compare calculates actual base/head/merge-base and diff preview up to 256 KiB; return hashes and truncation status. Exact review hashes required at merge. Owner-only merge acquires cache lock, verifies refs, rejects unrelated or no-op and conflict, creates merge tree and two-parent commit, persists merging claim, then atomically verifies head and replaces base only if both still match. Reconciliation checks candidate reachability after interruption; stale/conflict does not force-push or overwrite reviewed refs. SQL row state is durable workflow record, not substitution for Git transaction.

[Related engineering model](../04-System-Design/Diagrams/current-guarded-merge-sequence-dark.svg) · [Canonical inline context](../04-System-Design/02-%28LLD%29-Low-Level-Design.md).

## Fixed Actions worker implementation

Owner queues branch commit pinned to exact hash. Controller serializes repository record and rejects another queued/running check; dispatches job after commit. Worker conditionally claims queued→in_progress, runs only native commit/tree existence and connectivity checks, records controlled steps and terminal status. Cancel sets queued/in_progress→cancelled, survives competing worker updates because updates condition on in_progress; job observes cancellation between Git commands (not instant termination of running subprocess). Worker failed hook marks unfinished runs failure. Reads follow view policy; no private run/log leakage. An absent worker leaves queued state. Checks do not run user code, dependencies or arbitrary YAML and are not merge requirements.

## Verification obligations for changed behavior

| Risk | Required checks |
|---|---|
| Session/CSRF bypass | Direct missing/invalid token/cookie, role and registration/login/logout regression |
| Private data disclosure | Unauthorized metadata, browse/PR/Actions items, PDF and Git reads; API concealment contract |
| Unsafe repository path | Invalid logical name, escaped root, symlink, orphan/missing or invalid bare storage |
| Command injection / payload handling | Structured argument validation, no plaintext command input/output logs, bounded transfer, timeout |
| Unseen merge/cross-repo IDs | Exact reviewed ref checks, conflict, concurrent branch update, closing/reopening and reconciliation |
| Unsafe check/cancellation | Fixed command allowlist, one concurrent run, pinned SHA and cancellation cannot be overwritten |
| Data/model integrity | Owner/name uniqueness, role policy, PAT revocation and migration constraints |

GitForge's production-oriented deployment reference and local verification scripts are separate from implementation correctness. Changes to permissions, Git calls, migration or workflow state should include paired tests and documentation; CI and E2E must run against exact candidate. Keep credentials and Git data out of logs/fixtures.

![Engineering change delivery workflow](Diagrams/change-delivery.svg)

*Scoped implementation and verification workflow, not an actual repository PR merge sequence.* [Editable PlantUML source](Diagrams/change-delivery.puml).

## Evidence and detailed sources

- [API V1 controllers](../../../backend/app/Http/Controllers/Api/V1/) · [Smart HTTP](../../../backend/app/Http/Controllers/GitSmartHttpController.php) · [Git services](../../../backend/app/Services/Git/)
- [Repository workflow tests](../../../backend/tests/Feature/Api/V1/RepositoryWorkflowTest.php) · [Git E2E tests](../../../backend/tests/Feature/Git/) · [Security tests](../../../backend/tests/Feature/Security/)
- [Feature contracts](Evidence/Features/repository-collaboration.md) · [Implementation traceability](Evidence/03-implementation-traceability.md) · [Historical implementation validation](Evidence/04-implementation-validation.md)
- [Low-level design](../04-System-Design/02-%28LLD%29-Low-Level-Design.md) · [System/end-to-end testing](../06-Testing/Evidence/16-system-and-end-to-end-testing.md)

[Return to phase index](README.md)
