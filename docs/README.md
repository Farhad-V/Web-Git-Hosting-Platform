# Engineering documentation

[**▶ Open live Interactive Prototype / Demo**](https://farhad-v.github.io/Web-Git-Hosting-Platform/)

[![Open live GitForge demo — repository browser preview](prototype/images/code-browser.jpg)](https://farhad-v.github.io/Web-Git-Hosting-Platform/)

*Start at fictional sample sign-in. The image opens the same live interactive prototype; no setup or real credentials are required.*

GitForge is a self-hosted Laravel API and React/TypeScript web Git platform backed by PostgreSQL and native managed bare repositories. The documentation follows the eight shared SDLC phases, with numbered outputs, project-specific evidence and a separate interactive static demo.

| Phase | Main engineering output |
| --- | --- |
| [01 Project Planning](SDLC/01-Project-Planning/README.md) | Charter, scope, schedule and risk/quality planning |
| [02 Requirements Engineering](SDLC/02-Requirements-Engineering/README.md) | Business, stakeholder, system and software requirements; traceability and backlog |
| [03 System Analysis](SDLC/03-System-Analysis/README.md) | Feasibility, current system, process/data models and selected proposal |
| [04 System Design](SDLC/04-System-Design/README.md) | Architecture, detailed design, UX and UI |
| [05 Implementation](SDLC/05-Implementation/README.md) | Backend foundations/features and frontend foundations/features |
| [06 Testing](SDLC/06-Testing/README.md) | STLC planning, integration, acceptance, security and experience |
| [07 Deployment and Release](SDLC/07-Deployment-Release/README.md) | Production preparation, release planning, release and go-live handoff |
| [08 Maintenance and Evolution](SDLC/08-Maintenance-Evolution/README.md) | Monitoring, corrective/preventive, incident support and adaptive improvement |

**Start here:** [SDLC deliverables](SDLC/DELIVERABLES.md) · [Local setup](SDLC/07-Deployment-Release/01-%28PP%29-Production-Preparation.md#local-development) · [Diagram guide](diagram-guide.md) · [Interactive prototype](prototype/README.md).

The actual application is in the repository’s backend and frontend folders; [deployment package](../deployment/README.md) and CI remain separate. The static [GitHub Pages demo](https://farhad-v.github.io/Web-Git-Hosting-Platform/) uses fictional data only and does not host Git repositories.

Historical evidence retains its original dates and version context. Requirements describe intended behavior; implementation claims refer to source; validation claims require exact candidate evidence. Current V2 metadata/tag exists; [manual acceptance and recovery checks](SDLC/07-Deployment-Release/Release-History/v2/RELEASE-CHECKLIST.md) remain unverified. No public production deployment or new release is claimed.
