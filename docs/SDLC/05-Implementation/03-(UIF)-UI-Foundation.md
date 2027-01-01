# UI Foundation

**Lifecycle workstream — GitForge.** Retrospective, source-backed summary for the current documentation structure; existing dated evidence remains authoritative and does not imply fresh sign-off, production deployment or new product scope.

React and TypeScript provide the routed application and typed frontend services; Vite builds the production bundle. Shared CSS tokens, theme control, route guards, layout and reusable components support readable interfaces. The authentication pages use validation and controlled server-error feedback.

Keep palette and responsive behavior source-derived; do not silently substitute a separate design system. The static showcase is local HTML/CSS/JavaScript with no application session, credentials or API access.

## Evidence and detailed sources

- [Frontend source](../../../frontend/src)
- [App routes](../../../frontend/src/App.tsx)
- [Theme toggle](../../../frontend/src/components/ThemeToggle.tsx)
- [CSS foundations](../../../frontend/src/index.css)
- [Visual system contract](Evidence/Features/visual-system.md)
- [Design rationale](../../prototype/DESIGN.md)

[Return to phase index](README.md)
