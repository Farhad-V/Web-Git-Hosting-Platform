# PB-06 / #168 protected-branch candidate verification

2027-01-01. Disposable local application, synthetic accounts and Git objects. No production deployment or release.

- API fixtures: owner-only rule setup and numeric scope, private reviewer discovery and read access, outsider concealment, no reviewer write/merge, non-author constraint, missing/stale/withdrawn review, latest failed run superseding success, exact generation pinning, durable prepared retry, idempotent native merge and interrupted-writer fail-closed recovery. The legacy workflow suite also verifies stale-ref, close/push interleavings and lost Git response reconciliation.
- Real Git HTTP client fixtures: blocked direct, forced, deletion and mixed protected-ref pushes without any ref movement; exact unprotected prefix/case on Linux; source force-away/back invalidates generation; independent HTTP process contends on the actual repository file lock; private nominated reviewer can clone but cannot push and loses access on rule removal.
- Real application browser journeys: Chromium 158, 1280 and 390 widths, owner configures private protection, authenticated native push to main rejected, checks run, reviewer requests changes and approves, actual new native source push invalidates earlier review/checks, owner reruns checks, reviewer reapproves, then owner merges. An authenticated native clone verifies source content and the actual merge commit's second parent equals the newly reviewed head. 20 fresh page/theme/viewport scans at 1280/390/320, with journeys paced to respect the existing API rate limit, passed zero detected axe A/AA rule violations, document horizontal overflow, or page JavaScript errors. This is bounded automated/visual QA, not a universal accessibility conformance claim.
- Frontend lint, TypeScript production build, hard bundle budget (entry 474,972 bytes) and 63 Vitest tests passed. Local full SQLite suite passed 236 tests / 1,302 assertions. Local PostgreSQL 17 full suite passed 235/236 tests; the existing PAT revocation timestamp equality assertion reproduced the same environment-specific failure seen before this change. Relevant new API/native/HTTP scenarios passed. Exact PHP 8.4 / PostgreSQL 18 GitHub CI is the merge gate.

Actual synthetic screenshots and machine-readable scans:

- [Owner settings](protected-branch-browser/1280-settings-light.webp)
- [Blocked protected merge](protected-branch-browser/1280-blocked-dark.webp)
- [Mobile reviewer](protected-branch-browser/390-reviewer-light.webp)
- [Mobile merged proof](protected-branch-browser/390-merged-dark.webp)
- [Twenty scan results](protected-branch-browser/findings.json)

## Reproduction

From an isolated development checkout:

```bash
cd backend
php artisan test --filter='RepositoryWorkflowTest|GitSmartHttpWriteEndToEndTest'
cd ../frontend
npm run lint && npm run build && node scripts/check-bundle.mjs && npm test
```

For the [real browser/native Git journey](../../../../scripts/qa/protected-branch-journey.cjs), use an empty disposable SQLite database, migrate, a disposable Git root, Laravel loopback API/Git on port 8000, compiled Vite preview on 4173, and two fictional users `qa-owner@example.test` and `qa-reviewer@example.test`, names QA Owner and QA Reviewer, usernames qa-owner/qa-reviewer, both with test-only password `Synthetic-Audit-123!`. Set `QUEUE_CONNECTION=sync` for the isolated fixture. Issue a disposable owner Git PAT through the application or its token service and provide it only through the temporary process environment `QA_OWNER_PAT` (never commit or print it). Install the test tools outside the checkout:

```bash
QA_TOOLS="$(mktemp -d)"
npm install --prefix "$QA_TOOLS" playwright-core@1.66.1 @sparticuz/chromium@158.0.1 @axe-core/playwright@4.14.1
NODE_PATH="$QA_TOOLS/node_modules" QA_CAPTURE_DIR="$(mktemp -d)" node scripts/qa/protected-branch-journey.cjs
```

See [feature contract](../../05-Implementation/Evidence/Features/protected-branches-and-reviews.md) for security boundaries, atomicity and recovery. No production data was accessed or exposed.
