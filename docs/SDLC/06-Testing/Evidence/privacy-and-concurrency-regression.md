# Private repository and workflow regression

Scope: issues #187, #186 and the Linux directory-symlink check #167. Synthetic accounts, repository paths, Git content, and credentials only. No live environment was accessed.

## Privacy

The backend marks API and Git Smart HTTP responses private and non-storable, including errors and public repositories whose visibility may change. Existing Git revalidation directives remain. The test exercises private PDF authorization, and a real isolated log file proves route parameters, authentication header, Git stderr and nested exception sentinel strings are absent. Request correlation, route name and safe exception class remain. The frontend clears non-auth queries on identity changes and session exhaustion, and remounts identity-dependent views to remove component-local state. Two tests cover a server-side switch and a 401.

Commands:
- `php artisan test --filter='RequestObservabilityTest|RepositoryBrowserTest'`
- `npm run lint && npm run build && npm test` (frontend)

Local targeted backend: 27 passed, 150 assertions; frontend: 60 passed across 16 files. Full CI is the release gate. Ingress logs omit sensitive route values; the infrastructure error log remains restricted and production debug must be off.

## Workflow contention

Repeated `php artisan test --filter=RepositoryWorkflowTest` three times against independent synthetic native Git fixtures: each run passed all 12 tests (81 assertions before the additional cache-header assertions). The added deterministic contention schedules hold the repository merge lock while a competing request arrives, assert 503, unchanged target ref and open state, then retry after release and verify a single idempotent merged commit. Existing fixtures exercise stale refs, conflict detection, closing/pushing during merge preparation, interrupted database finalization, lost Git response, cancellation and commit pinning. This is deterministic lock contention, not a network load test or a claim of multi-node deployment.
