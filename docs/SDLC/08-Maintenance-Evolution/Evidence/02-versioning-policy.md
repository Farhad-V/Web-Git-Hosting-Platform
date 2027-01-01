# Versioning Policy

GitForge uses Semantic Versioning for published portfolio releases.

## Format

`MAJOR.MINOR.PATCH`

- MAJOR: incompatible product or data-contract changes.
- MINOR: backward-compatible approved features.
- PATCH: backward-compatible defect, security, documentation, or maintenance fixes.

## V1.0.0 Baseline

V1.0.0 establishes the first stable owner-centric GitForge product baseline. It includes session authentication, repository management, public/private authorization, managed bare Git storage, Git Smart HTTP clone/fetch/push, personal access tokens, repository browsing, observability, automated testing, and reproducible deployment readiness.

## Pre-release Labels

If required in future, release candidates may use labels such as `1.1.0-rc.1`. The V1.0.0 portfolio baseline is approved only after all M7 release gates pass.

## Scope Discipline

Organization/team collaboration, SSH Git transport, distributed repository storage, and other unimplemented capabilities are not silently introduced in patch releases.

## Current development and licensing boundary

The tagged version snapshot is **v2.0.0**, with frontend package metadata `2.0.0`. The previous baseline is v1.0.1. Git tags and GitHub Release pages are separate publication artifacts. The historical v2 major boundary reflected the permission-only licensing change and accumulated development scope. Current development subsequently adopted the [MIT License](../../../../LICENSE) for original project materials without retagging; licensing changes do not by themselves establish public API or schema incompatibility under Semantic Versioning.

Do not move or replace existing release tags. Historical snapshots retain their contents and applicable licensing terms. Current licensing does not revoke earlier grants or override third-party licenses.

Use a development/pre-release identifier until candidate gates pass. Before publication, select and validate the exact candidate, align final package metadata with `2.0.0`, finalize release notes and changelog, and only then create `v2.0.0` through the approved publication procedure. A document labeled v2.0.0 is not a published release. See the [version 2 checklist](../../07-Deployment-Release/Release-History/v2/RELEASE-CHECKLIST.md).
