# Release: the mechanism is shared, the prose is not

- **Date:** 2026-08-28 (the package tier)
- **Partly replaced** by [0048](0048-the-github-workflows-are-held-to-containment.md) on 2026-09-30: the release workflow is a `GitHubWorkflow` rule held to containment, not a managed block.
- **Area:** [README](../../README.md), releasing

## Decision

`.github/workflows/release.yml` is a managed block — tag-driven, with the release notes extracted from the `CHANGELOG.md` section for that tag, failing loudly when the tag has no section.
The changelog itself is never synced.
It is human prose written for the people consuming the package, a managed block would have to carry markers through it, and the engine's one-shot seeds are all tool-specific.
Seeding it generically is [on the roadmap](../roadmap/0014-a-generic-seed-if-absent-rule.md), not in the standard.
