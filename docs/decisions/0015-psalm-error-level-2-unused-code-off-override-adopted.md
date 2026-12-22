# Psalm: errorLevel 2, unused code off, `#[\Override]` adopted

- **Date:** 2026-08-28 (the package tier)
- **Area:** [README](../../README.md), the package tier; [roadmap](../roadmap/README.md)

## Decision

`findUnusedCode` **defaults to true** in Psalm 6, so omitting it is not enough — the template sets it `false` explicitly.
Left on, it reports the first consumer's entire authoring API as unused: the classes and methods that exist for consumers Psalm cannot see.

*Measured on that consumer's `src` with unused code off*: errorLevel 1 → 114 errors, 2 → 92, 4 → 82.
**69 of those were `MissingOverrideAttribute` at every level**, so the real remainder was 45 / 23 / 13.
The floor is errorLevel 2 — numerically a ceiling, since Psalm's scale is inverted — with errorLevel 1 recorded as the ratchet, 22 findings away.

`#[\Override]` is **adopted rather than suppressed**: it is auto-fixable in one sweep (`psalm --alter --issues=MissingOverrideAttribute`), it is what Psalm and Rector both want, and suppressing it in a *shared* template would impose one codebase's reasoning on every future package.
It reverses a preference some existing repositories hold, deliberately.
