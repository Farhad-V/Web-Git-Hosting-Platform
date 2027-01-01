# GitForge — Web Git Hosting Platform

![Technology skills: PHP 8.4, Laravel 12, PostgreSQL 18, REST API, Git Smart HTTP, React 19, TypeScript, Vite, PHPUnit, Vitest, GitHub Actions](docs/Showcase/images/technology-skills.svg)

GitForge manages real Git repositories through a web interface and Smart HTTP. It uses an owner-centric repository permission model and does not require public hosting.

## Interactive prototype preview

[**Open the live interactive prototype**](https://farhad-v.github.io/Web-Git-Hosting-Platform/) · [All screens and verification](docs/Showcase/README.md) · [Design system](docs/Showcase/DESIGN.md)

*Screenshots from the interactive prototype using fictional sample data, not a live Git service. Start at simulated sign-in, then browse the populated workspace.*

[![Repository and file browser prototype](docs/Showcase/images/code-browser.jpg)](https://farhad-v.github.io/Web-Git-Hosting-Platform/)

| Sample sign-in | Repository dashboard |
| :--- | :--- |
| [![Sign-in screen](docs/Showcase/images/login.jpg)](docs/Showcase/images/login.jpg) | [![Populated owner dashboard](docs/Showcase/images/dashboard.jpg)](docs/Showcase/images/dashboard.jpg) |
| **Pull request review** | **Public visitor view** |
| [![Pull request comparison](docs/Showcase/images/pull-request-review.jpg)](docs/Showcase/images/pull-request-review.jpg) | [![Read-only public repository view](docs/Showcase/images/visitor-view.jpg)](docs/Showcase/images/visitor-view.jpg) |

[Dark theme preview](docs/Showcase/images/code-dark.jpg) · [Mobile preview](docs/Showcase/images/code-mobile.jpg)

## Implemented features

- Public/private repositories, registration, session authentication and revocable personal access tokens.
- Git clone, fetch and push; branch, commit, tag, tree, text and PDF browsing.
- Same-repository pull requests, discussions, comparison and owner-only merge with stale-reference checks.
- Built-in repository integrity checks with queued runs, results and cancellation; no arbitrary third-party workflows.
- Server-side authorization, private repository concealment and structured health/operational logging.

![Light and dark color system](docs/Showcase/images/palette.svg)

## Architecture

A modular Laravel monolith simplifies deployment and testing; React/TypeScript supports a typed, interactive browser. PostgreSQL enforces metadata integrity, while native bare Git avoids duplicated repository state. Smart HTTP keeps ordinary Git clients compatible. Nginx/PHP-FPM serves the production-oriented package.

[![UML deployment diagram — reference Linux topology](docs/Showcase/architecture/deployment-uml.svg)](docs/Showcase/architecture/deployment-uml.svg)

[![UML component diagram — React, Laravel and native Git](docs/Showcase/architecture/component-uml.svg)](docs/Showcase/architecture/component-uml.svg)

[![UML sequence diagram — Git Smart HTTP authorization and RPC](docs/Showcase/architecture/sequence-uml.svg)](docs/Showcase/architecture/sequence-uml.svg)

[Editable PlantUML sources and evidence](docs/Showcase/architecture/README.md) · [Technology choices and architecture decisions](docs/TECHNOLOGY-DECISIONS.md)

## Quality and verification

Backend tests cover [Smart HTTP E2E](backend/tests/Feature/Git/GitSmartHttpWriteEndToEndTest.php), [authorization](backend/tests/Feature/Security/PrivateRepositoryConcealmentSecurityTest.php) and [repository workflows](backend/tests/Feature/Api/V1/RepositoryWorkflowTest.php). [Frontend CI](.github/workflows/frontend-ci.yml) runs Vitest, ESLint and build checks. [Backend CI](.github/workflows/backend-ci.yml) runs Laravel tests, migrations and dependency audit.

The standalone prototype starts at simulated sign-in, includes multiple fictional accounts and public/owner workflows, and passed Chromium interaction and narrow-layout checks. [Test evidence and limitations](docs/Showcase/TRACEABILITY.md) · [CI runs](https://github.com/Farhad-V/Web-Git-Hosting-Platform/actions)

V2.0.0 is tagged; [manual acceptance and recovery checks](docs/Releases/v2/RELEASE-CHECKLIST.md) remain outstanding. No public production deployment is certified.

## Engineering documentation

[Local setup](docs/LOCAL-SETUP.md) · [SDLC deliverables](docs/SDLC/DELIVERABLES.md) · [Documentation index](docs/README.md) · [Architecture and diagrams](docs/SDLC/04-system-design/README.md) · [SDLC/STLC traceability](docs/Showcase/TRACEABILITY.md) · [Release notes](docs/Releases/v2/v2.0.0.md)

## License

Copyright © 2026 Farhad Valizadegan. Original project materials in this branch are released under the [MIT License](LICENSE). Third-party materials retain their own licenses; see [third-party notices](THIRD_PARTY_NOTICES.md). Historical tags retain their original files and applicable terms.
