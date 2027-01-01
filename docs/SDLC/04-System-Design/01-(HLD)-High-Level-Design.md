# High-Level Design (HLD)

[Phase index](README.md) · [SDLC map](../DELIVERABLES.md)

**Baseline:** GitForge source at `0530e6febb0ce175be9d30b5b21aa65e87f945eb`; current standalone Web Git Hosting Platform, not ResumeFolio/ProjectForge. This document consolidates implemented design and reference deployment; historical milestone approval does not establish a newly deployed service.

## Architecture objectives and system context

GitForge provides a self-hostable web interface for native Git repository storage and collaboration. The web browser and standard Git client are different consumers of the same controlled application boundary. A repository owner manages metadata, branches, merges and built-in checks; an authenticated or anonymous reader sees public repository material, while private repositories remain owner-only. Authentication decides the actor; authorization decides the requested operation on the repository. Neither URL guessing nor UI state is authority.

| Driver | Existing design | Verification boundary |
|---|---|---|
| Standard Git interoperability | Native Git Smart HTTP upload-pack and receive-pack | Real Git read/write end-to-end feature tests |
| Simple maintainable delivery | React SPA and modular Laravel 12 monolith; distinct Actions worker | Dependency lockfiles, API tests, application build |
| Data authority | PostgreSQL metadata versus native bare Git object/ref state | Migration constraints, storage resolution, recovery evidence |
| Access isolation | Repository ownership/public visibility policy; revocable Git PAT | Private concealment, non-owner push, revoked credentials |
| Safe Git execution | Structured argument arrays, controlled executable, bounded request/process | Process-injection and Git runner tests |
| Concurrent collaboration | Exact reviewed commit IDs, per-repository merge lock, atomic Git ref transaction and durable merge record | Stale refs, competing changes, recovery scenarios |
| Observable failure | Liveness, dependency readiness, correlated structured logs | Dependency failure and observability test suites |

## Component architecture

GitForge is one application with internal service boundaries, not independent microservices. Browser UI uses typed JSON API calls and web sessions. Standard Git clients use a separate protocol-specific route group and PAT-based Basic authentication where required. Laravel brokers both kinds of repository operation to a storage service and controlled native Git process.

| Component | Source surface | Responsibility / contract |
|---|---|---|
| Web client | `frontend/src/App.tsx`, feature modules, `lib/api.ts` | Routing, dashboards, repository code browser, collaboration, settings, one-time token view |
| API entry | `backend/routes/api.php`, V1 controllers/requests/resources | CSRF/session lifecycle, validated versioned resources, safe errors |
| Repository policy | `app/Policies/RepositoryPolicy.php` | View public or owner, create authenticated, update/write owner |
| Git HTTP gateway | `routes/git.php`, GitSmartHttpController, GitCredentialAuthenticator | Resolve logical namespace in DB, authorize service, validate protocol content type |
| Repository storage service | `RepositoryStorageService.php` | Numeric-ID physical mapping, containment checks, bare initialization and validation |
| Native subprocess boundary | `GitCommandRunner.php`, `GitSmartHttpService.php` | Controlled Git binary and structured arguments, time limits, binary-safe transfer |
| Browser/workflow service | `RepositoryBrowserService.php`, `RepositoryWorkflowService.php` | Resolve actual refs/objects, tree and bounded blobs/PDF, compare, create branch and guarded merge |
| Collaboration API and worker | `RepositoryCollaborationController.php`, `RunRepositoryChecks.php` | PR/comment/run records, queued built-in checks, guarded lifecycle |
| Persistence | `database/migrations/`, models | Users, repositories, PAT hashes, PR records, comments, run history, framework sessions/queues |
| Observability | `RequestObservability.php`, `HealthService.php` | Request correlation, safe diagnostic events, core dependency readiness |

![Formal component UML](Diagrams/Architecture/component-uml.svg)

[Editable PlantUML](Diagrams/Architecture/component-uml.puml) · [Full SVG](Diagrams/Architecture/component-uml.svg). The view expresses internal responsibilities, not separate deployable applications.

## Data authority and consistency

PostgreSQL owns identity, repository ID/owner/name/visibility, PAT metadata and collaboration records. Physical native Git owns commits, objects, trees, branches, tags and HEAD. No database representation duplicates native refs or blob content as authoritative state. The logical username/name path is resolved to the repository record; the storage directory uses its immutable numeric ID. Renaming metadata does not change the physical directory or repository ID. Branch creation and default-branch changes operate on real Git refs/HEAD, not a separate SQL field.

A database row with missing physical storage produces controlled failure; it must never be repaired by silently creating an empty bare repository. An unexpected bare directory without the corresponding metadata must not be automatically adopted. Database and Git objects cannot participate in a single ACID transaction. Repository initialization rolls back DB changes and performs guarded cleanup on failure; merge recovery uses an explicit intermediate record and native ref verification. Backup/recovery must address both stores together, not just Laravel database migrations.

## Execution environments and deployment boundary

Local developer configuration runs Vite at 127.0.0.1:5173, Laravel at 127.0.0.1:8000, PostgreSQL and system Git. Vite proxies /api to the backend; the Git client addresses the backend Smart HTTP endpoint directly. Laravel database queue configuration and a separate worker are necessary to process Actions jobs. The worker does not execute repository code.

The reference production topology is a single Linux host with HTTPS Nginx ingress, static React dist, PHP-FPM, Laravel, private PostgreSQL 18, managed bare repositories outside web roots and supervised Laravel worker. PHP 8.4 is the validated reference baseline. Nginx and PHP-FPM configuration, preflight/smoke and backup scripts are in deployment/. These files are a reference package, not proof of installation. A production target needs dedicated service identity, protected secrets, database/storage persistence, worker supervision, certificate and origin configuration, and a tested recovery process. Docker, Kubernetes, Redis, distributed storage and SSH Git transport are not established requirements.

![Formal deployment UML (reference topology)](Diagrams/Architecture/deployment-uml.svg)

[Editable PlantUML](Diagrams/Architecture/deployment-uml.puml) · [Full SVG](Diagrams/Architecture/deployment-uml.svg)

## Security and operational architecture

Browser session authentication with protected mutations and CSRF is distinct from Git Smart HTTP credentials. Git PATs are displayed once, assigned to a user, stored as SHA-256 digest and identifier, and revoked by timestamp. PAT validation does not grant blanket write rights; owner check occurs before storage access. Anonymous public reads are supported; private JSON APIs conceal unauthorized repositories with not-found behavior. Smart HTTP's Basic challenge and unauthorized/forbidden responses follow its separate protocol contract. Do not equate public with writable.

The Git runner constructs Symfony Process from configured executable plus validated arguments, not shell interpolation. Storage service resolves a configured absolute root and checks containment, symlinks, bare repository structure and existence. Smart HTTP validates service and content type and counts request bytes (default 100 MiB) even for chunked input; default Git timeout is 30 seconds. Text browsing and PDF have separate limits. Production must restrict runtime OS permissions, avoid public storage exposure and keep APP_DEBUG false. Logs exclude credentials, stdout/stderr, Git payloads and command arguments; correlation ID and logical operation aid troubleshooting without revealing repository content.

Liveness is /up. Readiness is an API route outside web/session middleware, checking database, storage, Git and configuration. It is not a per-repository integrity scan and does not assert every queued job can execute. Alerts, thresholds and actual deployment monitoring remain target-specific work.

## Design decisions and alternatives

| Choice | Rationale and consequence |
|---|---|
| Modular monolith rather than microservices | Fewer operational boundaries while policies and services remain independently testable; worker process is separate runtime, not new service authority |
| PostgreSQL metadata plus Git-native object state | Native client compatibility and direct Git reading; coordinated recovery required |
| Indexed ID-based storage rather than user-chosen filesystem paths | Stable through rename, isolates namespace validation from filesystem containment |
| First-party session and independent PAT | Browser avoids reusable PAT storage; Git client uses ordinary credential handling; revocation and ownership tested separately |
| Native Git processes rather than implementing protocol engine | Standard Git semantics and mature tool; process input, resource and error boundaries essential |
| Built-in checks only rather than arbitrary CI | No execution of untrusted project code; does not provide generic YAML workflow, approvals or required-check enforcement |

The historical approved ADRs remain authoritative for their dated release scope. Current PR and Actions capabilities extend older V1 deferrals; do not silently change them in historical records.

## Evidence and detailed sources

- [System design description](Evidence/Deliverables/01-Architecture/SDD.md) · [Architecture decisions](Evidence/02-architecture-decisions.md) · [Container architecture](Evidence/03-container-architecture.md)
- [Repository storage](Evidence/08-repository-storage-design.md) · [Security design](Evidence/14-security-design.md) · [Low-level design](02-%28LLD%29-Low-Level-Design.md)
- [Technology rationale](Evidence/TECHNOLOGY-DECISIONS.md) · [Reference deployment](../../../deployment/README.md) · [Current collaboration](../05-Implementation/Evidence/Features/repository-collaboration.md)

[Return to phase index](README.md)
