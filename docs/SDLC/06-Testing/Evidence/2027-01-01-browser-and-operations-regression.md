# Candidate browser, frontend size and operational regression

**Date:** 2027-01-01. Issues #164, #165, #166, #183, #185. Synthetic local fixtures; no production deployment or private data.

## Frontend bundle (#165)

Vite 8.2.1 / Node 24.24.0, same locked dependencies. Before: entry 562.50 kB (gzip 166.62 kB), above the 500 kB warning. After: approximately 474.97 kB (gzip 150.00 kB), a 15.6% reduction in uncompressed entry size. Dashboard, repository details and access-token settings are loaded by route; the existing collaboration module stays lazy. No chunk exceeds 500,000 bytes. Frontend CI now runs the strict budget checker `node scripts/check-bundle.mjs`, as well as lint, tests and typed production build. Local 60 tests across 16 files, lint and production build passed.

## Fresh browser verification (#166)

This is the actual compiled React application connected to a disposable Laravel API, SQLite and native Git storage, not a prototype or mocked API. Chromium 158.0.8127.0, Playwright Core 1.66.1 and axe-core Playwright 4.14.1.

At 1280×800, 390×844 and 320×844, in both light and dark modes, the harness exercised the actual login, dashboard, synthetic repository creation, committed native Git fixture, Code, Branches, Pull requests, Actions, Commits, Tags, Settings and access-token settings. Registration form was also inspected. The final candidate passed all 66 page/theme/viewport scans with zero detected axe WCAG A/AA rule violations, document horizontal overflow or page JavaScript errors. Screenshots were inspected at desktop and mobile sizes. This is a bounded automated and visual check, not a claim of full manual WCAG conformance or accessibility certification.

Confirmed regressions fixed: icon-only mobile sign-out and dashboard link names; accessible recent-commit name now uses visible content; keyboard focus for scrollable file/diff/log/tag command regions; 320px settings sizing; registration input text contrast and clone URL input height.

Actual synthetic captures:

- [Desktop repository, dark](2027-01-01-browser/1280-repository-dark.webp)
- [Desktop repository, light](2027-01-01-browser/1280-repository-light.webp)
- [Mobile dashboard](2027-01-01-browser/390-dashboard-light.webp)
- [Mobile settings](2027-01-01-browser/390-settings-light.webp)
- [All 66 scan records](2027-01-01-browser/findings.json)

Reproduce with [the browser harness](../../../../scripts/qa/browser-journey.cjs) on a disposable Linux checkout only. Install the application from its locked dependencies, configure a newly created SQLite database, migrate it, and choose a Git storage root under a temporary directory. Seed this **fictional** account only in the temporary DB:

```bash
php artisan tinker --execute='App\Models\User::firstOrCreate(["email"=>"qa-owner@example.test"],["name"=>"QA Owner","username"=>"qa-owner","password"=>Illuminate\Support\Facades\Hash::make("Synthetic-Audit-123!")]);'
```

Serve the local Laravel API on 127.0.0.1:8000, build and preview the frontend on 127.0.0.1:4173. The Vite proxy connects to the API. Install the QA tooling outside the checkout:

```bash
QA_TOOLS="$(mktemp -d)"
npm install --prefix "$QA_TOOLS" playwright-core@1.66.1 @sparticuz/chromium@158.0.1 @axe-core/playwright@4.14.1
NODE_PATH="$QA_TOOLS/node_modules" QA_GIT_ROOT="$GITFORGE_REPOSITORY_ROOT" QA_CAPTURE_DIR="$(mktemp -d)" node scripts/qa/browser-journey.cjs
```

The harness enforces a loopback URL and disposable temporary storage. It creates private synthetic repositories and populates a native Git fixture; it must never be pointed at existing application data.

## Dedicated Actions local supervision (#164)

From an isolated Linux checkout, the actual supervisor launched the Laravel API, Vite and one dedicated database queue worker. Both HTTP listeners were ready, the duplicate worker-only launch was refused, and an actual queued native Git check run reached success. SIGTERM stopped owned processes, removed the lock and released both listeners. Independent Node lifecycle tests prove exclusive ownership, failure cleanup, restart and interruption; CI runs these on Ubuntu and Windows. The Windows foreground wrapper delegates to the same supervisor. No installed system service or host modification.

## Retention (#183)

The operator command defaults to dry run and requires explicit `--apply`. Invalid retention values fail safely. Two targeted tests (19 assertions) demonstrate three expired terminal records removed, four recent/active/unfinished records preserved, repeated apply deletes zero, and no GET or POST HTTP cleanup route. The synthetic fixture removed exactly 24,576 bytes of log payload (three 8 KiB logs), excluding database row/index overhead; this does not assert PostgreSQL file shrinkage. No automatic scheduler or production cleanup was executed.

## Documentation checks (#185)

All 394 PlantUML source/preview pairs pass catalog hashes, XML and embedded-source freshness comparison; the pinned PlantUML 1.2026.10 compiled all 394 into temporary SVGs and each fresh SVG validated. A synthetic source mutation was rejected as stale. Every tracked repository-relative Markdown inline link and Markdown anchor is checked for exact path case. See the [rendering guide](../../04-System-Design/Diagrams/Catalog/RENDERING.md) and CI workflow for versions and commands.
