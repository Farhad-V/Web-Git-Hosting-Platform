# PlantUML rendering and verification

Diagram sources are `.puml` files alongside their subject documents. Their `.svg` previews are committed so GitHub can display diagrams directly. The catalog manifest records document/source/image paths and hashes. Hashes detect changes; they are not signed attestations.

## Tooling

This conversion was rendered with **PlantUML 1.2026.10**, using the local Java runtime and Graphviz for supported diagram layouts. Obtain the renderer from the [official release](https://github.com/plantuml/plantuml/releases/tag/v1.2026.10). Keep the jar outside the repository. Other platforms may need Graphviz for supported layout types.

## Commands from the repository root

```powershell
python scripts/docs/diagrams.py --render --jar C:/tools/plantuml-1.2026.10.jar
python scripts/docs/diagrams.py --verify
```

Rendering uses the installed Java runtime, UTF-8, a headless local process, and a recursive input pattern. It sends no diagram sources to a public rendering service. On Linux, use the equivalent paths with Python 3 and Java/Graphviz installed. See the [official command-line reference](https://plantuml.com/command-line).

## Editing and adding diagrams

1. Edit the `.puml` source and retain its original version context.
2. Regenerate previews using the pinned renderer and review the visual result.
3. Update the subject document's preview/source links when a filename changes.
4. For a new diagram, add its document/source/image/title entry to `manifest.json` and the catalog table before rendering.
5. Run verification and check all documentation links before publication.

The renderer refreshes manifest hashes only after successful rendering. Verification checks coverage, safe paths, source boundaries, SVG XML, known error-image markers, recorded hashes, and document references. Review diagrams visually as well; syntax and hashes do not prove the model is correct.

Historical diagram syntax was repaired for Markdown-escaped characters, HTML whitespace entities, mixed sequence participant shapes, trust-zone declarations, and wireframe brace labels. Historical feature plans remain historical; rendering them does not declare those features implemented.

## Documentation typography

Markdown is stored as UTF-8. GitHub and local Markdown viewers choose the body font; document formatting should use headings, paragraphs, consecutive table rows, and fenced code rather than embedded font styles. Do not paste HTML whitespace entities or encoding-corrupted punctuation into code examples.

Current UML diagrams use the coherent high-contrast dark theme (#0B1422 canvas, #7DD3FC connections, cyan titles, teal persistence, purple authorization, amber failure and recovery). Historical SALT wireframes use their original light control rendering and 1.25 scaling: tested dark/reverse settings produced unreadable labels or controls, so preserving the original wireframe contrast is intentional. SVG previews preserve vector text; open the SVG separately and zoom when a wide diagram becomes small inside the Markdown column. Regenerate the previews and catalog hashes after editing typography.
