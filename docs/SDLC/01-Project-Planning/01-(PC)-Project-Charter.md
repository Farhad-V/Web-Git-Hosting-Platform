# Project Charter

**Lifecycle workstream — GitForge.** Retrospective, source-backed summary for the current documentation structure; existing dated evidence remains authoritative and does not imply fresh sign-off, production deployment or new product scope.

**Purpose.** Build a portfolio-oriented, self-hosted web Git hosting platform for repository owners who need a browser, native Git operations and explicit authorization without a full distributed platform.

| Area | Definition |
| --- | --- |
| Problem | Manual filesystem/SSH work or reliance on a third-party host makes ownership, browsing and credentials harder to control. |
| Goal | Manage public/private repositories, read Git objects, authorize native Smart HTTP clone/fetch/push, and deliver an understandable, testable architecture. |
| Stakeholders | Project owner, repository owners, authorized readers, operators, evaluators and future contributors. |
| Product boundary | Owner-centric permissions; no organization/fork model, SSH transport, distributed storage, branch protection or arbitrary workflow runners. |
| Acceptance | Traceable functional/security checks, reproducible build and operational instructions; candidate-specific manual acceptance is separate. |

V2 adds same-repository pull requests, controlled merge, built-in integrity checks and revision browsing improvements. The historic charter is approved for V1; this canonical summary does not create new approval.

## Evidence and detailed sources

- [Project definition](Evidence/Project-Definition/README.md)
- [Historical charter and scope](Evidence/Project-Definition/project-scope.md)
- [Goals](Evidence/Project-Definition/project-goals-and-objectives.md)
- [Success criteria](Evidence/Project-Definition/project-success-criteria.md)

[Return to phase index](README.md)
