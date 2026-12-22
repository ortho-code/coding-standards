# CI: a separate workflow the standard owns

- **Date:** 2026-08-28 (the package tier)
- **Partly replaced** by [0048](0048-the-github-workflows-are-held-to-containment.md) on 2026-09-30: the workflow is a `GitHubWorkflow` rule held to containment, not a managed block.
- **Area:** [README](../../README.md), CI

## Decision

The standard ships `.github/workflows/standards.yml` as a managed block running `composer app-checks` on the declared PHP version.
The consequence for a consumer is that its own workflow keeps only what `app-checks` does not cover.

`ComposerRequirement('php', '^8.5', Runtime)` landed with it: the workflow hardcodes a PHP version, so the manifest states the same floor, and the two are raised together.

## Turned down

- A block inside a consumer's existing CI workflow: the content would have to carry exact `jobs:`-level indentation as literal text and assume every consumer's workflow has the same shape.
