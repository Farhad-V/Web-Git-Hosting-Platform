# Stakeholder Requirements Specification

**Baseline:** GitForge source main 0530e6febb0ce175be9d30b5b21aa65e87f945eb. Historical approved V1.0.0 requirements and release evidence retain their original scope; newer RE contracts describe implemented development additions. This revision is documentation, not release or production authorization.

## Stakeholder actors and access boundaries

| Stakeholder | Need | Requirement group |
| --- | --- | --- |
| Repository owner | Reliable hosting, visibility, credentials, history, and controlled merges | RE-F01 to RE-F11, RE-S01 to RE-S05 |
| Permitted signed-in participant | Discover public code and propose/discuss changes without owner authority | RE-F05, RE-F07, RE-F09, RE-S01 |
| Public visitor | Read public content without exposing private repositories | RE-F05, RE-F07, RE-S01 |
| Operator | Observe health, supervise workers, and recover coherent data | RE-I04 to RE-I06, RE-N01, RE-N05, RE-D02 |
| Maintainer | Reproducible implementation, tests, compatibility, and documentation | RE-N06, RE-N07, RE-I07 |
| Project owner/reviewer | Scope integrity, acceptance evidence, and honest release status | RE-N07 and all acceptance criteria |

Repository owners control mutation; public visitors and permitted signed-in readers can browse readable content. For V2 same-repository requests, signed-in readable actors propose or discuss, author/owner may close/reopen, only owner merges. The Git client actor uses appropriate token auth when required; an authenticated nonowner does not gain write/private rights. A system operator is an infrastructure role, not an installed administrator UI or claimed staff position.

## Existing current story catalog

| Story | User need | Requirements |
| --- | --- | --- |
| US-R01 | As a user, I can authenticate and end my session so access is controlled | RE-F01, RE-S03 |
| US-R02 | As an owner, I can create a repository and set visibility | RE-F02, RE-S01 |
| US-R03 | As an owner, I can use a revocable token with my Git client | RE-F03, RE-F04, RE-S04 |
| US-R04 | As a permitted reader, I can find branches, history, files, and tags | RE-F05, RE-F07 |
| US-R05 | As an owner, I can rename without losing Git storage | RE-F06, RE-N01 |
| US-R06 | As an owner, I can create/select branches without overwriting existing refs | RE-F08, RE-I03 |
| US-R07 | As a permitted participant, I can propose and discuss same-repository changes | RE-F09, RE-S01 |
| US-R08 | As an owner, I can merge only the changes I reviewed | RE-F10, RE-N03 |
| US-R09 | As an owner, I can run/cancel built-in checks and inspect results | RE-F11, RE-I05 |
| US-R10 | As a browser user, I can read the interface in my preferred theme and viewport | RE-F12, RE-N04 |
| US-R11 | As an operator, I can verify health and recover metadata and Git together | RE-N05, RE-I04, RE-D02 |

## Current use-case catalog

| ID | Actor and goal | Preconditions and result |
| --- | --- | --- |
| UC-R01 | User registers/signs in | Valid input; authenticated session or controlled validation/auth failure |
| UC-R02 | Owner creates/manages a repository | Signed in; valid metadata; controlled managed storage and visibility |
| UC-R03 | Owner issues/revokes Git token | Authenticated account; secret shown once; revoked token no longer authenticates |
| UC-R04 | Git client clones/fetches/pushes | Repository permission and valid credentials where required; Git-compatible response |
| UC-R05 | Reader browses code/history | Repository readable; valid branch/path; bounded content or controlled fallback |
| UC-R06 | Owner manages branch/default | Existing source/target; no silent replacement of an existing branch |
| UC-R07 | Permitted user proposes/discusses a request | Same repository and distinct valid branches; scoped request/comments |
| UC-R08 | Owner merges a request | Open request and reviewed hashes; reject stale/conflicting state and reconcile interrupted prepared merge |
| UC-R09 | Owner runs/cancels built-in checks | Committed branch; permitted queue operation; eventual recorded result under active worker |
| UC-R10 | Browser user changes appearance | Theme choice persists and applies consistently |

[Earlier compact role/workflow model](Diagrams/use-case.svg) · [Historical evidence and editable source](Evidence/use-case-diagram.md).

![Current actor and authorization use cases](Diagrams/current-role-use-cases-dark.svg)

*Source-backed representative access cases; operation-specific ownership, visibility and review controls apply.* [Editable PlantUML source](Diagrams/current-role-use-cases-dark.puml).

## Historical approved V1 user stories

These US identifiers retain historical intent and may include conditional or excluded capabilities, rather than automatically current source. Individual AC identifiers and priority mapping are in the SRS and RTM.

| ID | Historical user story | Need |
| --- | --- | --- |
| US-001 | Register Account | As a Visitor, I want to create a GitForge account, so that I can use authenticated Git hosting capabilities. <br> **Acceptance Criteria:** |
| US-002 | Sign In | As a registered user, I want to authenticate with GitForge, so that I can access protected functionality. <br> **Acceptance Criteria:** |
| US-003 | Sign Out | As an Authenticated User, I want to sign out, so that my authenticated session is terminated when I finish using GitForge. <br> **Acceptance Criteria:** |
| US-004 | Create Repository | As an Authenticated User, I want to create a Git repository, so that I can host Git projects on GitForge. <br> **Acceptance Criteria:** |
| US-005 | View My Repositories | As an Authenticated User, I want to view repositories I own, so that I can navigate to and manage my hosted projects. <br> **Acceptance Criteria:** |
| US-006 | View Repository Details | As an authorized repository reader, I want to view repository metadata, so that I can understand the repository's identity and current configuration. <br> **Acceptance Criteria:** |
| US-007 | Change Repository Visibility | As a Repository Owner, I want to change my repository's visibility, so that I can control whether the repository is publicly readable or private. <br> **Acceptance Criteria:** |
| US-008 | Delete Repository | As a Repository Owner, I want to delete an owned repository, so that I can permanently remove repositories I no longer need. <br> **V1.0.0 status:** Conditional until final scope resolution. <br> **Acceptance Criteria:** |
| US-009 | Browse Repository | As an authorized repository reader, I want to browse repository contents in the web application, so that I can inspect a project without cloning it. <br> **Acceptance Criteria:** |
| US-010 | List Branches | As an authorized repository reader, I want to view repository branches, so that I can navigate different lines of development. <br> **Acceptance Criteria:** |
| US-011 | View Commit History | As an authorized repository reader, I want to view commit history, so that I can understand repository changes over time. <br> **Acceptance Criteria:** |
| US-012 | View Commit Details | As an authorized repository reader, I want to inspect a commit, so that I can understand a specific repository change. <br> **Acceptance Criteria:** |
| US-013 | Browse Repository Tree | As an authorized repository reader, I want to navigate repository directories and files, so that I can inspect project structure. <br> **Acceptance Criteria:** |
| US-014 | View File Content | As an authorized repository reader, I want to view supported file content, so that I can inspect source code and project files through GitForge. <br> **Acceptance Criteria:** |
| US-015 | Clone Public Repository | As a Git user, I want to clone an accessible public repository, so that I can obtain a local copy using a standard Git client. <br> **Acceptance Criteria:** |
| US-016 | Clone Private Repository | As a Repository Owner, I want to clone my private repository, so that I can work with it locally while keeping it inaccessible to unauthorized users. <br> **Acceptance Criteria:** |
| US-017 | Fetch Repository Updates | As a Git user with repository read access, I want to fetch repository updates, so that my local repository can receive current remote objects and references. <br> **Acceptance Criteria:** |
| US-018 | Push Repository Changes | As a Repository Owner, I want to push Git changes to my repository, so that GitForge stores my remote project history. <br> **Acceptance Criteria:** |
| US-019 | Create Personal Access Token | As an Authenticated User, I want to create a Personal Access Token, so that I can authenticate supported Git operations without using my web-session password. <br> **Acceptance Criteria:** |
| US-020 | Authenticate Git with Personal Access Token | As a Git user, I want to authenticate Git operations using a Personal Access Token, so that GitForge can securely resolve my Git requests to my user identity. <br> **Acceptance Criteria:** |
| US-021 | Revoke Personal Access Token | As an Authenticated User, I want to revoke one of my Personal Access Tokens, so that the credential can no longer authenticate future requests. <br> **Acceptance Criteria:** |
| US-022 | Protect Private Repository Reads | As a Repository Owner, I want my private repository to be inaccessible to unauthorized actors, so that private repository information remains confidential. <br> **Acceptance Criteria:** |
| US-023 | Protect Repository Writes | As a Repository Owner, I want repository writes restricted to authorized identities, so that other users cannot modify my repository. <br> **Acceptance Criteria:** |
| US-024 | Isolate Repository Storage | As a System Operator, I want GitForge repositories confined to the configured repository root, so that repository requests cannot access arbitrary filesystem locations. <br> **Acceptance Criteria:** |
| US-025 | Fail Safely on Missing Repository Storage | As a System Operator, I want GitForge to detect missing physical repository storage, so that inconsistent state is diagnosable and does not produce fabricated Git history. <br> **Acceptance Criteria:** |
| US-026 | Execute Only Approved Git Services | As a System Operator, I want GitForge to execute only approved Git service operations, so that Git functionality does not become arbitrary command execution. <br> **Acceptance Criteria:** |
| US-027 | Receive Safe Validation Feedback | As a user, I want invalid input to produce understandable feedback, so that I can correct my request. <br> **Acceptance Criteria:** |
| US-028 | Receive Safe Error Responses | As a user or Git Client, I want failures to return appropriate responses without exposing sensitive internal information, so that failures are understandable without weakening system security. <br> **Acceptance Criteria:** |
| US-029 | Diagnose Git Operation Failure | As a System Operator, I want meaningful diagnostic logging for Git and repository failures, so that I can identify operational problems. <br> **Acceptance Criteria:** |

## Historical V1 use-case index

The approved V1 index retains the original UC identifiers and historical actors. Current same-repository workflow use cases are described by UC-R, separate from the original V1 model.

| ID     | Use Case                              | Primary Actor                     |
| ------ | ------------------------------------- | --------------------------------- |
| UC-001 | Register User Account                 | Visitor                           |
| UC-002 | Authenticate User                     | Visitor                           |
| UC-003 | Logout                                | Authenticated User                |
| UC-004 | Create Repository                     | Authenticated User                |
| UC-005 | List Owned Repositories               | Authenticated User                |
| UC-006 | View Repository                       | Authorized repository reader      |
| UC-007 | Change Repository Visibility          | Repository Owner                  |
| UC-008 | Delete Repository                     | Repository Owner                  |
| UC-009 | Browse Repository                     | Authorized repository reader      |
| UC-010 | List Branches                         | Authorized repository reader      |
| UC-011 | View Commit History                   | Authorized repository reader      |
| UC-012 | View Commit Details                   | Authorized repository reader      |
| UC-013 | Browse Repository Tree                | Authorized repository reader      |
| UC-014 | View File Content                     | Authorized repository reader      |
| UC-015 | Discover Git Read Service             | Git Client                        |
| UC-016 | Clone Repository                      | Git Client                        |
| UC-017 | Fetch Repository                      | Git Client                        |
| UC-018 | Discover Git Write Service            | Git Client                        |
| UC-019 | Push Repository Changes               | Git Client                        |
| UC-020 | Create Personal Access Token          | Authenticated User                |
| UC-021 | Authenticate Git Request with PAT     | Git Client                        |
| UC-022 | Revoke Personal Access Token          | Authenticated User                |
| UC-023 | Authorize Repository Read             | Supporting authorization use case |
| UC-024 | Authorize Repository Write            | Supporting authorization use case |
| UC-025 | Diagnose Repository Operation Failure | System Operator                   |

## Stakeholder interaction, conflict and resolution

Authentication does not grant global access. Separate guest/public read from owner-only write and private concealment; public authorship does not grant merge authority. A valid merged workflow may still be unverified in a production configuration. The project owner sets scope, publication or deployment decisions; evaluator can explore fictional static prototype without touching records. Review affected actor, resource, accepted and rejected behavior and tests before changing policy; do not broaden capabilities from an unverified UI action.

## Evidence and detailed sources

- [Stakeholders](../01-Project-Planning/Evidence/Project-Definition/stakeholders-and-external-systems.md)
- [Stakeholder needs](Evidence/stakeholder-needs.md)
- [Actors and external systems](Evidence/03-actors-and-external-systems.md)
- [Authorization matrix](Evidence/12-authorization-requirements-matrix.md)



[Return to phase index](README.md)
