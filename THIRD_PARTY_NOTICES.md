# Third-party licensing notes

The repository-level [MIT License](LICENSE) applies to Farhad Valizadegan's original project materials in the current branch. It does not relicense third-party code, dependencies, framework scaffolding, fonts or other separately licensed assets.

- Laravel framework and Laravel-origin scaffold materials retain their applicable upstream MIT terms and copyright notices. The backend's MIT package metadata describes the original application; it does not override those upstream terms. The Tailwind CSS notice in the Laravel-origin welcome template remains intact.
- PHP dependencies are recorded in [composer.lock](backend/composer.lock). Review each package's supplied license and notices, including installed package license files, when distributing any permitted copy.
- JavaScript dependencies are recorded in [package-lock.json](frontend/package-lock.json). Their individual license entries and distributed notices remain applicable; the root `MIT` value refers only to the original frontend application.
- Third-party notices already present in individual files or distributed assets must be retained as required by their licenses.

This document is a scope clarification, not an exhaustive inventory or an assertion of ownership over dependencies. Redistribution under the repository-level MIT License must also account for applicable third-party obligations. Historical release tags retain their original files and applicable terms. Permissions previously granted under another license remain governed by that grant; this notice does not retroactively cancel them.
