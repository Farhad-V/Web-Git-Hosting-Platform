# Requirements Traceability Matrix

**Baseline:** GitForge source main 0530e6febb0ce175be9d30b5b21aa65e87f945eb. Historical approved V1.0.0 requirements and release evidence retain their original scope; newer RE contracts describe implemented development additions. This revision is documentation, not release or production authorization.

## Traceability mechanics and evidence codes

Trace requirement → actor/use case → source behavior → planned or observed check → candidate/release identity. Existing source IDs are distinct from verification execution. S = current source contract; H = historical V1 approval/mapping; P = current candidate, manual or target acceptance pending. Test presence identifies the verification path only. The V2 checklist records five passing workflows at deb3447, while exact final candidate and checked manual/restore gates must be reviewed independently. No executions inferred from the 141 formal V1 cases.

## Current requirements traceability

| Requirement group | Design or behavior contract | Verification area |
| --- | --- | --- |
| RE-F01, RE-F03, RE-S03, RE-S04 | [API specification](../04-System-Design/Evidence/06-api-specification.md) | Authentication and token tests |
| RE-F02, RE-F06, RE-N01, RE-S01 | [Storage design](../04-System-Design/Evidence/08-repository-storage-design.md), [authorization](../04-System-Design/Evidence/07-authorization-design-matrix.md) | Repository metadata/storage/permission tests |
| RE-F04, RE-N02, RE-I02, RE-I03 | [Git execution design](../04-System-Design/Evidence/09-git-process-execution-design.md) | Real Git transport and process tests |
| RE-F05, RE-F07 | [Browser analysis](../03-System-Analysis/Evidence/08-repository-browser-analysis.md), [current contracts](../05-Implementation/Evidence/Features/repository-collaboration.md) | Branch/commit/tag/tree/blob/PDF and sidebar tests |
| RE-F08 to RE-F11, RE-N03, RE-I05 | [Collaboration contracts](../05-Implementation/Evidence/Features/repository-collaboration.md) | Workflow/merge/recovery/Actions tests |
| RE-F12, RE-N04 | [Visual system](../05-Implementation/Evidence/Features/visual-system.md) | Frontend checks plus candidate-specific visual scenarios |
| RE-N05, RE-N06, RE-I04, RE-D02 | [Deployment runbook](../07-Deployment-Release/Evidence/04-deployment-runbook.md) | Health/deployment/audit/coordinated recovery checks |
| RE-N07, RE-I07 | [Release validation](../07-Deployment-Release/Release-History/v1/VALIDATION.md) | Exact commit, CI, limitations, and release identity |

## Current source and verification paths

| Requirement group | Implemented source / verification file | Boundary/gap |
| --- | --- | --- |
| RE-F01 / RE-S03 / FR-001–009 | [AuthenticationTest](../../../backend/tests/Feature/Api/V1/AuthenticationTest.php) | Invalid auth and session checks; target origin/TLS separate. |
| RE-F02/06 / FR-013–028 | [RepositoryTest](../../../backend/tests/Feature/Api/V1/RepositoryTest.php) | Repository creation/metadata, rename stable ID/storage, private visibility. |
| RE-F03 / FR-050–060 | [PersonalAccessTokenTest](../../../backend/tests/Feature/Api/V1/PersonalAccessTokenTest.php) | Secret lifecycle and revocation; no actual secrets published. |
| RE-F04 / FR-036–049 | [Native read E2E](../../../backend/tests/Feature/Git/GitSmartHttpReadEndToEndTest.php), [native write E2E](../../../backend/tests/Feature/Git/GitSmartHttpWriteEndToEndTest.php) | Real clone/fetch/push; relevant stream limits and denial. |
| RE-F05/07 / FR-029–035 | [RepositoryBrowserTest](../../../backend/tests/Feature/Api/V1/RepositoryBrowserTest.php) | Git-native refs, content and error/size bounds. |
| RE-S01/02/05 / FR-061–083 | [Concealment security](../../../backend/tests/Feature/Security/PrivateRepositoryConcealmentSecurityTest.php) | Owner/guest/nonowner, private data and direct denied operations. |
| RE-F08–11 / RE-N03 / RE-I05 | [RepositoryWorkflowTest](../../../backend/tests/Feature/Api/V1/RepositoryWorkflowTest.php), [workflow contracts](../05-Implementation/Evidence/Features/repository-collaboration.md) | Ref comparison and guarded merge, recovery, cancellation and scoped runs; worker operation separate. |
| RE-F12 / RE-N04 | [Frontend app](../../../frontend/src), [visual system](../05-Implementation/Evidence/Features/visual-system.md) | Lint/test/build and candidate-specific browser/keyboard review; no universal conformance. |
| RE-N05/06/07 / RE-I04/06/07 / RE-D02 | [Deployment evidence](../07-Deployment-Release/Evidence/01-deployment-plan.md), [V2 release checklist](../07-Deployment-Release/Release-History/v2/RELEASE-CHECKLIST.md) | Paired restore, target-specific deployment and release approval gates remain independent. |

## Historical approved V1 requirement and use-case mappings

These are retained grouped source tables (including historical excluded/conditional items) from the original RTM. They are not current implementation or passed-test status. V2 feature contracts supersede some historical scope exclusions.

### 8.1 Identity and Authentication

| Requirement     | Related Use Case       | User Story             | Priority | Status |
| --------------- | ---------------------- | ---------------------- | -------- | ------ |
| FR-001 – FR-004 | UC-001                 | US-001                 | Must     | Mapped |
| FR-005 – FR-009 | UC-002, UC-003         | US-002, US-003         | Must     | Mapped |
| FR-010 – FR-012 | UC-002, UC-004, UC-020 | US-002, US-004, US-019 | Must     | Mapped |

### 8.2 Repository Creation

| Requirement     | Related Use Case | User Story | Priority | Status |
| --------------- | ---------------- | ---------- | -------- | ------ |
| FR-013 – FR-020 | UC-004           | US-004     | Must     | Mapped |

### 8.3 Repository Retrieval and Visibility

| Requirement     | Related Use Case | User Story     | Priority | Status |
| --------------- | ---------------- | -------------- | -------- | ------ |
| FR-021 – FR-024 | UC-005, UC-006   | US-005, US-006 | Must     | Mapped |
| FR-025 – FR-028 | UC-006, UC-023   | US-006, US-022 | Must     | Mapped |

### 8.4 Repository Browser

| Requirement | Related Use Case       | User Story             | Priority | Status |
| ----------- | ---------------------- | ---------------------- | -------- | ------ |
| FR-029      | UC-009                 | US-009                 | Must     | Mapped |
| FR-030      | UC-010                 | US-010                 | Must     | Mapped |
| FR-031      | UC-011                 | US-011                 | Must     | Mapped |
| FR-032      | UC-012                 | US-012                 | Should   | Mapped |
| FR-033      | UC-013                 | US-013                 | Must     | Mapped |
| FR-034      | UC-014                 | US-014                 | Must     | Mapped |
| FR-035      | UC-009, UC-013, UC-014 | US-009, US-013, US-014 | Must     | Mapped |

### 8.5 Git Smart HTTP Read

| Requirement     | Related Use Case               | User Story                     | Priority | Status |
| --------------- | ------------------------------ | ------------------------------ | -------- | ------ |
| FR-036 – FR-039 | UC-015, UC-016                 | US-015                         | Must     | Mapped |
| FR-040 – FR-042 | UC-016, UC-017, UC-021, UC-023 | US-016, US-017, US-020, US-022 | Must     | Mapped |

### 8.6 Git Smart HTTP Write

| Requirement     | Related Use Case               | User Story             | Priority | Status |
| --------------- | ------------------------------ | ---------------------- | -------- | ------ |
| FR-043 – FR-049 | UC-018, UC-019, UC-021, UC-024 | US-018, US-020, US-023 | Must     | Mapped |

### 8.7 Personal Access Tokens

| Requirement     | Related Use Case | User Story | Priority | Status |
| --------------- | ---------------- | ---------- | -------- | ------ |
| FR-050 – FR-054 | UC-020           | US-019     | Must     | Mapped |
| FR-055 – FR-057 | UC-021           | US-020     | Must     | Mapped |
| FR-058 – FR-060 | UC-022           | US-021     | Must     | Mapped |

### 8.8 Core Authorization

| Requirement     | Related Use Case | User Story | Priority | Status |
| --------------- | ---------------- | ---------- | -------- | ------ |
| FR-061 – FR-063 | UC-023           | US-022     | Must     | Mapped |
| FR-064 – FR-066 | UC-024           | US-023     | Must     | Mapped |

### 8.9 Repository Storage

| Requirement     | Related Use Case                               | User Story                                             | Priority | Status |
| --------------- | ---------------------------------------------- | ------------------------------------------------------ | -------- | ------ |
| FR-067 – FR-070 | UC-004, UC-009, UC-016, UC-017, UC-019, UC-025 | US-004, US-009, US-016, US-017, US-018, US-024, US-025 | Must     | Mapped |

### 8.10 Git Process Execution

| Requirement     | Related Use Case | User Story              | Priority | Status |
| --------------- | ---------------- | ----------------------- | -------- | ------ |
| FR-071 – FR-074 | UC-015 – UC-019  | US-015 – US-018, US-026 | Must     | Mapped |

### 8.11 Validation

| Requirement     | Related Use Case | User Story | Priority | Status |
| --------------- | ---------------- | ---------- | -------- | ------ |
| FR-075 – FR-078 | Multiple         | US-027     | Must     | Mapped |

### 8.12 Error Handling

| Requirement     | Related Use Case | User Story             | Priority | Status |
| --------------- | ---------------- | ---------------------- | -------- | ------ |
| FR-079 – FR-083 | Multiple, UC-025 | US-025, US-028, US-029 | Must     | Mapped |

### 8.13 Repository Lifecycle

| Requirement     | Related Use Case | User Story | Priority                     | Status      |
| --------------- | ---------------- | ---------- | ---------------------------- | ----------- |
| FR-084 – FR-085 | UC-007           | US-007     | Should / Must-if-implemented | Mapped      |
| FR-086 – FR-088 | UC-008           | US-008     | Could / Conditional          | Conditional |

### 8.14 Web Interfaces

| Requirement     | Related Use Case                | User Story                      | Priority | Status |
| --------------- | ------------------------------- | ------------------------------- | -------- | ------ |
| FR-089 – FR-095 | UC-001 – UC-014, UC-020, UC-022 | US-001 – US-014, US-019, US-021 | Must     | Mapped |

### 8.15 Logging

| Requirement | Related Use Case        | User Story              | Priority | Status |
| ----------- | ----------------------- | ----------------------- | -------- | ------ |
| FR-096      | UC-025                  | US-029                  | Should   | Mapped |
| FR-097      | UC-020 – UC-022, UC-025 | US-019 – US-021, US-029 | Must     | Mapped |
| FR-098      | UC-025                  | US-025, US-029          | Should   | Mapped |

### 9.1 Security

| Requirement Range | Related Functional Areas                                        | Priority | Verification Direction |
| ----------------- | --------------------------------------------------------------- | -------- | ---------------------- |
| NFR-001 – NFR-018 | Authentication, authorization, repository access, Git execution | Must     | Security tests         |

### 9.2 Authentication and Session Quality

| Requirement Range | Related Artifacts              | Priority | Verification Direction |
| ----------------- | ------------------------------ | -------- | ---------------------- |
| NFR-019 – NFR-022 | UC-002, UC-003, US-002, US-003 | Must     | Feature/security tests |

### 9.3 Performance

| Requirement Range | Related Areas                 | Priority | Verification Direction              |
| ----------------- | ----------------------------- | -------- | ----------------------------------- |
| NFR-023 – NFR-025 | Web UI and repository browser | Should   | Performance testing                 |
| NFR-026 – NFR-027 | Git Smart HTTP                | Must     | Git integration/performance testing |

### 9.4 Reliability and Integrity

| Requirement Range | Related Areas                          | Priority | Verification Direction    |
| ----------------- | -------------------------------------- | -------- | ------------------------- |
| NFR-028 – NFR-033 | Git/repository operations              | Must     | Integration/failure tests |
| NFR-034 – NFR-038 | Metadata and physical repository state | Must     | Integrity tests           |

### 9.5 Availability and Recovery

| Requirement Range | Priority | Verification Direction       |
| ----------------- | -------- | ---------------------------- |
| NFR-039           | Should   | Deployment observation       |
| NFR-040 – NFR-041 | Must     | Failure/restart tests        |
| NFR-075 – NFR-077 | Should   | Backup/recovery verification |
| NFR-078           | Must     | Recovery failure tests       |

### 9.6 Maintainability and Testability

| Requirement Range | Priority                      | Verification Direction   |
| ----------------- | ----------------------------- | ------------------------ |
| NFR-042 – NFR-047 | Should / Must where specified | Design/code review       |
| NFR-048 – NFR-053 | Must                          | Test architecture review |

### 9.7 Usability and Accessibility

| Requirement Range | Priority | Verification Direction |
| ----------------- | -------- | ---------------------- |
| NFR-054 – NFR-058 | Should   | UI acceptance testing  |
| NFR-059 – NFR-062 | Should   | Accessibility review   |

### 9.8 Compatibility

| Requirement Range | Priority | Verification Direction                 |
| ----------------- | -------- | -------------------------------------- |
| NFR-063 – NFR-067 | Must     | Git client/browser compatibility tests |

### 9.9 Scalability and Observability

| Requirement Range | Priority                  | Verification Direction      |
| ----------------- | ------------------------- | --------------------------- |
| NFR-068 – NFR-070 | Should / scope constraint | Load/design review          |
| NFR-071 – NFR-074 | Should                    | Log/diagnostic verification |

### 9.10 Deployment, Portability, Privacy and Safety

| Requirement Range | Priority | Verification Direction              |
| ----------------- | -------- | ----------------------------------- |
| NFR-079 – NFR-082 | Must     | Deployment testing                  |
| NFR-083 – NFR-085 | Should   | Environment verification            |
| NFR-086 – NFR-088 | Must     | Security/privacy review             |
| NFR-089 – NFR-091 | Must     | Error-handling tests                |
| NFR-092 – NFR-094 | Must     | Content-safety tests                |
| NFR-095 – NFR-098 | Must     | 07-deployment/operational verification |

### 10. Data Requirements Traceability

| Data Requirement Range | Functional Dependency       | Priority           | Future Design Mapping              |
| ---------------------- | --------------------------- | ------------------ | ---------------------------------- |
| DR-001 – DR-007        | Identity/authentication     | Must               | User schema                        |
| DR-008 – DR-016        | Repository metadata         | Must               | Repository schema                  |
| DR-017 – DR-023        | Physical repository storage | Must               | Repository storage design          |
| DR-024 – DR-029        | Git-native objects and refs | Must               | Git storage/process design         |
| DR-030 – DR-039        | PAT metadata                | Must               | Token schema/authentication design |
| DR-040 – DR-043        | Sessions                    | Must               | Authentication/session design      |
| DR-044 – DR-048        | Repository browser          | Must               | Git repository access components   |
| DR-049 – DR-054        | Entity relationships        | Must               | Database schema                    |
| DR-055 – DR-060        | Integrity                   | Must               | Constraints/transactions/services  |
| DR-061 – DR-065        | Validation                  | Must               | Validation rules                   |
| DR-066 – DR-070        | Security                    | Must               | Security controls                  |
| DR-071 – DR-073        | Privacy                     | Must               | Privacy/security design            |
| DR-074 – DR-077        | Lifecycle                   | Must / Conditional | Lifecycle services                 |
| DR-078 – DR-081        | Retention                   | Should             | Operations design                  |
| DR-082 – DR-085        | Recovery                    | Should             | Backup/recovery design             |
| DR-086 – DR-090        | Derived Git data            | Must               | Git inspection services            |
| DR-091 – DR-094        | Operational data            | Should             | Logging/observability design       |

### 11. Interface Requirements Traceability

| Interface Requirement Range | Related System Boundary    | Priority                  | Future Design Artifact          |
| --------------------------- | -------------------------- | ------------------------- | ------------------------------- |
| IR-001 – IR-018             | Browser ↔ GitForge         | Must / Should             | UI information architecture     |
| IR-019 – IR-025             | HTTP application interface | Must                      | API/route design                |
| IR-026 – IR-040             | Git Smart HTTP             | Must                      | Git HTTP protocol design        |
| IR-041 – IR-044             | Git Client                 | Must                      | Compatibility design            |
| IR-045 – IR-050             | PostgreSQL                 | Must                      | Database design                 |
| IR-051 – IR-060             | Filesystem                 | Must                      | Repository storage design       |
| IR-061 – IR-069             | Git executable             | Must                      | Git process-execution design    |
| IR-070 – IR-075             | Runtime configuration      | Must                      | 07-deployment/configuration design |
| IR-076 – IR-081             | Logging                    | Should / Must for secrets | Observability design            |
| IR-082 – IR-085             | Authentication             | Must                      | Authentication design           |
| IR-086 – IR-090             | Authorization              | Must                      | Authorization design            |
| IR-091 – IR-094             | Validation                 | Must                      | Validation design               |
| IR-095 – IR-100             | Error responses            | Must                      | Error-handling design           |

### 13. Authorization Requirements Traceability

| Authorization Range | Primary Requirement Area | Use Cases               | User Stories                   |
| ------------------- | ------------------------ | ----------------------- | ------------------------------ |
| AR-001 – AR-005     | General authorization    | UC-023, UC-024          | US-022, US-023                 |
| AR-006 – AR-009     | Account access           | UC-001 – UC-003         | US-001 – US-003                |
| AR-010 – AR-012     | Repository creation      | UC-004                  | US-004                         |
| AR-013 – AR-018     | Repository reads         | UC-006, UC-023          | US-006, US-022                 |
| AR-019 – AR-024     | Repository writes        | UC-019, UC-024          | US-018, US-023                 |
| AR-025 – AR-028     | Repository settings      | UC-007, UC-008          | US-007, US-008                 |
| AR-029 – AR-034     | Repository browser       | UC-009 – UC-014         | US-009 – US-014                |
| AR-035 – AR-039     | PAT management           | UC-020, UC-022          | US-019, US-021                 |
| AR-040 – AR-044     | PAT authentication       | UC-021                  | US-020                         |
| AR-045 – AR-049     | Git read                 | UC-015 – UC-017, UC-023 | US-015 – US-017, US-022        |
| AR-050 – AR-055     | Git write                | UC-018, UC-019, UC-024  | US-018, US-023                 |
| AR-056 – AR-060     | Authorization failures   | UC-023 – UC-025         | US-022, US-023, US-028, US-029 |

### 14. Use Case Traceability

| Use Case                                     | Primary Functional Requirements | User Story     | Priority |
| -------------------------------------------- | ------------------------------- | -------------- | -------- |
| UC-001 Register User Account                 | FR-001 – FR-004                 | US-001         | Must     |
| UC-002 Authenticate User                     | FR-005 – FR-009                 | US-002         | Must     |
| UC-003 Logout                                | FR-008                          | US-003         | Must     |
| UC-004 Create Repository                     | FR-013 – FR-020                 | US-004         | Must     |
| UC-005 List Owned Repositories               | FR-021                          | US-005         | Must     |
| UC-006 View Repository                       | FR-022 – FR-028                 | US-006         | Must     |
| UC-007 Change Repository Visibility          | FR-084 – FR-085                 | US-007         | Should   |
| UC-008 Delete Repository                     | FR-086 – FR-088                 | US-008         | Could    |
| UC-009 Browse Repository                     | FR-029                          | US-009         | Must     |
| UC-010 List Branches                         | FR-030                          | US-010         | Must     |
| UC-011 View Commit History                   | FR-031                          | US-011         | Must     |
| UC-012 View Commit Details                   | FR-032                          | US-012         | Should   |
| UC-013 Browse Repository Tree                | FR-033, FR-035                  | US-013         | Must     |
| UC-014 View File Content                     | FR-034                          | US-014         | Must     |
| UC-015 Discover Git Read Service             | FR-036 – FR-039                 | US-015         | Must     |
| UC-016 Clone Repository                      | FR-036 – FR-041                 | US-015, US-016 | Must     |
| UC-017 Fetch Repository                      | FR-042                          | US-017         | Must     |
| UC-018 Discover Git Write Service            | FR-043 – FR-045                 | US-018         | Must     |
| UC-019 Push Repository Changes               | FR-043 – FR-049                 | US-018         | Must     |
| UC-020 Create PAT                            | FR-050 – FR-054                 | US-019         | Must     |
| UC-021 Authenticate Git Request with PAT     | FR-055 – FR-057                 | US-020         | Must     |
| UC-022 Revoke PAT                            | FR-058 – FR-060                 | US-021         | Must     |
| UC-023 Authorize Repository Read             | FR-061 – FR-063                 | US-022         | Must     |
| UC-024 Authorize Repository Write            | FR-064 – FR-066                 | US-023         | Must     |
| UC-025 Diagnose Repository Operation Failure | FR-096 – FR-098                 | US-025, US-029 | Should   |

### 15. User Story Traceability

| User Story | Use Case       | Requirement Area         | Priority |
| ---------- | -------------- | ------------------------ | -------- |
| US-001     | UC-001         | Registration             | Must     |
| US-002     | UC-002         | Authentication           | Must     |
| US-003     | UC-003         | Logout                   | Must     |
| US-004     | UC-004         | Repository creation      | Must     |
| US-005     | UC-005         | Repository listing       | Must     |
| US-006     | UC-006         | Repository retrieval     | Must     |
| US-007     | UC-007         | Visibility update        | Should   |
| US-008     | UC-008         | Repository deletion      | Could    |
| US-009     | UC-009         | Repository browser       | Must     |
| US-010     | UC-010         | Branch listing           | Must     |
| US-011     | UC-011         | Commit history           | Must     |
| US-012     | UC-012         | Commit details           | Should   |
| US-013     | UC-013         | Tree browsing            | Must     |
| US-014     | UC-014         | File viewing             | Must     |
| US-015     | UC-015, UC-016 | Public Git read          | Must     |
| US-016     | UC-016         | Private clone            | Must     |
| US-017     | UC-017         | Fetch                    | Must     |
| US-018     | UC-018, UC-019 | Push                     | Must     |
| US-019     | UC-020         | PAT creation             | Must     |
| US-020     | UC-021         | PAT authentication       | Must     |
| US-021     | UC-022         | PAT revocation           | Must     |
| US-022     | UC-023         | Read authorization       | Must     |
| US-023     | UC-024         | Write authorization      | Must     |
| US-024     | Supporting     | Repository path safety   | Must     |
| US-025     | UC-025         | Missing storage handling | Must     |
| US-026     | Supporting     | Safe Git execution       | Must     |
| US-027     | Supporting     | Validation               | Must     |
| US-028     | Supporting     | Safe errors              | Must     |
| US-029     | UC-025         | Diagnostics              | Should   |

### 21. Negative Requirement Traceability

| Requirement     | Required Negative Scenario          |
| --------------- | ----------------------------------- |
| FR-061 / AR-016 | Anonymous private repository access |
| FR-062 / AR-021 | Anonymous write                     |
| FR-064 / AR-022 | Authenticated non-owner write       |
| FR-056 / AR-042 | Revoked token use                   |
| FR-068          | Path traversal input                |
| FR-073          | Unapproved Git command              |
| FR-078          | Invalid security-sensitive input    |
| FR-097          | Credential exposure in logs         |

## Original prioritization records

The tables below preserve actual historical MoSCoW ranges, exceptions and conditional rules from the original prioritization record. Where an item-specific exception overrides a range, the original source is authoritative; do not assign a fictitious current priority to V2 contracts. Actual selection of PB work remains a separate decision.

### 7.1 Identity and Authentication

| Requirement Range | Area                       | Priority |
| ----------------- | -------------------------- | -------- |
| FR-001 – FR-004   | Registration               | Must     |
| FR-005 – FR-009   | Authentication             | Must     |
| FR-010 – FR-012   | User identity associations | Must     |

### 7.2 Repository Creation and Metadata

| Requirement Range | Area                         | Priority |
| ----------------- | ---------------------------- | -------- |
| FR-013 – FR-020   | Repository creation          | Must     |
| FR-021 – FR-024   | Repository listing/retrieval | Must     |
| FR-025 – FR-028   | Visibility/access            | Must     |

### 7.3 Repository Browser

| Requirement Range | Area                      | Priority |
| ----------------- | ------------------------- | -------- |
| FR-029            | Repository browser access | Must     |
| FR-030            | Branch listing            | Must     |
| FR-031            | Commit listing            | Must     |
| FR-032            | Commit detail             | Should   |
| FR-033            | Tree browsing             | Must     |
| FR-034            | File-content viewing      | Must     |
| FR-035            | Invalid revision handling | Must     |

### 7.4 Git Smart HTTP Read

| Requirement Range | Area                      | Priority |
| ----------------- | ------------------------- | -------- |
| FR-036 – FR-042   | Clone/fetch/read behavior | Must     |

### 7.5 Git Smart HTTP Write

| Requirement Range | Area                | Priority |
| ----------------- | ------------------- | -------- |
| FR-043 – FR-049   | Push/write behavior | Must     |

### 7.6 Personal Access Tokens

| Requirement Range | Area          | Priority |
| ----------------- | ------------- | -------- |
| FR-050 – FR-060   | PAT lifecycle | Must     |

### 7.7 Authorization

| Requirement Range | Area          | Priority |
| ----------------- | ------------- | -------- |
| FR-061 – FR-066   | Authorization | Must     |

### 7.8 Repository Storage Safety

| Requirement Range | Area                    | Priority |
| ----------------- | ----------------------- | -------- |
| FR-067 – FR-070   | Repository path/storage | Must     |

### 7.9 Git Process Execution

| Requirement Range | Area          | Priority |
| ----------------- | ------------- | -------- |
| FR-071 – FR-074   | Git execution | Must     |

### 7.10 Validation

| Requirement Range | Area       | Priority |
| ----------------- | ---------- | -------- |
| FR-075 – FR-078   | Validation | Must     |

### 7.11 Error Handling

| Requirement                            | Priority |
| -------------------------------------- | -------- |
| FR-079 Safe Error Responses            | Must     |
| FR-080 Authentication Failure Response | Must     |
| FR-081 Authorization Failure Response  | Must     |
| FR-082 Validation Failure Response     | Must     |
| FR-083 Git Protocol Error Handling     | Must     |

### 7.12 Repository Lifecycle

| Requirement                             | Priority                      |
| --------------------------------------- | ----------------------------- |
| FR-084 Repository Visibility Update     | Should                        |
| FR-085 Repository Update Authorization  | Must if FR-084 is implemented |
| FR-086 Repository Deletion              | Could                         |
| FR-087 Repository Deletion Confirmation | Must if FR-086 is implemented |
| FR-088 Repository Deletion Consistency  | Must if FR-086 is implemented |

### 7.13 Web Interface

| Requirement Range | Area                | Priority |
| ----------------- | ------------------- | -------- |
| FR-089 – FR-095   | Core web interfaces | Must     |

### 7.14 Operational Logging

| Requirement                          | Priority |
| ------------------------------------ | -------- |
| FR-096 Security-Relevant Logging     | Should   |
| FR-097 Credential Logging Protection | Must     |
| FR-098 Operational Failure Logging   | Should   |

### 8.1 Security

| Requirement Range | Priority |
| ----------------- | -------- |
| NFR-001 – NFR-018 | Must     |

### 8.2 Authentication and Sessions

| Requirement Range | Priority |
| ----------------- | -------- |
| NFR-019 – NFR-022 | Must     |

### 8.3 Performance

| Requirement                              | Priority                                     |
| ---------------------------------------- | -------------------------------------------- |
| NFR-023 Interactive Web Response Time    | Should                                       |
| NFR-024 Metadata Response Time           | Should                                       |
| NFR-025 Repository Browser Response Time | Should                                       |
| NFR-026 Git Operation Overhead           | Must                                         |
| NFR-027 Streaming Git Responses          | Must where required for protocol correctness |

### 8.4 Reliability

| Requirement Range | Priority |
| ----------------- | -------- |
| NFR-028 – NFR-033 | Must     |

### 8.5 Data Integrity

| Requirement Range | Priority |
| ----------------- | -------- |
| NFR-034 – NFR-038 | Must     |

### 8.6 Availability

| Requirement                           | Priority |
| ------------------------------------- | -------- |
| NFR-039 Portfolio Availability Target | Should   |
| NFR-040 Graceful Dependency Failure   | Must     |
| NFR-041 Restart Recoverability        | Must     |

### 8.7 Maintainability

| Requirement                            | Priority |
| -------------------------------------- | -------- |
| NFR-042 Framework Convention           | Should   |
| NFR-043 Separation of Responsibilities | Should   |
| NFR-044 Code Readability               | Should   |
| NFR-045 Automated Formatting           | Could    |
| NFR-046 Configuration Separation       | Must     |
| NFR-047 Documentation                  | Should   |
| NFR-048 Testability                    | Must     |

### 8.8 Testability

| Requirement Range | Priority |
| ----------------- | -------- |
| NFR-049 – NFR-053 | Must     |

### 8.9 Usability

| Requirement Range | Priority |
| ----------------- | -------- |
| NFR-054 – NFR-058 | Should   |

### 8.10 Accessibility

| Requirement Range | Priority |
| ----------------- | -------- |
| NFR-059 – NFR-062 | Should   |

### 8.11 Compatibility

| Requirement Range | Priority |
| ----------------- | -------- |
| NFR-063 – NFR-067 | Must     |

### 8.12 Scalability

| Requirement                                       | Priority                 |
| ------------------------------------------------- | ------------------------ |
| NFR-068 Portfolio-Scale Concurrency               | Should                   |
| NFR-069 No Enterprise Scale Guarantee             | Must as scope constraint |
| NFR-070 Avoid Artificial Single-Repository Limits | Should                   |

### 8.13 Observability

| Requirement Range | Priority |
| ----------------- | -------- |
| NFR-071 – NFR-074 | Should   |

### 8.14 Recoverability

| Requirement                          | Priority |
| ------------------------------------ | -------- |
| NFR-075 Database Backup Capability   | Should   |
| NFR-076 Repository Backup Capability | Should   |
| NFR-077 Recovery Documentation       | Should   |
| NFR-078 No Silent Recovery Guessing  | Must     |

### 8.15 Deployment

| Requirement Range | Priority |
| ----------------- | -------- |
| NFR-079 – NFR-082 | Must     |

### 8.16 Portability

| Requirement Range | Priority |
| ----------------- | -------- |
| NFR-083 – NFR-085 | Should   |

### 8.17 Privacy

| Requirement Range | Priority |
| ----------------- | -------- |
| NFR-086 – NFR-088 | Must     |

### 8.18 Error Handling

| Requirement Range | Priority |
| ----------------- | -------- |
| NFR-089 – NFR-091 | Must     |

### 8.19 Repository Content Safety

| Requirement Range | Priority |
| ----------------- | -------- |
| NFR-092 – NFR-094 | Must     |

### 8.20 Operational Constraints

| Requirement Range | Priority |
| ----------------- | -------- |
| NFR-095 – NFR-098 | Must     |

### 9. Data Requirement Prioritization

| Data Area               | Range           | Priority           |
| ----------------------- | --------------- | ------------------ |
| User Data               | DR-001 – DR-007 | Must               |
| Repository Metadata     | DR-008 – DR-016 | Must               |
| Physical Repositories   | DR-017 – DR-023 | Must               |
| Git-Native Data         | DR-024 – DR-029 | Must               |
| Personal Access Tokens  | DR-030 – DR-039 | Must               |
| Session Data            | DR-040 – DR-043 | Must               |
| Repository Browser Data | DR-044 – DR-048 | Must               |
| Relationships           | DR-049 – DR-054 | Must               |
| Data Integrity          | DR-055 – DR-060 | Must               |
| Validation              | DR-061 – DR-065 | Must               |
| Data Security           | DR-066 – DR-070 | Must               |
| Privacy                 | DR-071 – DR-073 | Must               |
| Lifecycle               | DR-074 – DR-077 | Must / Conditional |
| Retention               | DR-078 – DR-081 | Should             |
| Recovery                | DR-082 – DR-085 | Should             |
| Derived Data            | DR-086 – DR-090 | Must               |
| Operational Data        | DR-091 – DR-094 | Should             |

### 10. Interface Requirement Prioritization

| Interface Area         | Range           | Priority                                     |
| ---------------------- | --------------- | -------------------------------------------- |
| Web UI                 | IR-001 – IR-013 | Must                                         |
| Web Usability          | IR-014 – IR-018 | Should                                       |
| Application HTTP       | IR-019 – IR-025 | Must                                         |
| Git Smart HTTP         | IR-026 – IR-040 | Must                                         |
| Git Client Interaction | IR-041 – IR-044 | Must                                         |
| PostgreSQL             | IR-045 – IR-050 | Must                                         |
| Filesystem             | IR-051 – IR-060 | Must                                         |
| Git Executable         | IR-061 – IR-069 | Must                                         |
| Runtime Configuration  | IR-070 – IR-075 | Must                                         |
| Logging                | IR-076 – IR-081 | Should, except credential protection is Must |
| Authentication         | IR-082 – IR-085 | Must                                         |
| Authorization          | IR-086 – IR-090 | Must                                         |
| Validation             | IR-091 – IR-094 | Must                                         |
| Error Handling         | IR-095 – IR-100 | Must                                         |

### 11. Business Rule Prioritization

| Rule                                        | Priority                         |
| ------------------------------------------- | -------------------------------- |
| BR-001 – BR-075                             | Must                             |
| BR-076 Owner Controls Settings              | Must                             |
| BR-077 Visibility Change Owner-Controlled   | Must if visibility updates exist |
| BR-078 Repository Deletion Owner-Controlled | Must if deletion exists          |
| BR-079 Deletion Confirmation                | Must if deletion exists          |
| BR-080 Deletion Consistency                 | Must if deletion exists          |
| BR-081 – BR-090                             | Must                             |
| BR-091 – BR-096 Scope Control               | Must                             |

### 12. Authorization Requirement Prioritization

| Requirement                              | Priority                |
| ---------------------------------------- | ----------------------- |
| AR-001 – AR-026                          | Must                    |
| AR-027 Repository Deletion Authorization | Must if deletion exists |
| AR-028 Repository Rename Authorization   | Must if rename exists   |
| AR-029 – AR-060                          | Must                    |

## Historical use-case and user-story priority selection

### 13.1 Must Use Cases

| Identifier | Historical description |
| --- | --- |
| UC-001 | Register User Account |
| UC-002 | Authenticate User |
| UC-003 | Logout |
| UC-004 | Create Repository |
| UC-005 | List Owned Repositories |
| UC-006 | View Repository |
| UC-009 | Browse Repository |
| UC-010 | List Branches |
| UC-011 | View Commit History |
| UC-013 | Browse Repository Tree |
| UC-014 | View File Content |
| UC-015 | Discover Git Read Service |
| UC-016 | Clone Repository |
| UC-017 | Fetch Repository |
| UC-018 | Discover Git Write Service |
| UC-019 | Push Repository Changes |
| UC-020 | Create Personal Access Token |
| UC-021 | Authenticate Git Request with PAT |
| UC-022 | Revoke Personal Access Token |
| UC-023 | Authorize Repository Read |
| UC-024 | Authorize Repository Write |

### 13.2 Should Use Cases

| Identifier | Historical description |
| --- | --- |
| UC-007 | Change Repository Visibility |
| UC-012 | View Commit Details |
| UC-025 | Diagnose Repository Operation Failure |

### 13.3 Could Use Cases

| Identifier | Historical description |
| --- | --- |
| UC-008 | Delete Repository |

### 14.1 Must User Stories

| Identifier | Historical description |
| --- | --- |
| US-001 | Register Account |
| US-002 | Sign In |
| US-003 | Sign Out |
| US-004 | Create Repository |
| US-005 | View My Repositories |
| US-006 | View Repository Details |
| US-009 | Browse Repository |
| US-010 | List Branches |
| US-011 | View Commit History |
| US-013 | Browse Repository Tree |
| US-014 | View File Content |
| US-015 | Clone Public Repository |
| US-016 | Clone Private Repository |
| US-017 | Fetch Repository Updates |
| US-018 | Push Repository Changes |
| US-019 | Create Personal Access Token |
| US-020 | Authenticate Git with PAT |
| US-021 | Revoke Personal Access Token |
| US-022 | Protect Private Repository Reads |
| US-023 | Protect Repository Writes |
| US-024 | Isolate Repository Storage |
| US-025 | Fail Safely on Missing Storage |
| US-026 | Execute Only Approved Git Services |
| US-027 | Receive Safe Validation Feedback |
| US-028 | Receive Safe Error Responses |

### 14.2 Should User Stories

| Identifier | Historical description |
| --- | --- |
| US-007 | Change Repository Visibility |
| US-012 | View Commit Details |
| US-029 | Diagnose Git Operation Failure |

### 14.3 Could User Stories

| Identifier | Historical description |
| --- | --- |
| US-008 | Delete Repository |

## Trace change control

Link affected implementation, actual command/scenario, exact candidate commit, environment and check result. Distinguish requirement approved, implemented, verified, tagged/released and deployed. Unchecked manual/recovery gates are not passed. Preserve changed requirement mappings and failure and rejected states.

![Requirements lifecycle](Diagrams/requirements-lifecycle.svg)

*Change and evidence workflow; historical requirements and current extensions stay distinguishable.* [Editable PlantUML source](Diagrams/requirements-lifecycle.puml).

## Evidence and detailed sources

- [Detailed RTM](Evidence/14-requirements-traceability-matrix.md)
- [Selected test paths](Evidence/Deliverables/02-Traceability/RTM.md)
- [Test traceability](../06-Testing/Evidence/19-test-traceability.md)
- [Workflow tests](../../../backend/tests/Feature/Api/V1/RepositoryWorkflowTest.php)
- [Prototype STLC traceability](../../prototype/TRACEABILITY.md)

[Return to phase index](README.md)
