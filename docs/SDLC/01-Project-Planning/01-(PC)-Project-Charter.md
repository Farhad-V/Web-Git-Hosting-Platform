# Project Charter

**Baseline:** GitForge source main 0530e6febb0ce175be9d30b5b21aa65e87f945eb. Historical approved V1.0.0 requirements and release evidence retain their original scope; newer RE contracts describe implemented development additions. This revision is documentation, not release or production authorization.

## Product need, outcome and scope

GitForge addresses the need for independent, self-hostable control over repository storage and credentials without requiring a broad commercial hosting service. Native Git objects and refs, not a second SQL object store, are authoritative for history. A Laravel API/React client provides permission-controlled browsing, repository metadata and standard Git Smart HTTP. The product demonstrates engineering scope, not commercial customer contracts.

| Outcome | Observable result | Boundary |
| --- | --- | --- |
| Repository control | Authenticate, create repositories, set visibility and browse authorized history. | Repository owner-centric: private owner access; public read; no organizations or collaborator grants. |
| Standard Git clients | Clone/fetch permitted refs and push under owner authorization via revocable PAT. | Native Smart HTTP; no SSH or custom protocol. |
| Review changes | Same-repo branch comparison, discussion and owner merge under reviewed hashes. | Fork, approval-review, branch-protection and required-merge-check functionality absent. |
| Bounded checks | Validate committed object, tree and connectivity under dedicated queue worker. | No repository-provided scripts/YAML or arbitrary build runners. |
| Reliable operations | Clear storage/configuration/diagnostics and coordinated backup/recovery. | No public deployment, service SLA, signed commercial or capacity commitment. |

## Accountability and constraints

Project owner sets scope/release priorities and actual authorization. Repository owners administer owned GitForge repositories; permitted signed-in participants may propose/comment on readable repositories, public visitors may read public content. Operators manage storage, worker, health and recovery under target approval; reviewer/evaluator roles inspect source/evidence, not automatically privileged app accounts. No team staffing or contractual availability is asserted. Historical V1 charter approved on 2026-08-17; newer V2 development reviewed separately.

![Stakeholder ecosystem and accountability](Diagrams/Project-Definition/stakeholder-ecosystem.svg)

*Project planning roles; not a staffed operational SLA.* [Editable PlantUML source](Diagrams/Project-Definition/stakeholder-ecosystem.puml).

## Success and acceptance criteria

| Criterion | Acceptance evidence |
| --- | --- |
| Authorized users can register, sign in, and manage their repositories | Authentication/API journeys and invalid-input checks |
| Private data remains concealed and mutations enforce permissions | Anonymous, non-owner, owner, CSRF, and token tests |
| Git clients can clone/fetch/push committed data without corruption | Real Git transport tests and appropriate large-stream checks |
| Browsing reflects Git-native history and refs | Branch, tag, commit, tree, and blob checks |
| Pull requests reject stale or conflicting merges and retain recoverable state | Comparison hashes, atomic refs, concurrent-close, and recovery tests |
| Actions checks complete under a running worker and preserve cancellation | Queue/run tests and operational worker verification |
| UI is understandable in both themes and narrow layouts | Lint/tests/build plus keyboard, layout, and visual scenarios |
| Deployment and recovery procedures are reproducible | Migrations, readiness, deployment validation, backup/restore evidence |
| Documentation navigation and release paths remain usable | Local link checks, exact-case path checks, and release gate |

## Change and exit decision

Review requirements, rules and actor permissions for the exact candidate. Failing, skipped or unexecuted relevant evidence remains visible; merge, tag/release and operational deployment are separate gates. The user-facing prototype uses fictional data and is not server authentication or Git operation evidence. Product scope changes require requirement and affected risks updated before implementation. Publish or deploy only with separate authorization.

## Evidence and detailed sources

- [Project definition](Evidence/Project-Definition/README.md)
- [Historical charter and scope](Evidence/Project-Definition/project-scope.md)
- [Goals](Evidence/Project-Definition/project-goals-and-objectives.md)
- [Success criteria](Evidence/Project-Definition/project-success-criteria.md)

[Return to phase index](README.md)
