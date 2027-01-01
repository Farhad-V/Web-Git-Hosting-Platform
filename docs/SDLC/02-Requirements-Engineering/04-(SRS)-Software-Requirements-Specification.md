# Software Requirements Specification

**Baseline:** GitForge source main 0530e6febb0ce175be9d30b5b21aa65e87f945eb. Historical approved V1.0.0 requirements and release evidence retain their original scope; newer RE contracts describe implemented development additions. This revision is documentation, not release or production authorization.

## Specification boundary and terms

The original V1 approved record contains 390 primary requirements: FR 98, NFR 98, DR 94 and IR 100. Its BR and AR rules and use cases supplement them. The 2026-08-17 scope includes conditional/deferred ideas (e.g. deletion/rename and additional UI operations); the historical statements are preserved rather than rewritten as current implemented claims. Current RE contracts describe V2 merged application functionality. No new IDs, priorities or approval dates invented. Historic priorities are explicitly preserved in the RTM and owning prioritization source.

## Current functional behavior contract

| ID | Required behavior | Context |
| --- | --- | --- |
| RE-F01 | Register, authenticate, retrieve identity, and end a session | Released baseline |
| RE-F02 | Create/list owned repositories and manage visibility | Released baseline |
| RE-F03 | Issue, list, and revoke personal access tokens; show a new secret once | Released baseline |
| RE-F04 | Clone/fetch/push through real Git Smart HTTP with repository policies | Released baseline |
| RE-F05 | Browse Git branches, commits, directories, and supported text content | Released baseline |
| RE-F06 | Rename without changing repository identity or physical storage | Merged development; client URLs need updating |
| RE-F07 | Browse tags, commit detail, expandable files, and supported PDFs | Merged development; previews are bounded |
| RE-F08 | Create a branch from an existing branch and select the default | Merged development; owner-only mutations |
| RE-F09 | Open/read/discuss/close/reopen same-repository pull requests according to policy | Merged development |
| RE-F10 | Owner merge reviewed branch hashes; reject conflicts or stale refs and reconcile prepared merges | Merged development |
| RE-F11 | Owner queue/cancel built-in checks and read permitted run history/results | Merged development; dedicated worker required |
| RE-F12 | Persist light/dark preference and expose readable responsive navigation | Merged development |

## Current quality contract

| ID | Quality requirement | Verification |
| --- | --- | --- |
| RE-N01 | Preserve metadata and managed Git data across normal operations and controlled failure paths | Storage/compensation tests and coordinated recovery review |
| RE-N02 | Bound transport/preview inputs and subprocess execution | Stream/size/time-limit tests; inspect configuration |
| RE-N03 | Make concurrent merge decisions against reviewed refs | Hash, atomic-ref, concurrent-close, and recovery checks |
| RE-N04 | Provide readable light/dark surfaces, keyboard focus, responsive layout, and reduced-motion/fallback behavior | Frontend tests/build plus browser/accessibility scenarios |
| RE-N05 | Expose controlled health and diagnostic information without leaking credentials | Readiness and observability/security tests |
| RE-N06 | Keep delivery reproducible through lockfiles, migrations, CI, and documented runtime | Build/audit/deployment gates |
| RE-N07 | Separate historical evidence from current candidate validation | Exact commit/environment and skipped checks recorded |

## Current integration contract

| ID | Boundary | Requirement |
| --- | --- | --- |
| RE-I01 | Browser/API | Use versioned APIs, session authentication, CSRF-protected mutations, and controlled errors |
| RE-I02 | Git client/transport | Honor Smart HTTP discovery/read/write protocol with token authentication and repository authorization |
| RE-I03 | Backend/Git | Use structured process arguments, validated refs/paths, bounded input, and controlled timeouts |
| RE-I04 | Metadata/Git storage | Keep ID-based managed storage separate from names; coordinate backup/recovery across both stores |
| RE-I05 | Actions/queue | Dispatch to gitforge-actions, retain run state/results, and preserve cancellation against concurrent completion |
| RE-I06 | Development/production | Local frontend 5173 proxies API to backend 8000; production uses appropriate public origins and runtime profiles |
| RE-I07 | Engineering/GitHub | Preserve source, review, CI, and version identity; hosted GitForge repositories are distinct from this engineering repository |

## Current security and privacy contract

| ID | Requirement | Evidence |
| --- | --- | --- |
| RE-S01 | Enforce repository permissions server-side and conceal private data from unauthorized callers | API/policy/security tests |
| RE-S02 | Require owner authority for repository settings, push, branches/default changes, merge, and Actions mutations | Owner/non-owner and anonymous cases |
| RE-S03 | Protect session mutations with CSRF and apply throttling | Middleware and request tests |
| RE-S04 | Persist non-reversible token hashes, reject revoked/invalid credentials, and avoid logging secrets | Token and credential-safe logging tests |
| RE-S05 | Validate paths, refs, nested resource ownership, process arguments, and input limits | Traversal/injection/scoping/boundary tests |
| RE-S06 | Keep Git storage outside public roots and use appropriate TLS/least privilege in production | Deployment/security review |
| RE-S07 | Limit collection/exposure to required metadata and respect repository visibility in previews/workflows | Serialization/policy and privacy review |

## Current acceptance criteria

| Requirement | Observable acceptance criteria |
| --- | --- |
| RE-F01 / RE-S03 | Valid sign-in returns identity/session; invalid input and credentials produce controlled errors; logout ends authorized session use |
| RE-F02 / RE-S01 | Owner creates valid storage/metadata; visibility gates reads; failed initialization does not delete pre-existing storage |
| RE-F03 / RE-S04 | New token secret is shown once; persisted credentials are hashed; invalid/revoked token cannot authenticate |
| RE-F04 / RE-N02 | Real Git clone/fetch/push transfers expected history; unauthorized writes fail; limits/timeouts produce controlled failures |
| RE-F05 / RE-F07 | Selected refs/paths match Git content; invalid/missing/oversized/binary content is controlled; supported PDF download fallback is available |
| RE-F06 | Rename retains ID and physical Git data; updated clone URL is shown and old-name redirect is not implied |
| RE-F08 | Owner creates from valid source and selects an existing default; existing refs are not overwritten |
| RE-F09 | Requests/comments are repository-scoped; permitted author/owner transitions follow policy; unauthorized private data is concealed |
| RE-F10 / RE-N03 | Reviewed hashes are checked; stale/conflicting merge is rejected; successful refs/state agree; prepared merge recovery preserves user refs |
| RE-F11 / RE-I05 | Checks pin a committed revision, report controlled results under a worker, and retain cancellation against concurrent completion |
| RE-F12 / RE-N04 | Theme persists, navigation remains keyboard usable, and narrow layouts/fallback styles are reviewed on the candidate |
| RE-I04 / RE-D02 | Backup/restore evidence uses a coordinated metadata/Git recovery set and documented writer pause/drain |

The acceptance outcomes describe intended observations rather than declarations of fresh test success. A repository owner, public visitor, valid signed-in participant, unauthorized/removed credential and Git client are separately considered. Required stale/ref conflicts, subprocess bounds, failure recovery, queue interruption and permission rejection remain relevant.

## Historical functional requirements — all 98

| ID | Title | Requirement or criterion (historical approved source) |
| --- | --- | --- |
| FR-001 | User Registration | The system shall allow a Visitor to create a user account by submitting the required registration information. <br> **Acceptance intent:** <br> A valid registration request shall result in creation of a new user account. |
| FR-002 | Registration Input Validation | The system shall validate registration input before creating a user account. <br> Validation shall include at least: • required fields; • valid email format; • password requirements; • duplicate email detection. |
| FR-003 | Unique User Email | The system shall prevent creation of multiple user accounts using the same normalized email address where email uniqueness is required. |
| FR-004 | Secure Password Storage | The system shall store user passwords using a secure one-way password hashing mechanism. <br> The system shall not store plaintext passwords. |
| FR-005 | User Login | The system shall allow a registered user to authenticate using valid account credentials. |
| FR-006 | Invalid Login Rejection | The system shall reject authentication attempts when supplied credentials are invalid. |
| FR-007 | Authenticated Session Creation | The system shall establish an authenticated application session after successful web authentication. |
| FR-008 | User Logout | The system shall allow an authenticated user to terminate the current authenticated web session. |
| FR-009 | Protected Route Authentication | The system shall require authentication before permitting access to operations designated as authenticated-user operations. |
| FR-010 | Authenticated User Identity | The system shall make the authenticated user's identity available to authorized application operations. |
| FR-011 | User Repository Association | The system shall associate repositories created by an authenticated user with that user as repository owner. |
| FR-012 | User Token Association | The system shall associate each Personal Access Token with the user who created it. |
| FR-013 | Repository Creation | The system shall allow an authenticated user to create a Git repository. |
| FR-014 | Repository Name Requirement | The system shall require a repository name when creating a repository. |
| FR-015 | Repository Name Validation | The system shall validate repository names according to the repository naming rules defined for V1.0.0. |
| FR-016 | Repository Namespace Uniqueness | The system shall prevent creation of duplicate repository names within the same owner's repository namespace. |
| FR-017 | Repository Ownership Assignment | The system shall assign the authenticated creator as the owner of a newly created repository. |
| FR-018 | Repository Visibility Selection | The system shall allow repository visibility to be defined as either: <br> `public private` <br> for repositories created in V1.0.0. |
| FR-019 | Physical Repository Initialization | The system shall initialize the corresponding filesystem-backed Git repository when application repository creation succeeds. |
| FR-020 | Repository Creation Consistency | The system shall prevent a repository from being reported as successfully created if required application metadata or physical Git repository initialization fails. |
| FR-021 | Owned Repository Listing | The system shall allow an authenticated user to list repositories owned by that user. |
| FR-022 | Repository Metadata Retrieval | The system shall allow an authorized actor to retrieve supported metadata for an accessible repository. <br> Repository metadata may include: • repository name; • owner; • visibility; • creation timestamp; • update timestamp. |
| FR-023 | Repository Not Found Handling | The system shall return a defined not-found response when a requested repository does not exist. |
| FR-024 | Unauthorized Repository Concealment | The system shall not expose protected repository content to an actor that does not have permission to access it. |
| FR-025 | Public Repository Read Access | The system shall permit read access to a public repository according to the public-access rules defined for the relevant interface. |
| FR-026 | Private Repository Protection | The system shall restrict private repository access to authenticated and authorized users. |
| FR-027 | Repository Visibility Enforcement | The system shall enforce repository visibility rules independently of client-side user-interface controls. |
| FR-028 | Owner Access to Private Repository | The system shall allow a repository owner to access the owner's private repository after successful authentication. |
| FR-029 | Repository Browser Access | The system shall provide browser-based repository inspection for repositories accessible to the requesting user. |
| FR-030 | Branch Listing | The system shall allow an authorized user to retrieve the branches available in an accessible repository. |
| FR-031 | Commit Listing | The system shall allow an authorized user to retrieve commit history for an accessible repository. |
| FR-032 | Commit Detail | The system shall allow an authorized user to inspect supported metadata for a selected commit. <br> Commit metadata may include: • commit identifier; • author; • timestamp; • commit message; • parent commit identifiers. |
| FR-033 | Repository Tree Browsing | The system shall allow an authorized user to browse repository tree entries for a supported revision. |
| FR-034 | File Content Viewing | The system shall allow an authorized user to view supported text-file content from an accessible repository revision. |
| FR-035 | Invalid Repository Revision Handling | The system shall reject requests for repository revisions that do not exist or cannot be resolved. |
| FR-036 | Git Smart HTTP Support | The system shall expose Git-compatible Smart HTTP endpoints required for supported Git operations. |
| FR-037 | Repository Reference Discovery | The system shall support Git reference discovery for permitted repository read operations. |
| FR-038 | Upload-Pack Support | The system shall support controlled execution of Git upload-pack functionality for authorized repository read operations. |
| FR-039 | Public Repository Clone | The system shall allow a Git Client to clone a public repository without authentication when anonymous Git read access is enabled for public repositories. |
| FR-040 | Private Repository Clone Authentication | The system shall require valid authentication before allowing a Git Client to clone or fetch a private repository. |
| FR-041 | Private Repository Clone Authorization | The system shall deny clone or fetch access to a private repository when the authenticated identity is not authorized for that repository. |
| FR-042 | Git Fetch | The system shall allow an authorized Git Client to fetch supported repository updates. |
| FR-043 | Receive-Pack Discovery | The system shall expose receive-pack discovery only when the requesting identity is permitted to perform repository write operations. |
| FR-044 | Receive-Pack Execution | The system shall support controlled Git receive-pack execution for authorized repository push operations. |
| FR-045 | Push Authentication | The system shall require authentication before accepting a Git push operation. |
| FR-046 | Push Authorization | The system shall permit repository push operations only when the authenticated identity has write permission for the target repository. |
| FR-047 | Repository Owner Push | The system shall allow the repository owner to push to an owned repository when valid supported Git credentials are supplied. |
| FR-048 | Unauthorized Push Rejection | The system shall reject repository push operations when the authenticated identity lacks write permission. |
| FR-049 | Anonymous Push Rejection | The system shall reject all unauthenticated Git push attempts. |
| FR-050 | Personal Access Token Creation | The system shall allow an authenticated user to create a Personal Access Token. |
| FR-051 | Token Naming | The system shall allow the user to assign a descriptive name to a Personal Access Token. |
| FR-052 | Token Secret Generation | The system shall generate a cryptographically suitable token secret when a Personal Access Token is created. |
| FR-053 | Token Secret Display | The system shall expose the plaintext token secret only at the time and under the conditions explicitly allowed by the token-creation workflow. |
| FR-054 | Non-Reversible Token Storage | The system shall store Personal Access Token credentials in a form that does not require recovery of the original plaintext token. |
| FR-055 | Token Authentication | The system shall allow a supported Git request to authenticate using a valid Personal Access Token. |
| FR-056 | Token User Resolution | The system shall resolve a valid Personal Access Token to its associated application user before authorization is evaluated. |
| FR-057 | Invalid Token Rejection | The system shall reject authentication attempts using an invalid Personal Access Token. |
| FR-058 | Token Revocation | The system shall allow an authenticated user to revoke a Personal Access Token owned by that user. |
| FR-059 | Revoked Token Rejection | The system shall reject authentication attempts using a revoked Personal Access Token. |
| FR-060 | Token Ownership Protection | The system shall prevent a user from managing Personal Access Tokens belonging to another user. |
| FR-061 | Server-Side Authorization | The system shall perform authorization checks on the server before executing protected repository operations. |
| FR-062 | Repository Ownership Validation | The system shall validate repository ownership before executing owner-only operations. |
| FR-063 | Read Authorization | The system shall evaluate repository visibility and actor identity before granting protected repository read access. |
| FR-064 | Write Authorization | The system shall evaluate authenticated identity and repository write permission before granting repository write access. |
| FR-065 | Authorization Failure | The system shall reject a protected operation when authorization conditions are not satisfied. |
| FR-066 | UI-Independent Authorization | The system shall not rely solely on hiding or disabling user-interface controls to enforce authorization. |
| FR-067 | Controlled Repository Root | The system shall resolve physical repositories only within the configured GitForge repository storage root. |
| FR-068 | Safe Repository Path Resolution | The system shall prevent repository identifiers from resolving to filesystem paths outside the configured repository storage root. |
| FR-069 | Repository Existence Verification | The system shall verify the physical repository state before executing Git operations that depend on that repository. |
| FR-070 | Missing Physical Repository Handling | The system shall fail safely when application metadata references a physical Git repository that is unavailable or missing. |
| FR-071 | Approved Git Commands | The system shall execute only explicitly supported Git service operations required by V1.0.0. |
| FR-072 | Controlled Command Arguments | The system shall construct Git process arguments using controlled application values rather than unrestricted shell command strings derived from user input. |
| FR-073 | Git Process Repository Binding | The system shall bind Git service execution to the authorized target repository. |
| FR-074 | Git Process Failure Handling | The system shall detect Git process execution failures and return an appropriate failure response to the requesting client. |
| FR-075 | Request Validation | The system shall validate externally supplied application input before processing operations that depend on that input. |
| FR-076 | Repository Identifier Validation | The system shall validate repository identifiers before repository lookup or filesystem resolution. |
| FR-077 | Visibility Value Validation | The system shall reject unsupported repository visibility values. |
| FR-078 | Resource Ownership Input Protection | The system shall not allow a client to arbitrarily assign repository ownership to another user during normal repository creation. |
| FR-079 | Safe Error Responses | The system shall return failure responses without unnecessarily exposing sensitive implementation details. |
| FR-080 | Authentication Failure Response | The system shall return an appropriate authentication failure response when authentication is required but fails. |
| FR-081 | Authorization Failure Response | The system shall return an appropriate authorization failure response when an authenticated actor lacks required permission. |
| FR-082 | Validation Failure Response | The system shall provide a defined validation failure response when submitted application data is invalid. |
| FR-083 | Git Protocol Error Handling | The system shall return responses compatible with supported Git client behavior when Git Smart HTTP operations fail. |
| FR-084 | Repository Visibility Update | The system shall allow a repository owner to change the visibility of an owned repository between supported visibility values where this capability is enabled in V1.0.0. |
| FR-085 | Repository Update Authorization | The system shall prevent non-owners from changing owner-controlled repository settings. |
| FR-086 | Repository Deletion | The system shall allow a repository owner to delete an owned repository where repository deletion is included in the final V1.0.0 release scope. |
| FR-087 | Repository Deletion Confirmation | The system shall require an explicit confirmation step before destructive repository deletion through the web interface. |
| FR-088 | Repository Deletion Consistency | When repository deletion is performed, the system shall maintain consistency between application metadata and physical repository storage. |
| FR-089 | Registration Interface | The system shall provide a web interface through which a Visitor can submit registration information. |
| FR-090 | Login Interface | The system shall provide a web interface through which a registered user can submit authentication credentials. |
| FR-091 | Repository Creation Interface | The system shall provide an authenticated web interface for repository creation. |
| FR-092 | Repository Listing Interface | The system shall provide an authenticated interface for viewing repositories relevant to the current user. |
| FR-093 | Repository Detail Interface | The system shall provide a repository detail interface for an actor authorized to access the repository. |
| FR-094 | Repository Browser Interface | The system shall provide web navigation for supported repository browsing operations. |
| FR-095 | Personal Access Token Interface | The system shall provide an authenticated interface for creating, listing, and revoking Personal Access Tokens owned by the current user. |
| FR-096 | Security-Relevant Logging | The system shall record appropriate operational or security-relevant events required to diagnose authentication, authorization, repository, or Git-processing failures without logging plaintext credentials. |
| FR-097 | Credential Logging Protection | The system shall not intentionally write plaintext user passwords or plaintext Personal Access Token secrets to application logs. |
| FR-098 | Operational Failure Logging | The system shall record sufficient diagnostic information for unexpected repository-storage or Git-process failures. |

## Historical non-functional requirements — all 98

| ID | Title | Requirement or criterion (historical approved source) |
| --- | --- | --- |
| NFR-001 | Password Confidentiality | The system shall store user passwords only using a secure one-way password hashing mechanism supported by the application framework. <br> Plaintext passwords shall not be persisted. |
| NFR-002 | Personal Access Token Confidentiality | The system shall not persist Personal Access Token secrets in recoverable plaintext form. |
| NFR-003 | Credential Logging Protection | The system shall not intentionally log: • plaintext passwords; • plaintext Personal Access Token secrets; • authentication headers containing reusable credentials. |
| NFR-004 | Server-Side Authorization Enforcement | All protected operations shall be authorized on the server independently of client-side interface controls. |
| NFR-005 | Private Repository Confidentiality | Private repository content and metadata designated as protected shall not be exposed to unauthorized actors. |
| NFR-006 | Unauthorized Write Prevention | The system shall prevent unauthorized actors from modifying hosted Git repositories. |
| NFR-007 | Repository Path Isolation | All managed Git repository paths shall resolve within the configured repository storage root. <br> A user-controlled identifier shall not enable access outside that root. |
| NFR-008 | Path Traversal Resistance | Repository path processing shall reject or neutralize path traversal attempts. <br> Examples include attempts involving: <br> `.. ../ ..\\` <br> or equivalent encoded forms where applicable. |
| NFR-009 | Controlled Git Process Execution | Git service processes shall be executed using controlled command construction. <br> Untrusted user input shall not be directly interpreted as an arbitrary operating-system command. |
| NFR-010 | SQL Injection Resistance | Application data access shall use framework-supported parameterization or equivalent safe database access mechanisms. |
| NFR-011 | Cross-Site Request Forgery Protection | State-changing browser-based operations protected by session authentication shall use appropriate CSRF protection. |
| NFR-012 | Cross-Site Scripting Resistance | User-controlled values rendered in HTML shall be encoded or otherwise handled using safe rendering mechanisms appropriate to the output context. |
| NFR-013 | Input Validation | Externally supplied application input shall be validated before being used in security-sensitive operations. |
| NFR-014 | Authentication Failure Safety | Authentication failures shall not disclose stored passwords, token secrets, password hashes, or other reusable authentication material. |
| NFR-015 | Least Privilege | Application, database, filesystem, and process permissions shall follow least-privilege principles appropriate to the deployment environment. |
| NFR-016 | Secret Configuration Protection | Application secrets shall not be committed to the source repository. <br> Sensitive environment values shall be supplied through appropriate runtime configuration. |
| NFR-017 | Secure Production Transport | A production deployment shall support HTTPS for browser and Git Smart HTTP traffic containing authentication credentials. |
| NFR-018 | Security Failure Logging | Security-relevant failures shall be logged with sufficient diagnostic information while avoiding unnecessary disclosure of secrets. <br> Relevant events may include: • repeated authentication failures; • authorization failures; • invalid token use; • Git process failures; • repository-storage failures. |
| NFR-019 | Framework-Supported Password Hashing | Password hashing shall use a current hashing implementation supported by Laravel rather than custom cryptographic password code. |
| NFR-020 | Session Integrity | Authenticated session state shall use framework-supported session mechanisms configured to prevent unauthorized modification of authenticated identity. |
| NFR-021 | Logout Invalidation | A successful logout shall invalidate or terminate the current authenticated session as defined by the application authentication mechanism. |
| NFR-022 | Revoked Token Effectiveness | A revoked Personal Access Token shall no longer authenticate subsequent requests once revocation has been persisted. |
| NFR-023 | Interactive Web Response Time | Under normal portfolio-scale operating conditions, typical non-Git web requests should complete within approximately: <br> `2 seconds` <br> for at least 95% of requests, excluding operations that depend on unusually large repository data or external infrastructure delays. |
| NFR-024 | Repository Metadata Response Time | Repository metadata and repository listing requests should normally complete within: <br> `2 seconds` <br> under the expected V1.0.0 workload. |
| NFR-025 | Repository Browser Response Time | Repository browser operations for ordinary portfolio-scale repositories should normally complete within: <br> `3 seconds` <br> excluding unusually large trees, files, or commit histories. |
| NFR-026 | Git Operation Overhead | GitForge application-layer processing shall not introduce avoidable blocking work beyond what is required for: • authentication; • authorization; • repository resolution; • Git process execution; • protocol streaming. |
| NFR-027 | Streaming of Git Responses | Git Smart HTTP operations shall support streaming or equivalent memory-conscious transfer behavior where required by the Git protocol and application implementation. |
| NFR-028 | Deterministic Core Behavior | For equivalent valid inputs and system state, core authentication, repository-management, and authorization operations shall produce consistent results. |
| NFR-029 | Controlled Failure Behavior | Unexpected repository, database, or Git-process failures shall be handled without causing uncontrolled application termination. |
| NFR-030 | Repository Creation Atomicity Expectation | Repository creation shall avoid leaving an intentionally successful application state when required metadata persistence or physical repository creation has failed. |
| NFR-031 | Repository Deletion Consistency | If repository deletion is included in the final V1.0.0 scope, the operation shall maintain defined consistency between application metadata and physical Git repository storage. |
| NFR-032 | Invalid Repository State Handling | When repository metadata and filesystem state become inconsistent, the system shall fail predictably and provide diagnosable operational information. |
| NFR-033 | Database Constraint Enforcement | Important relational integrity rules shall be protected using application validation and database constraints where appropriate. |
| NFR-034 | Unique User Identity Constraint | User identity values designated as unique shall be protected from duplicate persistence using an appropriate database constraint. |
| NFR-035 | Repository Namespace Integrity | Repository naming uniqueness within the applicable owner namespace shall be protected by an appropriate persistence constraint where practical. |
| NFR-036 | Referential Integrity | Relationships between persistent entities shall maintain valid references through database constraints or equivalent application guarantees. |
| NFR-037 | Token Ownership Integrity | A Personal Access Token record shall remain associated with exactly one valid owning user. |
| NFR-038 | Repository Ownership Integrity | A repository shall remain associated with a valid owning user according to the V1.0.0 ownership model. |
| NFR-039 | Portfolio Availability Target | GitForge V1.0.0 is not required to provide enterprise high availability. <br> The target deployment model may use a single application instance and a single primary PostgreSQL database. |
| NFR-040 | Graceful Dependency Failure | When a required dependency is unavailable, the application shall fail predictably rather than silently reporting successful completion of dependent operations. <br> Dependencies include: • PostgreSQL; • repository storage; • Git executable. |
| NFR-041 | Restart Recoverability | The application shall be capable of restarting without requiring reconstruction of valid persistent application state under normal conditions. |
| NFR-042 | Framework Convention | The application should follow Laravel conventions where those conventions satisfy project requirements and do not introduce security or architectural conflicts. |
| NFR-043 | Separation of Responsibilities | Security-sensitive or domain-significant logic should be separated into appropriate application layers or components rather than concentrated unnecessarily in controllers or routes. |
| NFR-044 | Code Readability | Application code shall use consistent: • naming; • formatting; • structure; • error-handling conventions. |
| NFR-045 | Automated Formatting | The project should use available automated formatting or linting mechanisms where practical to maintain consistent source formatting. |
| NFR-046 | Static Configuration Separation | Environment-dependent values shall be configurable without requiring source-code modification where practical. <br> Examples include: • database connection; • repository storage root; • application URL; • logging configuration. |
| NFR-047 | Documentation | Security-sensitive and architecturally significant behavior shall be documented sufficiently to support maintenance and review. |
| NFR-048 | Testability | Components containing significant business, authorization, validation, or repository logic shall be structured so that they can be verified through automated tests where practical. |
| NFR-049 | Automated Functional Verification | Core V1.0.0 workflows shall have automated tests where practical. <br> Core workflows include: • registration; • authentication; • repository creation; • authorization; • Personal Access Token management; • repository browsing; • supported Git access behavior. |
| NFR-050 | Authorization Test Coverage | Authorization rules for public, private, owner, non-owner, authenticated, and unauthenticated access shall be covered by automated tests where technically practical. |
| NFR-051 | Validation Test Coverage | Important validation constraints shall be covered by automated tests. |
| NFR-052 | Failure-Path Testing | Critical failure paths shall be tested where practical. <br> Examples include: • invalid credentials; • invalid tokens; • unauthorized repository access; • malformed repository identifiers; • missing repository storage; • unsupported operations. |
| NFR-053 | Regression Protection | Automated test suites shall be reusable during subsequent development to detect regressions in completed V1.0.0 functionality. |
| NFR-054 | Primary Workflow Clarity | Primary user workflows shall be understandable without requiring knowledge of internal application architecture. <br> Primary workflows include: • registration; • login; • repository creation; • repository browsing; • token management. |
| NFR-055 | Validation Feedback | Web forms shall provide understandable validation feedback when submitted data is rejected. |
| NFR-056 | Destructive Action Clarity | Destructive actions included in V1.0.0 shall be clearly identified before execution. |
| NFR-057 | Repository Visibility Clarity | The interface shall clearly communicate whether a repository is: <br> `public private` <br> where visibility is displayed or configured. |
| NFR-058 | Personal Access Token Secret Warning | When a plaintext Personal Access Token is displayed, the interface shall communicate that the user must securely store the token if it will not be shown again. |
| NFR-059 | Semantic Interface Structure | Primary web interfaces should use semantic HTML structures appropriate to their purpose. |
| NFR-060 | Keyboard Accessibility | Core browser workflows should be operable using keyboard interaction where standard web controls are used. |
| NFR-061 | Form Labeling | User-input controls shall have understandable labels or equivalent accessible naming. |
| NFR-062 | Error Identification | Validation errors should be programmatically and visually associated with the relevant form or operation where practical. |
| NFR-063 | Supported Browser Compatibility | The web interface shall target current mainstream desktop browsers. <br> At minimum, development verification should consider modern versions of: • Chrome; • Firefox; • Edge. |
| NFR-064 | Git Client Compatibility | Git Smart HTTP behavior shall be compatible with a current supported Git command-line client used during V1.0.0 verification. |
| NFR-065 | HTTP Standards Compatibility | Application HTTP behavior should use appropriate standard HTTP methods and status semantics. |
| NFR-066 | PostgreSQL Compatibility | The application shall operate with the PostgreSQL version selected for the V1.0.0 deployment environment. |
| NFR-067 | Laravel Compatibility | The application shall remain compatible with the Laravel 12 application framework used by the project. |
| NFR-068 | Portfolio-Scale Concurrency | V1.0.0 shall support normal portfolio demonstration and development workloads without requiring distributed application infrastructure. |
| NFR-069 | No Enterprise Scale Guarantee | V1.0.0 is not required to guarantee performance for: • millions of repositories; • millions of users; • global replication; • multi-region deployment; • large enterprise traffic volumes. |
| NFR-070 | Avoid Artificial Single-Repository Limits | Application architecture should avoid unnecessary hard-coded assumptions that permit only one repository or one user where such restrictions are not part of V1.0.0 requirements. |
| NFR-071 | Application Error Logging | Unexpected application failures shall generate diagnostic logs using the configured application logging mechanism. |
| NFR-072 | Git Process Diagnostics | Git process failures shall generate sufficient diagnostic information for troubleshooting without exposing reusable credentials. |
| NFR-073 | Repository Storage Diagnostics | Repository filesystem failures shall produce diagnostic information that identifies the affected operation or repository where safe to do so. |
| NFR-074 | Structured Log Context | Where practical, important operational log records should include context such as: • operation; • repository identifier; • user identifier; • failure category. <br> Sensitive credentials shall be excluded. |
| NFR-075 | Database Backup Capability | The deployment design shall permit application metadata stored in PostgreSQL to be backed up. |
| NFR-076 | Repository Backup Capability | The deployment design shall permit filesystem-backed Git repositories to be backed up. |
| NFR-077 | Recovery Documentation | Deployment or maintenance documentation shall define the expected relationship between restoring application metadata and restoring Git repository storage. |
| NFR-078 | No Silent Recovery Guessing | The application shall not silently fabricate missing repository state when authoritative physical Git repository data is unavailable. |
| NFR-079 | Environment-Based Configuration | Deployment-specific configuration shall be supplied through environment or configuration mechanisms rather than hard-coded production values. |
| NFR-080 | Production Debug Protection | Production configuration shall not intentionally expose development debug information to ordinary users. |
| NFR-081 | Writable Storage Configuration | The deployment environment shall provide required filesystem permissions for configured application and repository storage paths. |
| NFR-082 | Database Credential Isolation | Database credentials shall be supplied through deployment configuration and shall not be embedded directly into committed application source. |
| NFR-083 | Local Development Support | The project shall support a documented local development environment suitable for building and testing V1.0.0. |
| NFR-084 | Deployment Environment Independence | Environment-specific filesystem and service locations should be configurable so that the application is not unnecessarily tied to one developer workstation path. |
| NFR-085 | Repository Root Configuration | The Git repository storage root shall be externally configurable. |
| NFR-086 | Minimal Credential Exposure | The system shall minimize exposure of authentication credentials to application interfaces, logs, and persisted records. |
| NFR-087 | Private Repository Access Limitation | Private repository information shall be made available only where required for authorized operation. |
| NFR-088 | User Data Purpose Limitation | Application user data shall be stored only where required for legitimate GitForge functionality and system operation. |
| NFR-089 | User-Safe Error Messages | User-facing error responses shall avoid unnecessary stack traces, filesystem paths, database credentials, or internal secrets. |
| NFR-090 | Appropriate HTTP Failure Semantics | HTTP interfaces shall use appropriate response classes for cases such as: • unauthenticated access; • unauthorized access; • validation failure; • missing resources; • server failure. |
| NFR-091 | Git Client Failure Compatibility | Errors returned through Git Smart HTTP shall be handled in a manner that does not unnecessarily violate supported Git-client protocol expectations. |
| NFR-092 | Text Content Handling | Browser-based file viewing shall avoid unsafe interpretation of repository file content as trusted application HTML. |
| NFR-093 | Binary Content Handling | The repository browser shall avoid attempting to render unsupported binary content as normal text where such behavior could produce incorrect or unsafe output. |
| NFR-094 | Repository Content Isolation | Repository-controlled content shall not automatically gain trusted application execution privileges. |
| NFR-095 | Git Dependency | Git Smart HTTP repository operations depend on an installed and supported Git executable. |
| NFR-096 | PostgreSQL Dependency | Application metadata persistence depends on an available PostgreSQL service. |
| NFR-097 | Filesystem Dependency | Git repository operations depend on an accessible and writable configured repository storage filesystem. |
| NFR-098 | Single-Owner Development Constraint | Engineering decisions for V1.0.0 shall remain achievable within the practical constraints of a single-developer portfolio project while preserving mandatory security and correctness requirements. |

## Historical data requirements — all 94

| ID | Title | Requirement or criterion (historical approved source) |
| --- | --- | --- |
| DR-001 | User Identifier | The system shall maintain a unique persistent identifier for each registered user. |
| DR-002 | User Name | The system shall store the user name or equivalent display identity required by the application. |
| DR-003 | User Email | The system shall store an email address for each registered user. |
| DR-004 | Unique User Email | The system shall enforce uniqueness for normalized user email addresses where email is used as a unique identity attribute. |
| DR-005 | Password Representation | The system shall store only a secure one-way representation of the user's password. <br> Plaintext passwords shall not be persisted. |
| DR-006 | User Creation Timestamp | The system shall record when a user account was created. |
| DR-007 | User Update Timestamp | The system shall record when persistent user account information was last updated where applicable. |
| DR-008 | Repository Identifier | The system shall maintain a unique persistent application identifier for each repository. |
| DR-009 | Repository Name | The system shall store the logical name of each repository. |
| DR-010 | Repository Owner | Each repository shall be associated with exactly one owning user in V1.0.0. |
| DR-011 | Repository Visibility | The system shall store the visibility state of each repository. <br> Supported V1.0.0 values are: <br> `public private` |
| DR-012 | Repository Creation Timestamp | The system shall record when repository application metadata was created. |
| DR-013 | Repository Update Timestamp | The system shall record when persistent repository metadata was last updated where applicable. |
| DR-014 | Repository Namespace Uniqueness | The combination of repository owner and repository name shall be unique within the applicable user namespace. <br> Conceptually: <br> `(owner, repository_name) = unique` |
| DR-015 | Repository Ownership Integrity | A repository owner reference shall resolve to an existing user. |
| DR-016 | Repository Visibility Validity | Repository visibility values shall be limited to values supported by V1.0.0. |
| DR-017 | Physical Repository Representation | Each active application repository shall correspond to a filesystem-backed Git repository where required for Git operations. |
| DR-018 | Repository Storage Root | Physical Git repositories shall be stored below a configured GitForge repository storage root. |
| DR-019 | Repository Path Derivation | The physical repository path shall be derived through controlled application logic. <br> User input shall not directly determine an arbitrary filesystem path. |
| DR-020 | Repository Path Isolation | A repository's physical path shall not resolve outside the configured repository storage root. |
| DR-021 | Bare Repository Support | Server-side Git repositories shall use a repository format suitable for hosting Git clone, fetch, and push operations. <br> For V1.0.0, bare Git repositories are the expected server-side representation. |
| DR-022 | Repository Metadata and Filesystem Relationship | Application metadata and physical repository state shall have a defined one-to-one logical relationship for active hosted repositories. |
| DR-023 | Missing Physical Repository State | If application repository metadata exists but the corresponding physical repository does not exist, the system shall treat the repository state as inconsistent rather than silently creating arbitrary replacement history. |
| DR-024 | Git Objects | Git-native objects shall remain managed primarily by Git repository storage. <br> Git object categories may include: • commits; • trees; • blobs; • tags. |
| DR-025 | Git References | Branches and tags shall primarily be obtained from Git repository reference data rather than unnecessarily duplicated into relational application storage. |
| DR-026 | Commit History | Commit history shall primarily be derived from the Git repository. |
| DR-027 | Repository Tree Data | Repository directory and file-tree information shall primarily be derived from Git repository state. |
| DR-028 | File Content | Repository file content shall primarily remain in Git object storage. |
| DR-029 | Avoid Unnecessary Git Data Duplication | The system should not duplicate complete Git object content into PostgreSQL unless a later approved requirement explicitly justifies such persistence. |
| DR-030 | Token Identifier | Each Personal Access Token shall have a unique persistent identifier. |
| DR-031 | Token Owner | Each Personal Access Token shall be associated with exactly one user. |
| DR-032 | Token Name | The system shall store a descriptive user-defined name for each Personal Access Token. |
| DR-033 | Token Credential Representation | The system shall persist a secure non-reversible representation of the token secret. |
| DR-034 | Plaintext Token Persistence Prohibition | The system shall not persist the plaintext Personal Access Token secret after the permitted token-creation display workflow. |
| DR-035 | Token Creation Timestamp | The system shall record when each Personal Access Token was created. |
| DR-036 | Token Revocation State | The system shall maintain sufficient persistent state to determine whether a Personal Access Token is active or revoked. |
| DR-037 | Revocation Timestamp | Where revocation is represented explicitly, the system should record when the token was revoked. |
| DR-038 | Token Scope Data | If V1.0.0 adopts token scopes, the system shall persist sufficient information to determine the operations permitted by each token. |
| DR-039 | Token Ownership Integrity | A token owner reference shall resolve to an existing user. |
| DR-040 | Session Identity | Where web sessions are used, session state shall contain or resolve sufficient information to identify the authenticated user. |
| DR-041 | Session Storage Protection | Persistent or server-side session data shall be managed using framework-supported storage and protection mechanisms. |
| DR-042 | Session Lifecycle | Session state shall support: • creation after successful authentication; • use during authenticated requests; • invalidation during logout or expiry. |
| DR-043 | Sensitive Session Data Minimization | Session state should not unnecessarily contain plaintext reusable credentials. |
| DR-044 | Branch Data | The repository browser shall be able to derive available branches for an accessible repository. |
| DR-045 | Commit Metadata | The repository browser shall be able to derive supported commit metadata including, where available: • commit identifier; • author; • timestamp; • commit message; • parent identifiers. |
| DR-046 | Tree Entry Data | The repository browser shall be able to derive repository tree entries for a valid revision. |
| DR-047 | File Content Data | The repository browser shall be able to retrieve supported file content from a valid repository revision. |
| DR-048 | Revision Resolution | Repository browsing data shall be associated with a resolvable Git revision, branch, tag, or commit identifier. |
| DR-049 | User-to-Repository Relationship | A user may own zero, one, or multiple repositories. <br> Conceptually: <br> `User 1 ---- 0..* Repository` |
| DR-050 | Repository-to-Owner Relationship | Each repository shall have exactly one owner in V1.0.0. <br> Conceptually: <br> `Repository * ---- 1 User` |
| DR-051 | User-to-Token Relationship | A user may own zero, one, or multiple Personal Access Tokens. <br> Conceptually: <br> `User 1 ---- 0..* PersonalAccessToken` |
| DR-052 | Token-to-Owner Relationship | Each Personal Access Token shall belong to exactly one user. |
| DR-053 | No Organization Ownership | V1.0.0 shall not require repository ownership by organizations. |
| DR-054 | No Team Ownership | V1.0.0 shall not require repository ownership by teams. |
| DR-055 | Database Referential Integrity | Persistent relationships shall use appropriate referential integrity controls where supported and practical. |
| DR-056 | User Deletion Dependency Handling | If user deletion is introduced, the system shall define how repositories and Personal Access Tokens owned by that user are handled. <br> No implicit destructive cascade shall be assumed without an approved rule. |
| DR-057 | Repository Creation Consistency | Repository metadata shall not be considered successfully created when required physical repository creation fails. |
| DR-058 | Repository Deletion Consistency | If repository deletion is included in V1.0.0, application metadata and physical repository data shall follow a defined deletion consistency strategy. |
| DR-059 | Token Revocation Persistence | Token revocation state shall be persisted before subsequent authentication attempts can be treated as revoked. |
| DR-060 | Invalid Relationship Prevention | The system shall prevent persistence of repository or token ownership references to nonexistent users. |
| DR-061 | Repository Name Validation | Repository names shall satisfy the approved repository naming rules before persistence. |
| DR-062 | Email Validation | User email data shall satisfy the accepted application email-validation rules before normal account creation. |
| DR-063 | Visibility Validation | Repository visibility shall be limited to supported values. |
| DR-064 | Token Name Validation | Personal Access Token names shall satisfy defined input validation rules before persistence. |
| DR-065 | Identifier Validation | Externally supplied identifiers shall be validated before being used for persistent lookup or filesystem resolution. |
| DR-066 | Password Data Protection | Password hashes shall be treated as security-sensitive data. |
| DR-067 | Token Hash Protection | Stored Personal Access Token credential representations shall be treated as security-sensitive data. |
| DR-068 | Database Credential Separation | Database connection credentials shall not be stored as ordinary application data records. <br> They shall be supplied through deployment configuration. |
| DR-069 | Secret Exclusion from Source Control | Runtime secrets shall not be intentionally committed to the source repository. |
| DR-070 | Sensitive Data Logging Restriction | Sensitive authentication data shall not be intentionally copied into logs. |
| DR-071 | Data Minimization | GitForge shall store only user data reasonably required for application functionality and operation. |
| DR-072 | Private Repository Data Restriction | Application interfaces shall expose private repository data only to authorized actors. |
| DR-073 | Token Secret Exposure Limitation | Plaintext token secrets shall be exposed only during the explicitly permitted token-creation workflow. |
| DR-074 | User Lifecycle | User data shall support at least: <br> `Create Read Update where supported Persist` <br> Account deletion is not assumed unless explicitly included elsewhere. |
| DR-075 | Repository Lifecycle | Repository data shall support at least: <br> `Create Read Update supported metadata Use through Git` <br> Deletion is supported only if included in final V1.0.0 scope. |
| DR-076 | Token Lifecycle | Personal Access Token data shall support: <br> `Create Read metadata Authenticate Revoke` |
| DR-077 | Git Repository Lifecycle | Physical repository state shall support: <br> `Initialize Read Fetch Push Inspect Delete if repository deletion is supported` |
| DR-078 | Core Metadata Retention | User, repository, and token metadata shall remain persisted until an authorized lifecycle operation removes or invalidates it. |
| DR-079 | Git History Retention | Git repository history shall remain under normal Git semantics unless explicitly modified through authorized Git operations or repository lifecycle operations. |
| DR-080 | Revoked Token Retention | The system may retain revoked token metadata for operational or security purposes where appropriate. <br> The retained data shall not allow recovery of the original token secret. |
| DR-081 | Log Retention | Log retention policy shall be configurable or documented as part of deployment and maintenance design. |
| DR-082 | Application Metadata Backup | The deployment design shall allow persistent relational application data to be backed up. |
| DR-083 | Git Repository Backup | The deployment design shall allow physical Git repository storage to be backed up. |
| DR-084 | Coordinated Recovery | Recovery procedures shall account for the relationship between: • application repository metadata; • repository ownership; • repository visibility; • physical Git repository data. |
| DR-085 | Recovery Consistency | A recovery process should avoid restoring database metadata and repository storage into knowingly incompatible states. |
| DR-086 | Repository Branch Derivation | Branch lists may be derived dynamically from Git repository state. |
| DR-087 | Repository Commit Derivation | Commit lists and commit metadata may be derived dynamically from Git repository state. |
| DR-088 | Repository Tree Derivation | Repository tree information may be derived dynamically from Git repository state. |
| DR-089 | Repository File Derivation | File content presented by the repository browser may be derived dynamically from Git repository objects. |
| DR-090 | Derived Data Authorization | Derived repository data shall remain subject to the same access-control rules as the underlying repository. |
| DR-091 | Diagnostic Log Data | The system shall generate operational logs sufficient to diagnose significant application failures. |
| DR-092 | Security Log Context | Security-relevant logs may include contextual identifiers such as: • user identifier; • repository identifier; • operation type; • failure category. |
| DR-093 | Credential Exclusion from Logs | Operational and security logs shall exclude plaintext reusable credentials. |
| DR-094 | Git Failure Diagnostics | Git process failures shall generate sufficient diagnostic information to identify the affected operation without exposing sensitive credentials. |

## Historical interface requirements — all 100

| ID | Title | Requirement or criterion (historical approved source) |
| --- | --- | --- |
| IR-001 | Browser-Based Access | The system shall provide browser-based access to supported user-facing GitForge functionality. |
| IR-002 | Registration Interface | The web interface shall allow a Visitor to submit the required information for user registration. |
| IR-003 | Login Interface | The web interface shall allow a registered user to submit authentication credentials. |
| IR-004 | Logout Interface | The web interface shall provide an authenticated user with a mechanism to terminate the current application session. |
| IR-005 | Repository Creation Interface | The web interface shall provide an authenticated user with a repository creation workflow. |
| IR-006 | Repository Listing Interface | The web interface shall provide an authenticated user with access to repositories relevant to that user. |
| IR-007 | Repository Detail Interface | The web interface shall provide an authorized actor with repository metadata and supported repository actions. |
| IR-008 | Repository Browser Interface | The web interface shall provide navigation for supported repository browsing capabilities. <br> Supported capabilities may include: • branch selection; • commit history; • commit detail; • tree browsing; • file content viewing. |
| IR-009 | Repository Visibility Interface | Where repository visibility can be configured, the web interface shall clearly distinguish supported visibility values: <br> `public private` |
| IR-010 | Personal Access Token Management Interface | The web interface shall allow an authenticated user to: • create Personal Access Tokens; • view token metadata; • revoke owned tokens. |
| IR-011 | Token Secret Presentation | When a newly created Personal Access Token secret is displayed, the interface shall clearly identify the secret as sensitive and communicate any one-time-display behavior. |
| IR-012 | Validation Feedback | The web interface shall present understandable validation feedback when user-submitted data is rejected. |
| IR-013 | Authorization-Aware UI | The web interface may hide or disable actions unavailable to the current user, but interface state shall not replace server-side authorization. |
| IR-014 | Consistent Navigation | Primary GitForge pages shall use consistent navigation patterns. |
| IR-015 | Clear Action Labels | Primary actions shall use labels that communicate their effect. <br> Examples include: <br> `Create repository Sign in Sign out Create token Revoke token` |
| IR-016 | Destructive Action Identification | Destructive operations shall be clearly distinguishable from ordinary navigation or read operations. |
| IR-017 | Repository Identity Display | Repository views shall display sufficient identity information to distinguish the repository and owner namespace. |
| IR-018 | Error Feedback | The web interface shall communicate user-relevant failures without exposing unnecessary internal implementation details. |
| IR-019 | HTTP Request Handling | GitForge shall expose HTTP endpoints required to support web application and Git Smart HTTP interactions. |
| IR-020 | HTTP Method Semantics | HTTP operations should use request methods consistent with the type of action being performed. <br> Examples include: • GET for retrieval; • POST for creation or command submission; • PATCH or PUT for supported updates; • DELETE for supported deletion operations. <br> Exact route contracts will be defined during System Design. |
| IR-021 | HTTP Status Semantics | Application responses shall use appropriate HTTP response semantics for conditions including: • success; • validation failure; • unauthenticated access; • unauthorized access; • missing resource; • internal failure. |
| IR-022 | Authentication Integration | Protected application HTTP requests shall integrate with the supported authentication mechanism before protected behavior is executed. |
| IR-023 | Authorization Integration | Protected application HTTP operations shall perform server-side authorization before accessing or modifying protected resources. |
| IR-024 | Validation Integration | External application input shall be validated before it reaches security-sensitive or persistent operations. |
| IR-025 | Safe Error Responses | Application HTTP responses shall not intentionally disclose: • passwords; • token secrets; • password hashes; • database credentials; • raw internal stack traces in production; • unrestricted filesystem paths. |
| IR-026 | Git Smart HTTP Transport | GitForge V1.0.0 shall support Git repository interaction through Git Smart HTTP. |
| IR-027 | Git Service Discovery | The Git HTTP interface shall support service discovery required by supported Git clients. <br> Relevant service types include: <br> `git-upload-pack git-receive-pack` |
| IR-028 | Upload-Pack Interface | The Git HTTP interface shall support upload-pack operations required for authorized Git read workflows. |
| IR-029 | Receive-Pack Interface | The Git HTTP interface shall support receive-pack operations required for authorized Git write workflows. |
| IR-030 | Clone Support | The Git Smart HTTP interface shall support repository clone operations for repositories accessible to the requesting Git Client. |
| IR-031 | Fetch Support | The Git Smart HTTP interface shall support repository fetch operations for repositories accessible to the requesting Git Client. |
| IR-032 | Push Support | The Git Smart HTTP interface shall support repository push operations for authenticated identities with repository write permission. |
| IR-033 | Public Repository Read Access | Where anonymous Git access is enabled for public repositories, the Git HTTP interface shall permit supported unauthenticated read operations. |
| IR-034 | Private Repository Authentication | The Git HTTP interface shall require supported authentication before granting access to private repositories. |
| IR-035 | Write Authentication | The Git HTTP interface shall require authentication for repository write operations. |
| IR-036 | Git Authorization | The Git HTTP interface shall enforce repository authorization before executing the requested Git service operation. |
| IR-037 | Personal Access Token Authentication | The Git HTTP interface shall support Personal Access Tokens as an authentication mechanism for supported Git operations. |
| IR-038 | Invalid Credential Handling | The Git HTTP interface shall reject invalid or revoked credentials. |
| IR-039 | Git Protocol Compatibility | Responses produced through Git Smart HTTP shall remain compatible with the supported Git client used for V1.0.0 verification. |
| IR-040 | Git Content Type Handling | The interface shall use protocol-appropriate content types and response behavior required by supported Git Smart HTTP operations. <br> Exact protocol headers and route details will be specified during System Design. |
| IR-041 | Standard Git Client Use | A user shall be able to use a supported standard Git command-line client without requiring a proprietary GitForge client. |
| IR-042 | Repository URL | GitForge shall provide or expose a repository HTTP URL usable by a supported Git client. |
| IR-043 | Credential Prompt Compatibility | Where HTTP authentication requires credentials, the Git interface shall use behavior compatible with supported Git-client credential handling. |
| IR-044 | Read and Write Distinction | The interface shall distinguish operations requiring read permission from operations requiring write permission. |
| IR-045 | PostgreSQL Persistence | GitForge shall use PostgreSQL for persistent relational application data required by V1.0.0. |
| IR-046 | Configurable Database Connection | Database connection values shall be externally configurable. <br> Configuration includes, where applicable: • host; • port; • database name; • application username; • password. |
| IR-047 | Application Database Account | GitForge shall connect to PostgreSQL using an application database role appropriate to the application's required privileges. |
| IR-048 | Parameterized Database Access | Application-to-database interaction shall use framework-supported parameterization or equivalent safe query mechanisms. |
| IR-049 | Database Failure Detection | The application shall detect and report database failures through controlled application error handling. |
| IR-050 | Database Transaction Use | Operations that require multiple related relational changes shall use transaction semantics where necessary to preserve consistency. <br> Exact transaction boundaries will be determined during design and implementation. |
| IR-051 | Repository Filesystem Storage | GitForge shall interact with filesystem-backed Git repository storage. |
| IR-052 | Configurable Repository Root | The repository storage root shall be configurable outside application source code. |
| IR-053 | Repository Root Restriction | GitForge shall resolve managed repository paths only within the configured repository root. |
| IR-054 | Path Validation | Repository identifiers used for filesystem operations shall be validated before path resolution. |
| IR-055 | Path Traversal Prevention | The filesystem interface shall prevent untrusted identifiers from traversing outside the configured repository root. |
| IR-056 | Repository Existence Detection | GitForge shall detect whether the required physical repository exists before executing dependent Git operations. |
| IR-057 | Repository Creation Interface | GitForge shall be able to initialize required server-side Git repository storage through controlled application behavior. |
| IR-058 | Repository Read Access | The application runtime shall have sufficient filesystem permission to read hosted repositories when required. |
| IR-059 | Repository Write Access | The application runtime shall have sufficient filesystem permission to modify hosted repositories only where required by supported Git operations. |
| IR-060 | Filesystem Failure Handling | Filesystem failures shall be handled predictably and logged with sufficient diagnostic context. |
| IR-061 | Installed Git Dependency | The runtime environment shall provide an installed Git executable compatible with V1.0.0 operations. |
| IR-062 | Controlled Git Invocation | GitForge shall invoke Git through controlled process execution mechanisms. |
| IR-063 | Approved Git Services | Only Git operations explicitly required by V1.0.0 shall be exposed through application-controlled Git execution. <br> Primary server services include: <br> `git upload-pack git receive-pack` |
| IR-064 | Repository Binding | Each Git service process shall be bound to the repository already resolved and authorized by GitForge. |
| IR-065 | Shell Injection Prevention | Untrusted client input shall not be concatenated directly into unrestricted shell command strings. |
| IR-066 | Process Input Handling | GitForge shall support the transfer of request data required by supported Git service processes. |
| IR-067 | Process Output Handling | GitForge shall transmit Git process output to the Git Client using behavior appropriate to Git Smart HTTP. |
| IR-068 | Git Process Exit Status | GitForge shall detect Git process failure using process exit status or equivalent execution results. |
| IR-069 | Git Process Diagnostics | Unexpected Git process failures shall generate operational diagnostics without exposing reusable authentication secrets. |
| IR-070 | Environment Configuration | Environment-dependent values shall be supplied through application configuration mechanisms. |
| IR-071 | Database Configuration | The runtime configuration shall support PostgreSQL connection settings. |
| IR-072 | Repository Storage Configuration | The runtime configuration shall support the Git repository storage root. |
| IR-073 | Application URL Configuration | The runtime configuration shall support environment-specific application URL settings where required. |
| IR-074 | Logging Configuration | The runtime configuration shall support environment-appropriate logging behavior. |
| IR-075 | Secret Configuration | Application secrets shall be supplied through protected environment configuration rather than committed source code. |
| IR-076 | Application Logging | GitForge shall use the configured application logging interface for unexpected operational failures. |
| IR-077 | Authentication Diagnostic Logging | Authentication-related failures may be logged with non-secret contextual information where appropriate. |
| IR-078 | Authorization Diagnostic Logging | Authorization failures may be logged with appropriate user, repository, and operation context where useful. |
| IR-079 | Git Failure Logging | Git process failures shall generate diagnostic records sufficient for troubleshooting. |
| IR-080 | Repository Storage Failure Logging | Filesystem and repository-storage failures shall produce diagnostic records. |
| IR-081 | Secret Exclusion | The logging interface shall not intentionally record plaintext passwords or Personal Access Token secrets. |
| IR-082 | Session Authentication | Browser-based protected interfaces shall support authenticated user sessions. |
| IR-083 | Token Authentication | Git Smart HTTP protected operations shall support Personal Access Token authentication. |
| IR-084 | Authentication Context Resolution | A successful authentication interface shall resolve the request to an application user identity. |
| IR-085 | Authentication Before Authorization | Where identity is required, authentication shall occur before user-specific authorization is evaluated. |
| IR-086 | Public Read Interface | Public repository interfaces may allow unauthenticated read access only for explicitly permitted public operations. |
| IR-087 | Private Read Interface | Private repository read interfaces shall require authenticated and authorized access. |
| IR-088 | Repository Write Interface | Repository write interfaces shall require authenticated write authorization. |
| IR-089 | Owner-Only Interface | Owner-controlled repository operations shall verify repository ownership before execution. |
| IR-090 | Token Ownership Interface | Personal Access Token management interfaces shall permit token management only by the token owner. |
| IR-091 | Identifier Validation | Repository identifiers received through an external interface shall be validated before database, filesystem, or Git-process use. |
| IR-092 | Request Data Validation | Web application input shall be validated against defined field requirements and constraints. |
| IR-093 | Unsupported Operation Rejection | External interfaces shall reject operations not supported by V1.0.0. |
| IR-094 | Visibility Validation | Repository visibility input shall accept only supported visibility values. |
| IR-095 | Authentication Failure | Interfaces requiring authentication shall return a defined failure when valid identity cannot be established. |
| IR-096 | Authorization Failure | Interfaces shall reject operations when the authenticated actor lacks required permission. |
| IR-097 | Resource Not Found | Interfaces shall return a defined not-found result when the requested resource does not exist. |
| IR-098 | Validation Failure | Interfaces shall provide a defined failure response for invalid input. |
| IR-099 | Dependency Failure | Interfaces shall fail predictably when a required dependency such as PostgreSQL, filesystem storage, or Git execution is unavailable. |
| IR-100 | Production Error Disclosure | Production-facing interfaces shall not intentionally expose raw internal stack traces or sensitive configuration data. |

## Full historical acceptance criteria — all 96

| ID | Title | Requirement or criterion (historical approved source) |
| --- | --- | --- |
| AC-001.01 | Valid Registration | Given a Visitor provides valid registration information, when the registration request is submitted, then GitForge shall create a new user account. |
| AC-001.02 | Invalid Registration | Given registration information violates validation rules, when the request is submitted, then GitForge shall reject the request and shall not create an invalid user account. |
| AC-001.03 | Duplicate Email | Given an account already exists with the same normalized email address, when another registration request uses that email, then GitForge shall reject the duplicate registration. |
| AC-001.04 | Password Protection | Given registration succeeds, when user data is persisted, then the plaintext password shall not be stored. <br> **Related Requirements:** <br> `FR-001 – FR-004 UC-001 BR-001 – BR-003` |
| AC-002.01 | Valid Authentication | Given a registered user provides valid credentials, when the login request is submitted, then GitForge shall establish an authenticated session. |
| AC-002.02 | Invalid Credentials | Given invalid credentials are submitted, when GitForge evaluates authentication, then authentication shall fail. |
| AC-002.03 | Protected Access | Given a user is not authenticated, when the user requests an authenticated-only operation, then GitForge shall deny protected access. <br> **Related Requirements:** <br> `FR-005 – FR-009 UC-002 BR-004` |
| AC-003.01 | Logout | Given an authenticated session exists, when the user signs out, then the current authenticated session shall be terminated. |
| AC-003.02 | Post-Logout Protection | Given the user has logged out, when the former session attempts to access protected functionality, then GitForge shall require authentication again. <br> **Related Requirements:** <br> `FR-008 UC-003` |
| AC-004.01 | Successful Creation | Given the user is authenticated and provides valid repository data, when repository creation is submitted, then GitForge shall create the repository metadata and corresponding physical Git repository. |
| AC-004.02 | Ownership | Given a repository is successfully created, when ownership is assigned, then the authenticated creator shall become its owner. |
| AC-004.03 | Duplicate Name | Given the current user already owns a repository with the same normalized repository name, when another repository with that name is requested, then GitForge shall reject the request. |
| AC-004.04 | Invalid Name | Given the repository name violates the approved naming rules, when creation is requested, then GitForge shall reject the request. |
| AC-004.05 | Visibility | Given repository creation is requested, when a visibility value is provided, then only supported V1.0.0 visibility values shall be accepted. |
| AC-004.06 | Consistency | Given physical repository initialization or required metadata persistence fails, when repository creation cannot complete consistently, then GitForge shall not report the repository as successfully created. <br> **Related Requirements:** <br> `FR-013 – FR-020 UC-004 BR-011 – BR-016 BR-032 – BR-035` |
| AC-005.01 | Owned Repository List | Given an authenticated user owns repositories, when the repository listing interface is opened, then those owned repositories shall be available in the listing. |
| AC-005.02 | Empty List | Given the authenticated user owns no repositories, when the repository listing interface is opened, then GitForge shall present an appropriate empty state rather than an error. <br> **Related Requirements:** <br> `FR-021 UC-005` |
| AC-006.01 | Accessible Repository | Given the actor has permission to read the repository, when repository details are requested, then GitForge shall return permitted repository metadata. |
| AC-006.02 | Repository Not Found | Given the target repository does not exist, when it is requested, then GitForge shall return defined not-found behavior. |
| AC-006.03 | Unauthorized Private Repository | Given the repository is private and the actor is unauthorized, when repository details are requested, then protected repository information shall not be exposed. <br> **Related Requirements:** <br> `FR-022 – FR-028 UC-006 BR-017 – BR-024` |
| AC-007.01 | Owner Update | Given the authenticated user owns the repository, when the visibility is changed to a supported value, then the new visibility shall be persisted. |
| AC-007.02 | Unsupported Visibility | Given an unsupported visibility value is submitted, when the update is requested, then GitForge shall reject it. |
| AC-007.03 | Non-Owner Update | Given an authenticated user does not own the repository, when that user attempts to change repository visibility, then GitForge shall deny the operation. <br> **Related Requirements:** <br> `FR-084 FR-085 UC-007 BR-076 BR-077` |
| AC-008.01 | Confirmation Required | Given the owner initiates repository deletion, when the destructive action is presented, then explicit confirmation shall be required. |
| AC-008.02 | Owner Only | Given an authenticated non-owner attempts repository deletion, when authorization is evaluated, then deletion shall be denied. |
| AC-008.03 | Consistent Deletion | Given repository deletion succeeds, when the operation completes, then metadata and physical repository storage shall follow the approved deletion strategy. <br> **Related Requirements:** <br> `FR-086 – FR-088 UC-008 BR-078 – BR-080` |
| AC-009.01 | Authorized Browsing | Given the actor has repository read permission, when the repository browser is opened, then GitForge shall permit supported repository inspection. |
| AC-009.02 | Unauthorized Browsing | Given the actor does not have repository read permission, when repository browsing is requested, then GitForge shall deny access. |
| AC-009.03 | Missing Physical Repository | Given application metadata exists but physical repository storage is unavailable, when repository browsing is requested, then GitForge shall fail predictably and shall not fabricate repository content. <br> **Related Requirements:** <br> `FR-029 UC-009 BR-081` |
| AC-010.01 | Branch Retrieval | Given a readable repository contains branches, when branch information is requested, then GitForge shall return branch information derived from repository state. |
| AC-010.02 | Read Authorization | Given the actor is unauthorized for the repository, when branches are requested, then GitForge shall not expose the branch list. <br> **Related Requirements:** <br> `FR-030 UC-010 DR-044 DR-086` |
| AC-011.01 | Commit History Retrieval | Given a valid readable repository and revision context, when commit history is requested, then GitForge shall return supported commit information. |
| AC-011.02 | Repository Authorization | Given the repository is inaccessible to the actor, when commit history is requested, then GitForge shall deny the request. <br> **Related Requirements:** <br> `FR-031 UC-011 DR-045 DR-087` |
| AC-012.01 | Valid Commit | Given the commit exists in an accessible repository, when commit details are requested, then GitForge shall display supported commit metadata. |
| AC-012.02 | Invalid Commit | Given the commit identifier cannot be resolved, when commit details are requested, then GitForge shall return defined failure behavior. <br> **Related Requirements:** <br> `FR-032 UC-012` |
| AC-013.01 | Valid Tree | Given a valid repository revision, when the repository tree is requested, then GitForge shall return supported tree entries. |
| AC-013.02 | Invalid Revision | Given the requested revision cannot be resolved, when tree browsing is requested, then GitForge shall reject the operation. <br> **Related Requirements:** <br> `FR-033 FR-035 UC-013 DR-046 DR-048` |
| AC-014.01 | Supported Text File | Given the requested file exists and is supported for text viewing, when the file is opened, then GitForge shall return the file content. |
| AC-014.02 | Repository Content Safety | Given repository content contains HTML-like or executable-looking content, when it is displayed, then GitForge shall not automatically treat that repository content as trusted application code. |
| AC-014.03 | Unsupported Binary File | Given the requested content is not supported for normal text rendering, when it is opened, then GitForge shall not incorrectly render it as ordinary trusted text. <br> **Related Requirements:** <br> `FR-034 UC-014 NFR-092 – NFR-094 BR-083 BR-084` |
| AC-015.01 | Public Clone | Given a repository is public and anonymous Git read is enabled, when a supported Git Client performs clone, then GitForge shall permit the read operation without requiring authentication. |
| AC-015.02 | Git Compatibility | Given clone is authorized, when Git Smart HTTP negotiation occurs, then the response shall remain compatible with the supported Git client. <br> **Related Requirements:** <br> `FR-036 – FR-039 UC-015 UC-016 BR-022 BR-025` |
| AC-016.01 | Valid Credential | Given the repository is private and a valid supported credential belonging to an authorized user is supplied, when clone is requested, then GitForge shall permit the clone. |
| AC-016.02 | Missing Credential | Given the repository is private and no valid authentication exists, when clone is requested, then GitForge shall deny access. |
| AC-016.03 | Unauthorized Identity | Given authentication succeeds but the user lacks repository read permission, when clone is requested, then GitForge shall deny access. |
| AC-016.04 | Revoked Token | Given a revoked Personal Access Token is supplied, when clone authentication is attempted, then authentication shall fail. <br> **Related Requirements:** <br> `FR-040 FR-041 UC-016 UC-021 UC-023` |
| AC-017.01 | Authorized Fetch | Given the actor has repository read permission, when a supported Git Client performs fetch, then GitForge shall permit the fetch operation. |
| AC-017.02 | Unauthorized Fetch | Given repository read authorization fails, when fetch is requested, then GitForge shall reject the operation. |
| AC-017.03 | No Server Modification | Given a normal fetch operation succeeds, when the use case completes, then the hosted Git repository shall not be modified by the read operation. <br> **Related Requirements:** <br> `FR-042 UC-017 UC-023` |
| AC-018.01 | Authorized Push | Given a valid supported credential resolves to the repository owner, when `git push` is performed, then GitForge shall authorize and execute the supported receive-pack operation. |
| AC-018.02 | Anonymous Push | Given no authenticated identity exists, when a push is attempted, then GitForge shall reject the operation before repository modification. |
| AC-018.03 | Non-Owner Push | Given a valid authenticated user does not have repository write permission, when push is attempted, then GitForge shall reject the operation. |
| AC-018.04 | Public Repository | Given a repository is public, when an unauthorized user attempts to push, then public visibility shall not grant write access. |
| AC-018.05 | Git Process Failure | Given receive-pack execution fails, when the push cannot complete successfully, then GitForge shall not report a successful push. |
| AC-018.06 | Repository Path Safety | Given the target repository identifier is unsafe, when the push request is processed, then GitForge shall reject it before unsafe filesystem or process execution. <br> **Related Requirements:** <br> `FR-043 – FR-049 UC-018 UC-019 UC-024 BR-026 – BR-031` |
| AC-019.01 | Token Creation | Given the user is authenticated and submits valid token metadata, when token creation succeeds, then GitForge shall create a token associated with that user. |
| AC-019.02 | Secure Secret | Given a token is created, when its credential is generated, then the secret shall be cryptographically suitable for authentication. |
| AC-019.03 | One-Time Plaintext Handling | Given a token has been generated, when the creation response is displayed, then plaintext token exposure shall be limited to the approved creation workflow. |
| AC-019.04 | Non-Reversible Storage | Given token metadata is persisted, when stored credential data is inspected, then the original plaintext token shall not be recoverable from ordinary persistent storage. |
| AC-019.05 | Token Ownership | Given a user creates a token, when the token is stored, then the current authenticated user shall be recorded as its owner. <br> **Related Requirements:** <br> `FR-050 – FR-054 UC-020 BR-041 – BR-045` |
| AC-020.01 | Valid Token | Given a valid active token is supplied, when token authentication occurs, then GitForge shall resolve the request to the token owner. |
| AC-020.02 | Invalid Token | Given an invalid token is supplied, when authentication occurs, then no authenticated user identity shall be established. |
| AC-020.03 | Revoked Token | Given a revoked token is supplied, when authentication occurs, then GitForge shall reject the credential. |
| AC-020.04 | Authorization Still Required | Given token authentication succeeds, when the requested repository operation is protected, then GitForge shall still evaluate repository authorization separately. <br> **Related Requirements:** <br> `FR-055 FR-056 FR-057 FR-059 UC-021 BR-046 – BR-050 BR-051` |
| AC-021.01 | Owner Revocation | Given the token belongs to the authenticated user, when revocation is requested, then GitForge shall persist the revoked state. |
| AC-021.02 | Future Authentication | Given revocation has succeeded, when the token is subsequently used, then authentication shall fail. |
| AC-021.03 | Other User's Token | Given a token belongs to another user, when the current user attempts to revoke it, then GitForge shall deny the operation. |
| AC-021.04 | Persistence Failure | Given revocation cannot be persisted, when the operation fails, then GitForge shall not report that the token was successfully revoked. <br> **Related Requirements:** <br> `FR-058 – FR-060 UC-022 BR-047 BR-049` |
| AC-022.01 | Owner Read | Given the repository is private and the authenticated user is the owner, when read access is requested, then GitForge shall permit the operation. |
| AC-022.02 | Unauthenticated Read | Given the repository is private and no authenticated identity exists, when protected read access is requested, then GitForge shall deny access. |
| AC-022.03 | Unauthorized Authenticated User | Given the repository is private and the authenticated user lacks read permission, when protected read access is requested, then GitForge shall deny access. |
| AC-022.04 | URL Knowledge | Given an unauthorized actor knows the repository URL or identifier, when the private repository is requested, then knowledge of the identifier alone shall not grant access. <br> **Related Requirements:** <br> `FR-024 FR-026 FR-028 FR-061 FR-063 UC-023 BR-019 – BR-024 BR-055` |
| AC-023.01 | Owner Write | Given the authenticated user owns the repository and satisfies supported credential requirements, when a write operation is requested, then GitForge shall permit the operation. |
| AC-023.02 | Non-Owner Write | Given an authenticated user lacks repository write permission, when a write is requested, then GitForge shall deny it. |
| AC-023.03 | Anonymous Write | Given no authenticated identity exists, when a repository write is requested, then GitForge shall reject it. |
| AC-023.04 | UI Independence | Given a protected write endpoint is invoked directly, when server-side authorization fails, then the operation shall be denied regardless of any UI state. <br> **Related Requirements:** <br> `FR-061 FR-062 FR-064 FR-065 FR-066 UC-024 BR-026 – BR-031 BR-051 – BR-054` |
| AC-024.01 | Valid Repository Path | Given a valid repository identifier, when GitForge resolves physical repository storage, then the resulting path shall remain within the configured repository root. |
| AC-024.02 | Traversal Attempt | Given a repository identifier contains traversal or equivalent unsafe path input, when path resolution is attempted, then GitForge shall reject the request. |
| AC-024.03 | No Arbitrary Client Path | Given a client supplies repository-related input, when storage is resolved, then the client shall not be able to select an arbitrary host filesystem path. <br> **Related Requirements:** <br> `FR-067 FR-068 FR-076 BR-015 BR-016 BR-036 – BR-038` |
| AC-025.01 | Missing Repository | Given application repository metadata exists but the physical Git repository is missing, when a dependent operation is requested, then GitForge shall fail predictably. |
| AC-025.02 | No Fabricated State | Given authoritative Git repository content is missing, when the application handles the failure, then GitForge shall not silently create replacement Git history. |
| AC-025.03 | Diagnostic Logging | Given a repository-storage failure occurs, when the operation fails, then sufficient non-secret diagnostic context shall be recorded. <br> **Related Requirements:** <br> `FR-069 FR-070 FR-098 DR-023 NFR-032 NFR-073` |
| AC-026.01 | Approved Read Service | Given an authorized Git read operation, when GitForge executes a Git service, then only the approved read-capable service shall be used. |
| AC-026.02 | Approved Write Service | Given an authorized Git write operation, when GitForge executes a Git service, then only the approved write-capable service shall be used. |
| AC-026.03 | Arbitrary Command Input | Given user-controlled input attempts to alter the executable or inject unrestricted shell syntax, when the request is processed, then GitForge shall prevent arbitrary command execution. |
| AC-026.04 | Repository Binding | Given a Git process is started, when the target repository is supplied to the process, then it shall be the repository already resolved and authorized by GitForge. <br> **Related Requirements:** <br> `FR-071 – FR-074 BR-062 – BR-065 NFR-009 IR-062 – IR-069` |
| AC-027.01 | Invalid Input | Given submitted application data fails validation, when GitForge processes the request, then the operation shall be rejected. |
| AC-027.02 | No Invalid Persistence | Given validation fails, when the operation terminates, then invalid state shall not be persisted through the rejected workflow. |
| AC-027.03 | User Feedback | Given validation fails through the web interface, when the response is presented, then understandable validation feedback shall be shown. <br> **Related Requirements:** <br> `FR-075 – FR-078 FR-082 IR-012 IR-024 IR-091 – IR-094` |
| AC-028.01 | No Secrets | Given an operation fails, when an error response is generated, then reusable credentials and protected configuration shall not be intentionally disclosed. |
| AC-028.02 | HTTP Semantics | Given an HTTP operation fails, when GitForge returns the response, then the response shall use appropriate failure semantics for the condition. |
| AC-028.03 | Production Stack Trace Protection | Given GitForge is running in production configuration, when an unexpected exception occurs, then raw development stack traces shall not be intentionally exposed to ordinary users. |
| AC-028.04 | Git Failure Compatibility | Given a Git Smart HTTP operation fails, when GitForge responds, then failure handling shall remain compatible with the supported Git-client interaction as far as practical. <br> **Related Requirements:** <br> `FR-079 – FR-083 NFR-089 – NFR-091 IR-095 – IR-100` |
| AC-029.01 | Git Failure Log | Given a Git process fails unexpectedly, when the failure is handled, then GitForge shall record useful diagnostic context. |
| AC-029.02 | Storage Failure Log | Given repository filesystem access fails, when the failure is handled, then GitForge shall record useful diagnostic context. |
| AC-029.03 | Secret Exclusion | Given an operational failure involves authentication, when diagnostic information is written, then plaintext reusable credentials shall not be intentionally logged. <br> **Related Requirements:** <br> `FR-096 – FR-098 UC-025 NFR-071 – NFR-074 BR-085 – BR-087` |

## Change and verification control

For current behavior, inspect source, exact migration, interface controls and V2 contract rather than assuming old planned/deferred functionality. Historical conditions and exclusions remain in the catalog; V2 same-repository PRs, branch creation/default selection, bounded PDF and built-in checks supersede some V1 exclusions but do not introduce fork, approval review, branch protection, SSH transport, distributed storage or arbitrary execution. Record exact candidate and check result; current documentation revision itself is not execution evidence. Verify candidate-specific test applicability and target recovery, worker and visual gates independently before release/operational approval.

## Evidence and detailed sources

- [Full SRS evidence](Evidence/Deliverables/01-Specification/SRS.md)
- [Functional requirements](Evidence/04-functional-requirements.md)
- [Non-functional requirements](Evidence/05-non-functional-requirements.md)
- [Use case specifications](Evidence/10-detailed-use-case-specifications.md)
- [Acceptance criteria](Evidence/11-user-stories-and-acceptance-criteria.md)
- [V2 feature contract](../05-Implementation/Evidence/Features/repository-collaboration.md)

[Return to phase index](README.md)
