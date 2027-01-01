# GitForge architecture views

## UML architecture

Formal UML views derived from the source and reference deployment package, with dark-mode styling. The deployment diagram depicts the reference topology, not a certified live installation. The component diagram represents logical dependencies within one Laravel backend, not independent microservices. The sequence diagram shows supported Smart HTTP discovery and stateless RPC, with authorization repeated for each request.

| UML type | Editable source and preview | Implementation evidence |
| --- | --- | --- |
| Deployment | [PlantUML](deployment-uml.puml) · [SVG](deployment-uml.svg) | [Topology and queue worker](../../../07-Deployment-Release/Evidence/02-deployment-architecture.md), [Nginx](../../../../../deployment/nginx/gitforge.conf), [environment template](../../../../../deployment/env/production.env.example). |
| Component | [PlantUML](component-uml.puml) · [SVG](component-uml.svg) | [REST routes](../../../../../backend/routes/api.php), [Git routes](../../../../../backend/routes/git.php), [repository policy](../../../../../backend/app/Policies/RepositoryPolicy.php), [browser service](../../../../../backend/app/Services/Git/RepositoryBrowserService.php), [workflow service](../../../../../backend/app/Services/Git/RepositoryWorkflowService.php), [worker](../../../../../backend/app/Jobs/RunRepositoryChecks.php). |
| Sequence | [PlantUML](sequence-uml.puml) · [SVG](sequence-uml.svg) | [Controller](../../../../../backend/app/Http/Controllers/GitSmartHttpController.php), [credential authenticator](../../../../../backend/app/Services/Git/GitCredentialAuthenticator.php), [transport service](../../../../../backend/app/Services/Git/GitSmartHttpService.php), [read E2E](../../../../../backend/tests/Feature/Git/GitSmartHttpReadEndToEndTest.php), [write E2E](../../../../../backend/tests/Feature/Git/GitSmartHttpWriteEndToEndTest.php). |

These UML diagrams are concise portfolio views, not full coverage of every request or error path. Unsupported service names are rejected before discovery; the sequence assumes supported service names. The database queue worker requires host supervision.

## Original visual overviews

Dark-mode portfolio diagrams summarizing the implemented repository as of `12cb0af2f1dc37ac4d72d4f8633d1a8f1011aa77`. They are simplified component or workflow views, not new implementation decisions or proof of a production deployment.

| Diagram | Source and implementation evidence |
| --- | --- |
| [System architecture](system-architecture.svg) | [Reference deployment](../../../07-Deployment-Release/Evidence/02-deployment-architecture.md), [Nginx profile](../../../../../deployment/nginx/gitforge.conf), [production environment template](../../../../../deployment/env/production.env.example). Laravel and its queue worker are not microservices. |
| [Software architecture](software-architecture.svg) | [REST routes](../../../../../backend/routes/api.php), [Git routes](../../../../../backend/routes/git.php), [RepositoryPolicy](../../../../../backend/app/Policies/RepositoryPolicy.php), [browser service](../../../../../backend/app/Services/Git/RepositoryBrowserService.php), [workflow service](../../../../../backend/app/Services/Git/RepositoryWorkflowService.php), [Actions job](../../../../../backend/app/Jobs/RunRepositoryChecks.php). |
| [Data and workflow architecture](data-workflow-architecture.svg) | [Smart HTTP controller](../../../../../backend/app/Http/Controllers/GitSmartHttpController.php), [transport service](../../../../../backend/app/Services/Git/GitSmartHttpService.php), [storage service](../../../../../backend/app/Services/Git/RepositoryStorageService.php), [native command runner](../../../../../backend/app/Services/Git/GitCommandRunner.php), [read E2E](../../../../../backend/tests/Feature/Git/GitSmartHttpReadEndToEndTest.php), [write E2E](../../../../../backend/tests/Feature/Git/GitSmartHttpWriteEndToEndTest.php). |

Existing authoritative design artifacts remain unchanged: [architecture decisions](../../Evidence/02-architecture-decisions.md), [container architecture](../../Evidence/03-container-architecture.md), [component design](../../Evidence/04-component-design.md), [data flow analysis](../../../03-System-Analysis/Evidence/13-data-flow-analysis.md), [technology rationale](../../Evidence/TECHNOLOGY-DECISIONS.md).

[Return to GitForge](../../../../../README.md).
