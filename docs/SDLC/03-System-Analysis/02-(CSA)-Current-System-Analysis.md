# Current System Analysis

**Baseline:** GitForge source main 0530e6febb0ce175be9d30b5b21aa65e87f945eb. Historical approved V1.0.0 requirements and release evidence retain their original scope; newer RE contracts describe implemented development additions. This revision is documentation, not release or production authorization.

## Current system context and actors

Account user → browser React SPA → Laravel versioned API → PostgreSQL metadata and managed native Git subprocess/storage. Standard Git client uses Smart HTTP discovery/upload-pack/receive-pack; read depends on visibility and valid auth where required, write is owner-only. PAT identifies account, not a UI session. Dedicated Laravel queue worker performs controlled object/tree/connectivity checks on a pinned revision; no repository code/YAML execution. GitHub hosts the engineering repository and CI, not every repository managed by GitForge.

| Subsystem | Current source-backed behavior | Constraint or gap |
| --- | --- | --- |
| Identity | Session authentication, account identity and PAT issue/list/revoke. | Reusable credentials not exposed in logs; target session/origin/TLS separate. |
| Repository lifecycle | Valid metadata with owner/visibility and managed bare initialization; rename keeps logical ID/storage. | Metadata/Git divergence requires compensation/recovery; deletion/archival not claimed as implemented. |
| Permission | Owner mutation, owner-only private visibility, public read, permitted signed-in PR contribution. | Nested PR/run/files enforce repository scope; authorship does not permit owner merge. |
| Browser | Branch/tag/commit/tree/text/PDF and expandable file sidebar; selected refs and bounded previews. | Native Git data authoritative; unsupported/binary/file errors use controlled fallback. |
| Smart HTTP | Native discovery and upload-pack/receive-pack under authorized transport. | Structured Git args, validated refs/path, bounded process/transfer time; no arbitrary shell. |
| PR workflow | Same-repo branch pair, three-dot merge-base comparison and exact reviewed hashes; conflicts/stale reject. | Durable preparing/merging state and atomic CAS ref updates; no force overwrite. |
| Actions | Pinned commit, run/status/log results and owner cancellation with queue. | One active queued/running per repo; stopped worker leaves queued; no script execution. |
| Operation | Reference host setup and diagnostic controls. | Current production target, paired recovery, supervision and performance limits not verified. |

![Current system context and trust boundary](Diagrams/current-system-context-dark.svg)

*Source-backed logical context including Git transport, managed storage, metadata and checks.* [Editable PlantUML source](Diagrams/current-system-context-dark.puml).

## As-is access and mutation analysis

Session-protected requests use backend policy and nested repository scoping; Smart HTTP resolves access independently from web UI. Metadata points to ID-based Git store; native Git owns refs/objects. For merge, validate actor, request/refs and exact reviewed commits, prepare merge commit, persist merging record before atomic ref transaction; reconcile later if process interrupts after ref update. Rejected stale/conflicting request does not force-update user refs. Worker records only controlled outputs and preserves cancel if a step completes concurrently.

## Threats and improvement gaps

Current critical risks include unauthorized private content through direct/nested calls, path/ref/process misuse, credential leakage, SQL/Git divergence, stale or concurrent ref update, oversized input and worker failure. Source and historical proof address selected boundaries, not all environments. Environment-specific HTTPS/permissions/retention, paired restore, manual keyboard/theme/narrow QA and actual worker supervision require candidate/target evidence.

Distinguish current application behavior from static demo: fictional records simulate navigation and workflow interaction, not real account sessions, Git requests, merge commits or queued jobs.

## Evidence and detailed sources

- [System context](Evidence/02-system-context-analysis.md)
- [Authentication](Evidence/05-authentication-analysis.md)
- [Authorization](Evidence/06-authorization-analysis.md)
- [Repository lifecycle](Evidence/07-repository-lifecycle-analysis.md)
- [Trust boundaries](Evidence/15-trust-boundary-analysis.md)
- [Failures](Evidence/16-failure-and-exception-analysis.md)

[Return to phase index](README.md)
