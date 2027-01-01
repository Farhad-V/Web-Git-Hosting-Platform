# Low-Level Design (LLD)

[Phase index](README.md) · [SDLC map](../DELIVERABLES.md)

**Baseline:** `0530e6febb0ce175be9d30b5b21aa65e87f945eb`. Current API, schema, service and transaction details come from source. Historical V1 design diagrams describe their original scope; they do not supersede the later workflow migration or present implementation.

## Authentication and authorization request contract

The web API uses Laravel web sessions, not Git PATs. Frontend Axios fetches `GET /api/v1/auth/csrf-token` before POST/PUT/PATCH/DELETE and sets X-CSRF-TOKEN. Requests include credentials. Registration trims name, lowercases username/email, validates name 2–100, unique username 3–39 (alphanumeric/hyphen, reserved namespace restrictions), unique email ≤255, confirmed password ≥12 with mixed case, numbers and symbols. User model uses hashed password cast. Register/login regenerate session; logout invalidates it and regenerates CSRF token. Auth register/login throttle five requests/minute under routed middleware. API reads/mutations have 60/minute throttling where defined.

| Actor | Repository read | Mutations |
|---|---|---|
| Anonymous public visitor | Metadata, branches/tags/commits/tree/blob/PDF, PRs/comments and Actions reads of public repository | None |
| Authenticated non-owner on public repository | Same public reads | May open same-repository PR and comment; author may close/reopen own request; no metadata/branch/default/merge/Actions write, no Git push |
| Owner | Own public/private repository reads | Create/update metadata; branches/default; owner merge; start/cancel checks; PAT-authenticated Git push |
| Other user on private repository | API view denied as 404; not exposed via list/other endpoints | No write |
| Git client with PAT | Public clone/fetch anonymous; owner active PAT required for private clone/fetch | Valid owner PAT required for receive-pack, not just a logged-in browser |

RepositoryPolicy provides view, viewAny/create/update/write. Authenticated repository listing scopes to actor-owned repositories. PR and run item lookups are scoped to repository; comment lookups use scoped pull ID. The URL's numeric pull identifier is a database key; human-facing PR number is separately unique within repository. Client flags such as can_merge or isOwner are presentation hints, not authority. Invalid/revoked PAT, mismatch between credential username and token owner, and absent required Basic credentials fail independently of browser session.

## REST interface inventory

Prefix `/api/v1`; `R=/repositories/{repository}`. All browser mutations are web middleware/CSRF protected; auth middleware applies to authenticated operations. Public read policies still run on direct IDs. Return shape is endpoint-specific rather than one fabricated universal envelope.

| Endpoint | Contract and boundary |
|---|---|
| GET /health/readiness | Outside session middleware; safe dependency checks; 200 ready or 503 unavailable |
| GET /auth/csrf-token | Returns csrf_token from session |
| POST /auth/register, /auth/login | Validated inputs; message/user; register 201 |
| GET /auth/me; POST /auth/logout | Authenticated current user; invalidates session |
| GET/POST /repositories | Paginated owner list (20 per page); authenticated create. Name normalized lowercase, 1–100, alphanumeric/period/underscore/hyphen, no '..'; unique per owner; visibility public/private default private |
| GET/PATCH R | View policy for read; owner update name/visibility; name unique per owner excluding record |
| GET R/branches | Native branches and default_branch |
| GET R/tags | Native tags; page 1–1000, limit 1–100, default 30 |
| GET R/commits | branch or native default; page 1–1000, limit 1–100 default 50; data, branch/page/has_more |
| GET R/commits/{commit} | Validated commit identifier; Git-native metadata/change |
| GET R/tree, /blob, /pdf | branch and path validated; branch ≤255, path ≤4096; bounded content / safe binary response |
| POST R/branches; PATCH R/default-branch | Owner only; name/source branch ≤255, Git ref validation, existing branch checks |
| GET/POST R/pulls | Visibility-scoped list, status open/closed/merged/all, page 1–1000, 20 per page; authenticated reader creates title ≤200, description ≤20000, distinct same-repo branches |
| GET/PATCH R/pulls/{pull} | View detail/comparison, flags; author or owner may close/reopen; merged/merging cannot be updated |
| POST R/pulls/{pull}/merge | Owner-only; expected_base and expected_head validated hexadecimal 40–64 chars, exact current hashes |
| GET/POST R/pulls/{pull}/comments | View list (30/page); authenticated visible reader creates body ≤10000 |
| GET/POST R/actions | View list (20/page); owner queues validated branch, one queued/running per repo |
| GET R/actions/{run}; POST R/actions/{run}/cancel | Scoped details/log; owner cancel queued/in_progress only |
| GET/POST /personal-access-tokens; DELETE /personal-access-tokens/{token} | Own list/create/revoke; name 1–100; plaintext creation once, revoked timestamp |
| Git protocol (outside /api/v1) | GET /{username}/{repository}.git/info/refs?service=git-upload-pack or git-receive-pack; POST .../git-upload-pack or .../git-receive-pack |

Browser error mapping includes 401 missing session, 403 forbidden mutation, 404 concealed private/missing or mismatched nested object, 419 CSRF, 422 invalid input, 409 empty repository or conflicting/stale workflow, 413 oversized blob, 415 unsupported binary, 429 throttle and controlled storage/unavailability 503 where controller defines it. Unhandled browser operations are not represented as a successful response. Empty Git repository is distinguished by `error=empty_repository`; do not render as permission denied.

## Physical data model and relational invariants

PostgreSQL migration inventory (source-defined; no live schema inspection). All listed business tables have generated numeric PKs. Timestamps on repository/token/workflow records are timezone-aware.

| Table | Persisted fields and constraints |
|---|---|
| users | id; name; unique username varchar(39) added by migration; unique email; password hash, remember_token, nullable email_verified_at and timestamps |
| repositories | owner_id FK users restrict-delete; name varchar(100), visibility varchar(16) default private; unique(owner_id,name), owner/visibility indexes; PostgreSQL CHECK public/private |
| personal_access_tokens | user_id FK users cascade; name varchar(100), unique token_identifier varchar(32), token_hash CHAR(64), revoked_at nullable; index(user_id,revoked_at) |
| pull_requests | repository_id FK cascade, author_id FK users restrict; number, title varchar(200), description nullable, base/head branch varchar(255), status default open, merge_commit/merge_base/merge_head nullable varchar(64), merged_at nullable; unique(repository_id,number), index(repository_id,status) |
| pull_request_comments | pull_request_id FK cascade, author_id FK users restrict, body text and timestamps |
| repository_action_runs | repository_id FK cascade, actor_id FK users restrict, branch varchar(255), commit varchar(64), status default queued, optional JSON steps/log, started_at/finished_at; index(repository_id,created_at) |

Framework migrations add password_reset_tokens, sessions, cache/cache_locks, jobs/job_batches and failed_jobs. Their existence does not imply a reset UI or deployed services. User and repository deletion routes are not implemented in the current API; FK deletion semantics are physical schema behavior, not exposed product promises. No SQL branch/default-branch/blob/commit-content duplication exists. Branch names and commit hashes in workflow records describe review/run history; Git-native refs/objects remain authoritative.

[Historical V1 database schema design](Diagrams/05-database-schema-design.svg)

[Editable PlantUML](Diagrams/05-database-schema-design.puml) · [Full SVG](Diagrams/05-database-schema-design.svg). Interpret older design views against the current migration above, including the additive PR/comment/Actions tables.

![Current physical core persistence ERD](Diagrams/current-physical-core-erd-dark.svg)

*Actual six core relational tables, migration-derived PK/FK/UK/indexes. Native Git objects and utility stores are separate.* [Editable PlantUML source](Diagrams/current-physical-core-erd-dark.puml).

## Repository initialization and managed storage

RepositoryController creates metadata and resolves a new storage directory in a database transaction; initialization uses bare Git with configured initial branch (default main). Failure rolls back metadata; guarded cleanup only applies to a safely resolved newly created path, not an unexpected pre-existing directory. Physical path is `<absolute-root>/repositories/<repository-id>.git`. Storage service validates lexical and canonical containment, rejects unsafe symlinks and validates bare repository structure/Git state. Only the numeric repository ID selects this path. Logical namespace (lowercase username and repository name) is a SQL lookup key.

Existing missing/corrupt storage is a controlled failure, not a recreation trigger. Rename/visibility changes modify metadata only and preserve ID-based storage. Restore must pair metadata and Git storage; no automatic adoption of orphan directories.

![Repository storage creation flow](Diagrams/08-repository-storage-design.svg)

*Earlier design-level sequence: compare current code and cleanup/containment boundaries in surrounding section.* [Editable PlantUML source](Diagrams/08-repository-storage-design.puml).

## Git Smart HTTP and process execution

GET info/refs accepts only upload-pack/receive-pack service; corresponding read or write authorization precedes advertisement. Smart HTTP sends Git packet-line advertisement and service-specific MIME headers. POST RPC validates exact service-specific request content type, streams/counts body to a temporary resource with default 104,857,600-byte limit, invokes allowlisted service with --stateless-rpc and returns raw protocol bytes. Invalid service/content, oversized payload, missing PAT or forbidden owner are errors, never shell interpolation or generic successful JSON.

PAT format uses prefix gitforge_pat, 16 random identifier bytes (32 hex) and 32 secret bytes (64 hex). Complete token is hashed with SHA-256, stored with identifier and revoked_at; active lookup checks identifier and digest via hash_equals, then matches username to owning user. Token plaintext is never persisted and is returned only at issuance. Revocation is idempotent and only affects the token owned by requester.

GitCommandRunner uses Symfony Process with configured binary plus structured argument array, disables interactive prompting/system Git config and applies configured 30-second default timeout. runRaw preserves bytes; run trims textual output; output streams used for larger bounded reads. It logs logical operation and outcome, not args, payload or Git output.

![Formal UML Smart HTTP discovery and stateless RPC](Diagrams/Architecture/sequence-uml.svg)

*Source-backed supported operations, policy check for each request and native Git boundaries.* [Editable PlantUML source](Diagrams/Architecture/sequence-uml.puml).

## Repository browsing and file response design

BrowserService resolves Git-native branch/commit and normalized path under virtual tree, not arbitrary disk path. Tree entries distinguish directories/files/submodule commits. Text blob size defaults 1 MiB; binary unsupported returns 415. PDF is a dedicated endpoint, reads a bounded temporary file (default 100 MiB), confirms expected size and PDF signature and returns inline application/pdf with nosniff/private no-store; temporary file delete-after-send. Commit and tags use bounded pagination; absent default commit yields empty state. Client never trusts a displayed branch or file path to bypass authority.

## Pull request comparison and guarded merge transaction

Opening a PR requires comparable branches in one repository with new source commits. A repository-row lock serializes numbering and duplicate-open check; same branches or unrelated/no-new commits are rejected. Compare resolves both current hashes, finds merge base, produces bounded diff preview ≤256 KiB (safe UTF-8 conversion, no ext-diff/textconv) and commit count. It returns reviewed base/head identities and truncation flag.

1. Owner submits expected base/head; service acquires per-repository cache lock (120s lock, 5s block).
2. Reload/reconcile current PR. Open/merging only; verify live refs exactly match reviewed hashes and changes exist.
3. For an unapplied candidate prepare merge-tree and commit-tree with two parents, or reuse matching prepared record; conflict returns 409 and requires local resolution.
4. Conditional SQL update changes PR status to merging, saves proposed commit/base/head. Concurrent close/change must not be overwritten.
5. Native Git update-ref --stdin transaction verifies head ref and compares/replaces base against old hash in one transaction. Never force-push or merge unseen refs.
6. Mark durable record merged after confirmed ref update; if process interrupted, later reads check candidate ancestry to reconcile. On uncertain outcome verify base before retry; if confirmed not applied reset open/candidate fields and return conflict.

SQL and Git ref transactions are different authorities. Durable merging state plus reconciliation addresses the boundary; it is not distributed two-phase commit. No required Actions approval, fork, branch protection or arbitrary workflow execution is asserted.

![Current owner merge using exact reviewed refs](Diagrams/current-guarded-merge-sequence-dark.svg)

*Source-backed sequence includes stale/ref conflict and reconciliation rather than pretending SQL and Git share a transaction.* [Editable PlantUML source](Diagrams/current-guarded-merge-sequence-dark.puml).

## Built-in check queue and cancellation

RunAction pins actual selected branch commit, locks repository record, permits one queued/in_progress run per repository, stores queued record then dispatches RunRepositoryChecks after commit. Job uses gitforge-actions queue, one try and 60-second timeout; atomically claims queued → in_progress. Three fixed Git checks validate commit object, tree readability, fsck connectivity. Only approved native commands execute, not repository source/configured YAML. Steps/log are controlled; status updates are conditional on in_progress to preserve concurrent cancellation. Owner cancellation changes queued/running to cancelled; worker observes cancellation between checks and cannot overwrite it, but already executing Git process is not immediately killed. Worker failure/timeout marks queued/in_progress failure; absent worker leaves queued records. This is Git integrity evidence, not application CI or branch protection.

## Evidence and detailed sources

- [API routes](../../../backend/routes/api.php) · [Git routes](../../../backend/routes/git.php) · [Migrations](../../../backend/database/migrations/) · [Policy](../../../backend/app/Policies/RepositoryPolicy.php)
- [Storage](../../../backend/app/Services/Git/RepositoryStorageService.php) · [Workflow service](../../../backend/app/Services/Git/RepositoryWorkflowService.php) · [Queue job](../../../backend/app/Jobs/RunRepositoryChecks.php)
- [Database schema](Evidence/05-database-schema-design.md) · [API specification](Evidence/06-api-specification.md) · [Authorization matrix](Evidence/07-authorization-design-matrix.md) · [Current collaboration](../05-Implementation/Evidence/Features/repository-collaboration.md)

[Return to phase index](README.md)
