# Monitoring and Reliability

> **Verified source baseline:** main commit [0530e6febb0ce175be9d30b5b21aa65e87f945eb](https://github.com/Farhad-V/Web-Git-Hosting-Platform/commit/0530e6febb0ce175be9d30b5b21aa65e87f945eb), January 1, 2027. Evidence refers to that exact historical candidate. This deliverable specifies work and does not itself execute tests or authorize deployment.

## Proposed monitoring catalogue and signal boundaries

GitForge reliability includes actual HTTPS ingress, PHP/Laravel, PostgreSQL and physical Git storage consistency, native Git subprocess behavior and a supervised Actions worker. Monitoring is a proposed operational design, not an installed stack or ongoing service. Host, monitoring service, operator, retention, alert delivery and SLO are not established.

| Signal and source | What it establishes | Proposed investigation or responsible role |
| --- | --- | --- |
| HTTPS frontend, deep link and asset/source identity | Intended client deployment reachable; not DB or Smart HTTP | Verify actual revision and Nginx/TLS routes; target service operator |
| /up | Laravel liveness only; not DB/Git/worker | If missing inspect runtime/routing/process and logs; API operator |
| Readiness dependency checks and functional API | PostgreSQL, writable managed Git root, executable, production config and migrations; authenticated scoped query | Investigate actual effective app/config/storage and auth path separately; API/DB operator |
| Error/status ratio and latency by safe route | Real abnormal failure patterns; distinguish authority/validation rejections (404/409/422) from service failure | Compare candidate/actor/operation and scoped state; app operator |
| Native Git transport/subprocess outcomes | Clone/fetch/push completion and expected history, process timeout/error rates and limits | Verify approved synthetic repository operation; check disk, executable, ownership, network and ref state |
| Persistent metadata/Git consistency | Missing physical storage or orphan repository must fail closed; prepared PR merge durable SQL vs ref state | Preserve user refs; inspect authorized repo IDs/shas and reconciliation; do not auto-adopt or recreate |
| Actions queue and worker | Worker supervision/heartbeat, queued/running age, failed/timeout/cancel results | Verify correct gitforge-actions queue, code reload, retry delay greater than worker timeout, pinned commits; worker operator |
| Resource/backup | CPU/RAM, DB connections/queries, lock waits, disk/inode usage, paired backup age/checksum and recovery result | Plan capacity and test recovery; actual thresholds, backup retention and RPO/RTO to be agreed |

Collect minimal sanitized metadata/correlation identifiers; never log passwords, plaintext or hashed PATs, session secrets, Authorization headers, raw Git protocol payloads or private source. Expected concealed 404 and stale/conflict 409 are not by themselves availability failures. Monitor meaningful protected paths only through an authorized scope and synthetic accounts, not arbitrary mutations to real repositories.

![Liveness and readiness verification](../07-Deployment-Release/diagrams/09-observability-and-health.svg)

*Proposed signals and target checks, not a deployed monitoring stack.* [Editable PlantUML source](../07-Deployment-Release/diagrams/09-observability-and-health.puml).

## Reliability baseline and proposed acceptance

| Baseline source evidence | Operational gap |
| --- | --- |
| [Backend CI](https://github.com/Farhad-V/Web-Git-Hosting-Platform/actions/runs/53062494801): 227 backend tests, 1,153 assertions, actual PostgreSQL/Git and selected health/readiness/observability suites | Running actual service, target config and ingress health/liveness, real users and uptime not established |
| [Release Readiness](https://github.com/Farhad-V/Web-Git-Hosting-Platform/actions/runs/53062494914): same backend tests + 58 frontend tests/build/lint, scoped p95 metadata/browser samples | Representative network/host and concurrent throughput, worker latency, SLA not established |
| [Documentation Diagrams](https://github.com/Farhad-V/Web-Git-Hosting-Platform/actions/runs/53062494859): source/hash/reference checks | Documentation correctness does not certify target |
| Historical M6 deployment validation, backup coordination guards and V2 checklist | Current deployment-validation not triggered on exact baseline; actual paired restore and host acceptance pending |

Proposed cadence: check actual build/source/config immediately after authorized rollout; observe real functional smoke and worker progress under controlled fixtures; review error/resource trends, dependencies and backup freshness periodically; rehearse compatible coordinated restore before significant migration. Agree actual observation cadence, service targets, retention, alert owner and escalation channel first; there are no measured public capacity/uptime commitments or recurring production checks.

## Alert and reliability record template

| Field | Intended evidence |
| --- | --- |
| UTC time, target and actual revision | Real observed service/source/assets identity |
| Signal, threshold and evidence | Actual measurement and configured threshold; sanitized route/operation and correlation |
| Impact and severity | Availability vs integrity/confidentiality, actor/scope, specific symptoms |
| Response | Authorized safe readiness/function check and responsible operator; no implicit privileged action |
| Resolution and follow-up | Observable recovery, relevant ref/SQL state, known risks, next approved review |

No production signal, on-call recipient or operations observation has been recorded. Escalate material confidentiality, integrity and service disruption to actual authorized owners.

## Source and verification references

- [Health and observability](../07-Deployment-Release/Evidence/09-observability-and-health.md)
- [Backup/recovery maintenance](Evidence/06-backup-and-recovery-maintenance.md)
- [Known limitations](Evidence/Deliverables/02-Risks/KNOWN-LIMITATIONS.md)

[Return to phase index](README.md)
