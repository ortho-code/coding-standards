# Split by consumer kind, in one composer package

- **Date:** 2026-08-28 (the package tier)
- **Partly replaced** by [0024](0024-psalm-is-not-shipped-and-find-unused-code-is-reversed.md) on 2026-08-29: `findUnusedCode` turned out not to be the example of why the tiers split.
- **Area:** [README](../../README.md), the tiers

## Decision

`PackageStandard` was designed and built on one date, family by family, each family landing its template, its pins, its tool requirement and its script together so that every step left the standard true and passing; records 0001 to 0019 are that record, by topic.

A library and an application genuinely want different things, so the standard splits into tiers: `PackageStandard` now, `ProjectStandard` later, and a shared `OrthoCodeStandard` **extracted** once both exist and the overlap is visible rather than designed up front.
Psalm's `findUnusedCode` is the clearest case — right for an application, noise for a library whose public API is uncalled from the inside by design.

All tiers live in one package under the namespace root, so a consumer writes `new PackageStandard()`.

The mechanism is the engine's `include()`, which takes any `Standard` instance, so tiers compose inside one package; templates separate by subdirectory (`$package->read('package/.editorconfig')`) because a distributed path is joined relative to the package.
Both cases are proven: cross-package `include()` by the engine's fixtures, and the same-package case by the engine's own `Authoring` tests since 2026-08-29, which is also when its authoring guide gained a section on the shape.
The including tier passes its own `$package` down — `$this->include(new OrthoCodeStandard($package))`.
Left to self-locate, an included tier resolves the same package in production but renders bare paths under a test that injects a fixed `Package`, while the outer tier renders `vendor/…`.

## Turned down

- One composer package per tier: it buys nothing and costs a release line and a version constraint each.
