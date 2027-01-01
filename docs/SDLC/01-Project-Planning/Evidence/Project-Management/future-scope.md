# Future scope

These are historical options for future planning. The owner selected the bounded protected-branch/review slice of PB-06; other options remain unprioritized and outside implementation.

| Option | Decisions needed before delivery |
| --- | --- |
| Organizations and team permissions | Membership model, roles, repository policies, and migration strategy |
| Fork and cross-repository pull requests | Ownership boundaries, ref access, comparison, and authorization |
| Reviews and protected branches | Selected bounded candidate: exact branch, one nominated non-author reviewer, mandatory current-head built-in checks, no owner bypass while rule active. |
| Arbitrary CI runners or workflow YAML | Isolation, secret handling, execution limits, trust boundaries, and operator model |
| SSH transport | Key lifecycle, command restrictions, authentication, and deployment |
| Repository archive/deletion | Recovery window, retention, authorization, and coordinated storage handling |
| Distributed storage | Consistency, backup/recovery, replication, and failure handling |

The selected Actions implementation runs built-in repository checks only. Changing that boundary needs a separate design and approval. See [current scope](../Project-Definition/project-scope.md), [roadmap](product-roadmap.md), and [backlog refinement](backlog-refinement.md).

## PB-06 / issue #168: proposed acceptance boundaries

This table captures the original refinement. The owner selected the reviews/protected-branch vertical slice, with one nominated reviewer and no exemption while a rule is enabled.

| Candidate | Proposed measurable acceptance criteria |
| --- | --- |
| Reviews and protected branches (recommended first) | Owner sets repository-scoped protected-branch rule; distinct authorized reviewers can approve an exact head commit; stale approvals are invalidated on push; direct Git pushes and web merges enforce the same rule atomically; denied actions cannot move refs; tests cover owner exemptions, concurrent updates, stale head, rollback and visibility. |
| Organizations / teams | Owner creates a team; invite and membership transitions are auditable; read/write/admin permissions enforced consistently in browser and Git transport; revocation blocks next request; private names remain concealed; migration preserves existing individual ownership. |
| Forks and cross-repository PRs | Explicit visibility and ownership inheritance policy; isolated storage; accessible fork clone/push; cross-repository comparison and merge pin reviewed refs; tests reject unauthorized parent/fork access, stale refs and incompatible histories. |
| SSH transport | Unique key lifecycle, revocation, strict command allowlist and Git-only forced command; no shell access; equivalent repository authorization; timeout and malformed request regression; keys absent from logs. |
| Archive/deletion | Explicit archive/read-only versus deletion and recovery-window semantics; owner-only authorization; no orphan DB or Git storage after interruption; coordinated backup/restore and idempotent retries. |
| Arbitrary runners / distributed storage | Do not implement as part of this backlog item. First separate security design, execution isolation, resource limits, secrets, worker trust and recovery contract; then owner approval and isolated integration tests. |

Selected #168 candidate: [protected branches and reviews](../../../05-Implementation/Evidence/Features/protected-branches-and-reviews.md). The selected scope is implemented and requires CI/review before merge; organizations, forks, SSH, arbitrary runners, deletion and distributed storage remain excluded. No new release or deployment is implied.
