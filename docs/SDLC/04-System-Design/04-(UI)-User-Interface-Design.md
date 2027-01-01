# User Interface Design (UI)

[Phase index](README.md) · [SDLC map](../DELIVERABLES.md)

**Baseline:** source `0530e6febb0ce175be9d30b5b21aa65e87f945eb`. Current GitForge visual foundation is defined by source CSS and reusable React components; this is not a request for redesign or evidence of production operation.

## Visual concept and effective design tokens

GitForge uses a glass-inspired repository workspace: translucent elevated panels on a neutral gradient canvas, contained code surfaces, consistent compact tabs, restrained borders, readable status cues and blue accent. The dark theme uses navy slate material with lighter text and cyan/emerald/violet accents. Avoid unrelated visual system or hard-coded alternative palette; preserve contrast through source semantic values, not overlays alone.

The effective tokens in frontend/src/index.css establish the light and dark scheme:

| Semantic token | Light | Dark | Intended role |
|---|---|---|---|
| text | #18283e | #f1f5ff | Primary text |
| muted | #465a76 | #b4c2d9 | Secondary details |
| accent | #2455b6 | #a3c4ff | Navigation/interaction focus |
| violet | #7040b1 | #d3b7ff | Supporting accent |
| cyan | #056077 | #7ee0ed | Technical information |
| red | #b32340 | #ffa6b9 | Failure/destructive |
| emerald | #065f47 | #7de6be | Success |
| amber | #855410 | #f6d28d | Warning |
| page | #eef3fb | #0b1220 | Canvas |
| inset | #edf2faf2 | #0c1729f5 | Recessed content |
| border | #617ea03d | #a3bbdd38 | Subtle division |
| border-strong | #52739c73 | #aecafa66 | Clearer boundary |
| glass | #ffffffd9 | #1a2a42cc | Panel material |
| glass-header | #f8fbffe8 | #122038eb | Header material |
| surface-solid | #f8fbff | #18273d | Opaque fallback |
| scrim | #18314d66 | #030c1bd9 | Overlay |
| hero-ink | #202c4e | #f1f5ff | Landing hero text |
| hero-muted | #475775 | #becce4 | Landing copy |
| hero-button | #262044 | #e5dcff | Hero action theme |
| shadow | #1e3b6312 | #00071447 | Elevation |

Typography uses Inter/system sans stack, 1.6 line height; source uses Tailwind utilities and CSS semantic tokens. Code uses appropriate fixed-width formatting and contained scrolling. Lucide icons have decorative aria-hidden where appropriate and controls retain understandable labels. ThemeToggle supports two explicit options; initial state uses saved `gitforge-theme` or prefers-color-scheme, updates document data-theme/colorScheme/meta theme-color and optionally persists preference. It does not offer a third independent system mode or store credentials.

[![Synthetic prototype dark design-system capture — open interactive demo](../../prototype/images/design-system-dark.jpg)](https://farhad-v.github.io/Web-Git-Hosting-Platform/)

*Illustrative prototype palette and component specimens, based on source tokens. The React CSS remains authoritative.*

## Component visual contract

| Surface / module | Presentation | Required states |
|---|---|---|
| HomeHero and auth layout | Branded public preview, clear form hierarchy, concise labels and feature boundaries | Guest login/register, validation and pending |
| Dashboard and repository cards | Name, visibility, owner-related metadata, search/create action | Loading, empty, search, validation failure |
| Repository header, tabs and clone disclosure | Compact tab strip with aria-current, name/visibility and clone instructions | Selected tab, read-only view, conditional settings |
| File sidebar and code surface | Branch selector, folder disclosure, selected file, path breadcrumbs; contained monospace preview | Loading folder, error/retry, empty, unsupported file |
| Commits/tags/branches | Native names/hashes, badges and bounded histories | Paging, search, default branch, restricted owner operations |
| PR review | Branch pair, title/status, reviewed hashes, diff, truncation notice, comment area | Open/closed/merging/merged, conflict/stale, owner/author action distinctions |
| Actions | Status labels, pinned commit, timing, steps and log | Queued, in progress, success, failure, cancelled; owner action controls |
| Settings and PAT | Clear fields, security guidance, copy and revoke actions | Pending, validation, one-time secret, revoked state |
| PDF preview | Back, filename/size, inline frame, download fallback | Loading, failure, displayed document |

Avoid conveying permission or result using color alone. Status badges carry text labels; controls need visible disabled/loading state and safe failure messages. Repository settings are conditional on owner; eligible public readers have limited contribution actions, not editable owner metadata.

[![Synthetic GitForge dark repository workspace — open interactive demo](../../prototype/images/code-dark.jpg)](https://farhad-v.github.io/Web-Git-Hosting-Platform/)

*Fictional dark-theme fixture illustrates visual organization, not a live repository or production screenshot.*

## Responsive layout and accessibility behavior

Source CSS includes focus-visible outlines, horizontal repository tab navigation, sidebar stacking on narrow screens, bounded preview surfaces, 320px minimum width, breakpoints at 639px and 767px, reduced-motion and reduced-transparency rules and forced-colors adaptations. Translucent backgrounds should have opaque fallback, especially for dense reading. Long branch names, paths, commit hashes and diff lines may need wrapping or contained scroll without forcing page overflow. Show meaningful headings, accessible control names, selected state and readable text; help users recover from denied access, conflict, unavailable PDF or queue failure.

The visual acceptance checklist is: light/dark theme, narrow/desktop layouts, meaningful tab focus and selection, auth field labels and errors, code/sidebar usability, dialog/token dismissal, stale comparison and queue-status clarity, PDF fallback, and no secret revealed in screenshots. Source stylesheet and real compiled interface remain primary evidence; targeted browser and contrast/accessibility checks are still required.

## Prototype and visual evidence

[Open live interactive prototype](https://farhad-v.github.io/Web-Git-Hosting-Platform/) with fictional data, not a deployed Git application. [Light design system](../../prototype/images/design-system-light.jpg), [mobile](../../prototype/images/code-mobile.jpg), [public visitor](../../prototype/images/visitor-view.jpg), [PR review](../../prototype/images/pull-request-review.jpg), [checks](../../prototype/images/actions-checks.jpg), and [PAT](../../prototype/images/access-tokens.jpg) remain available as links. Root README already embeds login and main code preview; those images are not duplicated here.

## Evidence and detailed sources

- [Design system](../../prototype/DESIGN.md) · [Source CSS](../../../frontend/src/index.css) · [Theme toggle](../../../frontend/src/components/ThemeToggle.tsx)
- [Screen routes](../../../frontend/src/App.tsx) · [Visual system feature](../05-Implementation/Evidence/Features/visual-system.md) · [Prototype previews](../../prototype/README.md)
- [Formal wireframes](Evidence/11-wireframes.md) · [Repository workspace](../../../frontend/src/features/repositories/RepositoryWorkspace.tsx)

[Return to phase index](README.md)
