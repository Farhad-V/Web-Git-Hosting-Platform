# Business Requirements Specification

**Baseline:** GitForge source main 0530e6febb0ce175be9d30b5b21aa65e87f945eb. Historical approved V1.0.0 requirements and release evidence retain their original scope; newer RE contracts describe implemented development additions. This revision is documentation, not release or production authorization.

## Business problem and service outcomes

GitForge provides a focused self-hostable alternative for users who need control over repository identity, storage and credential lifecycle while maintaining native Git-client interoperability. It demonstrates software engineering and access request boundaries; no customer adoption, revenue or signed service commitments are recorded.

| Business need | Observable acceptance | Boundary / current contract |
| --- | --- | --- |
| Retain owner control | Authorized owner creates valid repository metadata and durable native Git store, chooses visibility, protected data concealed. | RE-F02/06, RE-S01/02. |
| Use familiar tooling | Git clients clone/fetch authorized data, owner PAT allows valid push, revoked/invalid credentials rejected. | RE-F03/04, RE-N02; standard Smart HTTP only. |
| Understand history and content | Branch/tag/commit/tree/file displayed according to selected Git refs; previews bounded and fallback offered. | RE-F05/07; no arbitrary executable content. |
| Review repository changes | Same-repository request, comparison and discussion; only owner merges reviewed hashes. | RE-F08–10; no forks, approvals or branch protection. |
| Obtain scoped automated checks | Owner starts/cancels pinned built-in object/tree/connectivity checks and sees persisted results. | RE-F11/RE-I05; available worker required; not arbitrary CI. |
| Operate safely | Coordinated DB/Git backup and target runtime configuration, worker supervision and diagnostics. | RE-N01/05/06, RE-D02; target acceptance pending. |
| Make software understandable | Readable themes, navigation and traceable evidence. | RE-F12, RE-N04/07; candidate-specific manual QA. |

![Product context and user outcomes](../01-Project-Planning/Diagrams/Project-Definition/project-context.svg)

*Logical product context, not a deployed service.* [Editable PlantUML source](../01-Project-Planning/Diagrams/Project-Definition/project-context.puml).

## Business constraints and change acceptance

No organization/team membership model, billing, SSH, distributed Git storage or arbitrary repository-provided workflow runner exists in current scope. Private repository visibility governs nested PR/comments, logs, Actions and content as well as root lookup. An owner action must preserve repository identity and Git objects on rename; remote clients must update URL.

An intended outcome must have actual observable success and negative scenarios before acceptance. Prior V1 published baseline and newer V2 source contracts are distinct from public production operation. Maintain new work in approved backlog, and preserve explicit decisions on release identity, production target, retention and recovery rather than assuming business sign-off.

## Evidence and detailed sources

- [Project problem](../01-Project-Planning/Evidence/Project-Definition/project-problem-statement.md)
- [Product goals](../01-Project-Planning/Evidence/Project-Definition/project-goals-and-objectives.md)
- [Functional requirements](Evidence/04-functional-requirements.md)

[Return to phase index](README.md)
