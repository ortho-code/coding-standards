# PHPUnit: thirteen strictness flags, defaults included

- **Date:** 2026-08-28 (the package tier)
- **Partly replaced** by [0041](0041-the-package-tier-requires-phpunit-13.md) on 2026-09-30: the floor moves to `^13`; the thirteen flags are unchanged.
- **Area:** [README](../../README.md), the package tier

## Decision

`beStrictAboutChangesToGlobalState`, `beStrictAboutOutputDuringTests`, `beStrictAboutTestsThatDoNotTestAnything`, `failOnDeprecation`, `failOnEmptyTestSuite`, `failOnIncomplete`, `failOnNotice`, `failOnPhpunitDeprecation`, `failOnPhpunitNotice`, `failOnPhpunitWarning`, `failOnRisky`, `failOnSkipped`, `failOnWarning`.
Two of them already default to true; they are pinned anyway so the synced config states the whole contract rather than half of it, and so a project cannot quietly turn them off.
All thirteen exist in both PHPUnit 12 and 13 (both schemas read), which is what makes `^12` a floor rather than a cap — a consumer already on 13 keeps 13.

## Turned down

- `failOnAllIssues`: blunt, and it subsumes every current and future issue category.
- `beStrictAboutCoverageMetadata`: it would require coverage metadata on every test — a separate decision from strictness.
