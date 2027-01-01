# System Requirements Specification

**Baseline:** GitForge source main 0530e6febb0ce175be9d30b5b21aa65e87f945eb. Historical approved V1.0.0 requirements and release evidence retain their original scope; newer RE contracts describe implemented development additions. This revision is documentation, not release or production authorization.

## System context and external interfaces

The actual browser SPA uses versioned Laravel API and session/CSRF. PostgreSQL owns metadata, credential hashes and workflow state. Managed native bare Git owns refs and objects. Standard Git client communicates via Smart HTTP; subprocesses use structured arguments and validated ref/path boundaries. GitForge's own hosted repositories are distinct from the engineering repository on GitHub.

| ID | Boundary | Requirement |
| --- | --- | --- |
| RE-I01 | Browser/API | Use versioned APIs, session authentication, CSRF-protected mutations, and controlled errors |
| RE-I02 | Git client/transport | Honor Smart HTTP discovery/read/write protocol with token authentication and repository authorization |
| RE-I03 | Backend/Git | Use structured process arguments, validated refs/paths, bounded input, and controlled timeouts |
| RE-I04 | Metadata/Git storage | Keep ID-based managed storage separate from names; coordinate backup/recovery across both stores |
| RE-I05 | Actions/queue | Dispatch to gitforge-actions, retain run state/results, and preserve cancellation against concurrent completion |
| RE-I06 | Development/production | Local frontend 5173 proxies API to backend 8000; production uses appropriate public origins and runtime profiles |
| RE-I07 | Engineering/GitHub | Preserve source, review, CI, and version identity; hosted GitForge repositories are distinct from this engineering repository |

![Historical V1 interface context](Diagrams/07-interface-requirements.svg)

*Historical V1 requirements-level interface context; current product also includes same-repository pulls and bounded checks as described above.* [Editable PlantUML source](Diagrams/07-interface-requirements.puml).

## System behavior and quality constraints

| ID | Quality requirement | Verification |
| --- | --- | --- |
| RE-N01 | Preserve metadata and managed Git data across normal operations and controlled failure paths | Storage/compensation tests and coordinated recovery review |
| RE-N02 | Bound transport/preview inputs and subprocess execution | Stream/size/time-limit tests; inspect configuration |
| RE-N03 | Make concurrent merge decisions against reviewed refs | Hash, atomic-ref, concurrent-close, and recovery checks |
| RE-N04 | Provide readable light/dark surfaces, keyboard focus, responsive layout, and reduced-motion/fallback behavior | Frontend tests/build plus browser/accessibility scenarios |
| RE-N05 | Expose controlled health and diagnostic information without leaking credentials | Readiness and observability/security tests |
| RE-N06 | Keep delivery reproducible through lockfiles, migrations, CI, and documented runtime | Build/audit/deployment gates |
| RE-N07 | Separate historical evidence from current candidate validation | Exact commit/environment and skipped checks recorded |

For target operation use actual Nginx/PHP-FPM profile, appropriate origins/TLS, permissions, migrations, paired PostgreSQL/Git backup and supervised dedicated gitforge-actions worker. A stopped worker leaves queued work pending. Built-in checks only validate pinned commit/tree/connectivity. Modern merge-tree requires Git 2.38+ per collaboration contract. Runtime versions come from actual lockfiles and CI; current target capacity unknown.

## System security and privacy constraints

| ID | Requirement | Evidence |
| --- | --- | --- |
| RE-S01 | Enforce repository permissions server-side and conceal private data from unauthorized callers | API/policy/security tests |
| RE-S02 | Require owner authority for repository settings, push, branches/default changes, merge, and Actions mutations | Owner/non-owner and anonymous cases |
| RE-S03 | Protect session mutations with CSRF and apply throttling | Middleware and request tests |
| RE-S04 | Persist non-reversible token hashes, reject revoked/invalid credentials, and avoid logging secrets | Token and credential-safe logging tests |
| RE-S05 | Validate paths, refs, nested resource ownership, process arguments, and input limits | Traversal/injection/scoping/boundary tests |
| RE-S06 | Keep Git storage outside public roots and use appropriate TLS/least privilege in production | Deployment/security review |
| RE-S07 | Limit collection/exposure to required metadata and respect repository visibility in previews/workflows | Serialization/policy and privacy review |

Separate metadata from native Git authority, and never permit one store's recovery alone to claim consistency. Token secret shown once; hash stored; no reusable plaintext/log exposure. Public visibility can reveal Git author identity and committed content; privacy/retention choices remain target-specific. Separate app security requirements from legal compliance and actual deployment operation.

## Acceptance and compatibility boundaries

V1 historical requirement catalogs include conditional/deferred behavior; newer RE integration requirements describe current contracts. Full individual FR/NFR/DR/IR catalogs and acceptance IDs are preserved in [SRS](04-%28SRS%29-Software-Requirements-Specification.md); source and validation trace in RTM. No numerical operational guarantees inferred. Release and production gates remain explicit and separate.

## Evidence and detailed sources

- [Interface requirements](Evidence/07-interface-requirements.md)
- [Data requirements](Evidence/06-data-requirements.md)
- [Non-functional requirements](Evidence/05-non-functional-requirements.md)
- [Security/privacy requirements](Evidence/security-and-privacy-requirements.md)

[Return to phase index](README.md)
