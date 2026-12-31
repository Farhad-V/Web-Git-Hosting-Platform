# GitForge documentation

GitForge is the Web Git Hosting Platform: a Laravel API and React/TypeScript application backed by PostgreSQL and managed bare Git repositories.

## Start here

| Folder | Purpose |
| --- | --- |
| [Project-Definition](Project-Definition/README.md) | Product purpose, users, capabilities, and scope |
| [Project-Management](Project-Management/README.md) | Delivery process, backlog, risks, and completion criteria |
| [Releases](Releases/README.md) | Versioned release history and upgrade guidance |
| [SDLC deliverables](SDLC/DELIVERABLES.md) | Compact phase outputs and evidence links |
| [SDLC](SDLC/README.md) | Requirements through maintenance, with links to engineering evidence |
| [Sprints](Sprints/README.md) | Documented delivery increments and verification records |

## Version context

The current package is **v2.0.0**, with an annotated Git tag. Review the [V2 release notes](Releases/v2/v2.0.0.md) and [validation checklist](Releases/v2/RELEASE-CHECKLIST.md); incomplete manual and recovery checks remain unverified. Historical documents describe their recorded release scopes, not the current development branch.

The detailed engineering files now live inside their related subject folders. Historical test totals and milestone statements describe their recorded versions, rather than the current development branch.

## Architecture and technology

[Technology choices and rationale](TECHNOLOGY-DECISIONS.md) · [Approved historical ADRs](SDLC/04-system-design/02-architecture-decisions.md)

## Operational guidance

Start with the [project setup instructions](LOCAL-SETUP.md), [collaboration and Actions worker guide](SDLC/05-implementation/Features/repository-collaboration.md), [visual system](SDLC/05-implementation/Features/visual-system.md), and [deployment runbook](SDLC/07-deployment/04-deployment-runbook.md). Never store account passwords, personal access tokens, or environment secrets in documentation.

## Visual showcase

[Interactive prototype and previews](Showcase/README.md) · [Design system](Showcase/DESIGN.md) · [SDLC/STLC traceability](Showcase/TRACEABILITY.md)

## Diagram catalog

Browse the [PlantUML diagram catalog](diagrams/README.md) for editable sources and rendered SVG previews across the project.
