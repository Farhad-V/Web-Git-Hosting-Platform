# Performance and Security

> **Verified source baseline:** main commit [0530e6febb0ce175be9d30b5b21aa65e87f945eb](https://github.com/Farhad-V/Web-Git-Hosting-Platform/commit/0530e6febb0ce175be9d30b5b21aa65e87f945eb), January 1, 2027. Evidence refers to that exact historical candidate. This deliverable specifies work and does not itself execute tests or authorize deployment.

## Performance and resource boundaries

GitForge reads repository metadata from PostgreSQL and repository objects/refs from native Git. Git subprocesses and comparisons are bounded; V2 PR comparison previews are limited to 256 KiB with invalid UTF-8 safely replaced, and checks execute only pin/existence/tree/connectivity logic, not arbitrary repository code. Representative local response measurement is not a public load test, SLA or capacity limit.

| Formal performance case | Exact observed scope and decision |
| --- | --- |
| TC-PERF-001 / NFR-023, NFR-024 | Exact release gate [PerformanceTest](../../../backend/tests/Feature/Performance/PerformanceTest.php) printed metadata 20 samples p95 0.002064 s (2.0 s threshold), and repository browser 20 samples p95 0.006809 s (3.0 s threshold). Both pass under controlled synthetic local fixtures on GitHub runner. Not real network/browser performance, concurrent load or production capacity. |
| TC-PERF-002 | Historical representative clone measurement is preserved; current real Git read suite passes functional behavior; no new timed clone result in exact baseline log. |
| TC-PERF-003 | Historical representative push measurement remains evidence at its own candidate; current native write suite passes functional behavior; no new measured production push result. |

## Proposed performance and resiliency measurements

| Workload | Isolated test and measures | Acceptance criterion to establish |
| --- | --- | --- |
| Metadata, branch/tree/browser | Synthetic repository counts, file sizes and ref history; p50/p95/p99, query/process latency and memory | Scoped historic representative thresholds above; separate target workload/SLO based on observed need |
| Smart HTTP clone/fetch/push | Controlled repositories of representative sizes, isolated simultaneous requests, request size/timeouts, disk/network/process/DB and status | Correct object/hash, no unauthorized writes, safe rejection and memory/CPU/storage bounds; target throughput/latency thresholds not agreed |
| Concurrent PR merge and close | Simulate ref change/conflict/concurrent close; inspect durable merge proposal, CAS and actual ref/hash plus SQL state | No stale/inadvertent ref changes; reconcile interrupted merge without overwriting user refs |
| Actions queue | Observe queued/running duration, one active run/repo, stale jobs, worker restart and cancel race | Pinned commit, bounded checks, cancellation preserved; target worker backlog/latency goals unestablished |
| Paired backup/restore | Writer drain, checksum, actual restore SQL/Git objects, refs and application checks | Agreed recovery time/point, retention and target workload; current checklist incomplete |

## Security scope and original test cases

Owner-centric authorization applies on server even when controls hidden. Verify public read versus private concealment, owner write and token lifecycle; test constrained process arguments and storage isolation; validate wrong nested repository IDs and absence of unauthorized data/ref mutation. Form/route inputs are read via controlled paths, never shell interpolation. Do not log PAT raw value/hash, passwords, authorization headers, Git packet data, private files or session secrets.

| Original case ID | Historical specified outcome | Current scoped verification mechanism and gap |
| --- | --- | --- |
| TC-SEC-001 | SQL Injection Attempt in Authentication Input | SqlInjectionSecurityTest with invalid auth inputs; exact suite passed, not penetration testing. |
| TC-SEC-002 | SQL Injection Attempt in Repository Input | SqlInjectionSecurityTest repository input cases; verify unchanged persisted state. |
| TC-SEC-003 | Command Injection Through Repository Identifier | ProcessInjectionSecurityTest and runner tests; no arbitrary executable from input. |
| TC-SEC-004 | Path Traversal Through Browser Path | RepositoryBrowserTest and process/path validation; exact expected controlled path/response. |
| TC-SEC-005 | Private Repository Concealment Through API | PrivateRepositoryConcealmentSecurityTest and repository feature tests; verify allowed owner. |
| TC-SEC-006 | Private Repository Concealment Through Git HTTP | Real Smart HTTP read/write and concealment tests; target proxy/TLS separate. |
| TC-SEC-007 | Raw PAT Is Never Included in Token Listing | PersonalAccessTokenTest and service tests check raw token shown once and listing metadata only. |
| TC-SEC-008 | Revoked PAT Cannot Authenticate | PAT service/API and Git authentication tests; revocation denial expected. |
| TC-SEC-009 | CSRF Protection Rejects Invalid State-Changing Request | CsrfSecurityTest and auth feature tests; target browser/session config separately. |
| TC-SEC-010 | Production Configuration Does Not Enable Unsafe Debug Defaults | DeploymentSecurityTest covers checked-in production-safe defaults; actual config not known. |
| TC-SEC-011 | Sensitive Files Are Not Intended for Direct Web Exposure | DeploymentSecurityTest and OrphanRepositorySecurityTest; actual web root/permission review separately. |
| TC-SEC-012 | Git Process Cannot Execute Arbitrary Binary | GitCommandRunnerTest and process security suites enforce central executable/arguments; target OS policy separate. |

![Authorization test case specification](Diagrams/02-test-case-specification-authorization.svg)

*Historical test design and current executable evidence are distinct.* [Editable PlantUML source](Diagrams/02-test-case-specification-authorization.puml).

## V2 collaboration and storage security gates

| Boundary | Expected negative behavior and positive control |
| --- | --- |
| Repository SQL/Git authority | Missing storage with metadata is not silently recreated; orphan storage without metadata is not automatically adopted; failed initialize leaves existing data intact. |
| PR merge and scoped resources | Unauthorized private request/comment/check IDs concealed; owner-only merge; expected hash mismatch/close/conflict rejected and refs unchanged. Reconcile prepared merge only if actual proposed commit reachable. |
| Actions | One active queued/running per repo; commit pinned, only three builtin checks; cancellations persisted even if current Git check finishes concurrently; no source code execution. Worker supervision target-dependent. |
| Secret and deployment boundaries | HTTPS, protected environment/key and PAT hashes, non-root runtime, Git storage outside public roots. Actual effective configuration, ingress and file permissions need host review. |

## Dependency and residual security evidence

Exact backend CI and Release Readiness successful ([Backend CI](https://github.com/Farhad-V/Web-Git-Hosting-Platform/actions/runs/53062494801), [Release Readiness](https://github.com/Farhad-V/Web-Git-Hosting-Platform/actions/runs/53062494914)); both 227 tests/1,153 assertions. Composer locked audit reported no security vulnerability advisories. npm installation reported 16 full-tree vulnerabilities (12 moderate, 2 high, 2 critical); the separate production-only high-threshold audit reported zero vulnerabilities. The development-tree report is not resolved by the scoped production pass; review advisory applicability, lockfile changes and upgrade compatibility separately. No full vulnerability-free, penetration test, supply-chain certification or production TLS claim follows. Use [security testing](Evidence/14-security-testing.md), [storage testing](Evidence/07-repository-storage-testing.md) and [Git process testing](Evidence/08-git-process-execution-testing.md) for original cases and evidence.

## Defect and acceptance evidence

Record candidate, actor, visibility, token scope/identity without secret, request/Git operation, initial DB/ref status, expected and actual response/refs, sanitized logs, correlated failures and impact. Pair denied request with safe allowed control; check no unauthorized exposure or mutation and preserve actual user refs when recovering. Unresolved data integrity/confidentiality, high-impact dependency finding or incompatible target recovery blocks relevant release decision. Production access, performance, worker supervision and coordinated restore remain separately unverified.

## Source and verification references

- [Security testing](Evidence/14-security-testing.md), [authorization testing](Evidence/06-authorization-testing.md)
- [Observability and failure cases](Evidence/15-observability-and-failure-testing.md)
- [Storage and process boundaries](Evidence/07-repository-storage-testing.md), [Git process testing](Evidence/08-git-process-execution-testing.md)

[Return to phase index](README.md)
