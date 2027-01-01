# UI Foundation (UIF)

[Phase index](README.md) · [SDLC map](../DELIVERABLES.md)

**Baseline:** `0530e6febb0ce175be9d30b5b21aa65e87f945eb`. Committed React foundation and reproducible build contracts. The local browser preview shares source design direction but not the application's API/auth/runtime.

## Dependency and module foundation

React 19, TypeScript, Vite, Tailwind CSS, Axios, TanStack Query, React Router, React Hook Form/Zod and lucide-react compose the UI. The manifest version is 2.0.0; use frontend/package-lock.json via npm ci rather than adding dependencies. Vitest and Testing Library cover client components/logic; ESLint and TypeScript build checks protect conventions and type compatibility. CI uses Node 24, as documented local toolchain. Package manifest ranges do not prove exact installed versions.

| Module | Responsibility |
|---|---|
| main.tsx | BrowserRouter, QueryClientProvider and AuthProvider root |
| App.tsx | Public home, auth routes, public repository route, protected dashboard/PAT routes |
| lib/api.ts | Axios base URL (default /api/v1), credentials, JSON, 15s default timeout, mutation CSRF interceptor |
| lib/api-errors.ts and git-url.ts | Shared error handling and logical clone URL generation |
| features/auth | AuthProvider/current-user query, guest/protected route guard, reusable auth layout and forms |
| features/dashboard | Owned repository list/search/create controls and navigation |
| features/repositories | Detail/metadata, code browser, content/history/sidebar, settings/collaboration and PDF |
| features/access-tokens | List/create/revoke and current one-time secret dialog |
| services/ and types/ | Typed calls and API response/field contracts |
| components/ | HomeHero and ThemeToggle reusable presentation |
| index.css | Light/dark semantic tokens, glass panels, navigation, responsive and accessibility rules |

TanStack Query defaults: query retry once, staleTime 30 seconds, no window-focus refetch, mutations do not retry automatically. Auth query disables retry and maps actual 401 to null; other errors throw. Provider exposes isAuthenticated/isLoading, not a distinct network-error flag; route-guard network error differentiation should be tested separately instead of claiming already implemented. Login/register set current-user cache; logout clears current-user and removes non-auth queries in finally, so UI cannot retain previous account data even on request failure (server session outcome remains separate).

[Related engineering model](../04-System-Design/Diagrams/Architecture/component-uml.svg) · [Canonical inline context](../04-System-Design/01-%28HLD%29-High-Level-Design.md).

## HTTP client, form validation and query isolation

Axios reads VITE_API_BASE_URL or defaults to same-origin /api/v1. A separate credentialed CSRF client retrieves current token for each POST/PUT/PATCH/DELETE; interceptor sets X-CSRF-TOKEN. GETs do not request new token. This avoids treating a browser credential as native Git PAT. Error messages map useful server validation/status details to UI; server remains sole access authority. Login/register use Hook Form/Zod with client-side feedback; Laravel validates independently, including uniqueness and username namespace rules.

Feature query keys scope repository IDs, branch, path and commit/page where appropriate; changing branches resets selected file and expanded state rather than mixing content across refs. Metadata or workflow mutations invalidate affected repository queries. Actor-specific query data must be removed after logout. Settings and creation actions are derived from actor identity but cannot grant permissions. Actual Git authorization must be tested separately.

## Visual component foundation

ThemeToggle initial state uses stored light/dark preference or system media, sets document attribute and colorScheme and persists optional `gitforge-theme`; no credentials stored. The source style system and material palette are documented in [UI design](../04-System-Design/04-%28UI%29-User-Interface-Design.md). Preserve source semantics (text/muted/border/emerald/red/amber) rather than hardcoding colors in feature modules.

Repository tabs and file sidebar contain overflow; selected tab uses aria-current and labels. Keyboard focus, reduced motion/transparency and forced-colors rules are built in. Lucide icons support text, not replace names of essential actions. PDFViewer aborts obsolete request and revokes object URL on cleanup; this is a specific lifecycle boundary for large previews. Avoid stale object content after branch/file switch.

## Reproducible developer and build commands

Use Node 24 and locked npm install. Backend and PostgreSQL must run for actual application journeys; use isolated local credentials and endpoint rather than production.

```bash
cd frontend
npm ci
npm run dev
```

Vite is fixed at 127.0.0.1:5173, strictPort true and /api proxy to 127.0.0.1:8000. Browser calls same-origin default /api/v1 through proxy. Local Git Smart HTTP URLs reach backend port directly via existing URL helper; do not store plaintext PAT in clone URL. For a new environment that needs explicit base URL, configure VITE_API_BASE_URL consistently before build and review session/CSRF compatibility.

```bash
npm test
npm run lint
npm run build
npm run preview
```

Build executes tsc -b and vite build, producing frontend/dist as an artifact. Production requires SPA fallback and approved API origin/TLS handling. It does not establish a deployed service. The standalone preview requires no npm, backend, server or credentials; its separate verification must not replace actual frontend tests.

## Review and quality gates

Check type/build after API field changes; test session start/end and private queries, route and permission variants, loading/error/empty states, branch/file/PDF lifecycle, stale merge feedback, queue/cancel and one-time PAT dismissal. Verify narrow-width page containment and focus behavior, theme and reduced motion. Do not change API contracts or application role model solely to make synthetic fixture easier. Lint and Vitest plus targeted actual backend integration and browser verification are required for relevant changes; record exact checked source SHA. Manual accessibility and target-specific operation remain pending unless separately evidenced.

## Evidence and detailed sources

- [Frontend manifest](../../../frontend/package.json) · [Lockfile](../../../frontend/package-lock.json) · [Vite config](../../../frontend/vite.config.ts)
- [Bootstrap](../../../frontend/src/main.tsx) · [HTTP client](../../../frontend/src/lib/api.ts) · [Auth provider](../../../frontend/src/features/auth/AuthProvider.tsx)
- [Source CSS](../../../frontend/src/index.css) · [Visual system feature](Evidence/Features/visual-system.md) · [Frontend CI](../../../.github/workflows/frontend-ci.yml)
- [Prototype design rationale](../../prototype/DESIGN.md) · [Local setup](../07-Deployment-Release/Evidence/LOCAL-SETUP.md)

[Return to phase index](README.md)
