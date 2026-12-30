---
name: GitForge — Floating Glass workspace
description: Source-derived light and dark repository workspace tokens.
colors:
  light-text: "#18283e"
  light-muted: "#465a76"
  light-accent: "#2455b6"
  light-violet: "#7040b1"
  light-cyan: "#056077"
  light-danger: "#b32340"
  light-success: "#065f47"
  light-warning: "#855410"
  light-page: "#eef3fb"
  light-solid: "#f8fbff"
  light-glass: "#ffffffd9"
  dark-text: "#f1f5ff"
  dark-muted: "#b4c2d9"
  dark-accent: "#a3c4ff"
  dark-violet: "#d3b7ff"
  dark-cyan: "#7ee0ed"
  dark-danger: "#ffa6b9"
  dark-success: "#7de6be"
  dark-warning: "#f6d28d"
  dark-page: "#0b1220"
  dark-solid: "#18273d"
  dark-glass: "#1a2a42cc"
typography:
  body:
    fontFamily: "Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, sans-serif"
    lineHeight: 1.6
  code:
    fontFamily: "ui-monospace, SFMono-Regular, Consolas, Liberation Mono, monospace"
    fontSize: "0.875rem"
    lineHeight: 1.85
rounded:
  repository-tabs: "1rem"
  repository-heading: "1.5rem"
  article: "1.25rem"
components:
  primary-button:
    textColor: "#ffffff"
    rounded: "0.5rem"
  repository-heading:
    rounded: "{rounded.repository-heading}"
  repository-tabs:
    rounded: "{rounded.repository-tabs}"
---
# Design system — GitForge

## Overview

The existing GitForge v2 front end uses a cool, restrained Floating Glass workspace. This record captures the incumbent CSS and recurring components, not a new identity or a proposal to replace the application. The authoritative implementation is [index.css](../../frontend/src/index.css); the standalone prototype reuses these tokens with fixture data.

## Colors

![GitForge light and dark color roles](images/palette.svg)

| CSS token | Light | Dark | Intended role |
| --- | --- | --- | --- |
| `--text` | `#18283e` | `#f1f5ff` | Primary text |
| `--muted` | `#465a76` | `#b4c2d9` | Supporting labels, metadata |
| `--accent` | `#2455b6` | `#a3c4ff` | Links, focus, selected navigation |
| `--violet` | `#7040b1` | `#d3b7ff` | Secondary visual emphasis |
| `--cyan` | `#056077` | `#7ee0ed` | Secondary visual emphasis |
| `--red` | `#b32340` | `#ffa6b9` | Failure and destructive action |
| `--emerald` | `#065f47` | `#7de6be` | Successful and merged states |
| `--amber` | `#855410` | `#f6d28d` | Warnings and review-required feedback |
| `--page` | `#eef3fb` | `#0b1220` | Page background |
| `--surface-solid` | `#f8fbff` | `#18273d` | Opaque reading surface |
| `--glass` | `#ffffffd9` | `#1a2a42cc` | Translucent workspace panels |
| `--glass-header` | `#f8fbffe8` | `#122038eb` | Sticky header and navigation |
| `--inset` | `#edf2faf2` | `#0c1729f5` | Inputs and code preview |
| `--border-strong` | `#52739c73` | `#aecafa66` | Interactive outline |
| `--hover` | `#41659514` | `#aacaff17` | Hover surface |

The blue/violet primary button uses a `linear-gradient(125deg,#245bd1,#6049cb)` in both modes. Status needs text and a semantic role, not just color. Because several backgrounds include alpha, contrast must be assessed after compositing; this table is not WCAG conformance evidence.

## Typography

- Inter, system sans fallback for normal UI, navigation, labels and content.
- UI headings: tight tracking and semibold/bold weight, line-height 1.3. Dashboard heading uses a 3xl Tailwind class and repository contexts use responsive sizes.
- Code and commit IDs use the mono stack; the global `pre` style is 0.875rem with 1.85 line-height and tab-size 4. File views override line height locally.

## Layout

The dashboard uses a centered `max-w-7xl` container with responsive padding; the repository header, contextual tabs, collapsible file sidebar and content panel retain repository/branch/path context. The workspace tabs are horizontally scrollable and sticky in the application. At narrow widths meaningful controls remain usable and file panels stack.

## Elevation & Depth

Screen background: three subtle radial accents above the page token. Panels use the glass token, 24px blur at 125% saturation and layered shadows (`0 16px 44px var(--shadow)`, `0 0 32px var(--glow)`, inset highlight). The global header uses a lower shadow; code/text surfaces are denser and more opaque.

## Shapes

Buttons are typically rounded-lg; light bordered cards, dialogs, file lists and headings have consistent softly rounded corners. Repository heading radius 1.5rem; navigation radius 1rem; glass article radius 1.25rem. Focus outline is 3px using `--accent` with 4px offset.

## Components

| Element | Implementation reference | Pattern and states |
| --- | --- | --- |
| Dashboard and repository card | [DashboardPage.tsx](../../frontend/src/features/dashboard/DashboardPage.tsx), [RepositoryCard.tsx](../../frontend/src/features/repositories/RepositoryCard.tsx) | Heading, status, search, empty/error states, strong primary creation action |
| Repository workspace tabs | [RepositoryWorkspace.tsx](../../frontend/src/features/repositories/RepositoryWorkspace.tsx) | Contextual Code, Branches, Pull requests, Actions, Commits, Tags, Settings (owner-only); active underline |
| File tree + preview | [RepositoryBrowser.tsx](../../frontend/src/features/repositories/RepositoryBrowser.tsx), [RepositoryFileSidebar.tsx](../../frontend/src/features/repositories/RepositoryFileSidebar.tsx) | Branch context, selected file, folder expansion, reload and explicit failure/empty states |
| Workflow controls | [RepositoryCollaboration.tsx](../../frontend/src/features/repositories/RepositoryCollaboration.tsx) | Labeled primary and secondary actions, disabled pending state; success, failed, cancelled and queued text badges |
| Tokens | [PersonalAccessTokensPage.tsx](../../frontend/src/features/access-tokens/PersonalAccessTokensPage.tsx), [CreatePersonalAccessTokenDialog.tsx](../../frontend/src/features/access-tokens/CreatePersonalAccessTokenDialog.tsx) | Named token, creation confirmation, one-time secret and revocation |
| Appearance | [ThemeToggle.tsx](../../frontend/src/components/ThemeToggle.tsx) | Light/dark control; preserve meaningful keyboard focus and readability |

## Do's and Don'ts

- **Do** retain a consistent repository identity, selected branch, and traceable file path as users navigate.
- **Do** preserve accessible keyboard focus and explicit state labels, especially read-only, empty, stale and cancelled states.
- **Do** keep high-risk owner actions behind server-side authorization in the real application.
- **Don't** interpret a visually successful prototype interaction as native Git or security verification.
- **Don't** expose plaintext tokens in lists, production data, private repositories, or server filesystem details in public visuals.

See [UI showcase](README.md) for the visual representation and source-bound traceability notes.
