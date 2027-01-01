# Go-Live and Handover

> **Verified source baseline:** main commit [0530e6febb0ce175be9d30b5b21aa65e87f945eb](https://github.com/Farhad-V/Web-Git-Hosting-Platform/commit/0530e6febb0ce175be9d30b5b21aa65e87f945eb), January 1, 2027. Evidence refers to that exact historical candidate. This deliverable specifies work and does not itself execute tests or authorize deployment.

## Go-live readiness and handover package (proposed)

A live Git hosting service involves persistent PostgreSQL + bare repository storage, real HTTPS Smart HTTP transport, session API and supervised worker. GitHub Pages hosts a static fictional demo only; no public Git hosting, production endpoint, account or operations staffing is established by CI.

| Handover item | Acceptance criterion and evidence |
| --- | --- |
| Runtime manifest | Approved Linux target/HTTPS, actual source SHA, frontend asset hash, PHP/Git/PostgreSQL version, deployed time and approved service owner |
| Access/configuration | Non-root identity, correct storage root and permissions, protected key/env/credentials references (no values); TLS, CORS/session/CSRF/browser routing |
| Database & Git recovery | Effective migrations, paired writer-drained backup ID/checksum, restore evidence and compatible recovery procedure; approved RPO/RTO/retention |
| Git transport and collaboration | Actual clone/fetch/push/denials, rename/default branches, V2 stale/conflict/owner merge and prepared recovery; worker checks and cancel/restart |
| Operations procedures | Liveness/readiness plus functional checks, worker supervision, monitoring thresholds, log retention and incident/recovery authority |
| User guidance | Supported repository/roles/PAT and manual browser scope, known exclusions and prototype distinction; actual support channel only if established |
| Release evidence | Exact candidate check links, target/manual smoke, residual risks, operational acceptance and rollback decision |

## Proposed go-live checks and communication

| Check | Expected actual observation | Status |
| --- | --- | --- |
| HTTPS ingress and built assets | Correct host/key/TLS, SPA/API routes, selected revision and no inappropriate debug | Not run |
| Basic smoke | [smoke-test](../../../deployment/scripts/smoke-test.sh) checks frontend root and /up using HTTPS; liveness only | Not run on target |
| Readiness and DB/storage/Git | PostgreSQL connectivity and schema, writable private repository root, executable, actual auth query | Source scoped health tests pass; target unknown |
| Sessions, permissions and native transport | Owner account/PAT fixture, public read/private concealment, unauthorized write unchanged refs, logout/revocation | Exact backend e2e pass; target not run |
| Collaboration and queue | Branch create/default, expected SHA/conflict merge, SQL/ref consistency, prepared recovery; pinned checks/worker/cancel | Exact source cases pass; manual V2 worker/recovery unchecked |
| UI and support | Actual light/dark, keyboard/focus, narrow layout, PDF fallback; known limitations understood | Manual target acceptance unchecked |
| Backup recovery and operations | Coordinated DB/Git set and correct application/key, authorized restore evidence, observed signals and actual responsible contacts | Not established |

Review exact source runs [Backend CI](https://github.com/Farhad-V/Web-Git-Hosting-Platform/actions/runs/53062494801), [Release Readiness](https://github.com/Farhad-V/Web-Git-Hosting-Platform/actions/runs/53062494914), [Documentation Diagrams](https://github.com/Farhad-V/Web-Git-Hosting-Platform/actions/runs/53062494859); deployment validation was path-filtered on baseline, target checks remain independent. Stop on failure; keep writers paused until compatible recovery and acceptance, not simply server process restart. Smoke must use authorized synthetic data and protect tokens, private source, session cookies and logs. Communicate actual approved release impact and recovery steps only to authorized recipients; no external communication performed.

![Deployment validation and handover checks](diagrams/10-deployment-validation.svg)

*Actual target acceptance remains pending.* [Editable PlantUML source](diagrams/10-deployment-validation.puml).

## Handover acceptance record

| Field | Observation |
| --- | --- |
| Target / source / assets / release timestamp | No actual deployment observed |
| Service owner, worker/backup operator, escalation contact and availability expectation | Not assigned/approved |
| Recovery-point reference and compatibility / backup verification | Target unavailable; V2 recovery test pending |
| Acceptance cases, actual results and failures | Not executed on host |
| Residual risks, next review, authorized reopen | Pending actual evidence and decision |

Handover is successful only after actual identified target and relevant acceptance/ownership evidence. A tag or GitHub Release can exist without deploying an application.

## Source and verification references

- [Health and observability](Evidence/09-observability-and-health.md)
- [Validation](Evidence/10-deployment-validation.md), [M6 historical milestone](Evidence/12-m6-milestone-review.md)
- [Maintenance and operations](../08-Maintenance-Evolution/README.md)

[Return to phase index](README.md)
