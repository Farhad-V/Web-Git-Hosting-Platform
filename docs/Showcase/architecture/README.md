# GitForge architecture views

Dark-mode portfolio diagrams summarizing the implemented repository as of `12cb0af2f1dc37ac4d72d4f8633d1a8f1011aa77`. They are simplified component or workflow views, not new implementation decisions or proof of a production deployment.

| Diagram | Source and implementation evidence |
| --- | --- |
| [System architecture](system-architecture.svg) | [Reference deployment](../../SDLC/07-deployment/02-deployment-architecture.md), [Nginx profile](../../../deployment/nginx/gitforge.conf), [production environment template](../../../deployment/env/production.env.example). Laravel and its queue worker are not microservices. |
| [Software architecture](software-architecture.svg) | [REST routes](../../../backend/routes/api.php), [Git routes](../../../backend/routes/git.php), [RepositoryPolicy](../../../backend/app/Policies/RepositoryPolicy.php), [browser service](../../../backend/app/Services/Git/RepositoryBrowserService.php), [workflow service](../../../backend/app/Services/Git/RepositoryWorkflowService.php), [Actions job](../../../backend/app/Jobs/RunRepositoryChecks.php). |
| [Data and workflow architecture](data-workflow-architecture.svg) | [Smart HTTP controller](../../../backend/app/Http/Controllers/GitSmartHttpController.php), [transport service](../../../backend/app/Services/Git/GitSmartHttpService.php), [storage service](../../../backend/app/Services/Git/RepositoryStorageService.php), [native command runner](../../../backend/app/Services/Git/GitCommandRunner.php), [read E2E](../../../backend/tests/Feature/Git/GitSmartHttpReadEndToEndTest.php), [write E2E](../../../backend/tests/Feature/Git/GitSmartHttpWriteEndToEndTest.php). |

Existing authoritative design artifacts remain unchanged: [architecture decisions](../../SDLC/04-system-design/02-architecture-decisions.md), [container architecture](../../SDLC/04-system-design/03-container-architecture.md), [component design](../../SDLC/04-system-design/04-component-design.md), [data flow analysis](../../SDLC/03-system-analysis/13-data-flow-analysis.md), [technology rationale](../../TECHNOLOGY-DECISIONS.md).

[Return to GitForge](../../../README.md).
