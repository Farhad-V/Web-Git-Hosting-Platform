# Diagram guide

GitForge retains editable PlantUML models and checked-in SVG previews so engineering evidence can be viewed locally or on GitHub without external rendering. Historical diagrams carry their original version context. The refreshed UML corpus uses the approved dark palette; historical SALT UI wireframes retain original light high-contrast rendering. Current source-backed analysis and physical design models distinguish latest behavior from historical V1 decisions and proposed targets. Each model has one inline owner; references elsewhere link to the model/document.

| Phase | Selected model |
| --- | --- |
| [Project Planning](SDLC/01-Project-Planning/Diagrams/README.md) | Project context, Scope boundary, Roadmap |
| [Requirements Engineering](SDLC/02-Requirements-Engineering/Diagrams/README.md) | Requirements use cases, Requirements lifecycle |
| [System Analysis](SDLC/03-System-Analysis/Diagrams/README.md) | System context, Domain analysis, Data flow |
| [System Design](SDLC/04-System-Design/Diagrams/README.md) | Deployment UML, Component UML, Sequence UML, Database schema |
| [Implementation](SDLC/05-Implementation/Diagrams/README.md) | Implementation evidence map, Change delivery |
| [Testing](SDLC/06-Testing/Diagrams/README.md) | CI verification layers, Acceptance gates |
| [Deployment Release](SDLC/07-Deployment-Release/diagrams/README.md) | Deployment architecture, Coordinated backup |
| [Maintenance Evolution](SDLC/08-Maintenance-Evolution/diagrams/README.md) | Incident triage |

**Formal architecture:** [UML deployment](SDLC/04-System-Design/Diagrams/Architecture/deployment-uml.svg) · [UML component](SDLC/04-System-Design/Diagrams/Architecture/component-uml.svg) · [UML sequence](SDLC/04-System-Design/Diagrams/Architecture/sequence-uml.svg) · [Source and architecture evidence](SDLC/04-System-Design/Diagrams/Architecture/README.md).

[Complete 394-model PlantUML catalog](SDLC/04-System-Design/Diagrams/Catalog/README.md) · [Manifest](SDLC/04-System-Design/Diagrams/Catalog/manifest.json) · [Rendering instructions](SDLC/04-System-Design/Diagrams/Catalog/RENDERING.md).

Validate the catalog from the repository root with `python3 scripts/docs/diagrams.py --verify`. See [SDLC deliverables](SDLC/DELIVERABLES.md) and [documentation overview](README.md).

[Expansion and contextual diagram verification](SDLC/06-Testing/Evidence/sdlc-expansion-verification.md) records numbered deliverable coverage and model ownership.
