# Process and Data Models

**Baseline:** GitForge source main 0530e6febb0ce175be9d30b5b21aa65e87f945eb. Historical approved V1.0.0 requirements and release evidence retain their original scope; newer RE contracts describe implemented development additions. This revision is documentation, not release or production authorization.

## Logical data flow and hierarchy

A user establishes a session and requests metadata or Git browse endpoints; PAT and native Git client follow separate authenticated transport. Backend resolves repository identity/permission and validated ref/path under managed storage. PostgreSQL stores user/repository/PAT/workflow metadata; objects/refs/tree/commit/blob belong to native Git stores. React presents authorized data but cannot establish permission. External operating environment supplies versioned native Git/runtime/queue; no direct public filesystem exposure.

| Flow | Data boundary | Rejection/integrity |
| --- | --- | --- |
| Browser → auth | Session credentials/CSRF and current user identity | Invalid credentials, expired session, untrusted origin and CSRF rejected; no reusable token logging. |
| Browser → repository lifecycle | Owned name/visibility and ID-based bare-storage initialization | Validate unique owner/name and permissions; failed creation must not delete pre-existing store. |
| Browser → read Git state | Selected refs, tree, commit, tag, bounded blob/PDF | Owner/private or public/read; invalid/missing path and oversized/binary unsupported cases controlled. |
| Git client → Smart HTTP | Discovery, upload-pack or receive-pack with proper credential where needed | Read scope and owner write; valid structured commands and bounded streams. |
| PR API → merge workflow | Same repo branch pair, reviewed hashes, durable merging record | Conflicts/stale refs return rejection; atomic ref update verifies source/base; recoverable metadata reconciliation. |
| Owner → Actions queue | Pin commit, queue run state, bounded logs, cancellation | Only built-in checks; one active run; cancellation persists against concurrent completion. |
| Operator → recovery | Compatible PostgreSQL dump and Git archive, app keys/credentials protected separately | Pause/drain relevant writers, restore paired set, validate actual coherence; source rollback alone insufficient. |

[Historical V1 data-flow model](Diagrams/13-data-flow-analysis-001.svg) · [Historical evidence](Evidence/13-data-flow-analysis.md). Review the current logical DFD in this section for PR and check workflow boundaries.

![Current logical data flow (DFD)](Diagrams/current-data-flow-dark.svg)

*Source-backed read/write flow, relational metadata, native Git refs/objects, queue/check state.* [Editable PlantUML source](Diagrams/current-data-flow-dark.puml).

## Domain model and state constraints

User owns repositories and personal access tokens; repository has Git-native refs/objects, pull requests, comments and action runs. SQL metadata carries identity and workflow records, not Git blob contents. Repository ID remains stable on rename. Exact physical schema and migration constraints belong to LLD. Private visibility applies to nested content/logs and comparisons. A Git ref changed by push can invalidate reviewed merge; repository UI must refresh actual data.

[Historical V1 domain model](Diagrams/03-domain-analysis-001.svg) · [Historical domain evidence](Evidence/03-domain-analysis.md). The earlier model predates the current collaboration tables.

[Related engineering model](../04-System-Design/Diagrams/current-physical-core-erd-dark.svg) · [Canonical inline context](../04-System-Design/02-%28LLD%29-Low-Level-Design.md).

## Process and state models

Authentication and repository creation use validated input and actor authorization before persisting metadata/store. Git read/write discover native service, authorize, invoke structured command and return protocol-safe stream or controlled error. PR lifecycle includes open/closed/merging/merged; owner completes guarded merge only when reviewed heads unchanged. If ref update happened but SQL completion interrupted, reconciliation checks reachability before marking merged. Queue states distinguish queued/running/success/failure/cancel; cancelled run does not mean an already-running Git check was terminated. A worker absent leaves jobs queued.

![Persisted pull-request lifecycle and merge recovery](Diagrams/current-pull-request-state-dark.svg)

*Source-backed states and reconciliation; neither required CI gating nor unconditional merges are claimed.* [Editable PlantUML source](Diagrams/current-pull-request-state-dark.puml).

## Full historical business rules — 96

| ID | Title | Requirement or criterion (historical approved source) |
| --- | --- | --- |
| BR-001 | Unique User Identity | Each registered user shall have a unique persistent application identity. |
| BR-002 | Unique Email | A normalized email address used as a unique login identity shall not belong to more than one active user account. |
| BR-003 | Password Confidentiality | A user's plaintext password shall never be treated as persistent application data. |
| BR-004 | Authentication Required for Protected User Actions | Operations designated as authenticated-user actions shall require a valid authenticated identity. |
| BR-005 | Single Primary Owner | Each repository shall have exactly one primary owner in GitForge V1.0.0. |
| BR-006 | Repository Owner Must Exist | A repository owner shall reference an existing GitForge user. |
| BR-007 | Creator Becomes Owner | When an authenticated user creates a repository, that user shall become the repository owner. |
| BR-008 | Ownership Is Contextual | Repository ownership shall be evaluated per repository. <br> A user who owns one repository shall not automatically gain owner privileges over another repository. |
| BR-009 | No Organization Ownership | Repositories shall not be owned by organizations in V1.0.0. |
| BR-010 | No Team Ownership | Repositories shall not be owned by teams in V1.0.0. |
| BR-011 | Owner-Scoped Namespace | Repository names shall be unique within the repository owner's namespace. <br> Conceptually: <br> `owner/repository` <br> shall uniquely identify a repository. |
| BR-012 | Duplicate Repository Name Rejection | The same owner shall not have two repositories with the same normalized repository name. |
| BR-013 | Repository Name Required | Every repository shall have a non-empty logical name. |
| BR-014 | Repository Name Validation | Repository names shall satisfy the approved V1.0.0 repository naming policy before persistence or filesystem creation. |
| BR-015 | Repository Name Must Be Safe for Storage Resolution | A repository name shall not contain values that can cause resolution outside the configured repository storage namespace. |
| BR-016 | Reserved Path Components Prohibited | Repository names shall not use path traversal or equivalent reserved path components. <br> Examples include: <br> `. .. ../repo ..\\repo` <br> or equivalent encoded forms. |
| BR-017 | Supported Visibility Values | V1.0.0 shall support exactly the following repository visibility values unless scope is formally changed: <br> `public private` |
| BR-018 | Public Repository Meaning | A public repository may be read by actors permitted under the relevant public-access interface policy. <br> Public visibility shall never imply write permission. |
| BR-019 | Private Repository Meaning | A private repository shall be accessible only to authenticated actors explicitly authorized for that repository. |
| BR-020 | Owner Private Access | The owner of a private repository shall be authorized to access that repository after successful authentication. |
| BR-021 | Visibility Enforcement Is Server-Side | Repository visibility shall be enforced by server-side authorization logic. <br> Client-side UI state shall not determine repository access. |
| BR-022 | Public Read Policy | Public repositories may permit unauthenticated read operations only where the relevant interface explicitly supports anonymous access. |
| BR-023 | Private Read Policy | Private repository read operations shall require authenticated and authorized access. |
| BR-024 | Read Authorization Before Repository Exposure | Protected repository content shall not be returned before repository access authorization succeeds. |
| BR-025 | Git Read Authorization | Git clone and fetch operations shall obey the same repository visibility and authorization policy as equivalent repository read access. |
| BR-026 | Authentication Required for Write | Every repository write operation shall require authentication. |
| BR-027 | Anonymous Write Prohibited | Unauthenticated actors shall never be allowed to modify a hosted repository. |
| BR-028 | Owner Write Permission | A repository owner shall have repository write permission for the owned repository when using a valid supported credential. |
| BR-029 | Non-Owner Write Prohibited by Default | A non-owner shall not have repository write permission in V1.0.0 unless a later approved requirement explicitly introduces collaboration permissions. |
| BR-030 | Public Does Not Mean Writable | Public repository visibility shall not grant write permission. |
| BR-031 | Write Authorization Before Receive-Pack | Git receive-pack execution shall not begin until repository write authorization succeeds. |
| BR-032 | Authentication Required for Repository Creation | Only an authenticated user may create a repository. |
| BR-033 | Repository Metadata and Git Repository Must Correspond | A successfully created application repository shall correspond to a successfully initialized physical Git repository. |
| BR-034 | No Partial Success Reporting | Repository creation shall not be reported as successful if required metadata persistence or physical repository initialization fails. |
| BR-035 | Repository Creation Uses Controlled Storage | Physical repository creation shall occur only within the configured repository storage root. |
| BR-036 | Configured Repository Root | All GitForge-managed repositories shall exist below the configured repository storage root. |
| BR-037 | No Arbitrary Filesystem Access | Repository identifiers shall not permit clients to select arbitrary filesystem locations. |
| BR-038 | Repository Path Derived by Application | Physical repository paths shall be derived through controlled application logic. |
| BR-039 | GitForge Metadata Is Not Git History | Application metadata such as repository owner and visibility shall remain conceptually separate from Git-native commit and object data. |
| BR-040 | Git Is Authoritative for Git History | Commit history, branches, tags, trees, and blobs shall primarily be derived from the physical Git repository. |
| BR-041 | Token Has One Owner | Each Personal Access Token shall belong to exactly one GitForge user. |
| BR-042 | Token Owner Must Exist | A Personal Access Token shall not reference a nonexistent user. |
| BR-043 | Token Creation Requires Authentication | Only an authenticated user may create a Personal Access Token. |
| BR-044 | Token Secret Is Sensitive | The plaintext Personal Access Token secret shall be treated as reusable authentication material. |
| BR-045 | Token Secret Storage Prohibited | The original plaintext token secret shall not be persistently stored after creation. |
| BR-046 | Token Authentication Resolves to User | A valid Personal Access Token shall resolve to the user who owns that token before repository authorization is evaluated. |
| BR-047 | Revoked Token Invalid | A revoked Personal Access Token shall not authenticate subsequent requests. |
| BR-048 | Invalid Token Has No Identity | An invalid Personal Access Token shall not resolve to an authenticated user. |
| BR-049 | Token Management Is Owner-Only | A user shall manage only Personal Access Tokens owned by that user. |
| BR-050 | Token Scope Cannot Increase Repository Authority | If token scopes are introduced, a token shall not grant repository permissions that the owning user does not otherwise possess. |
| BR-051 | Authentication and Authorization Are Separate | Successful authentication establishes identity. <br> It does not automatically authorize every protected action. |
| BR-052 | Authorization Uses Current Context | Authorization shall consider the current: • actor; • repository; • repository visibility; • repository ownership; • requested operation; • credential state; • token scope where applicable. |
| BR-053 | Authorization Must Precede Protected Action | A protected operation shall not execute before the applicable authorization decision succeeds. |
| BR-054 | UI State Is Not Authorization | Hidden links, disabled buttons, or undisplayed controls shall not be considered sufficient authorization controls. |
| BR-055 | Private Repository Identifier Is Not Authorization | Knowledge of a private repository identifier or URL shall not grant access to that repository. |
| BR-056 | Supported Git Transport | V1.0.0 shall use Git Smart HTTP as the supported remote Git transport. |
| BR-057 | SSH Out of Scope | SSH-based Git transport shall not be required by V1.0.0. |
| BR-058 | Read Service | `git-upload-pack` shall be used only for supported read operations. |
| BR-059 | Write Service | `git-receive-pack` shall be used only for supported write operations. |
| BR-060 | Git Service Must Match Requested Operation | GitForge shall not execute a write-capable Git service for a request authorized only for read access. |
| BR-061 | Repository Authorization Applies to Git Clients | A Git Client shall not bypass ordinary repository access policy. |
| BR-062 | Approved Commands Only | GitForge shall execute only approved Git commands needed by V1.0.0. |
| BR-063 | No Arbitrary Shell Execution | Client-controlled values shall not enable arbitrary shell command execution. |
| BR-064 | Repository Must Be Authorized Before Process Binding | The target repository shall be resolved and authorized before being supplied to the Git process. |
| BR-065 | Process Failure Is Not Success | A failed Git service process shall not be reported as a successful Git operation. |
| BR-066 | External Input Is Untrusted | Input received from browsers, Git clients, URLs, request bodies, and query parameters shall be treated as untrusted. |
| BR-067 | Validation Before Persistence | Persistent application data shall satisfy applicable validation rules before normal persistence. |
| BR-068 | Validation Before Filesystem Resolution | Repository identifiers shall be validated before filesystem path resolution. |
| BR-069 | Validation Before Git Execution | Values used to select a repository or Git operation shall be validated before Git process execution. |
| BR-070 | Unsupported Visibility Rejected | Repository visibility values other than those approved for V1.0.0 shall be rejected. |
| BR-071 | Repository Owner Referential Integrity | A repository shall not persist with an invalid owner relationship. |
| BR-072 | Token Owner Referential Integrity | A Personal Access Token shall not persist with an invalid owner relationship. |
| BR-073 | Repository Namespace Integrity | Repository namespace uniqueness shall be enforced persistently, not only through user-interface validation. |
| BR-074 | User Identity Integrity | User identity uniqueness constraints shall be protected at the persistence layer where practical. |
| BR-075 | Application and Physical Repository Consistency | Operations affecting both application metadata and physical repository state shall use a defined consistency strategy. |
| BR-076 | Owner Controls Repository Settings | Only the repository owner may modify owner-controlled repository settings in V1.0.0. |
| BR-077 | Visibility Change Is Owner-Controlled | If visibility updates are supported, only the repository owner may change repository visibility. |
| BR-078 | Repository Deletion Is Owner-Controlled | If repository deletion is included in V1.0.0, only the repository owner may initiate ordinary repository deletion. |
| BR-079 | Destructive Repository Action Requires Confirmation | A destructive repository deletion workflow exposed through the web interface shall require explicit confirmation before execution. |
| BR-080 | Repository Deletion Must Define Metadata and Storage Behavior | Repository deletion shall not leave deletion behavior between PostgreSQL metadata and physical Git storage undefined. |
| BR-081 | Browser Access Follows Repository Authorization | Repository browser access shall use the same repository access policy as other protected repository read operations. |
| BR-082 | Revision Must Resolve | Repository browsing operations requiring a revision shall use a valid resolvable Git revision. |
| BR-083 | Repository Content Is Untrusted | Repository file content shall not automatically be treated as trusted application HTML or executable application code. |
| BR-084 | Binary Data Need Not Be Rendered as Text | Unsupported binary repository content shall not be required to render as ordinary text. |
| BR-085 | Plaintext Credentials Must Not Be Logged | GitForge shall not intentionally log plaintext passwords or plaintext Personal Access Token secrets. |
| BR-086 | Logs May Contain Operational Context | Logs may contain non-secret identifiers required for diagnosis, such as: • user identifier; • repository identifier; • operation; • failure category. |
| BR-087 | Security Logging Must Preserve Confidentiality | Security-related logging shall not defeat credential confidentiality. |
| BR-088 | Secrets Outside Source Control | Deployment secrets shall not be committed to the source repository. |
| BR-089 | Environment-Specific Configuration | Environment-specific service locations and credentials shall be externally configurable. |
| BR-090 | Repository Root Is Configuration | The physical repository storage root shall be deployment configuration, not a user-controlled value. |
| BR-091 | V1.0.0 Scope Is Authoritative | Capabilities outside the approved V1.0.0 scope shall not be treated as implicit requirements. |
| BR-092 | No Collaboration Permission Model | V1.0.0 shall not assume collaborator, team, or organization permission models unless scope is formally changed. |
| BR-093 | No Pull Request Domain | Pull-request and merge-request workflows are outside V1.0.0. |
| BR-094 | No Issue-Tracking Domain | Issue tracking is outside V1.0.0. |
| BR-095 | No CI/CD Domain | Built-in CI/CD pipeline functionality is outside V1.0.0. |
| BR-096 | No Billing Domain | Billing and subscription management are outside V1.0.0. |

## Full historical authorization rules — 60

| ID | Title | Requirement or criterion (historical approved source) |
| --- | --- | --- |
| AR-001 | Server-Side Authorization | GitForge shall evaluate protected authorization decisions on the server before executing the protected operation. |
| AR-002 | Authentication Does Not Imply Global Access | An authenticated user shall not automatically gain access to every repository or protected resource. |
| AR-003 | Ownership Is Repository-Specific | Repository ownership shall be evaluated against the specific target repository. |
| AR-004 | UI Independence | Authorization shall remain effective even when a protected endpoint is invoked directly without using the normal web interface. |
| AR-005 | Unauthorized Operation Denial | When authorization conditions are not satisfied, GitForge shall deny the protected operation. |
| AR-006 | Registration Access | A Visitor shall be permitted to access the account registration workflow. |
| AR-007 | Login Access | A Visitor shall be permitted to access the login workflow. |
| AR-008 | Logout Access | Only an authenticated session shall meaningfully perform logout. |
| AR-009 | Current User Context | Authenticated user-specific functionality shall operate against the current authenticated user identity unless an approved requirement explicitly permits another target. |
| AR-010 | Repository Creation Requires Authentication | Only an authenticated user shall be permitted to create a repository. |
| AR-011 | Creator Ownership | The authenticated user creating a repository shall become the repository owner. |
| AR-012 | Ownership Assignment Protection | A normal repository creation request shall not permit the client to arbitrarily assign another user as repository owner. |
| AR-013 | Public Repository Read | A public repository may permit unauthenticated read access only for operations explicitly classified as public-readable. |
| AR-014 | Public Repository Authenticated Read | An authenticated user shall be permitted to read public repository information that is classified as publicly accessible. |
| AR-015 | Private Repository Owner Read | A repository owner shall be permitted to read the owner's private repository after successful authentication. |
| AR-016 | Private Repository Visitor Denial | A Visitor shall not be permitted to access protected private repository information. |
| AR-017 | Private Repository Non-Owner Denial | Under the default V1.0.0 ownership model, an authenticated non-owner shall not be permitted to access a private repository unless a later approved requirement explicitly grants such access. |
| AR-018 | Repository Identifier Insufficient | Knowledge of a repository URL, identifier, owner name, or repository name shall not itself grant private repository access. |
| AR-019 | Write Requires Authentication | Every repository write operation shall require valid authentication. |
| AR-020 | Owner Write Permission | The repository owner shall be permitted to perform supported write operations against the owned repository when using a valid supported credential. |
| AR-021 | Anonymous Write Denial | An unauthenticated actor shall never be permitted to modify a hosted Git repository. |
| AR-022 | Non-Owner Write Denial | Under the default V1.0.0 model, an authenticated non-owner shall not be permitted to modify another user's repository. |
| AR-023 | Public Visibility Does Not Grant Write | A public repository shall remain protected from unauthorized write operations. |
| AR-024 | Write Authorization Before Git Execution | GitForge shall complete write authorization before executing `git-receive-pack`. |
| AR-025 | Owner Repository Settings | Only the repository owner shall be permitted to modify owner-controlled repository settings. |
| AR-026 | Visibility Change | Only the repository owner shall be permitted to change repository visibility. |
| AR-027 | Repository Deletion | If repository deletion is included in V1.0.0, only the repository owner shall be permitted to initiate ordinary repository deletion. |
| AR-028 | Repository Rename | If repository rename is included in V1.0.0, only the repository owner shall be permitted to rename the repository. |
| AR-029 | Repository Browser Read Policy | Repository browser access shall follow repository read authorization. |
| AR-030 | Branch Listing Authorization | A branch list shall be returned only when the requesting actor has repository read permission. |
| AR-031 | Commit History Authorization | Commit history shall be returned only when the requesting actor has repository read permission. |
| AR-032 | Commit Detail Authorization | Commit information shall be returned only when the requesting actor has repository read permission. |
| AR-033 | Tree Browsing Authorization | Repository tree data shall be returned only when the requesting actor has repository read permission. |
| AR-034 | File Content Authorization | Repository file content shall be returned only when the requesting actor has repository read permission. |
| AR-035 | Token Creation Requires Authentication | Only an authenticated user shall be permitted to create a Personal Access Token. |
| AR-036 | Token Ownership | A newly created Personal Access Token shall belong to the authenticated user who created it. |
| AR-037 | Token Listing | A user shall be permitted to view only Personal Access Token metadata that belongs to that user. |
| AR-038 | Token Revocation | A user shall be permitted to revoke only Personal Access Tokens owned by that user. |
| AR-039 | Other User Token Denial | A user shall not be permitted to view sensitive token-management information for or manage another user's Personal Access Tokens. |
| AR-040 | Valid Token Identity Resolution | A valid active Personal Access Token shall resolve to its owning GitForge user. |
| AR-041 | Invalid Token Denial | An invalid Personal Access Token shall establish no authenticated identity. |
| AR-042 | Revoked Token Denial | A revoked Personal Access Token shall establish no authenticated identity. |
| AR-043 | Token Scope Restriction | If token scopes are implemented, the token scope may restrict the operations available to the authenticated user. |
| AR-044 | Token Scope Cannot Elevate User Authority | A Personal Access Token shall not grant repository access that its owning user does not otherwise possess. |
| AR-045 | Public Anonymous Clone | If anonymous public Git access is enabled, an anonymous Git Client shall be permitted to perform supported read operations against a public repository. |
| AR-046 | Private Clone Authentication | A private repository clone or fetch shall require valid authentication. |
| AR-047 | Private Clone Owner Authorization | A Git Client authenticated as the repository owner shall be permitted to clone or fetch the owner's private repository. |
| AR-048 | Private Clone Non-Owner Denial | Under the default V1.0.0 model, a Git Client authenticated as a non-owner shall not be permitted to clone or fetch another user's private repository. |
| AR-049 | Upload-Pack Authorization | `git-upload-pack` shall execute only after repository read authorization succeeds. |
| AR-050 | Receive-Pack Authentication | A request for `git-receive-pack` shall require valid authentication. |
| AR-051 | Owner Push | A Git Client authenticated as the repository owner shall be permitted to push to the owned repository when all applicable credential conditions are satisfied. |
| AR-052 | Anonymous Push Denial | An anonymous Git Client shall not be permitted to push. |
| AR-053 | Non-Owner Push Denial | Under the default V1.0.0 model, a Git Client authenticated as a non-owner shall not be permitted to push to another user's repository. |
| AR-054 | Public Repository Push Protection | Public repository visibility shall not alter write authorization. |
| AR-055 | Receive-Pack Authorization | `git-receive-pack` shall execute only after repository write authorization succeeds. |
| AR-056 | No Protected Side Effects | A denied authorization decision shall not execute the protected state-changing operation. |
| AR-057 | No Git Write Process on Denial | When write authorization fails, GitForge shall not execute authorized `git-receive-pack` processing against the repository. |
| AR-058 | No Private Data Exposure | When private repository read authorization fails, protected repository content shall not be returned. |
| AR-059 | Safe Failure Response | Authorization failure responses shall avoid exposing reusable credentials or sensitive internal implementation details. |
| AR-060 | Authorization Logging | Security-relevant authorization failures may be logged using non-secret contextual information. |

## Data classification and lifecycle

| Class | Examples | Handling |
| --- | --- | --- |
| Secrets | Passwords, token secrets, application key, database credentials | Non-reversible credential storage where applicable; preserve protected environment secrets; do not log or document secret values |
| Account metadata | Account identifiers and contact/profile data | Restrict access to intended authenticated flows; include in operator privacy review |
| Repository/workflow data | Code, Git author metadata, branches/tags, requests/comments, check results | Apply public/private repository permissions and nested resource scoping |
| Operational data | Health, correlation logs, queue/session records | Controlled diagnostics and configured operational access |
| Recovery sets | Database dump plus Git archive | Coordinated capture, restricted storage, verification, and controlled restore |

RE-D01: retention periods and log rotation require operator decision; RE-D02: coordinated compatible recovery sets; RE-D03: revoked token cannot authenticate; RE-D04: repository/workflow data remains visibility-scoped. Git history can retain committed data after working-tree deletion. Repository deletion, account erasure, automated purge and production backup erasure not asserted as implemented. Do not expose private source or credentials in logs, examples, screenshots or artifacts.

## Evidence and detailed sources

- [Domain analysis](Evidence/03-domain-analysis.md)
- [Data flows](Evidence/13-data-flow-analysis.md)
- [State analysis](Evidence/14-state-analysis.md)
- [Sequence models](Evidence/17-analysis-sequence-models.md)
- [Activity models](Evidence/18-analysis-activity-models.md)
- [Database design](../04-System-Design/Evidence/05-database-schema-design.md)





[Return to phase index](README.md)
