# GitForge — Web Git Hosting Platform

[**▶ Open live Interactive Prototype / Demo**](https://farhad-v.github.io/Web-Git-Hosting-Platform/)

*Opens the interactive demo at sample sign-in. Choose a fictional account and click Sign in, or browse public repositories.*

## Interactive prototype preview

[![Open the GitForge interactive demo — populated repository workspace](docs/prototype/images/code-browser.jpg)](https://farhad-v.github.io/Web-Git-Hosting-Platform/)

[![Open the same interactive demo — sample sign-in](docs/prototype/images/login.jpg)](https://farhad-v.github.io/Web-Git-Hosting-Platform/)

The preview images are clickable links to the **same live prototype**, using fictional data and no real Git service.

[Static dashboard screenshot](docs/prototype/images/dashboard.jpg) · [Pull request review](docs/prototype/images/pull-request-review.jpg) · [Public visitor](docs/prototype/images/visitor-view.jpg) · [Dark theme](docs/prototype/images/code-dark.jpg) · [Mobile screenshot](docs/prototype/images/code-mobile.jpg) · [All screens and verification](docs/prototype/README.md) · [Design system](docs/prototype/DESIGN.md)

![Technology skills: PHP 8.4, Laravel 12, PostgreSQL 18, REST API, Git Smart HTTP, React 19, TypeScript, Vite, PHPUnit, Vitest, GitHub Actions](docs/prototype/images/technology-skills.svg)

GitForge manages real Git repositories through a web interface and Smart HTTP. It uses an owner-centric repository permission model and does not require public hosting.

## Implemented features

- Public/private repositories, registration, session authentication and revocable personal access tokens.
- Git clone, fetch and push; branch, commit, tag, tree, text and PDF browsing.
- Same-repository pull requests, discussions, comparison and owner-only merge with stale-reference checks.
- [Protected branches and independent PR reviews](docs/SDLC/05-Implementation/Evidence/Features/protected-branches-and-reviews.md): owner-nominated reviewer approval and successful current-head built-in Actions checks enforced by the server before merging; direct protected-ref pushes/deletions rejected.
- Built-in repository integrity checks with queued runs, results and cancellation; no arbitrary third-party workflows.
- Server-side authorization, private repository concealment and structured health/operational logging.

[Light and dark color system](docs/prototype/images/palette.svg) · [Prototype design guide](docs/prototype/DESIGN.md)

## Architecture

A modular Laravel monolith simplifies deployment and testing; React/TypeScript supports a typed, interactive browser. PostgreSQL enforces metadata integrity, while native bare Git avoids duplicated repository state. Smart HTTP keeps ordinary Git clients compatible. Nginx/PHP-FPM serves the production-oriented package.

[View UML deployment diagram — reference Linux topology](docs/SDLC/04-System-Design/Diagrams/Architecture/deployment-uml.svg) · [Canonical inline placement](docs/SDLC/04-System-Design/01-%28HLD%29-High-Level-Design.md)

[View UML component diagram — React, Laravel and native Git](docs/SDLC/04-System-Design/Diagrams/Architecture/component-uml.svg) · [Canonical inline placement](docs/SDLC/04-System-Design/01-%28HLD%29-High-Level-Design.md)

[View UML sequence diagram — Git Smart HTTP authorization and RPC](docs/SDLC/04-System-Design/Diagrams/Architecture/sequence-uml.svg) · [Canonical inline placement](docs/SDLC/04-System-Design/02-%28LLD%29-Low-Level-Design.md)

[Editable PlantUML sources and evidence](docs/SDLC/04-System-Design/Diagrams/Architecture/README.md) · [Technology choices and architecture decisions](docs/SDLC/04-System-Design/Evidence/TECHNOLOGY-DECISIONS.md)

## Quality and verification

Backend tests cover [Smart HTTP E2E](backend/tests/Feature/Git/GitSmartHttpWriteEndToEndTest.php), [authorization](backend/tests/Feature/Security/PrivateRepositoryConcealmentSecurityTest.php) and [repository workflows](backend/tests/Feature/Api/V1/RepositoryWorkflowTest.php). [Frontend CI](.github/workflows/frontend-ci.yml) runs Vitest, ESLint and build checks. [Backend CI](.github/workflows/backend-ci.yml) runs Laravel tests, migrations and dependency audit.

The standalone prototype starts at simulated sign-in, includes multiple fictional accounts and public/owner workflows, and passed Chromium interaction and narrow-layout checks. [Test evidence and limitations](docs/prototype/TRACEABILITY.md) · [CI runs](https://github.com/Farhad-V/Web-Git-Hosting-Platform/actions)

V2.0.0 is tagged; [manual acceptance and recovery checks](docs/SDLC/07-Deployment-Release/Release-History/v2/RELEASE-CHECKLIST.md) remain outstanding. No public production deployment is certified.

## Engineering documentation

[Local setup](docs/SDLC/07-Deployment-Release/Evidence/LOCAL-SETUP.md) · [SDLC deliverables](docs/SDLC/DELIVERABLES.md) · [Documentation index](docs/README.md) · [Architecture and diagrams](docs/SDLC/04-System-Design/README.md) · [SDLC/STLC traceability](docs/prototype/TRACEABILITY.md) · [Release notes](docs/SDLC/07-Deployment-Release/Release-History/v2/v2.0.0.md)

## License

Copyright © 2026 Farhad Valizadegan. Original project materials in this branch are released under the [MIT License](LICENSE). Third-party materials retain their own licenses; see [third-party notices](THIRD_PARTY_NOTICES.md). Historical tags retain their original files and applicable terms.
