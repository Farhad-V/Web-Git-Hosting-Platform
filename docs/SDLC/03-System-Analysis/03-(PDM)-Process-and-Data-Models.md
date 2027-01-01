# Process and Data Models

**Lifecycle workstream — GitForge.** Retrospective, source-backed summary for the current documentation structure; existing dated evidence remains authoritative and does not imply fresh sign-off, production deployment or new product scope.

Primary processes: account authentication → repository metadata/storage initialization → native Git browsing and transport → PR comparison and guarded merge → queued integrity checks.

| Data authority | Examples |
| --- | --- |
| SQL metadata | Users, repositories, credentials, pull requests/comments and check-run metadata |
| Managed native Git | Object IDs, refs, trees, commits, tags, content |
| Browser state | Route/selection/session representation through API, never authoritative for permission |
| Operational evidence | Controlled logs, run results, backup manifest/checksums |

The existing domain, state, sequence and activity models describe the detailed boundaries and exceptional flows. Data-model/ERD design in phase 4 preserves SQL/Git authority separation.

## Evidence and detailed sources

- [Domain analysis](Evidence/03-domain-analysis.md)
- [Data flows](Evidence/13-data-flow-analysis.md)
- [State analysis](Evidence/14-state-analysis.md)
- [Sequence models](Evidence/17-analysis-sequence-models.md)
- [Activity models](Evidence/18-analysis-activity-models.md)
- [Database design](../04-System-Design/Evidence/05-database-schema-design.md)

## Domain model

![Domain model](Diagrams/03-domain-analysis-001.svg)

[Editable PlantUML](Diagrams/03-domain-analysis-001.puml) · [Full SVG](Diagrams/03-domain-analysis-001.svg)

## Data flow model

![Data flow model](Diagrams/13-data-flow-analysis-001.svg)

[Editable PlantUML](Diagrams/13-data-flow-analysis-001.puml) · [Full SVG](Diagrams/13-data-flow-analysis-001.svg)

[Return to phase index](README.md)
